<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\NotificationService;
use App\Models\HardwareRequestModel;
use App\Models\PasswordResetModel;
use App\Models\SettingModel;
use App\Models\SubscriptionOrderModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class AdminUser extends BaseController
{
    public function index(): string
    {
        $userModel    = new UserModel();
        $settingModel = new SettingModel();
        $hwReqModel   = new HardwareRequestModel();

        $roleFilter = (string) $this->request->getGet('role');
        $q          = trim((string) $this->request->getGet('q'));

        $builder = $userModel->orderBy('id', 'ASC');
        if (in_array($roleFilter, ['admin', 'peserta'], true)) {
            $builder->where('role', $roleFilter);
        }
        if ($q !== '') {
            $builder->groupStart()
                ->like('full_name', $q)
                ->orLike('username', $q)
                ->orLike('email', $q)
                ->orLike('target_formasi', $q)
                ->orLike('hardware_code', $q)
                ->groupEnd();
        }

        $users = $builder->paginate(15, 'users');

        $totalAdmin   = (new UserModel())->where('role', 'admin')->countAllResults();
        $totalPeserta = (new UserModel())->where('role', 'peserta')->countAllResults();
        $totalBound   = (new UserModel())->where('hardware_code IS NOT NULL', null, false)->where('hardware_code !=', '')->countAllResults();

        return view('admin_user/index', [
            'title'                 => 'Kelola Pengguna, Role & Pengaturan — CASNEXAM',
            'activeNav'             => 'admin_user',
            'users'                 => $users,
            'pager'                 => $userModel->pager,
            'filters'               => ['role' => $roleFilter, 'q' => $q],
            'allowSelfRegistration' => $settingModel->isSelfRegistrationEnabled(),
            'hardwareBindMode'      => $settingModel->getHardwareBindMode(),
            'adminWhatsapp'         => $settingModel->getAdminWhatsapp(),
            'adminWhatsappFallback' => $settingModel->getAdminWhatsappFallback(),
            'waMeNumber'            => $settingModel->getWhatsappWaMeNumber(),
            'waPreviewUrl'          => $settingModel->getWhatsappPreviewUrl(),
            'waMeFallbackNumber'    => $settingModel->getWhatsappFallbackWaMeNumber(),
            'trialDays'             => $settingModel->getSelfRegisterTrialDays(),
            'registerIpMaxAccounts' => $settingModel->getRegisterIpMaxAccounts(),
            'registerIpLimitHours'  => $settingModel->getRegisterIpLimitHours(),
            'renewalPackages'       => SettingModel::getRenewalPackages(),
            'totalAdmin'            => $totalAdmin,
            'totalPeserta'          => $totalPeserta,
            'totalBound'            => $totalBound,
            'pendingHwRequests'     => $hwReqModel->getPendingWithUser(),
            'recentHwRequests'      => $hwReqModel->getRecentWithUser(10),
            'pendingPasswordResets' => (new PasswordResetModel())->getPendingWithUser(),
        ]);
    }

    public function updateSettings(): RedirectResponse
    {
        $settingModel = new SettingModel();
        $adminId      = (int) session()->get('user_id');

        $allow     = $this->request->getPost('allow_self_registration') === '1' ? '1' : '0';
        $hwMode    = $this->request->getPost('hardware_bind_mode') === 'auto_first_login' ? 'auto_first_login' : 'strict';
        $rawWa      = trim((string) $this->request->getPost('admin_whatsapp'));
        $cleanWa    = SettingModel::normalizeWhatsappContact($rawWa);
        $rawFallback = trim((string) $this->request->getPost('admin_whatsapp_fallback'));
        $cleanFall  = preg_replace('/[^0-9+]/', '', $rawFallback) ?? '';
        $trialDays  = max(1, (int) ($this->request->getPost('self_register_trial_days') ?: 1));
        $ipMaxRaw   = $this->request->getPost('register_ip_max_accounts');
        $ipMax      = max(0, min(50, (int) ($ipMaxRaw !== null && $ipMaxRaw !== '' ? $ipMaxRaw : 1)));
        $ipHoursRaw = $this->request->getPost('register_ip_limit_hours');
        $ipHours    = max(0, min(168, (int) ($ipHoursRaw !== null && $ipHoursRaw !== '' ? $ipHoursRaw : 24)));

        if ($rawWa !== '' && ! SettingModel::isValidWhatsappContact($rawWa)) {
            return redirect()->back()->with('error', 'Nomor / Username WhatsApp Admin tidak valid. Gunakan nomor (mis. 085155226633) atau username (mis. @Bashdev.id).');
        }

        if ($rawFallback !== '' && strlen(preg_replace('/[^0-9]/', '', $cleanFall) ?? '') < 8) {
            return redirect()->back()->with('error', 'Nomor HP Fallback WhatsApp tidak valid (kosongkan jika tidak dipakai, atau masukkan minimal 8 digit nomor HP).');
        }

        $settingModel->setValue(
            'allow_self_registration',
            $allow,
            $adminId,
            '1 = Peserta dapat mendaftar sendiri di halaman /register; 0 = Hanya didaftarkan oleh Admin'
        );

        $settingModel->setValue(
            'hardware_bind_mode',
            $hwMode,
            $adminId,
            'strict = Kode Hardware wajib didaftarkan di DB sebelum login; auto_first_login = Otomatis mengunci ke hardware pada login pertama'
        );

        if ($cleanWa !== '') {
            $settingModel->setValue(
                'admin_whatsapp',
                $cleanWa,
                $adminId,
                'Nomor atau Username WhatsApp Admin untuk konfirmasi perpanjangan masa aktif akun peserta'
            );
        }

        $settingModel->setValue(
            'admin_whatsapp_fallback',
            $cleanFall,
            $adminId,
            'Nomor HP WhatsApp cadangan khusus perangkat mobile jika memakai username WA utama'
        );

        $settingModel->setValue(
            'self_register_trial_days',
            (string) $trialDays,
            $adminId,
            'Durasi masa aktif otomatis (dalam hari) bagi peserta yang mendaftar sendiri di /register'
        );

        $settingModel->setValue(
            'register_ip_max_accounts',
            (string) $ipMax,
            $adminId,
            'Maksimal jumlah akun yang dapat didaftarkan mandiri dari 1 alamat IP dalam rentang jam tertentu (0 = tidak dibatasi)'
        );

        $settingModel->setValue(
            'register_ip_limit_hours',
            (string) $ipHours,
            $adminId,
            'Rentang waktu (dalam jam) pembatasan pendaftaran mandiri per alamat IP (0 = nonaktif)'
        );

        $regLabel = $allow === '1' ? 'Peserta Daftar Sendiri (' . $trialDays . ' hari)' : 'Hanya Didaftarkan Admin';
        $hwLabel  = $hwMode === 'strict' ? 'Ketat (Wajib Didaftarkan Admin)' : 'Otomatis Kunci di Login Pertama';
        $ipLabel  = ($ipMax > 0 && $ipHours > 0) ? "Maks {$ipMax} akun / {$ipHours} jam per IP" : 'Batas IP Nonaktif';

        ActivityLogger::record(
            'admin_update_setting',
            'admin_user',
            'Mengubah pengaturan sistem — Pendaftaran: ' . $regLabel . ' | Hardware: ' . $hwLabel . ' | Anti-Multi-Akun: ' . $ipLabel . ' | WA Admin: ' . ($cleanWa ?: $settingModel->getAdminWhatsapp()),
            [
                'allow_self_registration'  => $allow,
                'hardware_bind_mode'       => $hwMode,
                'admin_whatsapp'           => $cleanWa ?: $settingModel->getAdminWhatsapp(),
                'self_register_trial_days' => $trialDays,
                'register_ip_max_accounts' => $ipMax,
                'register_ip_limit_hours'  => $ipHours,
            ]
        );

        return redirect()->to('/admin/pengguna')->with('success', 'Pengaturan pendaftaran, kunci hardware, batas registrasi per IP, dan nomor WhatsApp Admin berhasil disimpan.');
    }

    public function create(): string
    {
        return view('admin_user/form', [
            'title'     => 'Daftarkan Pengguna Baru — CASNEXAM',
            'activeNav' => 'admin_user',
            'mode'      => 'create',
            'user'      => null,
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'full_name'      => 'required|min_length[3]|max_length[120]',
            'username'       => 'required|alpha_dash|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'          => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password'       => 'required|min_length[6]',
            'role'           => 'required|in_list[admin,peserta]',
            'target_formasi' => 'permit_empty|max_length[120]',
            'hardware_code'  => 'permit_empty|max_length[64]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $hwCode  = strtoupper(trim((string) $this->request->getPost('hardware_code')));
        $hwLabel = mb_substr(trim((string) $this->request->getPost('hardware_label')), 0, 175);

        if ($hwCode !== '' && ! preg_match('/^HW-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}$/', $hwCode)) {
            return redirect()->back()->withInput()->with('error', 'Format Kode Hardware tidak valid. Gunakan format seperti HW-A1B2-C3D4-E5F6.');
        }

        $expiresAt = $this->parseExpiresAt((string) $this->request->getPost('expires_at'));
        $userModel = new UserModel();

        if ($hwCode !== '') {
            $hwOwner = $userModel->findByHardwareCode($hwCode);
            if ($hwOwner) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Maksimal 1 ID untuk 1 Device! Kode Hardware ' . $hwCode . ' sudah terdaftar pada akun @' . $hwOwner['username'] . '.'
                );
            }
        }
        $username    = strtolower(trim((string) $this->request->getPost('username')));
        $email       = strtolower(trim((string) $this->request->getPost('email')));
        $fullName    = trim((string) $this->request->getPost('full_name'));
        $role        = (string) $this->request->getPost('role');
        $isActive    = $this->request->getPost('is_active') === '0' ? 0 : 1;
        $enforceLock = $this->request->getPost('enforce_hardware_lock') === '0' ? 0 : 1;
        $target      = trim((string) $this->request->getPost('target_formasi'));

        $newId = (int) $userModel->insert([
            'full_name'             => $fullName,
            'username'              => $username,
            'email'                 => $email,
            'password_hash'         => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'                  => $role,
            'target_formasi'        => $target !== '' ? $target : ($role === 'admin' ? 'Administrator CASNEXAM' : 'CPNS Formasi Umum'),
            'hardware_code'         => $hwCode !== '' ? $hwCode : null,
            'hardware_label'        => ($hwCode !== '' && $hwLabel !== '') ? $hwLabel : null,
            'hardware_bound_at'     => $hwCode !== '' ? date('Y-m-d H:i:s') : null,
            'enforce_hardware_lock' => $enforceLock,
            'is_active'             => $isActive,
            'expires_at'            => $expiresAt,
            'login_count'           => 0,
        ], true);

        ActivityLogger::record(
            'admin_create_user',
            'admin_user',
            sprintf(
                'Admin mendaftarkan akun baru: %s (@%s) sebagai %s%s%s',
                $fullName,
                $username,
                strtoupper($role),
                $hwCode !== '' ? ' | HW: ' . $hwCode : '',
                $expiresAt ? ' | Aktif s.d. ' . substr($expiresAt, 0, 10) : ''
            ),
            ['username' => $username, 'role' => $role, 'hardware_code' => $hwCode ?: null, 'expires_at' => $expiresAt],
            'user',
            $newId
        );

        return redirect()->to('/admin/pengguna')->with('success', 'Akun ' . $fullName . ' (@' . $username . ') berhasil didaftarkan.');
    }

    public function edit(int $id): string
    {
        $user = (new UserModel())->find($id);
        if (! $user) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        return view('admin_user/form', [
            'title'     => 'Edit Pengguna @' . $user['username'] . ' — CASNEXAM',
            'activeNav' => 'admin_user',
            'mode'      => 'edit',
            'user'      => $user,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $userModel = new UserModel();
        $existing  = $userModel->find($id);
        if (! $existing) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        $rules = [
            'full_name'      => 'required|min_length[3]|max_length[120]',
            'username'       => "required|alpha_dash|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]",
            'email'          => "required|valid_email|max_length[150]|is_unique[users.email,id,{$id}]",
            'role'           => 'required|in_list[admin,peserta]',
            'target_formasi' => 'permit_empty|max_length[120]',
            'hardware_code'  => 'permit_empty|max_length[64]',
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $rules['password'] = 'min_length[6]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $hwCode = strtoupper(trim((string) $this->request->getPost('hardware_code')));
        if ($hwCode !== '' && ! preg_match('/^HW-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}$/', $hwCode)) {
            return redirect()->back()->withInput()->with('error', 'Format Kode Hardware tidak valid. Gunakan format seperti HW-A1B2-C3D4-E5F6.');
        }

        if ($hwCode !== '') {
            $hwOwner = $userModel->findByHardwareCode($hwCode, $id);
            if ($hwOwner) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Maksimal 1 ID untuk 1 Device! Kode Hardware ' . $hwCode . ' sudah terdaftar pada akun @' . $hwOwner['username'] . '.'
                );
            }
        }

        $newRole     = (string) $this->request->getPost('role');
        $newActive   = $this->request->getPost('is_active') === '0' ? 0 : 1;
        $enforceLock = $this->request->getPost('enforce_hardware_lock') === '0' ? 0 : 1;
        $expiresAt   = $this->parseExpiresAt((string) $this->request->getPost('expires_at'));
        $currentId   = (int) session()->get('user_id');

        if ($id === $currentId && ($newRole !== 'admin' || $newActive === 0)) {
            return redirect()->back()->withInput()->with('error', 'Anda tidak dapat menurunkan role atau menonaktifkan akun Admin yang sedang Anda gunakan.');
        }

        if ($existing['role'] === 'admin' && ($newRole !== 'admin' || $newActive === 0)) {
            $otherActiveAdmins = (new UserModel())
                ->where('role', 'admin')
                ->where('is_active', 1)
                ->where('id !=', $id)
                ->countAllResults();

            if ($otherActiveAdmins === 0) {
                return redirect()->back()->withInput()->with('error', 'Sistem harus memiliki minimal satu akun Administrator aktif.');
            }
        }

        $oldHw     = strtoupper(trim((string) ($existing['hardware_code'] ?? '')));
        $hwLabel   = mb_substr(trim((string) $this->request->getPost('hardware_label')), 0, 175);
        $hwChanged = $hwCode !== $oldHw;

        $updateData = [
            'full_name'             => trim((string) $this->request->getPost('full_name')),
            'username'              => strtolower(trim((string) $this->request->getPost('username'))),
            'email'                 => strtolower(trim((string) $this->request->getPost('email'))),
            'role'                  => $newRole,
            'target_formasi'        => trim((string) $this->request->getPost('target_formasi')),
            'hardware_code'         => $hwCode !== '' ? $hwCode : null,
            'hardware_label'        => $hwCode !== '' ? ($hwLabel !== '' ? $hwLabel : ($hwChanged ? null : $existing['hardware_label'])) : null,
            'hardware_bound_at'     => $hwCode !== '' ? ($hwChanged ? date('Y-m-d H:i:s') : $existing['hardware_bound_at']) : null,
            'enforce_hardware_lock' => $enforceLock,
            'is_active'             => $newActive,
            'expires_at'            => $expiresAt,
        ];

        if ($newPassword !== '') {
            $updateData['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $updateData);

        ActivityLogger::record(
            'admin_update_user',
            'admin_user',
            sprintf(
                'Memperbarui akun @%s (Role: %s → %s | HW: %s | Masa Aktif: %s)',
                $updateData['username'],
                strtoupper($existing['role']),
                strtoupper($newRole),
                $hwCode !== '' ? $hwCode : 'Kosong',
                $expiresAt ? substr($expiresAt, 0, 10) : 'Tanpa Batas'
            ),
            [
                'old_role'              => $existing['role'],
                'new_role'              => $newRole,
                'old_hardware'          => $oldHw ?: null,
                'new_hardware'          => $hwCode ?: null,
                'enforce_hardware_lock' => $enforceLock,
                'expires_at'            => $expiresAt,
                'is_active'             => $newActive,
            ],
            'user',
            $id
        );

        return redirect()->to('/admin/pengguna')->with('success', 'Data pengguna @' . $updateData['username'] . ' berhasil diperbarui.');
    }

    public function quickRole(int $id): RedirectResponse
    {
        $userModel = new UserModel();
        $existing  = $userModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/pengguna')->with('error', 'Pengguna tidak ditemukan.');
        }

        $newRole   = (string) $this->request->getPost('role');
        $currentId = (int) session()->get('user_id');

        if (! in_array($newRole, ['admin', 'peserta'], true)) {
            return redirect()->to('/admin/pengguna')->with('error', 'Role tidak valid.');
        }

        if ($id === $currentId && $newRole !== 'admin') {
            return redirect()->to('/admin/pengguna')->with('error', 'Tidak dapat mengubah role akun yang sedang Anda gunakan sendiri.');
        }

        if ($existing['role'] === $newRole) {
            return redirect()->to('/admin/pengguna');
        }

        $userModel->update($id, ['role' => $newRole]);

        ActivityLogger::record(
            'admin_update_user',
            'admin_user',
            sprintf('Mengubah role akun @%s dari %s menjadi %s', $existing['username'], strtoupper($existing['role']), strtoupper($newRole)),
            ['old_role' => $existing['role'], 'new_role' => $newRole],
            'user',
            $id
        );

        return redirect()->to('/admin/pengguna')->with('success', 'Role @' . $existing['username'] . ' berhasil diubah menjadi ' . strtoupper($newRole) . '.');
    }

    public function resetHardware(int $id): RedirectResponse
    {
        $userModel = new UserModel();
        $existing  = $userModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/pengguna')->with('error', 'Pengguna tidak ditemukan.');
        }

        $oldHw = $existing['hardware_code'];
        $userModel->update($id, [
            'hardware_code'        => null,
            'hardware_label'       => null,
            'hardware_bound_at'    => null,
            'active_session_token' => null,
        ]);

        ActivityLogger::record(
            'admin_reset_hardware',
            'admin_user',
            'Mereset Kode Hardware & sesi aktif akun @' . $existing['username'] . ($oldHw ? ' (sebelumnya: ' . $oldHw . ')' : ''),
            ['old_hardware' => $oldHw],
            'user',
            $id
        );

        return redirect()->to('/admin/pengguna')->with('success', 'Kode Hardware akun @' . $existing['username'] . ' berhasil direset.');
    }

    public function unlockUser(int $id): RedirectResponse
    {
        $userModel = new UserModel();
        $existing  = $userModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/pengguna')->with('error', 'Pengguna tidak ditemukan.');
        }

        $userModel->clearLoginLock($id);

        ActivityLogger::record(
            'admin_unlock_user',
            'admin_user',
            'Membuka kunci brute-force login untuk akun @' . $existing['username'],
            [],
            'user',
            $id
        );

        return redirect()->to('/admin/pengguna')->with('success', 'Kunci sementara login akun @' . $existing['username'] . ' telah dibuka.');
    }

    public function extendExpiry(int $id): RedirectResponse
    {
        $userModel = new UserModel();
        $existing  = $userModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/pengguna')->with('error', 'Pengguna tidak ditemukan.');
        }

        $pkgKey   = (string) $this->request->getPost('package_key');
        $packages = [];
        foreach (SettingModel::getRenewalPackages() as $p) {
            $packages[$p['key']] = $p;
        }

        if (! isset($packages[$pkgKey])) {
            return redirect()->to('/admin/pengguna')->with('error', 'Paket perpanjangan tidak valid.');
        }

        $chosen = $packages[$pkgKey];
        $ext    = SubscriptionOrderModel::applyExtensionToUser($userModel, $existing, (int) $chosen['days'], 0);
        $newExpires = $ext['new_expires_at'];
        $labelHasil = $ext['label'];

        // Record revenue entry in subscription_orders for consistent financial reporting
        try {
            $orderModel = new SubscriptionOrderModel();
            $now        = date('Y-m-d H:i:s');
            $orderModel->insert([
                'invoice_code'    => $orderModel->generateInvoiceCode(),
                'user_id'         => $id,
                'package_id'      => $chosen['id'] ?? null,
                'package_key'     => $chosen['key'],
                'package_label'   => $chosen['label'],
                'days'            => (int) $chosen['days'],
                'bonus_days'      => 0,
                'base_price'      => (int) $chosen['price'],
                'discount_amount' => 0,
                'final_amount'    => (int) $chosen['price'],
                'voucher_code'    => null,
                'payment_method'  => 'admin_direct',
                'status'          => 'approved',
                'reviewed_by'     => (int) session()->get('user_id'),
                'review_note'     => 'Perpanjangan cepat 1-klik oleh Admin',
                'paid_at'         => $now,
                'reviewed_at'     => $now,
                'new_expires_at'  => $newExpires,
            ]);
        } catch (\Throwable $e) {
            // Do not block expiry extension if billing table is not migrated yet
        }

        ActivityLogger::record(
            'admin_extend_expiry',
            'admin_user',
            sprintf(
                'Memperpanjang masa aktif akun @%s paket %s (%s) → %s',
                $existing['username'],
                $chosen['label'],
                $chosen['price_label'],
                $labelHasil
            ),
            [
                'package_key'    => $pkgKey,
                'days_added'     => (int) $chosen['days'],
                'price'          => (int) $chosen['price'],
                'new_expires_at' => $newExpires,
            ],
            'user',
            $id
        );

        return redirect()->to('/admin/pengguna')->with(
            'success',
            'Masa aktif akun @' . $existing['username'] . ' berhasil diperpanjang (' . $chosen['label'] . ' → ' . $labelHasil . ').'
        );
    }

    public function approveHardwareRequest(int $id): RedirectResponse
    {
        $reqModel  = new HardwareRequestModel();
        $userModel = new UserModel();
        $req       = $reqModel->find($id);

        if (! $req || $req['status'] !== 'pending') {
            return redirect()->to('/admin/pengguna')->with('error', 'Pengajuan perangkat tidak ditemukan atau sudah diproses.');
        }

        $user    = $userModel->find((int) $req['user_id']);
        $adminId = (int) session()->get('user_id');
        $note    = trim((string) $this->request->getPost('review_note')) ?: 'Disetujui oleh Administrator';
        $now     = date('Y-m-d H:i:s');

        $hwOwner = $userModel->findByHardwareCode((string) $req['requested_hardware_code'], (int) $req['user_id']);
        if ($hwOwner) {
            return redirect()->to('/admin/pengguna')->with(
                'error',
                'Tidak dapat menyetujui: Maksimal 1 ID untuk 1 Device! Kode Hardware ' . $req['requested_hardware_code'] . ' sudah dipakai oleh akun @' . $hwOwner['username'] . '.'
            );
        }

        if ($user) {
            $userModel->update((int) $user['id'], [
                'hardware_code'        => $req['requested_hardware_code'],
                'hardware_label'       => $req['requested_hardware_label'],
                'hardware_bound_at'    => $now,
                'active_session_token' => null, // force old device logout
            ]);
        }

        $reqModel->update($id, [
            'status'      => 'approved',
            'reviewed_by' => $adminId,
            'review_note' => mb_substr($note, 0, 250),
            'reviewed_at' => $now,
        ]);

        ActivityLogger::record(
            'admin_approve_hardware',
            'admin_user',
            sprintf(
                'Menyetujui pengajuan perangkat %s untuk akun @%s (sebelumnya: %s)',
                $req['requested_hardware_code'],
                $user['username'] ?? ('#' . $req['user_id']),
                $req['old_hardware_code'] ?: 'Kosong'
            ),
            ['request_id' => $id, 'new_hardware' => $req['requested_hardware_code'], 'note' => $note],
            'user',
            (int) $req['user_id']
        );

        if ($user) {
            (new NotificationService())->notifyHardwareApproved($user, (string) $req['requested_hardware_code']);
        }

        return redirect()->to('/admin/pengguna')->with(
            'success',
            'Pengajuan perangkat ' . $req['requested_hardware_code'] . ' disetujui! Akun @' . ($user['username'] ?? '') . ' kini dapat login dari perangkat tersebut.'
        );
    }

    public function rejectHardwareRequest(int $id): RedirectResponse
    {
        $reqModel  = new HardwareRequestModel();
        $userModel = new UserModel();
        $req       = $reqModel->find($id);

        if (! $req || $req['status'] !== 'pending') {
            return redirect()->to('/admin/pengguna')->with('error', 'Pengajuan perangkat tidak ditemukan atau sudah diproses.');
        }

        $user    = $userModel->find((int) $req['user_id']);
        $adminId = (int) session()->get('user_id');
        $note    = trim((string) $this->request->getPost('review_note')) ?: 'Ditolak oleh Administrator';

        $reqModel->update($id, [
            'status'      => 'rejected',
            'reviewed_by' => $adminId,
            'review_note' => mb_substr($note, 0, 250),
            'reviewed_at' => date('Y-m-d H:i:s'),
        ]);

        ActivityLogger::record(
            'admin_reject_hardware',
            'admin_user',
            sprintf(
                'Menolak pengajuan perangkat %s untuk akun @%s (Catatan: %s)',
                $req['requested_hardware_code'],
                $user['username'] ?? ('#' . $req['user_id']),
                $note
            ),
            ['request_id' => $id, 'requested_hardware' => $req['requested_hardware_code'], 'note' => $note],
            'user',
            (int) $req['user_id']
        );

        return redirect()->to('/admin/pengguna')->with('info', 'Pengajuan perangkat ' . $req['requested_hardware_code'] . ' telah ditolak.');
    }

    public function delete(int $id): RedirectResponse
    {
        $userModel = new UserModel();
        $existing  = $userModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/pengguna')->with('error', 'Pengguna tidak ditemukan.');
        }

        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/pengguna')->with('error', 'Anda tidak dapat menghapus akun yang sedang aktif digunakan.');
        }

        if ($existing['role'] === 'admin') {
            $otherAdmins = (new UserModel())->where('role', 'admin')->where('id !=', $id)->countAllResults();
            if ($otherAdmins === 0) {
                return redirect()->to('/admin/pengguna')->with('error', 'Tidak dapat menghapus satu-satunya akun Admin.');
            }
        }

        $userModel->delete($id);

        ActivityLogger::record(
            'admin_delete_user',
            'admin_user',
            'Menghapus akun pengguna @' . $existing['username'] . ' (' . $existing['full_name'] . ')',
            ['username' => $existing['username'], 'role' => $existing['role']],
            'user',
            $id
        );

        return redirect()->to('/admin/pengguna')->with('success', 'Akun @' . $existing['username'] . ' berhasil dihapus.');
    }

    private function parseExpiresAt(string $raw): ?string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        // Accept YYYY-MM-DD from <input type="date">
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            return $raw . ' 23:59:59';
        }
        $ts = strtotime($raw);
        return $ts !== false ? date('Y-m-d H:i:s', $ts) : null;
    }
}
