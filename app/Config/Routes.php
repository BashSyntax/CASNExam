<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman Publik: Landing Page, Mini Demo Gratis, Legal/FAQ, Sitemap, Autentikasi & Webhook Payment Gateway
$routes->get('/', 'Home::index');
$routes->get('demo-tryout', 'Landing::demoTryout');
$routes->get('syarat-ketentuan', 'Pages::terms');
$routes->get('kebijakan-privasi', 'Pages::privacy');
$routes->get('kebijakan-refund', 'Pages::refund');
$routes->get('faq', 'Pages::faq');
$routes->get('sitemap.xml', 'Pages::sitemap');
$routes->get('login', 'Auth::loginForm');
$routes->post('login', 'Auth::attemptLogin', ['filter' => 'rate_limit:auth,20,60']);
$routes->get('lupa-sandi', 'Auth::forgotPasswordForm');
$routes->post('lupa-sandi', 'Auth::submitForgotPassword', ['filter' => 'rate_limit:forgot,10,60']);
$routes->get('reset-sandi', 'Auth::resetPasswordForm');
$routes->get('reset-sandi/(:segment)', 'Auth::resetPasswordForm/$1');
$routes->post('reset-sandi', 'Auth::submitResetPassword', ['filter' => 'rate_limit:reset,10,60']);
$routes->post('hardware-request', 'Auth::submitHardwareRequest', ['filter' => 'rate_limit:hwreq,10,60']);
$routes->post('perpanjang-order', 'Billing::submitPublicOrder', ['filter' => 'rate_limit:puborder,15,60']);
$routes->post('perpanjang-order-wa', 'Billing::submitPublicOrderWa', ['filter' => 'rate_limit:puborder,15,60']);
$routes->post('perpanjang-cek-voucher', 'Billing::checkVoucher', ['filter' => 'rate_limit:voucher,25,60']);
$routes->post('webhook/payment/(:segment)', 'PaymentWebhook::handle/$1');
$routes->get('register', 'Auth::registerForm');
$routes->get('register/cek-hardware', 'Auth::checkHardwareAvailability', ['filter' => 'rate_limit:lookup,30,60']);
$routes->get('register/cek-whatsapp', 'Auth::checkPhoneAvailability', ['filter' => 'rate_limit:lookup,25,60']);
$routes->get('register/cek-referral', 'Auth::checkReferralCode', ['filter' => 'rate_limit:lookup,25,60']);
$routes->post('register', 'Auth::attemptRegister', ['filter' => 'rate_limit:register,10,60']);
$routes->post('logout', 'Auth::logout');

