<?php

namespace Tests\Feature;

use App\Database\Seeds\CasnExamSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class CasnExamFlowTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = true;
    protected $refresh     = false;
    protected $seedOnce    = true;
    protected $seed        = CasnExamSeeder::class;
    protected $namespace   = 'App';

    private function withCsrf(array $params = []): array
    {
        $params[csrf_token()] = csrf_hash();
        return $params;
    }

    public function testGuestBlockedAndGlobalCsrfActive(): void
    {
        foreach (['/', '/bank-soal', '/tryout', '/referensi', '/riwayat', '/akun', '/admin/soal', '/admin/pengguna'] as $uri) {
            $this->withSession([])->get($uri)->assertRedirectTo('/login');
        }

        $loginPage = $this->withSession([])->get('/login');
        $loginPage->assertStatus(200);
        $loginPage->assertSee('Kode Hardware Perangkat Ini');
        $loginPage->assertSee('Ajukan Perangkat');
    }

    public function testHardwareRequestApproveAndSingleSessionEnforcement(): void
    {
        $db    = \Config\Database::connect();
        $admin = $db->table('users')->where('username', 'admin')->get()->getRowArray();
        $user  = $db->table('users')->where('username', 'peserta')->get()->getRowArray();

        // 1. Peserta submits a hardware registration request from /login
        $req = $this->withSession([])->post('/hardware-request', $this->withCsrf([
            'identity'       => 'peserta',
            'password'       => 'peserta123',
            'hardware_code'  => 'HW-1234-5678-90AB',
            'hardware_label' => 'MacBook Pro M3',
            'reason'         => 'Pendaftaran laptop utama untuk simulasi CAT',
        ]));
        $req->assertRedirectTo('/login');

        $pending = $db->table('hardware_change_requests')
            ->where('user_id', $user['id'])
            ->where('status', 'pending')
            ->get()
            ->getRowArray();
        $this->assertNotNull($pending);

        // 2. Admin approves the hardware request
        $adminSession = [
            'is_logged_in'  => true,
            'user_id'       => (int) $admin['id'],
            'user_name'     => $admin['full_name'],
            'user_username' => $admin['username'],
            'user_role'     => 'admin',
        ];
        $this->withSession($adminSession)
            ->post('/admin/pengguna/hardware-request/' . $pending['id'] . '/approve', $this->withCsrf())
            ->assertRedirectTo('/admin/pengguna');

        $userAfter = $db->table('users')->where('id', $user['id'])->get()->getRowArray();
        $this->assertSame('HW-1234-5678-90AB', $userAfter['hardware_code']);

        // 3. Peserta logs in from approved hardware -> succeeds and receives active_session_token
        $loginOk = $this->withSession([])->post('/login', $this->withCsrf([
            'identity'       => 'peserta',
            'password'       => 'peserta123',
            'hardware_code'  => 'HW-1234-5678-90AB',
            'hardware_label' => 'MacBook Pro M3',
        ]));
        $loginOk->assertRedirectTo('/akun');

        $userWithToken = $db->table('users')->where('id', $user['id'])->get()->getRowArray();
        $this->assertNotEmpty($userWithToken['active_session_token']);

        // 4. Old/stale session token is kicked immediately by Single Active Session check
        $staleSession = [
            'is_logged_in'         => true,
            'user_id'              => (int) $user['id'],
            'user_name'            => $user['full_name'],
            'user_username'        => $user['username'],
            'user_role'            => 'peserta',
            'hardware_code'        => 'HW-1234-5678-90AB',
            'active_session_token' => 'old_token_from_previous_session',
        ];
        $this->withSession($staleSession)->get('/bank-soal')->assertRedirectTo('/login');
    }

    public function testBruteForceLockoutAndAccountExpiry(): void
    {
        $db    = \Config\Database::connect();
        $admin = $db->table('users')->where('username', 'admin')->get()->getRowArray();
        $user  = $db->table('users')->where('username', 'peserta')->get()->getRowArray();

        $adminSession = [
            'is_logged_in'  => true,
            'user_id'       => (int) $admin['id'],
            'user_name'     => $admin['full_name'],
            'user_username' => $admin['username'],
            'user_role'     => 'admin',
        ];

        // 1. Fail login 5 times -> triggers brute-force lock
        for ($i = 0; $i < 5; $i++) {
            $this->withSession([])->post('/login', $this->withCsrf([
                'identity'      => 'peserta',
                'password'      => 'wrong_password_' . $i,
                'hardware_code' => 'HW-1234-5678-90AB',
            ]))->assertRedirect();
        }

        $lockedUser = $db->table('users')->where('id', $user['id'])->get()->getRowArray();
        $this->assertSame(5, (int) $lockedUser['failed_login_attempts']);
        $this->assertNotEmpty($lockedUser['locked_until']);

        // Even correct password is blocked while locked
        $this->withSession([])->post('/login', $this->withCsrf([
            'identity'      => 'peserta',
            'password'      => 'peserta123',
            'hardware_code' => 'HW-1234-5678-90AB',
        ]))->assertRedirect();
        $this->assertFalse((bool) session()->get('is_logged_in'));

        // Admin unlocks user
        $this->withSession($adminSession)
            ->post('/admin/pengguna/buka-kunci/' . $user['id'], $this->withCsrf())
            ->assertRedirectTo('/admin/pengguna');

        $unlocked = $db->table('users')->where('id', $user['id'])->get()->getRowArray();
        $this->assertSame(0, (int) $unlocked['failed_login_attempts']);
        $this->assertNull($unlocked['locked_until']);

        // 2. Account Expiry check: set expires_at to yesterday
        $db->table('users')->where('id', $user['id'])->update([
            'expires_at'    => date('Y-m-d H:i:s', strtotime('-1 day')),
            'hardware_code' => 'HW-1234-5678-90AB',
        ]);

        $this->withSession([])->post('/login', $this->withCsrf([
            'identity'      => 'peserta',
            'password'      => 'peserta123',
            'hardware_code' => 'HW-1234-5678-90AB',
        ]))->assertRedirect();
        $this->assertFalse((bool) session()->get('is_logged_in'));

        // Clear expiry so user is active again
        $db->table('users')->where('id', $user['id'])->update(['expires_at' => null]);

        $actions = array_column(
            $db->table('activity_logs')->where('user_id', $user['id'])->get()->getResultArray(),
            'action'
        );
        $this->assertContains('login_rate_limited', $actions);
        $this->assertContains('login_expired', $actions);
    }

    public function testCatShuffledQuestionsAndTabSwitchViolationLogging(): void
    {
        $db   = \Config\Database::connect();
        $user = $db->table('users')->where('username', 'peserta')->get()->getRowArray();

        $token = bin2hex(random_bytes(16));
        $db->table('users')->where('id', $user['id'])->update([
            'hardware_code'        => 'HW-1234-5678-90AB',
            'active_session_token' => $token,
            'expires_at'           => null,
            'locked_until'         => null,
        ]);

        $sessionData = [
            'is_logged_in'         => true,
            'user_id'              => (int) $user['id'],
            'user_name'            => $user['full_name'],
            'user_username'        => $user['username'],
            'user_role'            => 'peserta',
            'hardware_code'        => 'HW-1234-5678-90AB',
            'active_session_token' => $token,
        ];

        $start = $this->withSession($sessionData)->post('/tryout/mulai/tryout-fr-skd-cpns-2025-2026', $this->withCsrf([
            'participant_name' => $user['full_name'],
        ]));
        $start->assertRedirect();
        preg_match('#/tryout/ujian/([a-f0-9]+)#', $start->getRedirectUrl(), $m);
        $attemptToken = $m[1];

        // Verify question_order JSON is persisted
        $attempt = $db->table('exam_attempts')->where('attempt_token', $attemptToken)->get()->getRowArray();
        $order   = json_decode((string) $attempt['question_order'], true);
        $this->assertIsArray($order);
        $this->assertCount(30, $order);

        // Log a tab-switch violation via AJAX JSON with CSRF header
        $viol = $this->withSession($sessionData)
            ->withHeaders(['X-CSRF-TOKEN' => csrf_hash()])
            ->withBodyFormat('json')
            ->post('/tryout/catat-pelanggaran/' . $attemptToken, [
                'event_type' => 'tab_switch',
            ]);
        $viol->assertStatus(200);
        $viol->assertJSONFragment(['ok' => true, 'tab_switch_count' => 1]);

        $attemptAfter = $db->table('exam_attempts')->where('attempt_token', $attemptToken)->get()->getRowArray();
        $this->assertSame(1, (int) $attemptAfter['tab_switch_count']);

        $this->withSession($sessionData)->post('/tryout/selesai/' . $attemptToken, $this->withCsrf())
            ->assertRedirectTo('/tryout/hasil/' . $attemptToken);

        $resPage = $this->withSession($sessionData)->get('/tryout/hasil/' . $attemptToken);
        $resPage->assertStatus(200);
        $resPage->assertSee('Pindah Tab:');
    }

    public function testStudyMaterialsProgressAndAdminCrud(): void
    {
        $db    = \Config\Database::connect();
        $user  = $db->table('users')->where('username', 'peserta')->get()->getRowArray();
        $admin = $db->table('users')->where('username', 'admin')->get()->getRowArray();

        $token = bin2hex(random_bytes(16));
        $db->table('users')->where('id', $user['id'])->update([
            'hardware_code'        => 'HW-1234-5678-90AB',
            'active_session_token' => $token,
            'expires_at'           => null,
            'locked_until'         => null,
        ]);

        $pesertaSession = [
            'is_logged_in'         => true,
            'user_id'              => (int) $user['id'],
            'user_name'            => $user['full_name'],
            'user_username'        => $user['username'],
            'user_role'            => 'peserta',
            'hardware_code'        => 'HW-1234-5678-90AB',
            'active_session_token' => $token,
        ];

        // 1. Peserta views /materi and reads a module
        $list = $this->withSession($pesertaSession)->get('/materi');
        $list->assertStatus(200);
        $list->assertSee('Materi Belajar Terstruktur');

        $mod = $db->table('study_materials')->orderBy('id', 'ASC')->get()->getRowArray();
        $this->assertNotNull($mod);

        $reader = $this->withSession($pesertaSession)->get('/materi/' . $mod['slug']);
        $reader->assertStatus(200);
        $reader->assertSee('Intisari');
        $reader->assertSee('Pancasila: Sejarah Perumusan');

        // 2. Peserta marks module as completed
        $this->withSession($pesertaSession)
            ->post('/materi/selesai/' . $mod['id'], $this->withCsrf())
            ->assertRedirectTo('/materi/' . $mod['slug']);

        $prog = $db->table('user_material_progress')
            ->where('user_id', $user['id'])
            ->where('material_id', $mod['id'])
            ->get()
            ->getRowArray();
        $this->assertSame(1, (int) $prog['is_completed']);

        $actions = array_column(
            $db->table('activity_logs')->where('user_id', $user['id'])->get()->getResultArray(),
            'action'
        );
        $this->assertContains('view_material', $actions);
        $this->assertContains('material_completed', $actions);

        // 3. Admin creates and deletes a study material
        $adminSession = [
            'is_logged_in'  => true,
            'user_id'       => (int) $admin['id'],
            'user_name'     => $admin['full_name'],
            'user_username' => $admin['username'],
            'user_role'     => 'admin',
        ];
        $this->withSession($adminSession)->get('/admin/materi')->assertStatus(200);
        $cat = $db->table('categories')->where('code', 'TWK')->get()->getRowArray();

        $this->withSession($adminSession)->post('/admin/materi/simpan', $this->withCsrf([
            'category_id'        => $cat['id'],
            'title'              => 'Materi Uji Otomatis TWK',
            'summary'            => 'Ringkasan materi uji otomatis untuk verifikasi CRUD.',
            'content_html'       => '<h4>Judul Uji</h4><p>Isi materi uji otomatis yang lengkap.</p>',
            'key_takeaways_text' => "Poin pertama\nPoin kedua",
            'source_name'        => 'BKN RI',
            'reading_minutes'    => 5,
            'difficulty'         => 'dasar',
            'is_published'       => '1',
        ]))->assertRedirectTo('/admin/materi');

        $created = $db->table('study_materials')->where('title', 'Materi Uji Otomatis TWK')->get()->getRowArray();
        $this->assertNotNull($created);

        $this->withSession($adminSession)
            ->post('/admin/materi/hapus/' . $created['id'], $this->withCsrf())
            ->assertRedirectTo('/admin/materi');
    }

    public function testSelfRegisterGetsOneDayTrialAndAdminCanChangeWhatsappAndExtend(): void
    {
        $db    = \Config\Database::connect();
        $admin = $db->table('users')->where('username', 'admin')->get()->getRowArray();

        // 1. Self-registration assigns ~1 day expiry (NOT null / NOT unlimited)
        $reg = $this->withSession([])->post('/register', $this->withCsrf([
            'full_name'        => 'Rina Trial',
            'username'         => 'rina_trial',
            'email'            => 'rina_trial@casnexam.id',
            'password'         => 'rahasia123',
            'password_confirm' => 'rahasia123',
            'hardware_code'    => 'HW-ABCD-1234-EF56',
            'hardware_label'   => 'macOS Trial',
        ]));
        $reg->assertRedirectTo('/akun');

        $rina = $db->table('users')->where('username', 'rina_trial')->get()->getRowArray();
        $this->assertNotNull($rina);
        $this->assertNotEmpty($rina['expires_at']);
        $diffHours = (strtotime($rina['expires_at']) - time()) / 3600;
        $this->assertGreaterThan(22, $diffHours);
        $this->assertLessThan(26, $diffHours);

        // 2. Admin changes WhatsApp contact to username (@Bashdev.id) and phone number
        $adminSession = [
            'is_logged_in'  => true,
            'user_id'       => (int) $admin['id'],
            'user_name'     => $admin['full_name'],
            'user_username' => $admin['username'],
            'user_role'     => 'admin',
        ];

        $this->withSession($adminSession)->post('/admin/pengguna/pengaturan', $this->withCsrf([
            'allow_self_registration'  => '1',
            'hardware_bind_mode'       => 'strict',
            'admin_whatsapp'           => '@Bashdev.id',
            'admin_whatsapp_fallback'  => '085155226633',
            'self_register_trial_days' => '1',
        ]))->assertRedirectTo('/admin/pengguna');

        $fbRow = $db->table('app_settings')->where('setting_key', 'admin_whatsapp_fallback')->get()->getRowArray();
        $this->assertNotNull($fbRow, 'admin_whatsapp_fallback row must exist');
        $this->assertSame('085155226633', $fbRow['setting_value']);

        $loginUserWa = $this->withSession([])->get('/login');
        $loginUserWa->assertStatus(200);
        $loginUserWa->assertSee('@Bashdev.id');
        $loginUserWa->assertSee("const waNumber = 'bashdev.id'");
        $this->assertStringContainsString('const waIsUsername = true;', $loginUserWa->getBody());
        $this->assertStringContainsString('&username=${encodeURIComponent(waNumber)}&type=username&app_absent=0', $loginUserWa->getBody());
        $this->assertStringContainsString("const waFallback = '6285155226633'", $loginUserWa->getBody());

        $this->withSession($adminSession)->post('/admin/pengguna/pengaturan', $this->withCsrf([
            'allow_self_registration'  => '1',
            'hardware_bind_mode'       => 'strict',
            'admin_whatsapp'           => '081299887766',
            'self_register_trial_days' => '1',
        ]))->assertRedirectTo('/admin/pengguna');

        $loginView = $this->withSession([])->get('/login');
        $loginView->assertStatus(200);
        $loginView->assertSee('081299887766');
        $loginView->assertSee('6281299887766');
        $this->assertStringContainsString('const waIsUsername = false;', $loginView->getBody());

        // 3. Admin quick-extends Rina by +5 days then Unlimited
        $this->withSession($adminSession)
            ->post('/admin/pengguna/perpanjang/' . $rina['id'], $this->withCsrf(['package_key' => '5d']))
            ->assertRedirectTo('/admin/pengguna');

        $rina5d = $db->table('users')->where('id', $rina['id'])->get()->getRowArray();
        $this->assertGreaterThan(strtotime('+5 days'), strtotime($rina5d['expires_at']));

        $this->withSession($adminSession)
            ->post('/admin/pengguna/perpanjang/' . $rina['id'], $this->withCsrf(['package_key' => 'unlimited']))
            ->assertRedirectTo('/admin/pengguna');

        $rinaUnl = $db->table('users')->where('id', $rina['id'])->get()->getRowArray();
        $this->assertNull($rinaUnl['expires_at']);
    }

    public function testBillingInvoiceVoucherApprovalAndRevenueFlow(): void
    {
        $db      = \Config\Database::connect();
        $admin   = $db->table('users')->where('username', 'admin')->get()->getRowArray();
        $peserta = $db->table('users')->where('username', 'peserta')->get()->getRowArray();

        // Give peserta an expiry date 1 day from now so we can observe extension
        $db->table('users')->where('id', $peserta['id'])->update([
            'expires_at' => date('Y-m-d H:i:s', strtotime('+1 day')),
        ]);

        $pesertaSession = [
            'is_logged_in'  => true,
            'user_id'       => (int) $peserta['id'],
            'user_name'     => $peserta['full_name'],
            'user_username' => $peserta['username'],
            'user_role'     => 'peserta',
        ];
        $adminSession = [
            'is_logged_in'  => true,
            'user_id'       => (int) $admin['id'],
            'user_name'     => $admin['full_name'],
            'user_username' => $admin['username'],
            'user_role'     => 'admin',
        ];

        // 1. Peserta views /langganan and checks starter voucher CASN2026 (20% off Rp 10.000 => Rp 8.000)
        $billingPage = $this->withSession($pesertaSession)->get('/langganan');
        $billingPage->assertStatus(200);
        $billingPage->assertSee('Perpanjang Masa Aktif Akun');

        $voucherCheck = $this->withSession($pesertaSession)->post('/langganan/cek-voucher', $this->withCsrf([
            'package_key'  => '15d',
            'voucher_code' => 'CASN2026',
        ]));
        $voucherCheck->assertStatus(200);
        $vJson = json_decode((string) $voucherCheck->getJSON(), true);
        $this->assertTrue((bool) ($vJson['valid'] ?? false));
        $this->assertSame(2000, (int) $vJson['discount_amount']);
        $this->assertSame(8000, (int) $vJson['final_amount']);

        // 2. Peserta creates an invoice using CASN2026 voucher
        $this->withSession($pesertaSession)->post('/langganan/buat', $this->withCsrf([
            'package_key'    => '15d',
            'voucher_code'   => 'CASN2026',
            'payment_method' => 'transfer',
            'proof_note'     => 'Transfer BCA a.n. Peserta Test',
        ]))->assertRedirectTo('/langganan');

        $order = $db->table('subscription_orders')->where('user_id', $peserta['id'])->orderBy('id', 'DESC')->get()->getRowArray();
        $this->assertNotNull($order);
        $this->assertSame(8000, (int) $order['final_amount']);
        $this->assertSame('CASN2026', $order['voucher_code']);
        $this->assertSame('pending', $order['status']);

        // 3. Admin creates a 100% free voucher GRATIS100 and a new dynamic package 30d
        $this->withSession($adminSession)->post('/admin/keuangan/paket/simpan', $this->withCsrf([
            'package_key' => '30d',
            'label'       => '30 Hari',
            'days'        => '30',
            'price'       => '18000',
            'badge'       => 'Bulanan',
            'color'       => 'primary',
            'sort_order'  => '5',
        ]))->assertRedirectTo('/admin/keuangan?tab=packages');

        $pkg30 = $db->table('subscription_packages')->where('package_key', '30d')->get()->getRowArray();
        $this->assertNotNull($pkg30);
        $this->assertSame(18000, (int) $pkg30['price']);

        $this->withSession($adminSession)->post('/admin/keuangan/voucher/simpan', $this->withCsrf([
            'code'           => 'GRATIS100',
            'discount_type'  => 'percent',
            'discount_value' => '100',
            'max_uses'       => '5',
            'description'    => 'Voucher gratis 100%',
        ]))->assertRedirectTo('/admin/keuangan?tab=vouchers');

        // 4. Admin approves Peserta's invoice -> expiry extended by +15 days & voucher usage incremented
        $this->withSession($adminSession)->post('/admin/keuangan/order/' . $order['id'] . '/approve', $this->withCsrf([
            'review_note' => 'Dana masuk BCA',
        ]))->assertRedirectTo('/admin/keuangan');

        $approvedOrder = $db->table('subscription_orders')->where('id', $order['id'])->get()->getRowArray();
        $this->assertSame('approved', $approvedOrder['status']);

        $pesertaAfter = $db->table('users')->where('id', $peserta['id'])->get()->getRowArray();
        $this->assertGreaterThan(strtotime('+15 days'), strtotime((string) $pesertaAfter['expires_at']));

        $vAfter = $db->table('vouchers')->where('code', 'CASN2026')->get()->getRowArray();
        $this->assertSame(1, (int) $vAfter['used_count']);

        // 5. Admin views /admin/keuangan revenue dashboard & exports CSV
        $adminFinance = $this->withSession($adminSession)->get('/admin/keuangan');
        $adminFinance->assertStatus(200);
        $adminFinance->assertSee($order['invoice_code']);
        $adminFinance->assertSee('Rp 8.000');

        $csvRes = $this->withSession($adminSession)->get('/admin/keuangan/export-csv');
        $csvRes->assertStatus(200);
        $this->assertStringContainsString($order['invoice_code'], $csvRes->getBody());

        // 6. Peserta uses GRATIS100 on 5d package -> auto-approved immediately
        $this->withSession($pesertaSession)->post('/langganan/buat', $this->withCsrf([
            'package_key'  => '5d',
            'voucher_code' => 'GRATIS100',
        ]))->assertRedirectTo('/langganan');

        $freeOrder = $db->table('subscription_orders')->where('voucher_code', 'GRATIS100')->get()->getRowArray();
        $this->assertNotNull($freeOrder);
        $this->assertSame('approved', $freeOrder['status']);
        $this->assertSame(0, (int) $freeOrder['final_amount']);

        // 7. Verify SKD Sekolah Kedinasan 2026 pack (36 questions + package + KepmenPANRB 406/2026 ref)
        $kedCount = $db->table('questions')->like('question_code', 'KED-', 'after')->countAllResults();
        $this->assertSame(36, $kedCount);

        $kedPkg = $db->table('exam_packages')->where('slug', 'tryout-skd-sekolah-kedinasan-2026')->get()->getRowArray();
        $this->assertNotNull($kedPkg);

        $tryoutPage = $this->withSession($pesertaSession)->get('/tryout');
        $tryoutPage->assertStatus(200);
        $tryoutPage->assertSee('Tryout SKD Sekolah Kedinasan 2026');

        // 8. Admin CRUD payment accounts (add, update, delete) & verify table + copy button on /langganan & /login
        $this->withSession($adminSession)->post('/admin/keuangan/rekening/simpan', $this->withCsrf([
            'account_type'   => 'Bank Mandiri',
            'account_number' => '1310099887766',
            'account_holder' => 'BashDev Indonesia',
            'note'           => 'BI-FAST',
            'sort_order'     => '3',
        ]))->assertRedirectTo('/admin/keuangan?tab=payment');

        $mandiri = $db->table('payment_accounts')->where('account_number', '1310099887766')->get()->getRowArray();
        $this->assertNotNull($mandiri);
        $this->assertSame('Bank Mandiri', $mandiri['account_type']);

        $this->withSession($adminSession)->post('/admin/keuangan/rekening/update/' . $mandiri['id'], $this->withCsrf([
            'account_type'   => 'Bank Mandiri Syariah',
            'account_number' => '777888999000',
            'account_holder' => 'PT BashDev ID',
            'note'           => 'Gratis transfer',
            'sort_order'     => '1',
            'is_active'      => '1',
        ]))->assertRedirectTo('/admin/keuangan?tab=payment');

        $billingWithAcc = $this->withSession($pesertaSession)->get('/langganan');
        $billingWithAcc->assertStatus(200);
        $billingWithAcc->assertSee('Bank Mandiri Syariah');
        $billingWithAcc->assertSee('777888999000');
        $billingWithAcc->assertSee('PT BashDev ID');
        $this->assertStringContainsString('data-copy="777888999000"', $billingWithAcc->getBody());

        $loginWithAcc = $this->withSession([])->get('/login');
        $loginWithAcc->assertStatus(200);
        $this->assertStringContainsString('data-copy="777888999000"', $loginWithAcc->getBody());

        $this->withSession($adminSession)->post('/admin/keuangan/rekening/hapus/' . $mandiri['id'], $this->withCsrf())
            ->assertRedirectTo('/admin/keuangan?tab=payment');

        $deletedAcc = $db->table('payment_accounts')->where('id', $mandiri['id'])->get()->getRowArray();
        $this->assertNull($deletedAcc);
    }

    public function testSecureUploadResizeAndAdminResetTransactions(): void
    {
        $db    = \Config\Database::connect();
        $admin = $db->table('users')->where('username', 'admin')->get()->getRowArray();
        $pes   = $db->table('users')->where('username', 'peserta')->get()->getRowArray();

        $adminSession = [
            'is_logged_in'  => true,
            'user_id'       => (int) $admin['id'],
            'user_name'     => $admin['full_name'],
            'user_username' => $admin['username'],
            'user_role'     => 'admin',
        ];

        $proofOpts = [
            'target_dir'    => WRITEPATH . 'uploads/payment_proofs',
            'rel_prefix'    => 'payment_proofs/',
            'name_prefix'   => 'inv-test',
            'allow_pdf'     => true,
            'max_dim'       => 1280,
            'jpeg_quality'  => 80,
            'output_format' => 'jpg',
        ];

        // 1. Security check: fake .jpg containing PHP webshell MUST be rejected by real finfo MIME check
        $fakePhpPath = sys_get_temp_dir() . '/casn_fake_shell_' . bin2hex(random_bytes(4)) . '.jpg';
        file_put_contents($fakePhpPath, '<?php system($_GET["cmd"]); ?>');
        $badRes = \App\Libraries\SecureUploadHandler::processFilePath($fakePhpPath, (int) filesize($fakePhpPath), $proofOpts);
        @unlink($fakePhpPath);
        $this->assertFalse($badRes['ok']);
        $this->assertStringContainsString('keamanan', (string) ($badRes['error'] ?? ''));

        // 2. Auto-resize check: large 2400x1800 smartphone-like JPEG gets resized to 1280x960
        $bigImgPath = sys_get_temp_dir() . '/casn_big_photo_' . bin2hex(random_bytes(4)) . '.jpg';
        $im         = imagecreatetruecolor(2400, 1800);
        $bg         = imagecolorallocate($im, 40, 120, 210);
        imagefill($im, 0, 0, $bg);
        imagejpeg($im, $bigImgPath, 95);
        imagedestroy($im);

        $okRes = \App\Libraries\SecureUploadHandler::processFilePath($bigImgPath, (int) filesize($bigImgPath), $proofOpts);
        @unlink($bigImgPath);

        $this->assertTrue($okRes['ok']);
        $this->assertSame(1280, (int) $okRes['width']);
        $this->assertSame(960, (int) $okRes['height']);
        $savedAbs = WRITEPATH . 'uploads/' . $okRes['path'];
        $this->assertFileExists($savedAbs);
        $this->assertFileExists(WRITEPATH . 'uploads/payment_proofs/.htaccess');

        // 3. Create 2 orders (one with the resized proof file, one without) and bump voucher used_count
        $orderModel = new \App\Models\SubscriptionOrderModel();
        $o1Id = (int) $orderModel->insert([
            'invoice_code'    => 'INV-RST-001',
            'user_id'         => (int) $pes['id'],
            'package_key'     => '5d',
            'package_label'   => '5 Hari',
            'days'            => 5,
            'base_price'      => 5000,
            'discount_amount' => 1000,
            'final_amount'    => 4000,
            'voucher_code'    => 'CASN2026',
            'proof_path'      => $okRes['path'],
            'status'          => 'waiting_verification',
        ], true);

        // Create a second proof file to verify full purge on reset
        $bigImg2 = sys_get_temp_dir() . '/casn_big_photo2_' . bin2hex(random_bytes(4)) . '.jpg';
        $im2     = imagecreatetruecolor(800, 600);
        imagejpeg($im2, $bigImg2, 85);
        imagedestroy($im2);
        $res2 = \App\Libraries\SecureUploadHandler::processFilePath($bigImg2, (int) filesize($bigImg2), $proofOpts);
        @unlink($bigImg2);
        $savedAbs2 = WRITEPATH . 'uploads/' . $res2['path'];
        $this->assertFileExists($savedAbs2);

        $orderModel->insert([
            'invoice_code'    => 'INV-RST-002',
            'user_id'         => (int) $pes['id'],
            'package_key'     => '15d',
            'package_label'   => '15 Hari',
            'days'            => 15,
            'base_price'      => 10000,
            'discount_amount' => 0,
            'final_amount'    => 10000,
            'proof_path'      => $res2['path'],
            'status'          => 'approved',
        ]);
        $db->table('vouchers')->where('code', 'CASN2026')->update(['used_count' => 7]);

        // 4. Delete single order -> removes DB row AND its proof image file
        $this->withSession($adminSession)->post('/admin/keuangan/order/' . $o1Id . '/hapus', $this->withCsrf())
            ->assertRedirectTo('/admin/keuangan');
        $this->assertNull($db->table('subscription_orders')->where('id', $o1Id)->get()->getRowArray());
        $this->assertFileDoesNotExist($savedAbs);

        // 5. Wrong confirmation word does NOT reset
        $countBeforeWrong = $db->table('subscription_orders')->countAllResults();
        $this->withSession($adminSession)->post('/admin/keuangan/reset-transaksi', $this->withCsrf([
            'confirm_text'       => 'SALAH',
            'reset_orders'       => '1',
            'reset_vouchers'     => '1',
            'purge_proof_images' => '1',
        ]))->assertRedirectTo('/admin/keuangan');
        $this->assertSame($countBeforeWrong, $db->table('subscription_orders')->countAllResults());
        $this->assertFileExists($savedAbs2);

        // 6. Correct confirmation RESET -> clears all orders, resets voucher used_count to 0, purges proof images
        $this->withSession($adminSession)->post('/admin/keuangan/reset-transaksi', $this->withCsrf([
            'confirm_text'       => 'RESET',
            'reset_orders'       => '1',
            'reset_vouchers'     => '1',
            'purge_proof_images' => '1',
        ]))->assertRedirectTo('/admin/keuangan');

        $this->assertSame(0, $db->table('subscription_orders')->countAllResults());
        $this->assertFileDoesNotExist($savedAbs2);
        $vRow = $db->table('vouchers')->where('code', 'CASN2026')->get()->getRowArray();
        $this->assertSame(0, (int) $vRow['used_count']);

        // 7. Auto baseURL detection follows active network host & blocks invalid host headers
        $origHost   = $_SERVER['HTTP_HOST'] ?? null;
        $origScript = $_SERVER['SCRIPT_NAME'] ?? null;
        $origEnv    = $_ENV['app.baseURL'] ?? null;
        $origSrvEnv = $_SERVER['app.baseURL'] ?? null;

        try {
            $_ENV['app.baseURL']    = 'auto';
            $_SERVER['app.baseURL'] = 'auto';
            $_SERVER['SCRIPT_NAME'] = '/index.php';

            $_SERVER['HTTP_HOST'] = '10.67.28.4:8080';
            $appOffice            = new \Config\App();
            $this->assertSame('http://10.67.28.4:8080/', $appOffice->baseURL);

            $_SERVER['HTTP_HOST'] = '192.168.1.25:8080';
            $appHome              = new \Config\App();
            $this->assertSame('http://192.168.1.25:8080/', $appHome->baseURL);

            // Reject invalid Host Header Injection attempts
            $_SERVER['HTTP_HOST'] = 'evil.com/injected';
            $appBad               = new \Config\App();
            $this->assertSame('http://localhost:8080/', $appBad->baseURL);

            // Verify LAN URL detector returns valid non-loopback IPv4 URLs and is hidden in non-development env
            $lanUrls = \App\Controllers\Auth::detectLocalLanUrls();
            $this->assertIsArray($lanUrls);
            foreach ($lanUrls as $entry) {
                $this->assertStringStartsWith('http://', $entry['url']);
                $this->assertStringNotContainsString('127.0.0.1', $entry['ip']);
            }
            $loginPage = $this->withSession([])->get('/login');
            $loginPage->assertStatus(200);
            $loginPage->assertDontSee('Akses dari HP (Mode Development)');
        } finally {
            if ($origHost === null) {
                unset($_SERVER['HTTP_HOST']);
            } else {
                $_SERVER['HTTP_HOST'] = $origHost;
            }
            if ($origScript === null) {
                unset($_SERVER['SCRIPT_NAME']);
            } else {
                $_SERVER['SCRIPT_NAME'] = $origScript;
            }
            if ($origEnv === null) {
                unset($_ENV['app.baseURL']);
            } else {
                $_ENV['app.baseURL'] = $origEnv;
            }
            if ($origSrvEnv === null) {
                unset($_SERVER['app.baseURL']);
            } else {
                $_SERVER['app.baseURL'] = $origSrvEnv;
            }
        }
    }
}
