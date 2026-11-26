<?php

namespace App\Libraries;

use App\Models\ActivityLogModel;
use Config\Services;

class ActivityLogger
{
    public static function record(
        string $action,
        string $module,
        string $description,
        array $metadata = [],
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?int $overrideUserId = null
    ): void {
        try {
            $request = Services::request();
            $session = Services::session();

            $userId = $overrideUserId;
            if ($userId === null && $session->has('user_id')) {
                $userId = (int) $session->get('user_id');
            }

            $ip = method_exists($request, 'getIPAddress') ? (string) $request->getIPAddress() : '127.0.0.1';
            $ua = '';
            if (method_exists($request, 'getUserAgent')) {
                $ua = mb_substr((string) $request->getUserAgent()->getAgentString(), 0, 250);
            }

            $model = new ActivityLogModel();
            $model->insert([
                'user_id'        => $userId ?: null,
                'action'         => $action,
                'module'         => $module,
                'description'    => $description,
                'reference_type' => $referenceType,
                'reference_id'   => $referenceId,
                'metadata'       => $metadata !== [] ? json_encode($metadata, JSON_UNESCAPED_UNICODE) : null,
                'ip_address'     => $ip,
                'user_agent'     => $ua !== '' ? $ua : null,
                'created_at'     => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'ActivityLogger failed: ' . $e->getMessage());
        }
    }

    public static function actionBadge(string $action): array
    {
        return match ($action) {
            'login'                 => ['label' => 'Login', 'color' => 'success', 'icon' => 'bi-box-arrow-in-right'],
            'login_failed'               => ['label' => 'Login Gagal', 'color' => 'danger', 'icon' => 'bi-shield-exclamation'],
            'login_rate_limited'         => ['label' => 'Brute-Force Blokir', 'color' => 'danger', 'icon' => 'bi-shield-slash'],
            'login_expired'              => ['label' => 'Akun Kedaluwarsa', 'color' => 'secondary', 'icon' => 'bi-calendar-x'],
            'session_kicked'             => ['label' => 'Sesi Ganda Ditutup', 'color' => 'warning', 'icon' => 'bi-person-x'],
            'login_hardware_mismatch'    => ['label' => 'Hardware Ditolak', 'color' => 'danger', 'icon' => 'bi-pc-display-horizontal'],
            'hardware_bound'             => ['label' => 'Ikat Hardware', 'color' => 'info', 'icon' => 'bi-cpu'],
            'hardware_request_submitted' => ['label' => 'Ajuan Hardware', 'color' => 'warning', 'icon' => 'bi-send-exclamation'],
            'admin_approve_hardware'     => ['label' => 'Setujui Hardware', 'color' => 'success', 'icon' => 'bi-check-circle'],
            'admin_reject_hardware'      => ['label' => 'Tolak Hardware', 'color' => 'danger', 'icon' => 'bi-x-circle'],
            'admin_reset_hardware'       => ['label' => 'Reset Hardware', 'color' => 'warning', 'icon' => 'bi-arrow-counterclockwise'],
            'admin_unlock_user'          => ['label' => 'Buka Kunci Login', 'color' => 'success', 'icon' => 'bi-unlock'],
            'admin_extend_expiry'        => ['label' => 'Perpanjang Akun', 'color' => 'success', 'icon' => 'bi-calendar-plus'],
            'tryout_tab_switch'          => ['label' => 'Pindah Tab CAT', 'color' => 'danger', 'icon' => 'bi-exclamation-diamond'],
            'logout'                => ['label' => 'Logout', 'color' => 'secondary', 'icon' => 'bi-box-arrow-right'],
            'register'              => ['label' => 'Daftar Akun', 'color' => 'info', 'icon' => 'bi-person-plus'],
            'tryout_start'          => ['label' => 'Mulai CAT', 'color' => 'primary', 'icon' => 'bi-play-circle'],
            'tryout_answer'         => ['label' => 'Jawab CAT', 'color' => 'info', 'icon' => 'bi-pencil-square'],
            'tryout_finish'         => ['label' => 'Selesai CAT', 'color' => 'success', 'icon' => 'bi-trophy'],
            'view_result'           => ['label' => 'Lihat Hasil', 'color' => 'primary', 'icon' => 'bi-bar-chart'],
            'practice_answer'       => ['label' => 'Latihan Soal', 'color' => 'warning', 'icon' => 'bi-check2-square'],
            'view_bank_soal'        => ['label' => 'Jelajah Soal', 'color' => 'secondary', 'icon' => 'bi-search'],
            'view_question'         => ['label' => 'Buka Soal', 'color' => 'secondary', 'icon' => 'bi-file-text'],
            'view_referensi'             => ['label' => 'Baca Referensi', 'color' => 'secondary', 'icon' => 'bi-book'],
            'view_material'              => ['label' => 'Baca Materi', 'color' => 'info', 'icon' => 'bi-book-half'],
            'material_completed'         => ['label' => 'Selesai Materi', 'color' => 'success', 'icon' => 'bi-patch-check'],
            'admin_create_material'      => ['label' => 'Tambah Materi', 'color' => 'success', 'icon' => 'bi-journal-plus'],
            'admin_update_material'      => ['label' => 'Edit Materi', 'color' => 'warning', 'icon' => 'bi-journal-check'],
            'admin_delete_material'      => ['label' => 'Hapus Materi', 'color' => 'danger', 'icon' => 'bi-journal-x'],
            'profile_update'        => ['label' => 'Update Profil', 'color' => 'info', 'icon' => 'bi-person-gear'],
            'admin_create_question' => ['label' => 'Tambah Soal', 'color' => 'success', 'icon' => 'bi-plus-circle'],
            'admin_update_question' => ['label' => 'Edit Soal', 'color' => 'warning', 'icon' => 'bi-pencil'],
            'admin_delete_question' => ['label' => 'Hapus Soal', 'color' => 'danger', 'icon' => 'bi-trash'],
            'admin_create_user'     => ['label' => 'Tambah User', 'color' => 'success', 'icon' => 'bi-person-plus'],
            'admin_update_user'     => ['label' => 'Edit User/Role', 'color' => 'warning', 'icon' => 'bi-person-gear'],
            'admin_delete_user'     => ['label' => 'Hapus User', 'color' => 'danger', 'icon' => 'bi-person-x'],
            'admin_update_setting'  => ['label' => 'Ubah Pengaturan', 'color' => 'info', 'icon' => 'bi-sliders'],
            'register_blocked'      => ['label' => 'Daftar Ditolak', 'color' => 'danger', 'icon' => 'bi-slash-circle'],
            'register_hardware_duplicate' => ['label' => 'Duplikat 1 Device', 'color' => 'danger', 'icon' => 'bi-cpu-fill'],
            'billing_order_created' => ['label' => 'Buat Invoice', 'color' => 'primary', 'icon' => 'bi-receipt'],
            'billing_proof_uploaded'=> ['label' => 'Upload Bukti Bayar', 'color' => 'warning', 'icon' => 'bi-cloud-upload'],
            'billing_order_cancelled'=> ['label' => 'Batal Invoice', 'color' => 'secondary', 'icon' => 'bi-x-circle'],
            'admin_approve_order'   => ['label' => 'Setujui Pembayaran', 'color' => 'success', 'icon' => 'bi-cash-coin'],
            'admin_reject_order'    => ['label' => 'Tolak Pembayaran', 'color' => 'danger', 'icon' => 'bi-x-octagon'],
            'admin_manage_billing'  => ['label' => 'Kelola Paket/Voucher', 'color' => 'info', 'icon' => 'bi-tags'],
            'admin_reset_billing'   => ['label' => 'Reset Transaksi', 'color' => 'danger', 'icon' => 'bi-trash3'],
            'bookmark_add'          => ['label' => 'Bookmark Soal', 'color' => 'warning', 'icon' => 'bi-bookmark-fill'],
            'bookmark_remove'       => ['label' => 'Hapus Bookmark', 'color' => 'secondary', 'icon' => 'bi-bookmark-x'],
            'admin_import_soal'     => ['label' => 'Import Soal Massal', 'color' => 'success', 'icon' => 'bi-file-earmark-spreadsheet'],
            'admin_manage_tryout'   => ['label' => 'Kelola Tryout Akbar', 'color' => 'primary', 'icon' => 'bi-calendar-event'],
            'daily_quiz_complete'   => ['label' => 'Daily Quiz Selesai', 'color' => 'success', 'icon' => 'bi-fire'],
            'admin_backup_sql'      => ['label' => 'Backup Database SQL', 'color' => 'dark', 'icon' => 'bi-database-down'],
            'admin_export_csv'      => ['label' => 'Export Data CSV', 'color' => 'info', 'icon' => 'bi-filetype-csv'],
            'password_reset_req'    => ['label' => 'Minta Reset Sandi', 'color' => 'warning', 'icon' => 'bi-key'],
            'password_reset_done'   => ['label' => 'Reset Kata Sandi', 'color' => 'success', 'icon' => 'bi-shield-check'],
            'question_reported'     => ['label' => 'Lapor Soal', 'color' => 'danger', 'icon' => 'bi-flag-fill'],
            'admin_moderate_report' => ['label' => 'Moderasi Laporan', 'color' => 'info', 'icon' => 'bi-check2-square'],
            'referral_reward'       => ['label' => 'Bonus Referral', 'color' => 'success', 'icon' => 'bi-gift-fill'],
            'gateway_paid'          => ['label' => 'Bayar Otomatis', 'color' => 'success', 'icon' => 'bi-credit-card-2-front'],
            default                 => ['label' => $action, 'color' => 'dark', 'icon' => 'bi-activity'],
        };
    }
}

