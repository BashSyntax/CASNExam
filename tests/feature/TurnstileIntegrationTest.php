<?php

namespace Tests\Feature;

use App\Database\Seeds\CasnExamSeeder;
use App\Libraries\Turnstile;
use CodeIgniter\HTTP\CURLRequest;
use CodeIgniter\HTTP\Response;
use CodeIgniter\Security\Exceptions\SecurityException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Services;
use Config\Turnstile as TurnstileConfig;

final class TurnstileIntegrationTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = true;
    protected $refresh     = false;
    protected $seedOnce    = true;
    protected $seed        = CasnExamSeeder::class;
    protected $namespace   = 'App';

    private const TEST_SITE_KEY   = '0x4AAAAAAATEST_PUBLIC_SITE_KEY';
    private const TEST_SECRET_KEY = '0x4AAAAAAATEST_PRIVATE_SECRET_KEY_NEVER_LEAK';

    protected function tearDown(): void
    {
        Services::resetSingle('turnstile');
        parent::tearDown();
    }

    private function withCsrf(array $params = []): array
    {
        $params[csrf_token()] = csrf_hash();

        return $params;
    }

    private function injectTurnstileMock(?array $cloudflarePayload = null, int $httpStatus = 200): void
    {
        $cfg            = new TurnstileConfig();
        $cfg->enabled   = true;
        $cfg->siteKey   = self::TEST_SITE_KEY;
        $cfg->secretKey = self::TEST_SECRET_KEY;
        $cfg->hostname  = 'bashcode.my.id';

        $http = $this->createMock(CURLRequest::class);
        if ($cloudflarePayload !== null) {
            $resp = new Response(config('App'));
            $resp->setStatusCode($httpStatus);
            $resp->setBody(json_encode($cloudflarePayload, JSON_THROW_ON_ERROR));
            $http->method('post')->willReturn($resp);
        }

        Services::injectMock('turnstile', new Turnstile($cfg, $http));
    }

    public function testPublicPagesRenderWidgetsSingleScriptAndNeverExposeSecretKey(): void
    {
        $pages = [
            '/login'      => ['login', 'hardware_request', 'public_order'],
            '/register'   => ['register'],
            '/lupa-sandi' => ['forgot_password'],
            '/reset-sandi'=> ['reset_password'],
        ];

        foreach ($pages as $uri => $expectedActions) {
            $this->injectTurnstileMock();

            $res  = $this->withSession([])->get($uri);
            $body = (string) $res->getBody();

            $res->assertStatus(200);
            $this->assertStringContainsString(self::TEST_SITE_KEY, $body, "Site key missing on {$uri}");
            $this->assertStringNotContainsString(self::TEST_SECRET_KEY, $body, "Secret key leaked on {$uri}");
            $this->assertSame(
                1,
                substr_count($body, 'https://challenges.cloudflare.com/turnstile/v0/api.js'),
                "Turnstile script should be included exactly once on {$uri}"
            );

            foreach ($expectedActions as $action) {
                $this->assertStringContainsString(
                    'data-action="' . $action . '"',
                    $body,
                    "Expected Turnstile widget with action '{$action}' on {$uri}"
                );
            }
        }
    }

    public function testLoginRejectsMissingInvalidWrongActionAndWrongHostnameTokens(): void
    {
        $db   = \Config\Database::connect();
        $user = $db->table('users')->where('username', 'admin')->get()->getRowArray();
        $this->assertNotNull($user);

        // 1. Missing token
        $this->injectTurnstileMock();
        $resMissing = $this->withSession([])->post('/login', $this->withCsrf([
            'identity' => 'admin',
            'password' => 'admin123',
        ]));
        $resMissing->assertRedirect();
        $this->assertFalse((bool) session()->get('is_logged_in'));

        // 2. Invalid token from Cloudflare
        $this->injectTurnstileMock([
            'success'     => false,
            'error-codes' => ['invalid-input-response'],
        ]);
        $resInvalid = $this->withSession([])->post('/login', $this->withCsrf([
            'identity'              => 'admin',
            'password'              => 'admin123',
            'cf-turnstile-response' => 'invalid-token',
        ]));
        $resInvalid->assertRedirect();
        $this->assertFalse((bool) session()->get('is_logged_in'));

        // 3. Token issued for wrong hostname
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'spoofed.otherdomain.com',
            'action'   => 'login',
        ]);
        $resWrongHost = $this->withSession([])->post('/login', $this->withCsrf([
            'identity'              => 'admin',
            'password'              => 'admin123',
            'cf-turnstile-response' => 'wrong-host-token',
        ]));
        $resWrongHost->assertRedirect();
        $this->assertFalse((bool) session()->get('is_logged_in'));

        // 4. Token issued for register action cannot be used on login
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'register',
        ]);
        $resWrongAction = $this->withSession([])->post('/login', $this->withCsrf([
            'identity'              => 'admin',
            'password'              => 'admin123',
            'cf-turnstile-response' => 'register-action-token',
        ]));
        $resWrongAction->assertRedirect();
        $this->assertFalse((bool) session()->get('is_logged_in'));

        // 5. Valid token for login on bashcode.my.id succeeds!
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'login',
        ]);
        $resValid = $this->withSession([])->post('/login', $this->withCsrf([
            'identity'              => 'admin',
            'password'              => 'admin123',
            'cf-turnstile-response' => 'valid-login-token',
        ]));
        $resValid->assertRedirectTo('/akun');
        $this->assertTrue((bool) session()->get('is_logged_in'));
    }

    public function testRegisterRejectsLoginTokenAndSucceedsWithValidRegisterToken(): void
    {
        $db = \Config\Database::connect();
        // Ensure clean state for test user
        $db->table('users')->where('username', 'turnstile_user')->delete();

        $formData = [
            'full_name'        => 'Peserta Turnstile',
            'username'         => 'turnstile_user',
            'email'            => 'turnstile_user@bashcode.my.id',
            'phone_number'     => '081234500999',
            'password'         => 'rahasia123',
            'password_confirm' => 'rahasia123',
            'hardware_code'    => 'HW-11AA-22BB-33CC',
            'hardware_label'   => 'Unit Test Browser',
        ];

        // 1. Login token reused on /register MUST be rejected and user MUST NOT be created
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'login',
        ]);
        $resCross = $this->withSession([])->post('/register', $this->withCsrf(array_merge($formData, [
            'cf-turnstile-response' => 'login-token-reused',
        ])));
        $resCross->assertRedirect();
        $this->assertNull($db->table('users')->where('username', 'turnstile_user')->get()->getRowArray());

        // 2. Valid register token succeeds
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'register',
        ]);
        $resOk = $this->withSession([])->post('/register', $this->withCsrf(array_merge($formData, [
            'cf-turnstile-response' => 'valid-register-token',
        ])));
        $resOk->assertRedirectTo('/akun');
        $created = $db->table('users')->where('username', 'turnstile_user')->get()->getRowArray();
        $this->assertNotNull($created);

        // Cleanup
        $db->table('users')->where('id', $created['id'])->delete();
    }

    public function testForgotAndResetPasswordEnforceTurnstile(): void
    {
        $db = \Config\Database::connect();

        // Forgot password without token -> rejected (no reset row created)
        $beforeCount = $db->table('password_reset_tokens')->countAllResults();
        $this->injectTurnstileMock();
        $this->withSession([])->post('/lupa-sandi', $this->withCsrf([
            'identity' => 'peserta',
        ]))->assertRedirect();
        $this->assertSame($beforeCount, $db->table('password_reset_tokens')->countAllResults());

        // Forgot password with valid token -> accepted
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'forgot_password',
        ]);
        $this->withSession([])->post('/lupa-sandi', $this->withCsrf([
            'identity'              => 'peserta',
            'cf-turnstile-response' => 'valid-forgot-token',
        ]))->assertRedirectTo('/lupa-sandi');
        $this->assertSame($beforeCount + 1, $db->table('password_reset_tokens')->countAllResults());

        // Reset password without token -> rejected (token remains pending, not used)
        $latestReset = $db->table('password_reset_tokens')->orderBy('id', 'DESC')->get()->getRowArray();
        $this->assertNotNull($latestReset);

        $this->injectTurnstileMock();
        $resResetFail = $this->withSession([])->post('/reset-sandi', $this->withCsrf([
            'token'            => $latestReset['token'],
            'password'         => 'newpass123',
            'password_confirm' => 'newpass123',
        ]));
        $resResetFail->assertRedirect();

        $afterFail = $db->table('password_reset_tokens')->where('id', $latestReset['id'])->get()->getRowArray();
        $this->assertSame('pending', $afterFail['status']);

        // Reset password with valid token -> accepted and marks token used
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'reset_password',
        ]);
        $this->withSession([])->post('/reset-sandi', $this->withCsrf([
            'token'                 => $latestReset['token'],
            'password'              => 'peserta123',
            'password_confirm'      => 'peserta123',
            'cf-turnstile-response' => 'valid-reset-token',
        ]))->assertRedirectTo('/login');

        $afterOk = $db->table('password_reset_tokens')->where('id', $latestReset['id'])->get()->getRowArray();
        $this->assertSame('used', $afterOk['status']);
    }

    public function testHardwareRequestAndPublicOrderEnforceTurnstile(): void
    {
        $db = \Config\Database::connect();

        // 1. Hardware request without token -> rejected
        $hwBefore = $db->table('hardware_change_requests')->countAllResults();
        $this->injectTurnstileMock();
        $this->withSession([])->post('/hardware-request', $this->withCsrf([
            'identity'      => 'peserta',
            'password'      => 'peserta123',
            'hardware_code' => 'HW-AAAA-BBBB-CCCC',
            'reason'        => 'Ganti laptop baru untuk latihan CAT',
        ]))->assertRedirectTo('/login');
        $this->assertSame($hwBefore, $db->table('hardware_change_requests')->countAllResults());

        // 2. Hardware request with valid token -> accepted
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'hardware_request',
        ]);
        $this->withSession([])->post('/hardware-request', $this->withCsrf([
            'identity'              => 'peserta',
            'password'              => 'peserta123',
            'hardware_code'         => 'HW-AAAA-BBBB-CCCC',
            'reason'                => 'Ganti laptop baru untuk latihan CAT',
            'cf-turnstile-response' => 'valid-hw-token',
        ]))->assertRedirectTo('/login');
        $this->assertSame($hwBefore + 1, $db->table('hardware_change_requests')->countAllResults());

        // Cleanup hardware request
        $db->table('hardware_change_requests')->where('requested_hardware_code', 'HW-AAAA-BBBB-CCCC')->delete();

        // 3. Public order without token -> rejected
        $ordBefore = $db->table('subscription_orders')->countAllResults();
        $this->injectTurnstileMock();
        $this->withSession([])->post('/perpanjang-order', $this->withCsrf([
            'identity'    => 'peserta',
            'package_key' => '5d',
        ]))->assertRedirectTo('/login');
        $this->assertSame($ordBefore, $db->table('subscription_orders')->countAllResults());

        // 4. Public order with valid token -> accepted
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'public_order',
        ]);
        $this->withSession([])->post('/perpanjang-order', $this->withCsrf([
            'identity'              => 'peserta',
            'package_key'           => '5d',
            'cf-turnstile-response' => 'valid-public-order-token',
        ]))->assertRedirectTo('/login');
        $this->assertSame($ordBefore + 1, $db->table('subscription_orders')->countAllResults());

        // Cleanup created order
        $latestOrd = $db->table('subscription_orders')->orderBy('id', 'DESC')->get()->getRowArray();
        if ($latestOrd) {
            $db->table('subscription_orders')->where('id', $latestOrd['id'])->delete();
        }
    }

    public function testAjaxPublicOrderWaEnforcesTurnstileAndReturnsJson(): void
    {
        // 1. AJAX without token -> HTTP 422 JSON error
        $this->injectTurnstileMock();
        $resFail = $this->withSession([])
            ->withHeaders([
                'X-Requested-With' => 'XMLHttpRequest',
                'X-CSRF-TOKEN'     => csrf_hash(),
            ])
            ->withBodyFormat('json')
            ->post('/perpanjang-order-wa', [
                'identity'    => 'peserta',
                'package_key' => '5d',
            ]);
        $resFail->assertStatus(422);
        $jsonFail = json_decode((string) $resFail->getJSON(), true);
        $this->assertFalse((bool) ($jsonFail['ok'] ?? true));
        $this->assertNotEmpty($jsonFail['error'] ?? '');

        // 2. AJAX with valid token -> HTTP 200 JSON ok: true
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'public_order',
        ]);
        $resOk = $this->withSession([])
            ->withHeaders([
                'X-Requested-With' => 'XMLHttpRequest',
                'X-CSRF-TOKEN'     => csrf_hash(),
            ])
            ->withBodyFormat('json')
            ->post('/perpanjang-order-wa', [
                'identity'              => 'peserta',
                'package_key'           => '5d',
                'cf-turnstile-response' => 'valid-ajax-order-token',
            ]);
        $resOk->assertStatus(200);
        $jsonOk = json_decode((string) $resOk->getJSON(), true);
        $this->assertTrue((bool) ($jsonOk['ok'] ?? false));
        $this->assertNotEmpty($jsonOk['invoice_code'] ?? '');
        $this->assertNotEmpty($jsonOk['wa_url'] ?? '');

        // Cleanup created order
        if (! empty($jsonOk['invoice_code'])) {
            \Config\Database::connect()->table('subscription_orders')
                ->where('invoice_code', $jsonOk['invoice_code'])
                ->delete();
        }
    }

    public function testCsrfProtectionRemainsActiveAlongsideTurnstile(): void
    {
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'login',
        ]);

        $this->expectException(SecurityException::class);

        $this->withSession([])->post('/login', [
            'identity'              => 'admin',
            'password'              => 'admin123',
            'cf-turnstile-response' => 'valid-login-token',
        ]);
    }

    public function testAuthenticatedRenewalFormsRenderAndEnforceTurnstile(): void
    {
        $db      = \Config\Database::connect();
        $peserta = $db->table('users')->where('username', 'peserta')->get()->getRowArray();
        $this->assertNotNull($peserta);

        $sessionToken = bin2hex(random_bytes(16));
        $db->table('users')->where('id', $peserta['id'])->update([
            'active_session_token' => $sessionToken,
            'expires_at'           => null,
            'locked_until'         => null,
        ]);

        $authSession = [
            'is_logged_in'         => true,
            'user_id'              => (int) $peserta['id'],
            'user_name'            => $peserta['full_name'],
            'user_username'        => $peserta['username'],
            'user_role'            => 'peserta',
            'hardware_code'        => (string) ($peserta['hardware_code'] ?? ''),
            'active_session_token' => $sessionToken,
        ];

        // 1. /langganan renders renew_order widget + single script + no secret key
        $this->injectTurnstileMock();
        $billingPage = $this->withSession($authSession)->get('/langganan');
        $billingBody = (string) $billingPage->getBody();
        $billingPage->assertStatus(200);
        $this->assertStringContainsString('data-action="renew_order"', $billingBody);
        $this->assertStringContainsString(self::TEST_SITE_KEY, $billingBody);
        $this->assertStringNotContainsString(self::TEST_SECRET_KEY, $billingBody);
        $this->assertSame(1, substr_count($billingBody, 'https://challenges.cloudflare.com/turnstile/v0/api.js'));

        // 2. /akun renders renew_order_wa widget + single script + no secret key
        $this->injectTurnstileMock();
        $accountPage = $this->withSession($authSession)->get('/akun');
        $accountBody = (string) $accountPage->getBody();
        $accountPage->assertStatus(200);
        $this->assertStringContainsString('data-action="renew_order_wa"', $accountBody);
        $this->assertStringContainsString(self::TEST_SITE_KEY, $accountBody);
        $this->assertStringNotContainsString(self::TEST_SECRET_KEY, $accountBody);
        $this->assertSame(1, substr_count($accountBody, 'https://challenges.cloudflare.com/turnstile/v0/api.js'));

        // 3. POST /langganan/buat without token -> rejected (no order created)
        $beforeCount = $db->table('subscription_orders')->countAllResults();
        $this->injectTurnstileMock();
        $this->withSession($authSession)->post('/langganan/buat', $this->withCsrf([
            'package_key'    => '5d',
            'payment_method' => 'transfer',
        ]))->assertRedirectTo('/langganan');
        $this->assertSame($beforeCount, $db->table('subscription_orders')->countAllResults());

        // 4. POST /langganan/buat with valid renew_order token -> succeeds
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'renew_order',
        ]);
        $this->withSession($authSession)->post('/langganan/buat', $this->withCsrf([
            'package_key'           => '5d',
            'payment_method'        => 'transfer',
            'cf-turnstile-response' => 'valid-renew-order-token',
        ]))->assertRedirectTo('/langganan');
        $this->assertSame($beforeCount + 1, $db->table('subscription_orders')->countAllResults());

        $latest1 = $db->table('subscription_orders')->orderBy('id', 'DESC')->get()->getRowArray();
        if ($latest1) {
            $db->table('subscription_orders')->where('id', $latest1['id'])->delete();
        }

        // 5. AJAX POST /langganan/order-wa without token -> HTTP 422 JSON error
        $this->injectTurnstileMock();
        $waFail = $this->withSession($authSession)
            ->withHeaders([
                'X-Requested-With' => 'XMLHttpRequest',
                'X-CSRF-TOKEN'     => csrf_hash(),
            ])
            ->withBodyFormat('json')
            ->post('/langganan/order-wa', [
                'package_key' => '5d',
            ]);
        $waFail->assertStatus(422);
        $waFailJson = json_decode((string) $waFail->getJSON(), true);
        $this->assertFalse((bool) ($waFailJson['ok'] ?? true));

        // 6. AJAX POST /langganan/order-wa with valid renew_order_wa token -> HTTP 200 JSON ok
        $this->injectTurnstileMock([
            'success'  => true,
            'hostname' => 'bashcode.my.id',
            'action'   => 'renew_order_wa',
        ]);
        $waOk = $this->withSession($authSession)
            ->withHeaders([
                'X-Requested-With' => 'XMLHttpRequest',
                'X-CSRF-TOKEN'     => csrf_hash(),
            ])
            ->withBodyFormat('json')
            ->post('/langganan/order-wa', [
                'package_key'           => '5d',
                'cf-turnstile-response' => 'valid-renew-order-wa-token',
            ]);
        $waOk->assertStatus(200);
        $waOkJson = json_decode((string) $waOk->getJSON(), true);
        $this->assertTrue((bool) ($waOkJson['ok'] ?? false));
        $this->assertNotEmpty($waOkJson['invoice_code'] ?? '');

        if (! empty($waOkJson['invoice_code'])) {
            $db->table('subscription_orders')->where('invoice_code', $waOkJson['invoice_code'])->delete();
        }
    }
}
