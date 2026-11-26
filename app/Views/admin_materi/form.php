<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isEdit = $mode === 'edit';
$action = $isEdit ? site_url('admin/materi/update/' . $material['id']) : site_url('admin/materi/simpan');
$errors = session()->getFlashdata('errors') ?? [];
$takeawaysText = '';
if (! empty($material['key_takeaways'])) {
    $arr = json_decode((string) $material['key_takeaways'], true);
    if (is_array($arr)) {
        $takeawaysText = implode("\n", $arr);
    }
}
?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= $isEdit ? 'Edit Materi Belajar' : 'Tambah Materi Belajar Baru' ?></h1>
            <p class="text-muted small mb-0">Susun modul bacaan terstruktur beserta intisari dan sumber resminya.</p>
        </div>
        <a href="<?= site_url('admin/materi') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if (! empty($errors)): ?>
        <div class="alert alert-danger small rounded-3">
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $e): ?>
                    <li><?= esc($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= $action ?>" class="card card-casn p-4">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori Ujian *</label>
                <select name="category_id" id="matCatSelect" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $c): ?>
                        <?php $selC = old('category_id', $material['category_id'] ?? ''); ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (string) $selC === (string) $c['id'] ? 'selected' : '' ?>>
                            <?= esc($c['short_name']) ?> — <?= esc($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Sub-Materi / Kisi-Kisi (Opsional)</label>
                <select name="topic_id" id="matTopicSelect" class="form-select">
                    <option value="">-- Umum / Semua Sub-Materi --</option>
                    <?php foreach ($topics as $t): ?>
                        <?php $selT = old('topic_id', $material['topic_id'] ?? ''); ?>
                        <option value="<?= (int) $t['id'] ?>" data-cat="<?= (int) $t['category_id'] ?>" <?= (string) $selT === (string) $t['id'] ? 'selected' : '' ?>>
                            [<?= esc($t['category_short']) ?>] <?= esc($t['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Estimasi Baca (Mnt)</label>
                <input type="number" min="1" max="60" name="reading_minutes" class="form-control" value="<?= esc(old('reading_minutes', $material['reading_minutes'] ?? 6)) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Level</label>
                <?php $selD = old('difficulty', $material['difficulty'] ?? 'dasar'); ?>
                <select name="difficulty" class="form-select">
                    <option value="dasar" <?= $selD === 'dasar' ? 'selected' : '' ?>>Dasar</option>
                    <option value="menengah" <?= $selD === 'menengah' ? 'selected' : '' ?>>Menengah</option>
                    <option value="lanjutan" <?= $selD === 'lanjutan' ? 'selected' : '' ?>>Lanjutan</option>
                </select>
            </div>

            <div class="col-md-8">
                <label class="form-label small fw-semibold">Judul Materi *</label>
                <input type="text" name="title" class="form-control" required value="<?= esc(old('title', $material['title'] ?? '')) ?>" placeholder="Contoh: Rangkuman Pilar Negara & UUD 1945">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Slug URL (Kosongkan untuk otomatis)</label>
                <input type="text" name="slug" class="form-control" value="<?= esc(old('slug', $material['slug'] ?? '')) ?>" placeholder="otomatis-dari-judul">
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Ringkasan Singkat *</label>
                <textarea name="summary" rows="2" class="form-control" required placeholder="Deskripsi singkat materi yang tampil di halaman daftar..."><?= esc(old('summary', $material['summary'] ?? '')) ?></textarea>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Intisari / Poin Kunci (1 baris = 1 poin)</label>
                <textarea name="key_takeaways_text" rows="4" class="form-control" placeholder="Tulis poin-poin hafalan penting, satu poin per baris..."><?= esc(old('key_takeaways_text', $takeawaysText)) ?></textarea>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Isi Materi Lengkap (Mendukung HTML: &lt;h4&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;table&gt;, &lt;code&gt;) *</label>
                <textarea name="content_html" rows="10" class="form-control font-monospace small" required><?= esc(old('content_html', $material['content_html'] ?? '')) ?></textarea>
            </div>

            <div class="col-md-5">
                <label class="form-label small fw-semibold">Sumber Terpercaya *</label>
                <input type="text" name="source_name" class="form-control" required value="<?= esc(old('source_name', $material['source_name'] ?? '')) ?>" placeholder="Contoh: BKN RI & KepmenPANRB 321/2024">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">URL Rujukan (Opsional)</label>
                <input type="url" name="source_url" class="form-control" value="<?= esc(old('source_url', $material['source_url'] ?? '')) ?>" placeholder="https://...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status Publikasi</label>
                <?php $selPub = (string) old('is_published', isset($material) ? (string) $material['is_published'] : '1'); ?>
                <select name="is_published" class="form-select">
                    <option value="1" <?= $selPub === '1' ? 'selected' : '' ?>>Terbit (Tampil ke Peserta)</option>
                    <option value="0" <?= $selPub === '0' ? 'selected' : '' ?>>Draft (Hanya Admin)</option>
                </select>
            </div>

            <div class="col-12 pt-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-semibold px-4">
                    <i class="bi bi-save me-1"></i><?= $isEdit ? 'Simpan Perubahan' : 'Terbitkan Materi' ?>
                </button>
                <a href="<?= site_url('admin/materi') ?>" class="btn btn-light">Batal</a>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const cSel = document.getElementById('matCatSelect');
const tSel = document.getElementById('matTopicSelect');
function filterTopics() {
    const cid = cSel.value;
    Array.from(tSel.options).forEach(o => {
        if (!o.value) return;
        const ok = !cid || o.dataset.cat === cid;
        o.hidden = !ok;
        if (!ok && o.selected) tSel.value = '';
    });
}
cSel.addEventListener('change', filterTopics);
filterTopics();
</script>
<?= $this->endSection() ?>

