<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <span class="badge bg-success-subtle text-success fw-semibold mb-1">Admin Bulk Importer</span>
            <h1 class="h3 fw-bold mb-1">Import Bank Soal Massal (CSV / Excel)</h1>
            <p class="text-muted small mb-0">Tambahkan 100–500+ soal sekaligus lengkap dengan opsi A–E, bobot skor TKP/PPPK, dan pembahasan.</p>
        </div>
        <a href="<?= site_url('admin/soal') ?>" class="btn btn-outline-secondary btn-sm fw-semibold">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Bank Soal
        </a>
    </div>

    <?php if (is_array($report)): ?>
        <div class="card card-casn p-4 mb-4 border-start border-4 border-success">
            <h2 class="h5 fw-bold text-success mb-2">
                <i class="bi bi-check2-circle me-2"></i>Laporan Hasil Import: <?= esc($report['filename']) ?>
            </h2>
            <div class="row g-2 text-center mb-3">
                <div class="col-6 col-md-3">
                    <div class="p-2 rounded-3 bg-light border">
                        <div class="small text-muted">Total Baris</div>
                        <div class="fs-4 fw-bold"><?= (int) $report['total'] ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 rounded-3 bg-success-subtle text-success">
                        <div class="small">Berhasil Ditambah</div>
                        <div class="fs-4 fw-bold"><?= (int) $report['inserted'] ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 rounded-3 bg-primary-subtle text-primary">
                        <div class="small">Diperbarui</div>
                        <div class="fs-4 fw-bold"><?= (int) $report['updated'] ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 rounded-3 bg-warning-subtle text-warning-emphasis">
                        <div class="small">Dilewati / Gagal</div>
                        <div class="fs-4 fw-bold"><?= (int) $report['skipped'] ?> / <?= count($report['errors'] ?? []) ?></div>
                    </div>
                </div>
            </div>
            <?php if (! empty($report['errors'])): ?>
                <div class="alert alert-danger small mb-0">
                    <div class="fw-bold mb-1">Detail Baris yang Gagal Diimport:</div>
                    <ul class="mb-0 ps-3">
                        <?php foreach ($report['errors'] as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-casn p-4 h-100">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-cloud-upload text-primary me-2"></i>Unggah File Bank Soal</h2>

                <div class="alert alert-primary border-0 rounded-3 small mb-4">
                    <div class="fw-bold mb-2"><i class="bi bi-download me-1"></i>Langkah 1 — Unduh Template Siap Pakai</div>
                    <p class="mb-2">Template sudah berisi contoh format soal TWK (benar +5), TIU, dan TKP (bobot 1–5). Anda dapat langsung mengisi ratusan baris lalu mengunggahnya di sini.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= site_url('admin/soal/template-xlsx') ?>" class="btn btn-success btn-sm fw-semibold">
                            <i class="bi bi-file-earmark-excel-fill me-1"></i>Unduh Template Excel (.xlsx)
                        </a>
                        <a href="<?= site_url('admin/soal/template-csv') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                            <i class="bi bi-filetype-csv me-1"></i>Unduh Template CSV (.csv)
                        </a>
                    </div>
                </div>

                <form method="post" action="<?= site_url('admin/soal/import') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilih File CSV atau Excel (.xlsx) *</label>
                        <input type="file" name="import_file" class="form-control" accept=".csv,.xlsx" required>
                        <div class="form-text">Maksimal 10 MB. Mendukung delimiter koma (<code>,</code>), titik koma (<code>;</code>), serta workbook Excel <code>.xlsx</code>.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jika Kode Soal (<code>question_code</code>) Sudah Ada di Database:</label>
                        <div class="d-flex flex-wrap gap-3 small">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="duplicate_mode" id="dupSkip" value="skip" checked>
                                <label class="form-check-label" for="dupSkip">Lewati (Jangan timpa soal lama)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="duplicate_mode" id="dupUpdate" value="update">
                                <label class="form-check-label" for="dupUpdate">Perbarui / Timpa soal lama</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Otomatis Masukkan ke Paket Tryout (Opsional)</label>
                        <div class="border rounded-3 p-3 bg-light" style="max-height:175px; overflow-y:auto;">
                            <?php foreach ($packages as $pkg): ?>
                                <div class="form-check small">
                                    <input class="form-check-input" type="checkbox" name="package_ids[]" value="<?= (int) $pkg['id'] ?>" id="impPkg<?= (int) $pkg['id'] ?>">
                                    <label class="form-check-label" for="impPkg<?= (int) $pkg['id'] ?>">
                                        <strong>[<?= esc($pkg['exam_group']) ?>]</strong> <?= esc($pkg['title']) ?>
                                        <span class="text-muted">(slug: <code><?= esc($pkg['slug']) ?></code>)</span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary fw-semibold px-4">
                        <i class="bi bi-upload me-1"></i>Mulai Proses Import Soal
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-casn p-4 mb-4">
                <h2 class="h6 fw-bold mb-2"><i class="bi bi-info-circle text-info me-2"></i>Panduan Kolom &amp; Kode Kategori</h2>
                <ul class="small text-muted ps-3 mb-3 d-flex flex-column gap-1">
                    <li><code>category_code</code>: wajib diisi kode kategori resmi di bawah.</li>
                    <li><code>topic_slug</code> / <code>topic_name</code>: jika sub-materi belum ada, sistem otomatis membuatnya!</li>
                    <li><code>question_code</code>: boleh dikosongkan agar dibuat otomatis.</li>
                    <li><code>score_a</code>..<code>score_e</code>: untuk TWK/TIU/SKB boleh dikosongkan (otomatis +5 pada <code>correct_option</code>). Untuk TKP/PPPK wajib diisi bobot (1–5 / 1–4).</li>
                    <li><code>package_slugs</code>: opsional, pisahkan dengan koma jika ingin menaruh tiap baris ke paket berbeda.</li>
                </ul>

                <div class="small fw-bold mb-1">Kode Kategori Tersedia:</div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Tipe Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $c): ?>
                                <tr>
                                    <td><code><?= esc($c['code']) ?></code></td>
                                    <td><?= esc($c['short_name']) ?></td>
                                    <td><?= esc($c['scoring_type'] === 'fixed' ? 'Benar +5' : 'Berbobot') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

