<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isEdit = $mode === 'edit';
$action = $isEdit ? site_url('admin/soal/update/' . $question['id']) : site_url('admin/soal/simpan');
$errors = session()->getFlashdata('errors') ?? [];
?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= $isEdit ? 'Edit Soal ' . esc($question['question_code']) : 'Tambah Soal Latihan Baru' ?></h1>
            <p class="text-muted small mb-0">Lengkapi pertanyaan, pilihan jawaban, bobot nilai, dan pembahasan.</p>
        </div>
        <a href="<?= site_url('admin/soal') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if (! empty($errors)): ?>
        <div class="alert alert-danger rounded-3 small">
            <div class="fw-bold mb-1">Periksa kembali isian formulir:</div>
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= $action ?>" enctype="multipart/form-data" class="card card-casn p-4">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori Ujian *</label>
                <select name="category_id" id="categorySelect" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $c): ?>
                        <?php $selCat = old('category_id', $question['category_id'] ?? ''); ?>
                        <option value="<?= (int) $c['id'] ?>"
                                data-scoring="<?= esc($c['scoring_type']) ?>"
                                <?= (string) $selCat === (string) $c['id'] ? 'selected' : '' ?>>
                            <?= esc($c['short_name']) ?> — <?= esc($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Sub-Materi / Kisi-Kisi *</label>
                <select name="topic_id" id="topicSelect" class="form-select" required>
                    <option value="">-- Pilih Sub-Materi --</option>
                    <?php foreach ($topics as $t): ?>
                        <?php $selTopic = old('topic_id', $question['topic_id'] ?? ''); ?>
                        <option value="<?= (int) $t['id'] ?>"
                                data-cat="<?= (int) $t['category_id'] ?>"
                                <?= (string) $selTopic === (string) $t['id'] ? 'selected' : '' ?>>
                            [<?= esc($t['category_short']) ?>] <?= esc($t['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Kode Soal *</label>
                <input type="text" name="question_code" class="form-control" required
                       placeholder="mis. TWK-021" value="<?= esc(old('question_code', $question['question_code'] ?? '')) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Kesulitan</label>
                <?php $selDiff = old('difficulty', $question['difficulty'] ?? 'sedang'); ?>
                <select name="difficulty" class="form-select">
                    <option value="mudah" <?= $selDiff === 'mudah' ? 'selected' : '' ?>>Mudah</option>
                    <option value="sedang" <?= $selDiff === 'sedang' ? 'selected' : '' ?>>Sedang</option>
                    <option value="sulit" <?= $selDiff === 'sulit' ? 'selected' : '' ?>>Sulit (HOTS)</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Teks Pertanyaan *</label>
                <textarea name="question_text" rows="4" class="form-control" required placeholder="Tuliskan narasi soal lengkap di sini..."><?= esc(old('question_text', $question['question_text'] ?? '')) ?></textarea>
                <div class="form-text">
                    <i class="bi bi-calculator me-1 text-primary"></i>Mendukung rumus matematika <strong>KaTeX</strong>: apit dengan <code>$...$</code> (contoh: <code>$\frac{3}{4} + \sqrt{16} = 4,75$</code>).
                </div>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Gambar Soal (Opsional — cocok untuk TIU Figural / Grafik / Tabel)</label>
                <input type="file" name="question_image_file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.gif">
                <div class="form-text">Format JPG/PNG/WebP/GIF, maksimal 3 MB.</div>
                <?php if (! empty($question['question_image'])): ?>
                    <div class="mt-2 p-2 rounded-3 bg-light border d-inline-flex align-items-center gap-3">
                        <img src="<?= base_url($question['question_image']) ?>" alt="Preview" style="max-height:90px;" class="rounded">
                        <div class="form-check small">
                            <input class="form-check-input" type="checkbox" name="remove_question_image" value="1" id="rmQImg">
                            <label class="form-check-label text-danger fw-semibold" for="rmQImg">Hapus gambar ini</label>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Options A - E -->
            <?php
            $letters = ['A', 'B', 'C', 'D', 'E'];
            foreach ($letters as $l):
                $low = strtolower($l);
                $req = $l !== 'E';
            ?>
                <div class="col-md-10">
                    <label class="form-label small fw-semibold">Pilihan <?= $l ?> <?= $req ? '*' : '(Opsional untuk Wawancara 4 opsi)' ?></label>
                    <input type="text" name="option_<?= $low ?>" class="form-control" <?= $req ? 'required' : '' ?>
                           value="<?= esc(old('option_' . $low, $question['option_' . $low] ?? '')) ?>">
                </div>
                <div class="col-md-2 weighted-score-field">
                    <label class="form-label small fw-semibold">Skor <?= $l ?></label>
                    <input type="number" min="0" max="5" name="score_<?= $low ?>" class="form-control"
                           value="<?= esc(old('score_' . $low, $question['score_' . $low] ?? ($l === 'A' ? 5 : 1))) ?>">
                </div>
            <?php endforeach; ?>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kunci Jawaban Terbaik *</label>
                <?php $selKey = old('correct_option', $question['correct_option'] ?? 'A'); ?>
                <select name="correct_option" class="form-select" required>
                    <?php foreach ($letters as $l): ?>
                        <option value="<?= $l ?>" <?= $selKey === $l ? 'selected' : '' ?>>Opsi <?= $l ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text">Untuk kategori TKP/PPPK berbobot, kunci otomatis mengikuti opsi dengan skor tertinggi.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Sumber Referensi</label>
                <input type="text" name="source_reference" class="form-control"
                       placeholder="mis. KepmenPANRB 321/2024 - Kisi-kisi TWK"
                       value="<?= esc(old('source_reference', $question['source_reference'] ?? '')) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Tahun</label>
                <input type="text" name="year_tag" class="form-control"
                       value="<?= esc(old('year_tag', $question['year_tag'] ?? date('Y'))) ?>">
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Pembahasan Lengkap *</label>
                <textarea name="explanation" rows="4" class="form-control" required placeholder="Jelaskan alasan jawaban benar / uraian bobot nilai..."><?= esc(old('explanation', $question['explanation'] ?? '')) ?></textarea>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold d-block">Masukkan ke Paket Simulasi CAT (Opsional)</label>
                <div class="row g-2">
                    <?php foreach ($packages as $pkg): ?>
                        <?php $checked = in_array((int) $pkg['id'], $selectedPackages, true); ?>
                        <div class="col-md-6">
                            <div class="form-check bg-light rounded-3 p-2 ps-4 border">
                                <input class="form-check-input" type="checkbox" name="package_ids[]" value="<?= (int) $pkg['id'] ?>"
                                       id="pkg-<?= (int) $pkg['id'] ?>" <?= $checked ? 'checked' : '' ?>>
                                <label class="form-check-label small fw-medium" for="pkg-<?= (int) $pkg['id'] ?>">
                                    <?= esc($pkg['title']) ?>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-12 pt-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-semibold px-4">
                    <i class="bi bi-save me-1"></i><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Soal Baru' ?>
                </button>
                <a href="<?= site_url('admin/soal') ?>" class="btn btn-light">Batal</a>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const catSelect = document.getElementById('categorySelect');
const topicSelect = document.getElementById('topicSelect');
const weightedFields = document.querySelectorAll('.weighted-score-field');

function refreshFormByCategory() {
    const selectedOpt = catSelect.options[catSelect.selectedIndex];
    const catId = catSelect.value;
    const scoring = selectedOpt ? selectedOpt.dataset.scoring : 'fixed';

    // Filter topics matching category
    Array.from(topicSelect.options).forEach(opt => {
        if (!opt.value) return;
        const match = !catId || opt.dataset.cat === catId;
        opt.hidden = !match;
        if (!match && opt.selected) {
            topicSelect.value = '';
        }
    });

    // Show/hide weighted score inputs
    const isWeighted = scoring && scoring !== 'fixed';
    weightedFields.forEach(el => {
        el.classList.toggle('d-none', !isWeighted);
    });
}

catSelect.addEventListener('change', refreshFormByCategory);
refreshFormByCategory();
</script>
<?= $this->endSection() ?>

