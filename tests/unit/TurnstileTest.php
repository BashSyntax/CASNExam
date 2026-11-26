<?php

namespace Tests\Unit;

use App\Libraries\Turnstile;
use CodeIgniter\HTTP\CURLRequest;
use CodeIgniter\HTTP\Response;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Turnstile as TurnstileConfig;
use RuntimeException;

final class TurnstileTest extends CIUnitTestCase
{
    private function makeConfig(array $overrides = []): TurnstileConfig
    {
        $cfg                 = new TurnstileConfig();
        $cfg->enabled        = $overrides['enabled'] ?? true;
        $cfg->siteKey        = $overrides['siteKey'] ?? '0x4AAAAAAATESTSITEKEY';
        $cfg->secretKey      = $overrides['secretKey'] ?? '0x4AAAAAAATESTSECRETKEY_DO_NOT_EXPOSE';
        $cfg->hostname       = $overrides['hostname'] ?? 'bashcode.my.id';
        $cfg->verifyUrl      = $overrides['verifyUrl'] ?? 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
        $cfg->scriptUrl      = $overrides['scriptUrl'] ?? 'https://challenges.cloudflare.com/turnstile/v0/api.js';
        $cfg->connectTimeout = $overrides['connectTimeout'] ?? 5;
        $cfg->timeout        = $overrides['timeout'] ?? 10;

        return $cfg;
    }

    private function mockHttpResponse(int $statusCode, string $body): Response
    {
        $response = new Response(config('App'));
        $response->setStatusCode($statusCode);
        $response->setBody($body);

        return $response;
    }

    public function testMissingTokenIsRejectedWithoutCallingCloudflare(): void
    {
        $http = $this->createMock(CURLRequest::class);
        $http->expects($this->never())->method('post');

        $ts  = new Turnstile($this->makeConfig(), $http);
        $res = $ts->verify('', 'login', '203.0.113.10');

        $this->assertFalse($res['success']);
        $this->assertContains('missing-input-response', $res['error_codes']);
        $this->assertNotSame('', $res['message']);
    }

    public function testValidTokenSucceedsAndSendsExpectedPostPayload(): void
    {
        $cfg  = $this->makeConfig();
        $http = $this->createMock(CURLRequest::class);

        $http->expects($this->once())
            ->method('post')
            ->with(
                $this->identicalTo('https://challenges.cloudflare.com/turnstile/v0/siteverify'),
                $this->callback(static function (array $options) use ($cfg): bool {
                    return ($options['form_params']['secret'] ?? null) === $cfg->secretKey
                        && ($options['form_params']['response'] ?? null) === 'valid-token-123'
                        && ($options['form_params']['remoteip'] ?? null) === '203.0.113.42'
                        && ($options['connect_timeout'] ?? null) === 5
                        && ($options['timeout'] ?? null) === 10
                        && ($options['http_errors'] ?? null) === false;
                })
            )
            ->willReturn($this->mockHttpResponse(200, json_encode([
                'success'  => true,
                'hostname' => 'bashcode.my.id',
                'action'   => 'login',
            ], JSON_THROW_ON_ERROR)));

        $ts  = new Turnstile($cfg, $http);
        $res = $ts->verify('valid-token-123', 'login', '203.0.113.42');

        $this->assertTrue($res['success']);
        $this->assertSame('bashcode.my.id', $res['hostname']);
        $this->assertSame('login', $res['action']);
        $this->assertSame([], $res['error_codes']);
    }

    public function testInvalidOrExpiredTokenIsRejected(): void
    {
        $http = $this->createMock(CURLRequest::class);
        $http->expects($this->once())
            ->method('post')
            ->willReturn($this->mockHttpResponse(200, json_encode([
                'success'     => false,
                'error-codes' => ['timeout-or-duplicate'],
            ], JSON_THROW_ON_ERROR)));

        $ts  = new Turnstile($this->makeConfig(), $http);
        $res = $ts->verify('reused-token', 'login', '203.0.113.10');

        $this->assertFalse($res['success']);
        $this->assertContains('timeout-or-duplicate', $res['error_codes']);
        $this->assertStringContainsString('kedaluwarsa', $res['message']);
    }

    public function testActionMismatchRejectsLoginTokenUsedForRegister(): void
    {
        $http = $this->createMock(CURLRequest::class);
        $http->expects($this->once())
            ->method('post')
            ->willReturn($this->mockHttpResponse(200, json_encode([
                'success'  => true,
                'hostname' => 'bashcode.my.id',
                'action'   => 'login',
            ], JSON_THROW_ON_ERROR)));

        $ts  = new Turnstile($this->makeConfig(), $http);
        $res = $ts->verify('token-from-login-widget', 'register', '203.0.113.10');

        $this->assertFalse($res['success']);
        $this->assertContains('action-mismatch', $res['error_codes']);
    }

    public function testHostnameMismatchIsRejected(): void
    {
        $http = $this->createMock(CURLRequest::class);
        $http->expects($this->once())
            ->method('post')
            ->willReturn($this->mockHttpResponse(200, json_encode([
                'success'  => true,
                'hostname' => 'evil-attacker.example.com',
                'action'   => 'login',
            ], JSON_THROW_ON_ERROR)));

        $ts  = new Turnstile($this->makeConfig(['hostname' => 'bashcode.my.id']), $http);
        $res = $ts->verify('valid-for-other-host', 'login', '203.0.113.10');

        $this->assertFalse($res['success']);
        $this->assertContains('hostname-mismatch', $res['error_codes']);
    }

