<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="mb-4">
        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-2">Acuan Resmi BKN &amp; KemenPANRB</span>
        <h1 class="h3 fw-bold mb-1">Kisi-Kisi Resmi, Passing Grade &amp; Katalog Referensi CASN</h1>
        <p class="text-muted small mb-0">
            Seluruh bank soal pada CASNEXAM disusun merujuk pada regulasi terbaru pengadaan CPNS &amp; PPPK serta standar CAT BKN.
        </p>
    </div>

    <!-- Tabel Passing Grade Resmi -->
    <div class="card card-casn p-4 mb-4">
        <h2 class="h5 fw-bold mb-3"><i class="bi bi-table text-primary me-2"></i>Nilai Ambang Batas (Passing Grade) SKD CPNS — KepmenPANRB No. 321/2024</h2>
        <div class="table-responsive">
            <table class="table table-bordered align-middle small mb-2">
                <thead class="table-dark">
                    <tr>
                        <th>Jenis Kebutuhan / Formasi</th>
                        <th class="text-center">TWK (30 Soal)</th>
                        <th class="text-center">TIU (35 Soal)</th>
                        <th class="text-center">TKP (45 Soal)</th>
                        <th class="text-center">Nilai Kumulatif Minimal</th>
                        <th class="text-center">Durasi Ujian</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-semibold">Formasi Umum &amp; Putra/Putri Kalimantan</td>
                        <td class="text-center fw-bold text-danger">65</td>
                        <td class="text-center fw-bold text-primary">80</td>
                        <td class="text-center fw-bold text-success">166</td>
                        <td class="text-center">311 (wajib penuhi ketiganya)</td>
                        <td class="text-center">100 Menit</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Cumlaude (Lulusan Terbaik) &amp; Diaspora</td>
                        <td class="text-center text-muted">—</td>
                        <td class="text-center fw-bold text-primary">85</td>
                        <td class="text-center text-muted">—</td>
                        <td class="text-center fw-bold">311</td>
                        <td class="text-center">100 Menit</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Penyandang Disabilitas &amp; Putra/Putri Daerah Tertinggal</td>
                        <td class="text-center text-muted">—</td>
                        <td class="text-center fw-bold text-primary">60</td>
                        <td class="text-center text-muted">—</td>
                        <td class="text-center fw-bold">286</td>
                        <td class="text-center">100 / 130 Menit*</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="small text-muted">
            *Durasi 130 menit berlaku khusus bagi peserta penyandang disabilitas sensorik netra.
            Sistem bobot: TWK &amp; TIU (Benar +5, Salah/Kosong 0); TKP (Opsi terbaik 5 s.d. terendah 1, Kosong 0); Nilai maksimal kumulatif 550.
        </div>
    </div>

    <!-- Kisi-Kisi Lengkap per Kategori -->
    <div class="mb-5">
        <h2 class="h5 fw-bold mb-3"><i class="bi bi-list-check text-success me-2"></i>Kisi-Kisi Materi &amp; Sub-Topik Bank Soal</h2>
        <div class="row g-4">
            <?php foreach ($categories as $cat): ?>
                <?php $catTopics = $topicsByCategory[(int) $cat['id']] ?? []; ?>
                <div class="col-md-6">
                    <div class="card card-casn p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-3 badge-soft-<?= esc($cat['badge_color']) ?> p-2 fs-5">
                                    <i class="bi <?= esc($cat['icon']) ?>"></i>
                                </span>
                                <div>
                                    <h3 class="h6 fw-bold mb-0"><?= esc($cat['name']) ?> (<?= esc($cat['short_name']) ?>)</h3>
                                    <div class="small text-muted"><?= esc($cat['regulation_ref']) ?></div>
                                </div>
                            </div>
                            <span class="badge bg-light text-dark border"><?= (int) $cat['question_count'] ?> soal</span>
                        </div>
                        <p class="small text-muted mb-3"><?= esc($cat['description']) ?></p>

                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($catTopics as $tp): ?>
                                <a href="<?= site_url('bank-soal?topic=' . urlencode($tp['slug'])) ?>"
                                   class="d-flex justify-content-between align-items-center p-2 px-3 rounded-3 bg-light text-decoration-none text-dark border">
                                    <div>
                                        <div class="small fw-semibold"><?= esc($tp['name']) ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;"><?= esc($tp['description']) ?></div>
                                    </div>
                                    <span class="badge bg-primary-subtle text-primary ms-2"><?= (int) $tp['question_count'] ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Katalog Referensi Resmi -->
    <div>
        <h2 class="h5 fw-bold mb-3"><i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Daftar Referensi &amp; Dasar Hukum Sumber Soal</h2>
        <div class="row g-3">
            <?php foreach ($references as $ref): ?>
                <div class="col-lg-6">
                    <div class="card card-casn p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge bg-primary-subtle text-primary"><?= esc($ref['ref_type']) ?></span>
                            <span class="small text-muted"><?= esc($ref['issuer']) ?> &bull; <strong><?= esc($ref['year']) ?></strong></span>
                        </div>
                        <h3 class="h6 fw-bold mb-2"><?= esc($ref['title']) ?></h3>
                        <p class="small text-muted mb-3"><?= esc($ref['summary']) ?></p>
                        <?php if (! empty($ref['points'])): ?>
                            <ul class="small ps-3 mb-3 text-secondary">
                                <?php foreach ($ref['points'] as $pt): ?>
                                    <li class="mb-1"><?= esc($pt) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if (! empty($ref['url'])): ?>
                            <div class="mt-auto">
                                <a href="<?= esc($ref['url']) ?>" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-decoration-none">
                                    Kunjungi Portal Rujukan <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