// Seluruh Fitur Aplikasi Wajib Login
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // Dashboard Akun, Profil, Referral & Log Aktivitas
    $routes->get('akun', 'Account::dashboard');
    $routes->post('akun/profil', 'Account::updateProfile');
    $routes->get('referral', 'Referral::index');
    $routes->get('voucher-saya', 'PartnerVoucher::index');
    $routes->post('lapor-soal', 'QuestionReport::submit');

    // Langganan, Invoice, Voucher, Payment Gateway & Upload Bukti Pembayaran
    $routes->get('langganan', 'Billing::index');
    $routes->post('langganan/cek-voucher', 'Billing::checkVoucher');
    $routes->post('langganan/buat', 'Billing::createOrder');
    $routes->post('langganan/order-wa', 'Billing::createOrderWa');
    $routes->post('langganan/bayar-online/(:num)', 'Billing::payOnline/$1');
    $routes->post('langganan/upload-bukti/(:num)', 'Billing::uploadProof/$1');
    $routes->post('langganan/batal/(:num)', 'Billing::cancelOrder/$1');
    $routes->get('langganan/bukti/(:num)', 'Billing::viewProof/$1');

    // Materi Belajar Terstruktur
    $routes->get('materi', 'Materi::index');
    $routes->get('materi/(:segment)', 'Materi::show/$1');
    $routes->post('materi/selesai/(:num)', 'Materi::toggleComplete/$1');

    // Bank Soal & Latihan Mandiri
    $routes->get('bank-soal', 'BankSoal::index');
    $routes->get('bank-soal/(:num)', 'BankSoal::detail/$1');
    $routes->post('bank-soal/catat-latihan', 'BankSoal::logPractice');

    // Simulasi CAT / Tryout
    $routes->get('tryout', 'Tryout::index');
    $routes->post('tryout/mulai/(:segment)', 'Tryout::start/$1');
    $routes->get('tryout/ujian/(:segment)', 'Tryout::exam/$1');
    $routes->post('tryout/simpan-jawaban/(:segment)', 'Tryout::saveAnswer/$1');
    $routes->post('tryout/catat-pelanggaran/(:segment)', 'Tryout::logViolation/$1');
    $routes->post('tryout/selesai/(:segment)', 'Tryout::finish/$1');
    $routes->get('tryout/hasil/(:segment)', 'Tryout::result/$1');
    $routes->get('tryout/rapor/(:segment)', 'Tryout::reportCard/$1');

    // Analisis Kelemahan, Grafik Skor, Latih Ulang Soal Salah, Bookmark & Leaderboard
    $routes->get('analisis', 'Analytics::index');
    $routes->get('latihan-salah', 'Analytics::wrongDrill');
    $routes->get('bookmark', 'Analytics::bookmarks');
    $routes->post('bookmark/toggle', 'Analytics::toggleBookmark');
    $routes->post('bookmark/catatan', 'Analytics::saveBookmarkNote');
    $routes->get('leaderboard', 'Analytics::leaderboard');
    $routes->get('leaderboard/(:segment)', 'Analytics::leaderboard/$1');
    $routes->post('leaderboard/privasi', 'Analytics::toggleLeaderboardPrivacy');

    // Daily Quiz Harian & Streak Belajar
    $routes->get('daily-quiz', 'DailyQuiz::index');
    $routes->post('daily-quiz/mulai', 'DailyQuiz::start');
    $routes->post('daily-quiz/selesai', 'DailyQuiz::submit');

    // Riwayat Tryout
    $routes->get('riwayat', 'Tryout::history');

    // Kisi-kisi & Referensi Resmi
    $routes->get('referensi', 'Referensi::index');
});