    public function testNetworkTimeoutOrConnectionFailureFailsClosed(): void
    {
        $http = $this->createMock(CURLRequest::class);
        $http->expects($this->once())
            ->method('post')
            ->willThrowException(new RuntimeException('cURL error 28: Operation timed out'));

        $ts  = new Turnstile($this->makeConfig(), $http);
        $res = $ts->verify('some-token', 'forgot_password', '203.0.113.10');

        $this->assertFalse($res['success']);
        $this->assertContains('connection-failed', $res['error_codes']);
    }

    public function testHttpErrorAndInvalidJsonFailClosed(): void
    {
        $http500 = $this->createMock(CURLRequest::class);
        $http500->expects($this->once())
            ->method('post')
            ->willReturn($this->mockHttpResponse(503, 'Service Unavailable'));

        $ts1  = new Turnstile($this->makeConfig(), $http500);
        $res1 = $ts1->verify('some-token', 'login');
        $this->assertFalse($res1['success']);
        $this->assertContains('http-error-503', $res1['error_codes']);

        $httpBadJson = $this->createMock(CURLRequest::class);
        $httpBadJson->expects($this->once())
            ->method('post')
            ->willReturn($this->mockHttpResponse(200, '{invalid-json'));

        $ts2  = new Turnstile($this->makeConfig(), $httpBadJson);
        $res2 = $ts2->verify('some-token', 'login');
        $this->assertFalse($res2['success']);
        $this->assertContains('invalid-json', $res2['error_codes']);
    }

    public function testMissingSecretKeyFailsClosedWhenEnabled(): void
    {
        $http = $this->createMock(CURLRequest::class);
        $http->expects($this->never())->method('post');

        $ts  = new Turnstile($this->makeConfig(['secretKey' => '']), $http);
        $res = $ts->verify('some-token', 'login');

        $this->assertFalse($res['success']);
        $this->assertContains('missing-secret-key', $res['error_codes']);
    }

    public function testWidgetAndScriptRenderingNeverExposeSecretKeyAndRenderScriptOnce(): void
    {
        $cfg = $this->makeConfig();
        $ts  = new Turnstile($cfg);

        $w1 = $ts->renderWidget('login', ['id' => 'turnstileLogin']);
        $w2 = $ts->renderWidget('public_order', ['id' => 'turnstilePublicOrder']);

        $this->assertStringContainsString('class="cf-turnstile"', $w1);
        $this->assertStringContainsString('data-sitekey="' . $cfg->siteKey . '"', $w1);
        $this->assertStringContainsString('data-action="login"', $w1);
        $this->assertStringContainsString('data-action="public_order"', $w2);
        $this->assertStringNotContainsString($cfg->secretKey, $w1);
        $this->assertStringNotContainsString($cfg->secretKey, $w2);

        $this->assertTrue($ts->isScriptNeeded());
        $scriptFirst  = $ts->renderScriptTag();
        $scriptSecond = $ts->renderScriptTag();

        $this->assertStringContainsString('https://challenges.cloudflare.com/turnstile/v0/api.js', $scriptFirst);
        $this->assertSame('', $scriptSecond, 'Turnstile script tag must never be duplicated in the same request');
    }

    public function testHostnameNormalizationSupportsSchemeAndMultipleDomains(): void
    {
        $cfg = $this->makeConfig(['hostname' => 'https://BASHCODE.MY.ID/, www.bashcode.my.id:443']);
        $this->assertSame(['bashcode.my.id', 'www.bashcode.my.id'], $cfg->getAllowedHostnames());
    }

    public function testCloudflareDummyTestingKeyAllowedInNonProductionButRejectedInProduction(): void
    {
        $dummyResponseBody = json_encode([
            'success'  => true,
            'hostname' => 'example.com',
            'action'   => '',
            'metadata' => ['result_with_testing_key' => true],
        ], JSON_THROW_ON_ERROR);

        $cfg = $this->makeConfig(['hostname' => 'example.com,localhost']);

        // Non-production (development/testing): allowed when Cloudflare explicitly marks testing key
        $httpDev = $this->createMock(CURLRequest::class);
        $httpDev->expects($this->once())
            ->method('post')
            ->willReturn($this->mockHttpResponse(200, $dummyResponseBody));

        $tsDev  = new Turnstile($cfg, $httpDev, false);
        $resDev = $tsDev->verify('XXXX.DUMMY.TOKEN.XXXX', 'login');
        $this->assertTrue($resDev['success']);

        // Production: dummy testing key MUST ALWAYS be rejected
        $httpProd = $this->createMock(CURLRequest::class);
        $httpProd->expects($this->once())
            ->method('post')
            ->willReturn($this->mockHttpResponse(200, $dummyResponseBody));

        $tsProd  = new Turnstile($cfg, $httpProd, true);
        $resProd = $tsProd->verify('XXXX.DUMMY.TOKEN.XXXX', 'login');
        $this->assertFalse($resProd['success']);
        $this->assertContains('testing-key-in-production', $resProd['error_codes']);
    }
}

