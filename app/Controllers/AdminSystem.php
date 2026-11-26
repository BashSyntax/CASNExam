<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\NotificationService;
use App\Libraries\PaymentGatewayService;
use App\Libraries\SpreadsheetHelper;
use App\Models\ActivityLogModel;
use App\Models\ExamAttemptModel;
use App\Models\SettingModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class AdminSystem extends BaseController
{
    public function index(): string
    {
        $db     = Database::connect();
        $tables = $db->listTables();
        sort($tables);

        $tableStats = [];
        $totalRows  = 0;
        foreach ($tables as $t) {
            try {
                $cnt = (int) $db->table($t)->countAllResults();
            } catch (\Throwable $e) {
                $cnt = 0;
            }
            $tableStats[] = ['name' => $t, 'rows' => $cnt];
            $totalRows   += $cnt;
        }

        $isProd    = ENVIRONMENT === 'production';
        $baseUrl   = (string) (config('App')->baseURL ?? '');
        $encKey    = (string) (config('Encryption')->key ?? '');
        $forceHttps = (bool) (config('App')->forceGlobalSecureRequests ?? false);

        $checklist = [
            [
                'label' => 'Mode Environment Production (CI_ENVIRONMENT = production)',
                'ok'    => $isProd,
                'hint'  => $isProd
                    ? 'Aktif — kartu Akun Demo di halaman login otomatis disembunyikan dan stack trace error disembunyikan.'
                    : 'Saat ini masih "' . ENVIRONMENT . '". Ubah CI_ENVIRONMENT = production di file .env sebelum upload ke hosting.',
            ],
            [
                'label' => 'Domain Base URL Production Terkonfigurasi',
                'ok'    => $baseUrl !== '' && ! str_contains($baseUrl, 'localhost') && ! str_contains($baseUrl, '127.0.0.1'),
                'hint'  => 'Base URL aktif: ' . ($baseUrl ?: '(auto)'),
            ],
            [
                'label' => 'Encryption Key (.env encryption.key) Terpasang',
                'ok'    => strlen(trim($encKey)) >= 16,
                'hint'  => strlen(trim($encKey)) >= 16
                    ? 'Terkonfigurasi dengan aman.'
                    : 'Belum diisi. Jalankan "php spark key:generate" sebelum rilis production.',
            ],
            [
                'label' => 'HTTPS Global & Cookie Aman (SSL Aktif)',
                'ok'    => $forceHttps && str_starts_with($baseUrl, 'https://'),
                'hint'  => $forceHttps
                    ? 'Force HTTPS aktif.'
                    : 'Aktifkan app.forceGlobalSecureRequests = true di .env setelah SSL/HTTPS aktif di hosting.',
            ],
            [
                'label' => 'Ekstensi PHP Pendukung (ZipArchive, SimpleXML, MBString)',
                'ok'    => class_exists(\ZipArchive::class) && function_exists('simplexml_load_string') && function_exists('mb_strlen'),
                'hint'  => 'Diperlukan untuk import/export Excel (.xlsx) & pengolahan teks UTF-8.',
            ],
        ];

        $settingModel = new SettingModel();

        return view('admin_system/index', [
            'title'                => 'Backup Database SQL, Export CSV & Production Hardening — Admin CASNEXAM',
            'activeNav'            => 'admin_sistem',
            'envMode'              => ENVIRONMENT,
            'phpVersion'           => PHP_VERSION,
            'dbDriver'             => $db->DBDriver,
            'dbName'               => $db->getDatabase(),
            'tableStats'           => $tableStats,
            'totalRows'            => $totalRows,
            'checklist'            => $checklist,
            'pgConfig'             => (new PaymentGatewayService())->getConfig(),
            'notifConfig'          => (new NotificationService())->getConfig(),
            'referralReq'          => max(1, (int) $settingModel->getValue('referral_required_count', '3')),
            'referralBonus'        => max(1, (int) $settingModel->getValue('referral_bonus_days', '1')),
            'referralRefereeBonus' => max(0, (int) $settingModel->getValue('referral_referee_bonus_days', '2')),
            'maintenanceMode'      => $settingModel->getValue('maintenance_mode', '0') === '1',
            'maintenanceMessage'   => $settingModel->getValue('maintenance_message', 'CASNEXAM sedang melakukan pemeliharaan sistem dan pembaruan bank soal. Silakan kembali beberapa saat lagi.'),
            'announcementEnabled'  => $settingModel->getValue('announcement_enabled', '0') === '1',
            'announcementText'     => $settingModel->getValue('announcement_text', ''),
            'announcementType'     => $settingModel->getValue('announcement_type', 'info'),
            'announcementLink'     => $settingModel->getValue('announcement_link', ''),
            'uiTheme'              => $settingModel->getUiTheme(),
        ]);
    }

    public function saveUiTheme(): RedirectResponse
    {
        $settingModel = new SettingModel();
        $adminId      = (int) session()->get('user_id');

        $theme = strtolower(trim((string) $this->request->getPost('ui_theme')));
        if (! in_array($theme, ['bootstrap', 'tailadmin'], true)) {
            $theme = 'bootstrap';
        }

        $settingModel->setValue(
            'ui_theme',
            $theme,
            $adminId,
            'Tema tampilan UI aktif: bootstrap (Bootstrap 5 Classic) atau tailadmin (Tailwind CSS TailAdmin)'
        );

        $themeLabel = $theme === 'tailadmin' ? 'TailAdmin (Tailwind CSS)' : 'Bootstrap 5 Classic';

        ActivityLogger::record(
            'admin_update_setting',
            'admin_sistem',
            'Mengganti tema tampilan aplikasi menjadi ' . $themeLabel,
            ['ui_theme' => $theme]
        );

        return redirect()
            ->to('/admin/sistem#theme-switcher')
            ->with('success', 'Tema tampilan berhasil diganti ke ' . $themeLabel . '. Seluruh halaman kini langsung menggunakan tema baru.');
    }

    public function saveSiteControls(): RedirectResponse
    {
        $settingModel = new SettingModel();
        $adminId      = (int) session()->get('user_id');

        $maintMode = $this->request->getPost('maintenance_mode') === '1' ? '1' : '0';
        $maintMsg  = mb_substr(trim((string) $this->request->getPost('maintenance_message')), 0, 500);
        if ($maintMsg === '') {
            $maintMsg = 'CASNEXAM sedang melakukan pemeliharaan sistem dan pembaruan bank soal. Silakan kembali beberapa saat lagi.';
        }

        $annEnabled = $this->request->getPost('announcement_enabled') === '1' ? '1' : '0';
        $annText    = mb_substr(trim((string) $this->request->getPost('announcement_text')), 0, 300);
        $annType    = (string) $this->request->getPost('announcement_type');
        if (! in_array($annType, ['info', 'success', 'warning', 'danger', 'primary'], true)) {
            $annType = 'info';
        }
        $annLink = mb_substr(trim((string) $this->request->getPost('announcement_link')), 0, 255);
        if ($annLink !== '' && ! preg_match('#^(https?://|/)#i', $annLink)) {
            $annLink = '';
        }

        $settingModel->setValue('maintenance_mode', $maintMode, $adminId, '1 = Mode pemeliharaan aktif; 0 = Normal');
        $settingModel->setValue('maintenance_message', $maintMsg, $adminId, 'Pesan yang tampil saat Mode Pemeliharaan aktif');
        $settingModel->setValue('announcement_enabled', $annEnabled, $adminId, '1 = Tampilkan banner pengumuman global');
        $settingModel->setValue('announcement_text', $annText, $adminId, 'Teks banner pengumuman global');
        $settingModel->setValue('announcement_type', $annType, $adminId, 'Warna banner pengumuman global');
        $settingModel->setValue('announcement_link', $annLink, $adminId, 'Tautan opsional banner pengumuman');

        ActivityLogger::record(
            'admin_update_setting',
            'admin_sistem',
            sprintf(
                'Memperbarui kontrol situs — Maintenance: %s | Pengumuman Global: %s',
                $maintMode === '1' ? 'AKTIF' : 'Nonaktif',
                $annEnabled === '1' ? 'AKTIF' : 'Nonaktif'
            ),
            ['maintenance_mode' => $maintMode, 'announcement_enabled' => $annEnabled]
        );

        return redirect()->to('/admin/sistem')->with('success', 'Pengaturan Mode Pemeliharaan & Banner Pengumuman Global berhasil disimpan.');
    }

    public function saveIntegrations(): RedirectResponse
    {
        $settingModel = new SettingModel();
        $adminId      = (int) session()->get('user_id');

        $pgProvider = (string) ($this->request->getPost('pg_provider') ?: 'disabled');
        if (! in_array($pgProvider, ['disabled', 'tripay', 'midtrans', 'xendit'], true)) {
            $pgProvider = 'disabled';
        }
        $pgMode = $this->request->getPost('pg_mode') === 'production' ? 'production' : 'sandbox';

        $settingModel->setValue('pg_provider', $pgProvider, $adminId, 'Provider Payment Gateway otomatis');
        $settingModel->setValue('pg_mode', $pgMode, $adminId, 'Mode sandbox / production payment gateway');
        $settingModel->setValue('pg_merchant_code', trim((string) $this->request->getPost('pg_merchant_code')), $adminId);
        $settingModel->setValue('pg_api_key', trim((string) $this->request->getPost('pg_api_key')), $adminId);
        $settingModel->setValue('pg_private_key', trim((string) $this->request->getPost('pg_private_key')), $adminId);
        $settingModel->setValue('pg_default_method', strtoupper(trim((string) ($this->request->getPost('pg_default_method') ?: 'QRIS'))), $adminId);

        $waProvider = (string) ($this->request->getPost('notif_wa_provider') ?: 'disabled');
        if (! in_array($waProvider, ['disabled', 'fonnte', 'wablas', 'custom_webhook'], true)) {
            $waProvider = 'disabled';
        }
        $settingModel->setValue('notif_wa_provider', $waProvider, $adminId, 'Provider WhatsApp Gateway otomatis');
        $settingModel->setValue('notif_wa_token', trim((string) $this->request->getPost('notif_wa_token')), $adminId);
        $settingModel->setValue('notif_wa_endpoint', trim((string) $this->request->getPost('notif_wa_endpoint')), $adminId);
        $settingModel->setValue('notif_email_enabled', $this->request->getPost('notif_email_enabled') === '1' ? '1' : '0', $adminId);
        $settingModel->setValue('notif_email_from', trim((string) $this->request->getPost('notif_email_from')), $adminId);

        $refReq          = max(1, min(50, (int) ($this->request->getPost('referral_required_count') ?: 3)));
        $refBonus        = max(1, min(60, (int) ($this->request->getPost('referral_bonus_days') ?: 1)));
        $refRefereeRaw   = $this->request->getPost('referral_referee_bonus_days');
        $refRefereeBonus = max(0, min(365, (int) ($refRefereeRaw !== null && $refRefereeRaw !== '' ? $refRefereeRaw : 2)));
        $settingModel->setValue('referral_required_count', (string) $refReq, $adminId, 'Jumlah teman referral valid untuk mendapatkan bonus');
        $settingModel->setValue('referral_bonus_days', (string) $refBonus, $adminId, 'Bonus hari masa aktif setiap kelipatan target referral');
        $settingModel->setValue('referral_referee_bonus_days', (string) $refRefereeBonus, $adminId, 'Bonus hari masa aktif langsung untuk pendaftar baru yang menggunakan kode referral');

        ActivityLogger::record(
            'admin_update_setting',
            'admin_sistem',
            sprintf('Memperbarui integrasi Payment Gateway (%s), Notifikasi WA (%s), & Referral (pengajak: setiap %d orang = +%d hari | pendaftar baru: +%d hari)', $pgProvider, $waProvider, $refReq, $refBonus, $refRefereeBonus),
            ['pg_provider' => $pgProvider, 'wa_provider' => $waProvider, 'referral_required_count' => $refReq, 'referral_bonus_days' => $refBonus, 'referral_referee_bonus_days' => $refRefereeBonus]
        );

        return redirect()->to('/admin/sistem')->with('success', 'Pengaturan Payment Gateway, Notifikasi Otomatis, dan Bonus Referral berhasil disimpan.');
    }

    /**
     * 1-Click Full SQL Database Backup (MySQL/MariaDB & SQLite3 compatible).
     */
    public function downloadSqlBackup(): ResponseInterface
    {
        $db       = Database::connect();
        $driver   = strtolower((string) $db->DBDriver);
        $isMysql  = str_contains($driver, 'mysql');
        $tables   = $db->listTables();
        sort($tables);

        $lines   = [];
        $lines[] = '-- ====================================================================';
        $lines[] = '-- CASNEXAM 1-Click Full Database SQL Backup';
        $lines[] = '-- Generated : ' . date('Y-m-d H:i:s') . ' (' . date_default_timezone_get() . ')';
        $lines[] = '-- Driver    : ' . $db->DBDriver . ' | Database: ' . $db->getDatabase();
        $lines[] = '-- ====================================================================';
        $lines[] = '';

        if ($isMysql) {
            $lines[] = 'SET NAMES utf8mb4;';
            $lines[] = 'SET FOREIGN_KEY_CHECKS = 0;';
            $lines[] = '';
        } else {
            $lines[] = 'PRAGMA foreign_keys = OFF;';
            $lines[] = 'BEGIN TRANSACTION;';
            $lines[] = '';
        }

        $quoteVal = static function ($val) use ($isMysql): string {
            if ($val === null) {
                return 'NULL';
            }
            if (is_int($val) || is_float($val)) {
                return (string) $val;
            }
            $str = (string) $val;
            if ($isMysql) {
                $escaped = str_replace(
                    ["\\", "\0", "\n", "\r", "'", '"', "\x1a"],
                    ["\\\\", "\\0", "\\n", "\\r", "\\'", '\\"', "\\Z"],
                    $str
                );
                return "'" . $escaped . "'";
            }
            return "'" . str_replace("'", "''", $str) . "'";
        };

        $totalExportedRows = 0;

        foreach ($tables as $table) {
            if (str_starts_with($table, 'sqlite_')) {
                continue;
            }

            $lines[] = "-- --------------------------------------------------------------------";
            $lines[] = "-- Table structure for `{$table}`";
            $lines[] = "-- --------------------------------------------------------------------";
            $lines[] = "DROP TABLE IF EXISTS `{$table}`;";

            if ($isMysql) {
                $createRow = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
                $ddl       = $createRow['Create Table'] ?? '';
                if ($ddl !== '') {
                    $lines[] = $ddl . ';';
                }
            } else {
                $ddlRow = $db->query("SELECT sql FROM sqlite_master WHERE type='table' AND name=" . $db->escape($table))->getRowArray();
                if (! empty($ddlRow['sql'])) {
                    $lines[] = $ddlRow['sql'] . ';';
                }
            }
            $lines[] = '';

            // Dump rows in chunks
            $rows = $db->table($table)->get()->getResultArray();
            if ($rows !== []) {
                $totalExportedRows += count($rows);
                $cols   = array_keys($rows[0]);
                $colSql = implode(', ', array_map(static fn ($c) => "`{$c}`", $cols));

                $lines[] = "-- Dumping data for table `{$table}` (" . count($rows) . ' rows)';
                foreach ($rows as $row) {
                    $vals = [];
                    foreach ($cols as $c) {
                        $vals[] = $quoteVal($row[$c]);
                    }
                    $lines[] = "INSERT INTO `{$table}` ({$colSql}) VALUES (" . implode(', ', $vals) . ');';
                }
                $lines[] = '';
            }
        }

        if ($isMysql) {
            $lines[] = 'SET FOREIGN_KEY_CHECKS = 1;';
        } else {
            $lines[] = 'COMMIT;';
            $lines[] = 'PRAGMA foreign_keys = ON;';
        }
        $lines[] = '';

        $filename = 'casnexam_backup_' . date('Ymd_His') . '.sql';

        ActivityLogger::record(
            'admin_backup_sql',
            'admin_sistem',
            sprintf('Mengunduh backup database SQL (%s — %d tabel, %d baris)', $filename, count($tables), $totalExportedRows),
            ['filename' => $filename, 'tables' => count($tables), 'rows' => $totalExportedRows]
        );

        return $this->response
            ->setHeader('Content-Type', 'application/sql; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody(implode("\n", $lines));
    }

    public function exportUsersCsv(): ResponseInterface
    {
        $userModel = new UserModel();
        $users     = $userModel->orderBy('id', 'ASC')->findAll();

        $headers = [
            'ID', 'Nama Lengkap', 'Username', 'Email', 'Role', 'Target Formasi',
            'Kode Hardware', 'Label Perangkat', 'Kunci Hardware', 'Status Aktif',
            'Masa Aktif (expires_at)', 'Daily Streak', 'Rekor Streak',
            'Total Login', 'Login Terakhir', 'IP Terakhir', 'Terdaftar Pada',
        ];

        $rows = [];
        foreach ($users as $u) {
            $rows[] = [
                $u['id'],
                $u['full_name'],
                $u['username'],
                $u['email'],
                $u['role'],
                $u['target_formasi'] ?? '',
                $u['hardware_code'] ?? '',
                $u['hardware_label'] ?? '',
                ((int) ($u['enforce_hardware_lock'] ?? 1)) === 1 ? 'Ya' : 'Bebas',
                ((int) ($u['is_active'] ?? 1)) === 1 ? 'Aktif' : 'Nonaktif',
                $u['expires_at'] ?? 'Tanpa Batas',
                (int) ($u['daily_streak'] ?? 0),
                (int) ($u['longest_streak'] ?? 0),
                (int) ($u['login_count'] ?? 0),
                $u['last_login_at'] ?? '',
                $u['last_login_ip'] ?? '',
                $u['created_at'] ?? '',
            ];
        }

        $filename = 'data_peserta_casnexam_' . date('Ymd_His') . '.csv';

        ActivityLogger::record(
            'admin_export_csv',
            'admin_sistem',
            'Mengekspor data peserta/pengguna ke CSV (' . count($rows) . ' akun)',
            ['type' => 'users', 'count' => count($rows)]
        );

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody(SpreadsheetHelper::buildCsvString($headers, $rows));
    }

    public function exportLogsCsv(): ResponseInterface
    {
        $logModel = new ActivityLogModel();
        $module   = trim((string) $this->request->getGet('module'));
        $limit    = min(5000, max(100, (int) ($this->request->getGet('limit') ?: 1000)));

        $builder = $logModel->select('activity_logs.*, u.username, u.full_name')
            ->join('users AS u', 'u.id = activity_logs.user_id', 'left')
            ->orderBy('activity_logs.id', 'DESC');

        if ($module !== '') {
            $builder->where('activity_logs.module', $module);
        }

        $logs = $builder->findAll($limit);

        $headers = [
            'ID', 'Waktu', 'Username', 'Nama Pengguna', 'Modul', 'Aksi',
            'Deskripsi', 'Ref Tipe', 'Ref ID', 'IP Address', 'User Agent',
        ];

        $rows = [];
        foreach ($logs as $l) {
            $rows[] = [
                $l['id'],
                $l['created_at'],
                $l['username'] ?? 'guest',
                $l['full_name'] ?? '',
                $l['module'],
                $l['action'],
                $l['description'],
                $l['reference_type'] ?? '',
                $l['reference_id'] ?? '',
                $l['ip_address'] ?? '',
                $l['user_agent'] ?? '',
            ];
        }

        $filename = 'activity_logs_casnexam_' . date('Ymd_His') . '.csv';

        ActivityLogger::record(
            'admin_export_csv',
            'admin_sistem',
            'Mengekspor log aktivitas ke CSV (' . count($rows) . ' baris' . ($module !== '' ? ', modul: ' . $module : '') . ')',
            ['type' => 'activity_logs', 'module' => $module, 'count' => count($rows)]
        );

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody(SpreadsheetHelper::buildCsvString($headers, $rows));
    }

    public function exportAttemptsCsv(): ResponseInterface
    {
        $attemptModel = new ExamAttemptModel();
        $attempts     = $attemptModel->getRecentWithPackage(null, 2000);

        $headers = [
            'ID', 'Peserta', 'Username', 'Paket Tryout', 'Grup', 'Status',
            'Terjawab', 'Total Soal', 'TWK', 'TIU', 'TKP', 'Lainnya',
            'Total Skor', 'Skor Maks', 'Status PG', 'Durasi (Detik)', 'Pindah Tab',
            'Mulai', 'Selesai',
        ];

        $rows = [];
        foreach ($attempts as $a) {
            $rows[] = [
                $a['id'],
                $a['participant_name'],
                $a['user_username'] ?? '',
                $a['package_title'],
                $a['exam_group'],
                $a['status'],
                (int) $a['answered_count'],
                (int) $a['total_questions'],
                (int) $a['twk_score'],
                (int) $a['tiu_score'],
                (int) $a['tkp_score'],
                (int) $a['other_score'],
                (int) $a['total_score'],
                (int) $a['max_possible_score'],
                ((int) $a['is_passed']) === 1 ? 'LULUS PG' : 'BELUM LULUS',
                (int) $a['duration_seconds'],
                (int) ($a['tab_switch_count'] ?? 0),
                $a['started_at'],
                $a['finished_at'] ?? '',
            ];
        }

        $filename = 'hasil_tryout_casnexam_' . date('Ymd_His') . '.csv';

        ActivityLogger::record(
            'admin_export_csv',
            'admin_sistem',
            'Mengekspor rekap hasil tryout ke CSV (' . count($rows) . ' sesi)',
            ['type' => 'exam_attempts', 'count' => count($rows)]
        );

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody(SpreadsheetHelper::buildCsvString($headers, $rows));
    }
}