// Panel Administrator (Khusus Role Admin)
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    // Kelola Bank Soal & Import Massal CSV/Excel
    $routes->get('soal', 'AdminSoal::index');
    $routes->get('soal/tambah', 'AdminSoal::create');
    $routes->post('soal/simpan', 'AdminSoal::store');
    $routes->get('soal/edit/(:num)', 'AdminSoal::edit/$1');
    $routes->post('soal/update/(:num)', 'AdminSoal::update/$1');
    $routes->post('soal/hapus/(:num)', 'AdminSoal::delete/$1');
    $routes->get('soal/import', 'AdminSoal::importForm');
    $routes->post('soal/import', 'AdminSoal::importProcess');
    $routes->get('soal/template-csv', 'AdminSoal::downloadTemplateCsv');
    $routes->get('soal/template-xlsx', 'AdminSoal::downloadTemplateXlsx');

    // Kelola Paket Tryout & Tryout Akbar Berjadwal
    $routes->get('tryout', 'AdminTryout::index');
    $routes->get('tryout/tambah', 'AdminTryout::create');
    $routes->post('tryout/simpan', 'AdminTryout::store');
    $routes->get('tryout/edit/(:num)', 'AdminTryout::edit/$1');
    $routes->post('tryout/update/(:num)', 'AdminTryout::update/$1');
    $routes->post('tryout/hapus/(:num)', 'AdminTryout::delete/$1');

    // Moderasi Laporan Soal Peserta
    $routes->get('laporan-soal', 'QuestionReport::adminIndex');
    $routes->post('laporan-soal/(:num)/selesai', 'QuestionReport::resolve/$1');
    $routes->post('laporan-soal/(:num)/tolak', 'QuestionReport::reject/$1');

    // Sistem, Production Hardening, Integrasi, Maintenance, Backup SQL 1-Klik & Export CSV
    $routes->get('sistem', 'AdminSystem::index');
    $routes->post('sistem/tampilan', 'AdminSystem::saveUiTheme');
    $routes->post('sistem/status-situs', 'AdminSystem::saveSiteControls');
    $routes->post('sistem/integrasi', 'AdminSystem::saveIntegrations');
    $routes->post('sistem/backup-sql', 'AdminSystem::downloadSqlBackup');
    $routes->get('sistem/export-peserta', 'AdminSystem::exportUsersCsv');
    $routes->get('sistem/export-logs', 'AdminSystem::exportLogsCsv');
    $routes->get('sistem/export-tryout', 'AdminSystem::exportAttemptsCsv');

    // Kelola Materi Belajar
    $routes->get('materi', 'AdminMateri::index');
    $routes->get('materi/tambah', 'AdminMateri::create');
    $routes->post('materi/simpan', 'AdminMateri::store');
    $routes->get('materi/edit/(:num)', 'AdminMateri::edit/$1');
    $routes->post('materi/update/(:num)', 'AdminMateri::update/$1');
    $routes->post('materi/hapus/(:num)', 'AdminMateri::delete/$1');

    // Kelola Pengguna, Role, Hardware, Masa Aktif & Pengaturan
    $routes->get('pengguna', 'AdminUser::index');
    $routes->post('pengguna/pengaturan', 'AdminUser::updateSettings');
    $routes->get('pengguna/tambah', 'AdminUser::create');
    $routes->post('pengguna/simpan', 'AdminUser::store');
    $routes->get('pengguna/edit/(:num)', 'AdminUser::edit/$1');
    $routes->post('pengguna/update/(:num)', 'AdminUser::update/$1');
    $routes->post('pengguna/role/(:num)', 'AdminUser::quickRole/$1');
    $routes->post('pengguna/reset-hardware/(:num)', 'AdminUser::resetHardware/$1');
    $routes->post('pengguna/buka-kunci/(:num)', 'AdminUser::unlockUser/$1');
    $routes->post('pengguna/perpanjang/(:num)', 'AdminUser::extendExpiry/$1');
    $routes->post('pengguna/hardware-request/(:num)/approve', 'AdminUser::approveHardwareRequest/$1');
    $routes->post('pengguna/hardware-request/(:num)/reject', 'AdminUser::rejectHardwareRequest/$1');
    $routes->post('pengguna/hapus/(:num)', 'AdminUser::delete/$1');

    // Keuangan, Verifikasi Pembayaran, Omzet, Paket Dinamis & Kode Voucher
    $routes->get('keuangan', 'AdminBilling::index');
    $routes->get('keuangan/export-csv', 'AdminBilling::exportCsv');
    $routes->post('keuangan/reset-transaksi', 'AdminBilling::resetTransactions');
    $routes->post('keuangan/order/(:num)/approve', 'AdminBilling::approveOrder/$1');
    $routes->post('keuangan/order/(:num)/reject', 'AdminBilling::rejectOrder/$1');
    $routes->post('keuangan/order/(:num)/hapus', 'AdminBilling::deleteOrder/$1');
    $routes->post('keuangan/paket/simpan', 'AdminBilling::storePackage');
    $routes->post('keuangan/paket/update/(:num)', 'AdminBilling::updatePackage/$1');
    $routes->post('keuangan/paket/hapus/(:num)', 'AdminBilling::deletePackage/$1');
    $routes->post('keuangan/referral-setting', 'AdminBilling::updateReferralSettings');
    $routes->post('keuangan/voucher/simpan', 'AdminBilling::storeVoucher');
    $routes->post('keuangan/voucher/update/(:num)', 'AdminBilling::updateVoucher/$1');
    $routes->get('keuangan/voucher/report/(:num)', 'AdminBilling::voucherReport/$1');
    $routes->post('keuangan/voucher/report/(:num)/payout', 'AdminBilling::storeVoucherPayout/$1');
    $routes->post('keuangan/voucher/payout/hapus/(:num)', 'AdminBilling::deleteVoucherPayout/$1');
    $routes->get('keuangan/cari-user', 'AdminBilling::searchUsers');
    $routes->post('keuangan/voucher/toggle/(:num)', 'AdminBilling::toggleVoucher/$1');
    $routes->post('keuangan/voucher/hapus/(:num)', 'AdminBilling::deleteVoucher/$1');
    $routes->post('keuangan/rekening/simpan', 'AdminBilling::storePaymentAccount');
    $routes->post('keuangan/rekening/update/(:num)', 'AdminBilling::updatePaymentAccount/$1');
    $routes->post('keuangan/rekening/hapus/(:num)', 'AdminBilling::deletePaymentAccount/$1');
    $routes->post('keuangan/pembayaran-info', 'AdminBilling::updatePaymentInfo');
});
