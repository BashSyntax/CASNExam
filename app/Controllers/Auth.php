<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\NotificationService;
use App\Models\HardwareRequestModel;
use App\Models\PasswordResetModel;
use App\Models\PaymentAccountModel;
use App\Models\ReferralRewardModel;
use App\Models\SettingModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function loginForm(): string|RedirectResponse
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/');
        }

        $settingModel = new SettingModel();

        return view('auth/login', [
            'title'                 => 'Masuk Akun — CASNEXAM',
            'activeNav'             => 'login',
            'hideFooter'            => true,
            'allowSelfRegistration' => $settingModel->isSelfRegistrationEnabled(),
            'hardwareBindMode'      => $settingModel->getHardwareBindMode(),
            'adminWhatsapp'         => $settingModel->getAdminWhatsapp(),
            'waMeNumber'            => $settingModel->getWhatsappWaMeNumber(),
            'waIsUsername'          => $settingModel->isWhatsappUsername(),
            'waMeFallbackNumber'    => $settingModel->getWhatsappFallbackWaMeNumber(),
            'paymentBankInfo'       => $settingModel->getPaymentBankInfo(),
            'paymentQrisImage'      => $settingModel->getPaymentQrisImage(),
            'paymentAccounts'       => (new PaymentAccountModel())->getActiveAccounts(),
            'renewalPackages'       => SettingModel::getRenewalPackages(),
            'devLanUrls'            => ENVIRONMENT === 'development' ? self::detectLocalLanUrls() : [],
        ]);
    }

    /**
     * Detect local LAN IPv4 URLs for quick mobile testing during development.
     *
     * @return list<array{iface:string, ip:string, url:string}>
     */
    public static function detectLocalLanUrls(): array
    {
        $isHttps = (! empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
        $scheme  = $isHttps ? 'https' : 'http';
        $port    = (int) ($_SERVER['SERVER_PORT'] ?? 8080);
        if ($port <= 0) {
            $port = 8080;
        }
        $portPart  = (($scheme === 'http' && $port === 80) || ($scheme === 'https' && $port === 443)) ? '' : ':' . $port;
        $scriptDir = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '')));
        $subPath   = ($scriptDir === '/' || $scriptDir === '.' || $scriptDir === '')
            ? '/'
            : '/' . trim($scriptDir, '/') . '/';

        $candidates = [];

        if (function_exists('net_get_interfaces')) {
            $interfaces = @net_get_interfaces();
            if (is_array($interfaces)) {
                foreach ($interfaces as $ifName => $ifData) {
                    $ifLower = strtolower((string) $ifName);
                    // Skip loopback, VPN tunnels, AirDrop/virtual bridges if possible
                    if (preg_match('/^(lo|utun|tun|tap|awdl|llw|anpi|docker|veth|br-|vmnet|vboxnet|bridge)/', $ifLower)) {
                        continue;
                    }
                    foreach ($ifData['unicast'] ?? [] as $u) {
                        $ip = (string) ($u['address'] ?? '');
                        if (($u['family'] ?? 0) !== AF_INET || ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                            continue;
                        }
                        if (str_starts_with($ip, '127.') || str_starts_with($ip, '169.254.')) {
                            continue;
                        }
                        // Prioritize Wi-Fi/Ethernet interfaces (en0, en1, wlan0, eth0)
                        $priority = preg_match('/^(en0|wlan0|wlp|eth0|wi-fi)/i', $ifLower) ? 0 : 1;
                        $candidates[] = [
                            'priority' => $priority,
                            'iface'    => (string) $ifName,
                            'ip'       => $ip,
                            'url'      => $scheme . '://' . $ip . $portPart . $subPath,
                        ];
                    }
                }
            }
        }

        // Fallback if net_get_interfaces found nothing
        if ($candidates === []) {
            $fallbackIp = gethostbyname(gethostname() ?: 'localhost');
            if (filter_var($fallbackIp, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) && ! str_starts_with($fallbackIp, '127.')) {
                $candidates[] = [
                    'priority' => 0,
                    'iface'    => 'lan',
                    'ip'       => $fallbackIp,
                    'url'      => $scheme . '://' . $fallbackIp . $portPart . $subPath,
                ];
            }
        }

        usort($candidates, static fn ($a, $b) => $a['priority'] <=> $b['priority']);

        $seen = [];
        $out  = [];
        foreach ($candidates as $c) {
            if (isset($seen[$c['ip']])) {
                continue;
            }
            $seen[$c['ip']] = true;
            $out[] = [
                'iface' => $c['iface'],
                'ip'    => $c['ip'],
                'url'   => $c['url'],
            ];
        }

        return $out;
    }

    public function attemptLogin(): RedirectResponse
    {
        $turnstile = $this->verifyTurnstile('login');
        if (! $turnstile['success']) {
            return redirect()->back()->withInput()->with('error', $turnstile['message']);
        }

        $rules = [
            'identity' => 'required|min_length[3]',
            'password' => 'required|min_length[4]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $identity      = trim((string) $this->request->getPost('identity'));
        $password      = (string) $this->request->getPost('password');
        $hardwareCode  = strtoupper(trim((string) $this->request->getPost('hardware_code')));
        $hardwareLabel = mb_substr(trim((string) $this->request->getPost('hardware_label')), 0, 175);

        $userModel    = new UserModel();
        $settingModel = new SettingModel();
        $user         = $userModel->findByIdentity($identity);

        // 1. Brute-force lockout check
        if ($user && $userModel->isLockedOut($user)) {
            $mins = $userModel->remainingLockMinutes($user);
            ActivityLogger::record(
                'login_rate_limited',
                'auth',
                'Percobaan login ditolak: akun @' . $user['username'] . ' sedang terkunci sementara (' . $mins . ' menit tersisa)',
                ['locked_until' => $user['locked_until'], 'hardware_code' => $hardwareCode ?: null],
                'user',
                (int) $user['id'],
                (int) $user['id']
            );

            return redirect()->back()->withInput()->with(
                'error',
                'Terlalu banyak percobaan gagal login! Akun dikunci sementara selama ' . $mins . ' menit. Hubungi Admin jika perlu membuka kunci segera.'
            );
        }

        // 2. Credential verification
        if (! $user || ! password_verify($password, $user['password_hash'])) {
            $failMsg = 'Username/email atau kata sandi tidak cocok.';

            if ($user) {
                $failState = $userModel->recordFailedLogin((int) $user['id']);
                if ($failState['locked']) {
                    ActivityLogger::record(
                        'login_rate_limited',
                        'auth',
                        'Akun @' . $user['username'] . ' dikunci otomatis ' . UserModel::LOCKOUT_MINUTES . ' menit setelah ' . $failState['attempts'] . 'x gagal login',
                        ['attempts' => $failState['attempts'], 'locked_until' => $failState['locked_until']],
                        'user',
                        (int) $user['id'],
                        (int) $user['id']
                    );
                    $failMsg = 'Kata sandi salah ' . UserModel::MAX_FAILED_LOGINS . ' kali berturut-turut. Akun dikunci sementara selama ' . UserModel::LOCKOUT_MINUTES . ' menit demi keamanan.';
                } else {
                    ActivityLogger::record(
                        'login_failed',
                        'auth',
                        'Percobaan login gagal ke-' . $failState['attempts'] . ' untuk @' . $user['username'],
                        ['attempts' => $failState['attempts'], 'remaining' => $failState['remaining'], 'hardware_code' => $hardwareCode ?: null],
                        'user',
                        (int) $user['id'],
                        (int) $user['id']
                    );
                    $failMsg .= ' (Sisa percobaan: ' . $failState['remaining'] . ' kali sebelum kunci sementara).';
                }
            } else {
                ActivityLogger::record(
                    'login_failed',
                    'auth',
                    'Percobaan login gagal untuk identitas tidak dikenal: ' . $identity,
                    ['identity' => $identity, 'hardware_code' => $hardwareCode ?: null]
                );
            }

            return redirect()->back()->withInput()->with('error', $failMsg);
        }

        // 3. Active & Account Expiry check
        if (! (int) $user['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan oleh Administrator.');
        }

        if ($userModel->isExpired($user)) {
            ActivityLogger::record(
                'login_expired',
                'auth',
                'Login ditolak untuk @' . $user['username'] . ' karena masa aktif akun berakhir pada ' . $user['expires_at'],
                ['expires_at' => $user['expires_at']],
                'user',
                (int) $user['id'],
                (int) $user['id']
            );

            return redirect()->back()->withInput()
                ->with('show_renew_hint', true)
                ->with('expired_username', $user['username'])
                ->with(
                    'error',
                    'Masa aktif akun Anda telah berakhir pada ' . $user['expires_at'] . '. Klik tombol "Perpanjang Masa Aktif via WhatsApp" di bawah untuk memperpanjang akses.'
                );
        }

        // 4. 1 Account = 1 Registered Hardware Enforcement
        $enforceLock  = (int) ($user['enforce_hardware_lock'] ?? 1) === 1;
        $registeredHw = strtoupper(trim((string) ($user['hardware_code'] ?? '')));

        if ($enforceLock) {
            if ($hardwareCode === '' || ! preg_match('/^HW-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}$/', $hardwareCode)) {
                ActivityLogger::record(
                    'login_hardware_mismatch',
                    'auth',
                    'Login ditolak untuk @' . $user['username'] . ' karena Kode Hardware perangkat tidak terbaca/tidak valid',
                    ['actual_hardware' => $hardwareCode ?: 'EMPTY'],
                    'user',
                    (int) $user['id'],
                    (int) $user['id']
                );

                return redirect()->back()->withInput()->with(
                    'error',
                    'Kode Hardware perangkat gagal dideteksi. Pastikan JavaScript aktif lalu muat ulang halaman login.'
                );
            }

            if ($registeredHw === '') {
                $bindMode = $settingModel->getHardwareBindMode();
                if ($bindMode === 'auto_first_login') {
                    $hwOwner = $userModel->findByHardwareCode($hardwareCode, (int) $user['id']);
                    if ($hwOwner) {
                        ActivityLogger::record(
                            'login_hardware_mismatch',
                            'auth',
                            'Auto-bind ditolak untuk @' . $user['username'] . ': Kode Hardware ' . $hardwareCode . ' sudah terdaftar pada akun lain (@' . $hwOwner['username'] . ')',
                            ['hardware_code' => $hardwareCode, 'existing_owner' => $hwOwner['username']],
                            'user',
                            (int) $user['id'],
                            (int) $user['id']
                        );

                        return redirect()->back()->withInput()->with(
                            'error',
                            'Maksimal 1 ID untuk 1 Device! Perangkat ini (' . $hardwareCode . ') sudah terdaftar pada akun lain. Gunakan perangkat sendiri atau hubungi Administrator.'
                        );
                    }

                    $userModel->bindHardware((int) $user['id'], $hardwareCode, $hardwareLabel ?: null);
                    $registeredHw = $hardwareCode;

                    ActivityLogger::record(
                        'hardware_bound',
                        'auth',
                        'Perangkat ' . $hardwareCode . ' otomatis didaftarkan pada login pertama akun @' . $user['username'],
                        ['hardware_code' => $hardwareCode, 'hardware_label' => $hardwareLabel],
                        'user',
                        (int) $user['id'],
                        (int) $user['id']
                    );
                } else {
                    ActivityLogger::record(
                        'login_hardware_mismatch',
                        'auth',
                        'Login ditolak untuk @' . $user['username'] . ' karena Kode Hardware belum didaftarkan oleh Admin (Perangkat saat ini: ' . $hardwareCode . ')',
                        ['expected_hardware' => null, 'actual_hardware' => $hardwareCode, 'actual_label' => $hardwareLabel],
                        'user',
                        (int) $user['id'],
                        (int) $user['id']
                    );

                    return redirect()->back()->withInput()
                        ->with('show_hw_request_hint', true)
                        ->with(
                            'error',
                            'Perangkat Anda (' . $hardwareCode . ') belum terdaftar untuk akun ini! Klik tombol "Ajukan Daftar / Ganti Perangkat" di bawah agar disetujui Administrator.'
                        );
                }
            } elseif ($registeredHw !== $hardwareCode) {
                ActivityLogger::record(
                    'login_hardware_mismatch',
                    'auth',
                    sprintf(
                        'Login ditolak untuk @%s: Kode Hardware tidak cocok (Terdaftar: %s, Percobaan dari: %s)',
                        $user['username'],
                        $registeredHw,
                        $hardwareCode
                    ),
                    [
                        'expected_hardware' => $registeredHw,
                        'actual_hardware'   => $hardwareCode,
                        'actual_label'      => $hardwareLabel,
                    ],
                    'user',
                    (int) $user['id'],
                    (int) $user['id']
                );

                return redirect()->back()->withInput()
                    ->with('show_hw_request_hint', true)
                    ->with(
                        'error',
                        'Akses ditolak! Akun ini terdaftar untuk perangkat lain (' . $registeredHw . '). Jika Anda berganti perangkat, klik "Ajukan Daftar / Ganti Perangkat" di bawah.'
                    );
            } elseif (empty($user['hardware_label']) && $hardwareLabel !== '') {
                $userModel->update((int) $user['id'], ['hardware_label' => $hardwareLabel]);
            }
        }

        // 5. Record login + Single Active Session Token
        $previousLoginAt = $user['last_login_at'];
        $previousLoginIp = $user['last_login_ip'];
        $currentIp       = (string) $this->request->getIPAddress();
        $sessionToken    = bin2hex(random_bytes(32));

        $userModel->recordLogin((int) $user['id'], $currentIp, $sessionToken);
        $updatedUser = $userModel->find((int) $user['id']);

        $session = session();
        $session->regenerate();
        $session->set([
            'is_logged_in'         => true,
            'user_id'              => (int) $updatedUser['id'],
            'user_name'            => $updatedUser['full_name'],
            'user_username'        => $updatedUser['username'],
            'user_email'           => $updatedUser['email'],
            'user_role'            => $updatedUser['role'],
            'user_last_login'      => $updatedUser['last_login_at'],
            'previous_login_at'    => $previousLoginAt,
            'previous_login_ip'    => $previousLoginIp,
            'hardware_code'        => $hardwareCode !== '' ? $hardwareCode : $registeredHw,
            'active_session_token' => $sessionToken,
        ]);

        ActivityLogger::record(
            'login',
            'auth',
            'Berhasil login ke akun ' . $updatedUser['username'] . ' (' . $updatedUser['role'] . ')' . ($hardwareCode ? ' dari perangkat ' . $hardwareCode : ''),
            [
                'login_count'       => (int) $updatedUser['login_count'],
                'previous_login_at' => $previousLoginAt,
                'hardware_code'     => $hardwareCode ?: null,
                'hardware_label'    => $hardwareLabel ?: null,
            ],
            'user',
            (int) $updatedUser['id'],
            (int) $updatedUser['id']
        );

        $intended = (string) $session->get('intended_url');
        $session->remove('intended_url');

        if ($intended !== '' && str_starts_with($intended, base_url())) {
            return redirect()->to($intended)->with('success', 'Selamat datang kembali, ' . $updatedUser['full_name'] . '!');
        }

        return redirect()->to('/akun')->with('success', 'Selamat datang, ' . $updatedUser['full_name'] . '! Login & perangkat Anda telah terverifikasi.');
    }

    public function submitHardwareRequest(): RedirectResponse
    {
        $turnstile = $this->verifyTurnstile('hardware_request');
        if (! $turnstile['success']) {
            return redirect()->to('/login')->withInput()->with('error', $turnstile['message']);
        }

        $rules = [
            'identity'      => 'required|min_length[3]',
            'password'      => 'required|min_length[4]',
            'hardware_code' => 'required',
            'reason'        => 'required|min_length[5]|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/login')->withInput()->with('error', 'Lengkapi username/email, kata sandi, dan alasan pengajuan perangkat (minimal 5 karakter).');
        }

        $identity      = trim((string) $this->request->getPost('identity'));
        $password      = (string) $this->request->getPost('password');
        $hardwareCode  = strtoupper(trim((string) $this->request->getPost('hardware_code')));
        $hardwareLabel = mb_substr(trim((string) $this->request->getPost('hardware_label')), 0, 175);
        $reason        = trim((string) $this->request->getPost('reason'));

        if (! preg_match('/^HW-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}$/', $hardwareCode)) {
            return redirect()->to('/login')->with('error', 'Kode Hardware perangkat tidak valid. Muat ulang halaman lalu coba kembali.');
        }

        $userModel = new UserModel();
        $user      = $userModel->findByIdentity($identity);

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->to('/login')->with('error', 'Verifikasi gagal: username/email atau kata sandi akun tidak cocok untuk mengajukan perubahan perangkat.');
        }

        $currentHw = strtoupper(trim((string) ($user['hardware_code'] ?? '')));
        if ($currentHw !== '' && $currentHw === $hardwareCode) {
            return redirect()->to('/login')->with('info', 'Perangkat ' . $hardwareCode . ' sudah terdaftar pada akun Anda. Silakan langsung login.');
        }

        $otherOwner = $userModel->findByHardwareCode($hardwareCode, (int) $user['id']);
        if ($otherOwner) {
            return redirect()->to('/login')->with(
                'error',
                'Pengajuan ditolak: Maksimal 1 ID untuk 1 Device! Perangkat ' . $hardwareCode . ' sudah terdaftar pada akun lain.'
            );
        }

        $reqModel = new HardwareRequestModel();
        $dup      = $reqModel->where('user_id', (int) $user['id'])
            ->where('requested_hardware_code', $hardwareCode)
            ->where('status', 'pending')
            ->first();

        if ($dup) {
            return redirect()->to('/login')->with('info', 'Pengajuan untuk perangkat ' . $hardwareCode . ' sudah masuk antrean dan sedang menunggu persetujuan Administrator.');
        }

        $reqId = (int) $reqModel->insert([
            'user_id'                  => (int) $user['id'],
            'old_hardware_code'        => $currentHw !== '' ? $currentHw : null,
            'requested_hardware_code'  => $hardwareCode,
            'requested_hardware_label' => $hardwareLabel ?: null,
            'reason'                   => $reason,
            'status'                   => 'pending',
            'ip_address'               => (string) $this->request->getIPAddress(),
            'created_at'               => date('Y-m-d H:i:s'),
        ], true);

        ActivityLogger::record(
            'hardware_request_submitted',
            'auth',
            sprintf(
                'Mengajukan %s perangkat ke %s (Alasan: %s)',
                $currentHw !== '' ? 'penggantian' : 'pendaftaran',
                $hardwareCode,
                mb_strimwidth($reason, 0, 80, '...')
            ),
            ['old_hardware' => $currentHw ?: null, 'requested_hardware' => $hardwareCode, 'reason' => $reason],
            'hardware_request',
            $reqId,
            (int) $user['id']
        );

        return redirect()->to('/login')->with(
            'success',
            'Pengajuan perangkat ' . $hardwareCode . ' berhasil dikirim! Silakan tunggu persetujuan Administrator di panel Kelola Pengguna.'
        );
    }

    public function registerForm(): string|RedirectResponse|ResponseInterface
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/');
        }

        $settingModel = new SettingModel();
        if (! $settingModel->isSelfRegistrationEnabled()) {
            ActivityLogger::record(
                'register_blocked',
                'auth',
                'Akses langsung ke halaman /register ditolak karena pendaftaran mandiri dinonaktifkan oleh Admin'
            );

            return $this->response
                ->setStatusCode(403)
                ->setBody(view('auth/register_disabled', [
                    'title'      => 'Pendaftaran Ditutup — CASNEXAM',
                    'activeNav'  => 'login',
                    'hideFooter' => true,
                ]));
        }

        $refCode      = strtoupper(trim((string) $this->request->getGet('ref')));
        $ipMax        = $settingModel->getRegisterIpMaxAccounts();
        $ipHours      = $settingModel->getRegisterIpLimitHours();
        $ipLimitState = (new UserModel())->checkIpRegistrationLimit(
            (string) $this->request->getIPAddress(),
            $ipMax,
            $ipHours
        );

        return view('auth/register', [
            'title'                 => 'Daftar Akun Peserta — CASNEXAM',
            'activeNav'             => 'register',
            'hideFooter'            => true,
            'allowSelfRegistration' => true,
            'trialDays'             => $settingModel->getSelfRegisterTrialDays(),
            'renewalPackages'       => SettingModel::getRenewalPackages(),
            'referralRule'          => ReferralRewardModel::getRuleConfig(),
            'prefillReferral'       => $refCode,
            'ipLimitState'          => $ipLimitState,
            'ipMaxAccounts'         => $ipMax,
            'ipLimitHours'          => $ipHours,
        ]);
    }

    /**
     * AJAX check on /register to immediately verify if a WhatsApp number is valid & unused.
     */
    public function checkPhoneAvailability(): ResponseInterface
    {
        $raw  = trim((string) $this->request->getGet('phone'));
        $norm = UserModel::normalizePhone($raw);

        if ($raw === '') {
            return $this->response->setJSON([
                'valid'      => false,
                'registered' => false,
                'message'    => 'Nomor WhatsApp wajib diisi.',
            ]);
        }

        if ($norm === null) {
            return $this->response->setJSON([
                'valid'      => false,
                'registered' => false,
                'message'    => 'Format Nomor WhatsApp tidak valid. Gunakan nomor aktif 10–15 digit (contoh: 081234567890).',
            ]);
        }

        $owner = (new UserModel())->findByPhone($norm);

        return $this->response->setJSON([
            'valid'      => true,
            'registered' => $owner !== null,
            'normalized' => $norm,
            'message'    => $owner !== null
                ? 'Nomor WhatsApp ini sudah terdaftar pada akun lain! 1 Nomor WhatsApp hanya dapat digunakan untuk 1 akun.'
                : 'Nomor WhatsApp valid dan tersedia untuk pendaftaran.',
        ]);
    }

    /**
     * AJAX validation endpoint for referral code on /register.
     */
    public function checkReferralCode(): ResponseInterface
    {
        $code         = strtoupper(trim((string) $this->request->getGet('code')));
        $settingModel = new SettingModel();
        $trialDays    = $settingModel->getSelfRegisterTrialDays();
        $rule         = ReferralRewardModel::getRuleConfig();

        if ($code === '') {
            return $this->response->setJSON([
                'valid'   => false,
                'enabled' => $rule['enabled'],
                'message' => 'Masukkan kode referral terlebih dahulu untuk divalidasi.',
            ]);
        }

        if (! $rule['enabled']) {
            return $this->response->setJSON([
                'valid'   => false,
                'enabled' => false,
                'message' => 'Program referral sedang nonaktif sementara oleh Administrator.',
            ]);
        }

        $referrer = (new UserModel())
            ->select('id, full_name, username, referral_code, is_active')
            ->where('referral_code', $code)
            ->first();

        if (! $referrer || ! (int) ($referrer['is_active'] ?? 0)) {
            return $this->response->setJSON([
                'valid'   => false,
                'enabled' => true,
                'message' => 'Kode referral "' . $code . '" tidak ditemukan atau tidak aktif. Periksa kembali penulisan kode Anda.',
            ]);
        }

        $bonusDays = (int) ($rule['referee_bonus_days'] ?? 0);
        $totalDays = $trialDays + $bonusDays;

        $msg = $bonusDays > 0
            ? sprintf(
                'Kode valid milik %s (@%s)! Anda langsung mendapat bonus +%d hari masa aktif (Total: %d hari = %d hari percobaan + %d hari bonus referral).',
                $referrer['full_name'],
                $referrer['username'],
                $bonusDays,
                $totalDays,
                $trialDays,
                $bonusDays
            )
            : sprintf(
                'Kode valid milik %s (@%s)! Kode referral berhasil terverifikasi.',
                $referrer['full_name'],
                $referrer['username']
            );

        return $this->response->setJSON([
            'valid'             => true,
            'enabled'           => true,
            'code'              => (string) $referrer['referral_code'],
            'referrer_name'     => (string) $referrer['full_name'],
            'referrer_username' => (string) $referrer['username'],
            'trial_days'        => $trialDays,
            'bonus_days'        => $bonusDays,
            'total_days'        => $totalDays,
            'message'           => $msg,
        ]);
    }

    /**
     * AJAX check on /register to immediately notify if this device is already registered (1 ID = 1 Device).
     */
    public function checkHardwareAvailability(): ResponseInterface
    {
        $code = strtoupper(trim((string) $this->request->getGet('code')));
        if (! preg_match('/^HW-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}$/', $code)) {
            return $this->response->setJSON(['valid' => false, 'registered' => false]);
        }

        $owner = (new UserModel())->findByHardwareCode($code);

        return $this->response->setJSON([
            'valid'      => true,
            'registered' => $owner !== null,
            'message'    => $owner !== null
                ? 'Maksimal 1 ID untuk 1 Device! Perangkat ini (' . $code . ') sudah terdaftar. Satu perangkat hanya dapat mendaftar 1 kali.'
                : '',
        ]);
    }

    public function attemptRegister(): RedirectResponse|ResponseInterface
    {
        $settingModel = new SettingModel();
        if (! $settingModel->isSelfRegistrationEnabled()) {
            ActivityLogger::record(
                'register_blocked',
                'auth',
                'Percobaan submit pendaftaran ke /register ditolak karena mode pendaftaran hanya melalui Admin'
            );

            return $this->response
                ->setStatusCode(403)
                ->setBody(view('auth/register_disabled', [
                    'title'      => 'Pendaftaran Ditutup — CASNEXAM',
                    'activeNav'  => 'login',
                    'hideFooter' => true,
                ]));
        }

        $turnstile = $this->verifyTurnstile('register');
        if (! $turnstile['success']) {
            return redirect()->back()->withInput()->with('error', $turnstile['message']);
        }

        $rules = [
            'full_name'        => 'required|min_length[3]|max_length[120]',
            'username'         => 'required|alpha_dash|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone_number'     => 'required|min_length[9]|max_length[20]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
            'target_formasi'   => 'permit_empty|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $hardwareCode  = strtoupper(trim((string) $this->request->getPost('hardware_code')));
        $hardwareLabel = mb_substr(trim((string) $this->request->getPost('hardware_label')), 0, 175);
        if (! preg_match('/^HW-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}$/', $hardwareCode)) {
            return redirect()->back()->withInput()->with('error', 'Kode Perangkat/Browser belum terdeteksi. Muat ulang halaman lalu coba daftar kembali.');
        }

        $userModel = new UserModel();
        $ip        = (string) $this->request->getIPAddress();

        // Layer 1: Enforce strictly 1 Device/Browser (Hardware Code) = Maksimal 1 Akun
        $existingHwOwner = $userModel->findByHardwareCode($hardwareCode);
        if ($existingHwOwner) {
            ActivityLogger::record(
                'register_hardware_duplicate',
                'auth',
                sprintf(
                    'Pendaftaran ditolak (Maksimal 1 ID 1 Device): Kode Perangkat %s sudah terdaftar pada akun @%s',
                    $hardwareCode,
                    $existingHwOwner['username']
                ),
                ['hardware_code' => $hardwareCode, 'existing_user_id' => (int) $existingHwOwner['id']]
            );

            return redirect()->back()->withInput()->with(
                'error',
                'Maksimal 1 ID untuk 1 Device! Perangkat/browser ini (' . $hardwareCode . ') sudah terdaftar untuk sebuah akun. Satu perangkat hanya dapat digunakan untuk mendaftar 1 kali.'
            );
        }

        // Layer 2: Enforce Unique & Valid WhatsApp Number (1 Nomor WA = 1 Akun)
        $phoneNumber = UserModel::normalizePhone((string) $this->request->getPost('phone_number'));
        if ($phoneNumber === null) {
            return redirect()->back()->withInput()->with(
                'error',
                'Format Nomor WhatsApp tidak valid! Masukkan nomor WhatsApp aktif 10–15 digit (contoh: 081234567890).'
            );
        }

        $existingPhoneOwner = $userModel->findByPhone($phoneNumber);
        if ($existingPhoneOwner) {
            ActivityLogger::record(
                'register_phone_duplicate',
                'auth',
                sprintf(
                    'Pendaftaran ditolak (1 WA = 1 Akun): Nomor WhatsApp %s sudah terdaftar pada akun @%s',
                    $phoneNumber,
                    $existingPhoneOwner['username']
                ),
                ['phone_number' => $phoneNumber, 'existing_user_id' => (int) $existingPhoneOwner['id']]
            );

            return redirect()->back()->withInput()->with(
                'error',
                'Nomor WhatsApp ini sudah terdaftar pada akun lain! 1 Nomor WhatsApp hanya dapat digunakan untuk 1 akun.'
            );
        }

        // Layer 3: Enforce IP Address Registration Rate-Limit (blocks multi-browser farming on same device/WiFi)
        $ipMax   = $settingModel->getRegisterIpMaxAccounts();
        $ipHours = $settingModel->getRegisterIpLimitHours();
        $ipCheck = $userModel->checkIpRegistrationLimit($ip, $ipMax, $ipHours);
        if ($ipCheck['blocked']) {
            $waitHours = intdiv($ipCheck['retry_after_seconds'], 3600);
            $waitMins  = (int) ceil(($ipCheck['retry_after_seconds'] % 3600) / 60);
            $waitLabel = ($waitHours > 0 ? $waitHours . ' jam ' : '') . max(1, $waitMins) . ' menit';

            ActivityLogger::record(
                'register_ip_limited',
                'auth',
                sprintf(
                    'Pendaftaran ditolak (Batas IP): IP %s sudah mendaftarkan %d/%d akun dalam %d jam terakhir',
                    $ip,
                    $ipCheck['count'],
                    $ipMax,
                    $ipHours
                ),
                ['ip' => $ip, 'count' => $ipCheck['count'], 'max' => $ipMax, 'hours' => $ipHours, 'hardware_code' => $hardwareCode]
            );

            return redirect()->back()->withInput()->with(
                'error',
                sprintf(
                    'Batas pendaftaran dari jaringan/IP ini sudah tercapai (maksimal %d akun per %d jam). Aturan ini mencegah pendaftaran ganda meskipun menggunakan browser berbeda. Coba lagi dalam %s atau hubungi Admin.',
                    $ipMax,
                    $ipHours,
                    $waitLabel
                )
            );
        }

        $nowTs        = time();
        $now          = date('Y-m-d H:i:s', $nowTs);
        $trialDays    = $settingModel->getSelfRegisterTrialDays();
        $sessionToken = bin2hex(random_bytes(32));

        $username = strtolower(trim((string) $this->request->getPost('username')));
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $fullName = trim((string) $this->request->getPost('full_name'));
        $target   = trim((string) $this->request->getPost('target_formasi')) ?: 'CPNS Formasi Umum';
        $refInput = strtoupper(trim((string) $this->request->getPost('referral_code')));
        $refRule  = ReferralRewardModel::getRuleConfig();

        $referredBy       = null;
        $referrer         = null;
        $refereeBonusDays = 0;

        if ($refInput !== '') {
            $referrer = $userModel->where('referral_code', $refInput)->where('is_active', 1)->first();
            if (! $referrer) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Kode referral "' . $refInput . '" tidak ditemukan atau tidak aktif. Klik tombol "Validasi" untuk memeriksa kode atau kosongkan jika tidak memiliki kode referral.'
                );
            }
            $referredBy = (int) $referrer['id'];
            if (! empty($refRule['enabled']) && (int) ($refRule['referee_bonus_days'] ?? 0) > 0) {
                $refereeBonusDays = (int) $refRule['referee_bonus_days'];
            }
        }

        $totalActiveDays = $trialDays + $refereeBonusDays;
        $expiresAt       = date('Y-m-d H:i:s', $nowTs + ($totalActiveDays * 86400));

        $userId = (int) $userModel->insert([
            'full_name'             => $fullName,
            'username'              => $username,
            'email'                 => $email,
            'phone_number'          => $phoneNumber,
            'password_hash'         => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'                  => 'peserta',
            'target_formasi'        => $target,
            'referred_by'           => $referredBy,
            'hardware_code'         => $hardwareCode,
            'hardware_label'        => $hardwareLabel ?: null,
            'hardware_bound_at'     => $now,
            'enforce_hardware_lock' => 1,
            'active_session_token'  => $sessionToken,
            'last_login_at'         => $now,
            'last_login_ip'         => $ip,
            'registered_ip'         => $ip,
            'login_count'           => 1,
            'is_active'             => 1,
            'expires_at'            => $expiresAt,
        ], true);

        $createdUser = $userModel->find($userId);
        if ($createdUser) {
            ReferralRewardModel::ensureUserReferralCode($userModel, $createdUser);
            ReferralRewardModel::grantRewardOnRegister($createdUser);
        }

        session()->regenerate();
        session()->set([
            'is_logged_in'         => true,
            'user_id'              => $userId,
            'user_name'            => $fullName,
            'user_username'        => $username,
            'user_email'           => $email,
            'user_role'            => 'peserta',
            'user_last_login'      => $now,
            'previous_login_at'    => null,
            'previous_login_ip'    => null,
            'hardware_code'        => $hardwareCode,
            'active_session_token' => $sessionToken,
        ]);

        ActivityLogger::record(
            'register',
            'auth',
            sprintf(
                'Mendaftarkan akun peserta baru secara mandiri: %s (Perangkat: %s | Masa aktif %d hari%s s.d. %s)',
                $username,
                $hardwareCode,
                $totalActiveDays,
                $refereeBonusDays > 0 ? ' termasuk +' . $refereeBonusDays . ' hari bonus referral ' . $refInput : '',
                $expiresAt
            ),
            [
                'target_formasi'     => $target,
                'hardware_code'      => $hardwareCode,
                'hardware_label'     => $hardwareLabel,
                'trial_days'         => $trialDays,
                'referee_bonus_days' => $refereeBonusDays,
                'total_active_days'  => $totalActiveDays,
                'referred_by'        => $referredBy,
                'referral_code_used' => $refInput !== '' ? $refInput : null,
                'expires_at'         => $expiresAt,
            ],
            'user',
            $userId,
            $userId
        );

        ActivityLogger::record(
            'login',
            'auth',
            'Login otomatis setelah registrasi akun baru dari perangkat ' . $hardwareCode,
            ['login_count' => 1, 'hardware_code' => $hardwareCode],
            'user',
            $userId,
            $userId
        );

        $successMsg = $refereeBonusDays > 0 && $referrer
            ? sprintf(
                'Akun berhasil dibuat! Anda mendapat masa aktif %d hari (%d hari percobaan + %d hari bonus kode referral dari @%s) s.d. %s dan terikat ke perangkat %s.',
                $totalActiveDays,
                $trialDays,
                $refereeBonusDays,
                $referrer['username'],
                $expiresAt,
                $hardwareCode
            )
            : sprintf(
                'Akun berhasil dibuat! Masa aktif percobaan %d hari (s.d. %s) telah aktif dan terikat ke perangkat %s.',
                $trialDays,
                $expiresAt,
                $hardwareCode
            );

        return redirect()->to('/akun')->with('success', $successMsg);
    }

    public function logout(): RedirectResponse
    {
        $session = session();
        if ($session->get('is_logged_in')) {
            $userId   = (int) $session->get('user_id');
            $username = (string) $session->get('user_username');

            (new UserModel())->update($userId, ['active_session_token' => null]);

            ActivityLogger::record(
                'logout',
                'auth',
                'Logout dari akun ' . $username,
                ['hardware_code' => $session->get('hardware_code')],
                'user',
                $userId,
                $userId
            );
        }

        $session->destroy();
        return redirect()->to('/login')->with('info', 'Anda telah keluar dari akun.');
    }

    public function forgotPasswordForm(): string|RedirectResponse
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/akun');
        }

        return view('auth/forgot_password', [
            'title'      => 'Lupa Kata Sandi — CASNEXAM',
            'activeNav'  => 'login',
            'hideFooter' => true,
        ]);
    }

    public function submitForgotPassword(): RedirectResponse
    {
        $turnstile = $this->verifyTurnstile('forgot_password');
        if (! $turnstile['success']) {
            return redirect()->back()->withInput()->with('error', $turnstile['message']);
        }

        $identity = trim((string) $this->request->getPost('identity'));
        if (mb_strlen($identity) < 3) {
            return redirect()->back()->withInput()->with('error', 'Masukkan username atau email yang valid.');
        }

        $userModel    = new UserModel();
        $resetModel   = new PasswordResetModel();
        $settingModel = new SettingModel();
        $user         = $userModel->findByIdentity($identity);

        $flashPayload = [
            'identity'   => $identity,
            'email_sent' => false,
            'wa_url'     => $settingModel->buildWhatsappUrl("Halo Admin CASNEXAM, saya mengajukan reset kata sandi untuk akun: {$identity}. Mohon bantuannya mengirimkan kode reset 6 digit. Terima kasih."),
        ];

        if ($user) {
            $tok       = $resetModel->createTokenForUser((int) $user['id'], (string) $this->request->getIPAddress());
            $resetLink = site_url('reset-sandi/' . $tok['token']);

            ActivityLogger::record(
                'password_reset_req',
                'auth',
                'Mengajukan permintaan reset kata sandi untuk akun @' . $user['username'],
                ['expires_at' => $tok['expires_at']],
                'user',
                (int) $user['id'],
                (int) $user['id']
            );

            // Attempt automatic Email / WhatsApp notification if configured
            $notif = new NotificationService();
            $msg   = "Halo {$user['full_name']},\n\nAnda mengajukan reset kata sandi CASNEXAM.\n"
                . "Kode Reset 6 Digit: *{$tok['reset_code']}*\n"
                . "Atau klik tautan ini (berlaku 60 menit):\n{$resetLink}\n\n"
                . "Abaikan pesan ini jika Anda tidak merasa memintanya.";

            $sentEmail = $notif->sendEmail((string) $user['email'], 'Reset Kata Sandi Akun CASNEXAM', nl2br(esc($msg)));
            if (! empty($user['phone_number'])) {
                $notif->sendWhatsapp((string) $user['phone_number'], $msg);
            }

            $flashPayload['email_sent'] = $sentEmail;
            if (ENVIRONMENT === 'development') {
                $flashPayload['dev_reset_url'] = $resetLink;
                $flashPayload['dev_code']      = $tok['reset_code'];
            }
        }

        return redirect()->to('/lupa-sandi')->with('reset_requested', $flashPayload);
    }

    public function resetPasswordForm(?string $token = null): string|RedirectResponse
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/akun');
        }

        $validToken = null;
        if ($token !== null && $token !== '') {
            $row = (new PasswordResetModel())->findValidByToken($token);
            if (! $row) {
                return redirect()->to('/lupa-sandi')->with('error', 'Tautan reset kata sandi tidak valid atau sudah kedaluwarsa. Silakan ajukan permintaan baru.');
            }
            $validToken = $token;
        }

        return view('auth/reset_password', [
            'title'      => 'Atur Kata Sandi Baru — CASNEXAM',
            'activeNav'  => 'login',
            'hideFooter' => true,
            'token'      => $validToken,
        ]);
    }

    public function submitResetPassword(): RedirectResponse
    {
        $turnstile = $this->verifyTurnstile('reset_password');
        if (! $turnstile['success']) {
            return redirect()->back()->withInput()->with('error', $turnstile['message']);
        }

        $rules = [
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $resetModel = new PasswordResetModel();
        $userModel  = new UserModel();

        $token    = trim((string) $this->request->getPost('token'));
        $identity = trim((string) $this->request->getPost('identity'));
        $code     = trim((string) $this->request->getPost('reset_code'));

        $resetRow = $token !== ''
            ? $resetModel->findValidByToken($token)
            : $resetModel->findValidByCodeAndIdentity($identity, $code);

        if (! $resetRow) {
            return redirect()->back()->withInput()->with('error', 'Token atau kode reset 6 digit tidak valid / sudah kedaluwarsa.');
        }

        $userId = (int) $resetRow['user_id'];
        $user   = $userModel->find($userId);
        if (! $user) {
            return redirect()->to('/lupa-sandi')->with('error', 'Akun tidak ditemukan.');
        }

        $userModel->update($userId, [
            'password_hash'         => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'failed_login_attempts' => 0,
            'locked_until'          => null,
            'active_session_token'  => null,
        ]);

        $resetModel->update((int) $resetRow['id'], [
            'status'  => 'used',
            'used_at' => date('Y-m-d H:i:s'),
        ]);

        ActivityLogger::record(
            'password_reset_done',
            'auth',
            'Kata sandi akun @' . $user['username'] . ' berhasil direset',
            [],
            'user',
            $userId,
            $userId
        );

        return redirect()->to('/login')->with('success', 'Kata sandi baru berhasil disimpan! Silakan masuk dengan kata sandi baru Anda.');
    }
}
