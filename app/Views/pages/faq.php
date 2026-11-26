<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$faqs = [
    [
        'q' => 'Apa saja isi paket latihan di CASNEXAM?',
        'a' => 'CASNEXAM menyediakan ratusan soal terkurasi meliputi Simulasi CAT SKD CPNS Lengkap 110 soal (30 TWK, 35 TIU termasuk Figural SVG, 45 TKP berbobot 1–5) berdurasi 100 menit standar BKN, paket FR & Kedinasan, latihan PPPK & SKB, Daily Quiz harian dengan streak, analisis kelemahan otomatis, latih ulang soal salah, hingga cetak Rapor PDF.',
    ],
    [
        'q' => 'Apakah saya bisa mencoba dulu sebelum berlangganan?',
        'a' => 'Bisa! Anda dapat langsung mencoba Mini Demo Tryout gratis tanpa login, atau mendaftar akun mandiri untuk mendapatkan masa aktif percobaan ' . (int) ($trialDays ?? 1) . ' hari penuh (ditambah bonus hari ekstra jika menggunakan kode referral teman!).',
    ],
    [
        'q' => 'Kenapa 1 akun hanya bisa dipakai pada 1 perangkat/browser?',
        'a' => 'Untuk menjaga keamanan ujian, mencegah penyalahgunaan berbagi akun, dan melindungi keadilan program referral, setiap akun diikat ke 1 perangkat/browser terdaftar serta 1 nomor WhatsApp unik. Jika Anda berganti HP atau laptop, cukup klik tombol "Ajukan Perangkat" di halaman Login agar disetujui Admin.',
    ],
    [
        'q' => 'Bagaimana cara memperpanjang masa aktif dan memakai kode voucher?',
        'a' => 'Masuk ke menu Langganan (/langganan) atau kartu Perpanjang Masa Aktif di Dashboard Akun (/akun), pilih paket yang diinginkan, masukkan kode voucher lalu klik Validasi untuk langsung memotong harga, kemudian buat invoice & konfirmasi via WhatsApp Admin atau bayar otomatis jika payment gateway aktif.',
    ],
    [
        'q' => 'Bagaimana cara kerja program Ajak Teman (Referral)?',
        'a' => 'Buka menu Referral untuk menyalin kode/tautan undangan Anda. Teman yang mendaftar menggunakan kode Anda langsung memperoleh bonus hari masa aktif gratis saat daftar, dan setiap kali jumlah teman referral valid mencapai target yang ditetapkan, masa aktif Anda otomatis bertambah!',
    ],
    [
        'q' => 'Bagaimana jika saya lupa kata sandi?',
        'a' => 'Klik "Lupa sandi?" di halaman Login, masukkan username atau email Anda, lalu gunakan kode reset 6 digit atau tautan reset yang dikirim melalui Email/WhatsApp (atau minta bantuan cepat ke WhatsApp Admin).',
    ],
];
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="text-center mb-4">
                <span class="badge bg-info-subtle text-info-emphasis fw-semibold mb-2">Pusat Bantuan</span>
                <h1 class="h2 fw-bold mb-2">Pertanyaan yang Sering Diajukan (FAQ)</h1>
                <p class="text-muted small mb-0">Temukan jawaban cepat seputar pendaftaran, simulasi CAT, paket langganan, dan keamanan akun CASNEXAM.</p>
            </div>

            <div class="accordion shadow-sm rounded-4 overflow-hidden mb-4" id="faqAccordion">
                <?php foreach ($faqs as $i => $item): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?> fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse<?= $i ?>">
                                <?= esc($item['q']) ?>
                            </button>
                        </h2>
                        <div id="faqCollapse<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small text-muted lh-lg">
                                <?= esc($item['a']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="card card-casn p-4 text-center">
                <h2 class="h5 fw-bold mb-1">Masih Butuh Bantuan?</h2>
                <p class="small text-muted mb-3">Tim Admin CASNEXAM (<strong><?= esc($adminWa) ?></strong>) siap membantu kendala akun, perangkat, maupun pembayaran Anda.</p>
                <div class="d-flex justify-content-center flex-wrap gap-2">
                    <a href="<?= esc($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm fw-semibold px-4">
                        <i class="bi bi-whatsapp me-1"></i>Chat WhatsApp Admin
                    </a>
                    <a href="<?= site_url('syarat-ketentuan') ?>" class="btn btn-outline-secondary btn-sm">Syarat &amp; Ketentuan</a>
                    <a href="<?= site_url('kebijakan-privasi') ?>" class="btn btn-outline-secondary btn-sm">Kebijakan Privasi</a>
                    <a href="<?= site_url('kebijakan-refund') ?>" class="btn btn-outline-secondary btn-sm">Kebijakan Refund</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

