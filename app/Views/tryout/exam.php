<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$totalQ = count($questions);
$savedState = [];
foreach ($questions as $q) {
    $qId = (int) $q['id'];
    $ans = $answers[$qId] ?? null;
    $savedState[$qId] = [
        'selected' => $ans['selected_option'] ?? null,
        'flagged'  => ! empty($ans['is_flagged']),
    ];
}
?>
<!-- Sticky CAT Exam Header -->
<div class="bg-white border-bottom shadow-sm py-2 sticky-top" style="top:56px; z-index:1010;">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="fw-bold text-primary small text-uppercase">Simulasi CAT BKN</div>
                <div class="fw-bold"><?= esc($attempt['package_title']) ?></div>
            </div>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <div class="d-none d-lg-block text-end small">
                    <div class="text-muted">Peserta</div>
                    <div class="fw-semibold"><?= esc($attempt['participant_name']) ?></div>
                </div>
                <span id="tabSwitchBadge" class="badge <?= (int) ($attempt['tab_switch_count'] ?? 0) > 0 ? 'bg-warning text-dark' : 'bg-light text-muted border' ?> py-2 px-2" title="Jumlah terdeteksi pindah tab/jendela">
                    <i class="bi bi-eye-fill me-1"></i>Pindah Tab: <strong id="tabSwitchNum"><?= (int) ($attempt['tab_switch_count'] ?? 0) ?></strong>
                </span>
                <div class="btn-group btn-group-sm d-none d-sm-inline-flex" role="group" title="Atur ukuran huruf soal">
                    <button type="button" id="fontDecBtn" class="btn btn-outline-secondary fw-bold">A-</button>
                    <button type="button" id="fontResetBtn" class="btn btn-outline-secondary">A</button>
                    <button type="button" id="fontIncBtn" class="btn btn-outline-secondary fw-bold">A+</button>
                </div>
                <button type="button" id="fullscreenBtn" class="btn btn-outline-secondary btn-sm d-none d-sm-inline-flex align-items-center" title="Mode Layar Penuh">
                    <i class="bi bi-arrows-fullscreen"></i>
                </button>
                <div id="timerBox" class="cat-timer-box badge bg-dark fs-6 px-3 py-2 rounded-3">
                    <i class="bi bi-clock me-1"></i><span id="countdownText">--:--</span>
                </div>
                <button type="button" class="btn btn-danger btn-sm fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#finishModal">
                    <i class="bi bi-flag-fill me-1"></i>Selesai
                </button>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        <!-- Main Question Area -->
        <div class="col-lg-8">
            <?php foreach ($questions as $index => $q): ?>
                <?php
                $qId   = (int) $q['id'];
                $state = $savedState[$qId];
                $opts  = [
                    'A' => $q['option_a'],
                    'B' => $q['option_b'],
                    'C' => $q['option_c'],
                    'D' => $q['option_d'],
                ];
                if (! empty($q['option_e'])) {
                    $opts['E'] = $q['option_e'];
                }
                ?>
                <div class="card card-casn p-4 question-slide <?= $index === 0 ? '' : 'd-none' ?>"
                     data-index="<?= $index ?>"
                     data-qid="<?= $qId ?>">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge bg-primary px-3 py-2">Soal No. <?= $index + 1 ?> / <?= $totalQ ?></span>
                            <span class="badge badge-soft-<?= esc($q['badge_color']) ?> px-3 py-2"><?= esc($q['category_short']) ?></span>
                            <span class="badge bg-light text-dark border"><?= esc($q['topic_name']) ?></span>
                        </div>
                        <span class="small text-muted save-status-badge">
                            <i class="bi bi-cloud-check text-success me-1"></i>Tersimpan otomatis
                        </span>
                    </div>

                    <div class="cat-question-body fs-6 lh-lg mb-3">
                        <?= format_question_text($q['question_text']) ?>
                    </div>

                    <?php if (! empty($q['question_image'])): ?>
                        <div class="mb-3 text-center">
                            <img src="<?= base_url($q['question_image']) ?>" alt="Gambar Soal" class="img-fluid rounded-3 border" style="max-height:320px;">
                        </div>
                    <?php endif; ?>

                    <?php if (! empty($q['question_svg'])): ?>
                        <div class="mb-3 text-center">
                            <?= sanitize_svg($q['question_svg']) ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex flex-column gap-2 mb-4">
                        <?php foreach ($opts as $letter => $optText): ?>
                            <div class="d-flex align-items-stretch gap-1">
                                <button type="button"
                                        class="option-btn cat-opt-btn flex-grow-1 <?= $state['selected'] === $letter ? 'selected' : '' ?>"
                                        data-qid="<?= $qId ?>"
                                        data-index="<?= $index ?>"
                                        data-option="<?= $letter ?>">
                                    <span class="option-letter"><?= $letter ?></span>
                                    <span class="flex-grow-1 cat-option-text"><?= format_question_text($optText) ?></span>
                                </button>
                                <button type="button"
                                        class="btn btn-outline-secondary btn-sm px-2 opt-eliminate-btn"
                                        title="Coret / eliminasi opsi ini"
                                        aria-label="Eliminasi opsi <?= $letter ?>">
                                    <i class="bi bi-type-strikethrough"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
                        <button type="button"
                                class="btn btn-outline-secondary btn-prev"
                                <?= $index === 0 ? 'disabled' : '' ?>>
                            <i class="bi bi-arrow-left me-1"></i>Sebelumnya
                        </button>

                        <button type="button"
                                class="btn <?= $state['flagged'] ? 'btn-warning text-dark' : 'btn-outline-warning' ?> fw-semibold btn-flag"
                                data-qid="<?= $qId ?>"
                                data-index="<?= $index ?>">
                            <i class="bi bi-bookmark-fill me-1"></i>
                            <span class="flag-label"><?= $state['flagged'] ? 'Ditandai Ragu-Ragu' : 'Tandai Ragu-Ragu' ?></span>
                        </button>

                        <?php if ($index < $totalQ - 1): ?>
                            <button type="button" class="btn btn-primary fw-semibold btn-next">
                                Simpan &amp; Lanjut <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#finishModal">
                                <i class="bi bi-check2-circle me-1"></i>Selesaikan Ujian
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- CAT Navigation Sidebar -->
        <div class="col-lg-4">
            <div class="card card-casn p-4 sticky-top" style="top:132px;">
                <h2 class="h6 fw-bold mb-3">
                    <i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>Navigasi Nomor Soal
                </h2>

                <div class="row g-2 text-center small mb-3">
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-success-subtle text-success">
                            <div class="fs-5 fw-bold" id="countAnswered">0</div>
                            <div style="font-size:0.72rem;">Dijawab</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-warning-subtle text-warning-emphasis">
                            <div class="fs-5 fw-bold" id="countFlagged">0</div>
                            <div style="font-size:0.72rem;">Ragu-ragu</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-light text-secondary border">
                            <div class="fs-5 fw-bold" id="countEmpty"><?= $totalQ ?></div>
                            <div style="font-size:0.72rem;">Belum</div>
                        </div>
                    </div>
                </div>

                <div class="cat-grid mb-3" style="max-height: 360px; overflow-y: auto; padding: 2px;">
                    <?php foreach ($questions as $index => $q): ?>
                        <?php
                        $qId = (int) $q['id'];
                        $st  = $savedState[$qId];
                        $cls = '';
                        if ($st['flagged']) {
                            $cls = 'flagged';
                        } elseif ($st['selected']) {
                            $cls = 'answered';
                        }
                        ?>
                        <button type="button"
                                class="cat-num-btn <?= $cls ?> <?= $index === 0 ? 'active-q' : '' ?>"
                                data-nav-index="<?= $index ?>"
                                data-qid="<?= $qId ?>">
                            <?= $index + 1 ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex flex-wrap gap-2 small text-muted mb-3">
                    <span><span class="badge bg-success">&nbsp;</span> Dijawab</span>
                    <span><span class="badge bg-warning">&nbsp;</span> Ragu-ragu</span>
                    <span><span class="badge bg-white border text-dark">&nbsp;</span> Belum</span>
                </div>

                <button type="button" class="btn btn-danger w-100 fw-semibold" data-bs-toggle="modal" data-bs-target="#finishModal">
                    <i class="bi bi-send-check me-1"></i>Selesai &amp; Lihat Nilai
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Finish Exam Confirmation Modal -->
<div class="modal fade" id="finishModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Konfirmasi Akhiri Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Apakah Anda yakin ingin mengakhiri simulasi CAT ini dan melihat hasil skor Anda?</p>
                <div class="alert alert-light border small mb-0">
                    <div>Soal terjawab: <strong id="modalAnsweredCount">0</strong> dari <strong><?= $totalQ ?></strong> soal</div>
                    <div>Soal belum dijawab: <strong id="modalEmptyCount"><?= $totalQ ?></strong> soal</div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kembali Mengerjakan</button>
                <form id="finishExamForm" method="post" action="<?= site_url('tryout/selesai/' . $attempt['attempt_token']) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger fw-semibold px-4">
                        <i class="bi bi-check-lg me-1"></i>Ya, Selesaikan Ujian
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Anti-Cheat Tab Switch Warning Modal -->
<div class="modal fade" id="tabWarningModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header bg-warning bg-opacity-25 border-0">
                <h5 class="modal-title fw-bold text-warning-emphasis">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Peringatan Anti-Curang CAT
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <p class="mb-2">Sistem mendeteksi Anda <strong>berpindah tab atau meninggalkan jendela ujian</strong> saat simulasi CAT berlangsung.</p>
                <div class="alert alert-warning py-2 mb-0">
                    Aktivitas ini otomatis tercatat ke database (<code>activity_logs</code>). Total terdeteksi: <strong id="modalTabCount">1</strong> kali.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-primary btn-sm fw-semibold px-4" data-bs-dismiss="modal">Kembali Fokus Mengerjakan</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
    const totalQuestions = <?= (int) $totalQ ?>;
    const saveUrl = '<?= site_url('tryout/simpan-jawaban/' . $attempt['attempt_token']) ?>';
    const violationUrl = '<?= site_url('tryout/catat-pelanggaran/' . $attempt['attempt_token']) ?>';
    let csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';
    let remaining = <?= (int) $remainingSeconds ?>;
    let currentIndex = 0;
    let isSubmittingExam = false;
    let tabSwitchCount = <?= (int) ($attempt['tab_switch_count'] ?? 0) ?>;
    let slideEnteredAt = Date.now();

    // Font Size Controls (A- / A / A+)
    let fontScale = parseFloat(localStorage.getItem('casnexam_cat_font') || '1') || 1;
    function applyFontScale() {
        fontScale = Math.max(0.85, Math.min(1.4, Math.round(fontScale * 100) / 100));
        document.querySelectorAll('.cat-question-body, .cat-option-text').forEach(el => {
            el.style.fontSize = fontScale + 'rem';
        });
        try { localStorage.setItem('casnexam_cat_font', String(fontScale)); } catch (_) {}
    }
    applyFontScale();
    document.getElementById('fontDecBtn')?.addEventListener('click', () => { fontScale -= 0.1; applyFontScale(); });
    document.getElementById('fontResetBtn')?.addEventListener('click', () => { fontScale = 1; applyFontScale(); });
    document.getElementById('fontIncBtn')?.addEventListener('click', () => { fontScale += 0.1; applyFontScale(); });

    // Strikethrough Option Elimination
    document.querySelectorAll('.opt-eliminate-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const optBtn = btn.previousElementSibling;
            if (!optBtn) return;
            const eliminated = optBtn.classList.toggle('option-eliminated');
            btn.classList.toggle('btn-secondary', eliminated);
            btn.classList.toggle('btn-outline-secondary', !eliminated);
        });
    });

    function flushSlideTime(index) {
        const now = Date.now();
        const delta = Math.floor((now - slideEnteredAt) / 1000);
        slideEnteredAt = now;
        if (delta >= 1 && slides[index]) {
            const qid = parseInt(slides[index].dataset.qid || '0', 10);
            if (qid > 0) {
                persistAnswer(qid, { time_spent_delta: delta }, slides[index]);
            }
        }
    }

    const finishFormEl = document.getElementById('finishExamForm');
    if (finishFormEl) {
        finishFormEl.addEventListener('submit', () => {
            isSubmittingExam = true;
            flushSlideTime(currentIndex);
        });
    }

    // Fullscreen Toggle
    const fsBtn = document.getElementById('fullscreenBtn');
    if (fsBtn) {
        fsBtn.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen?.().catch(() => {});
            } else {
                document.exitFullscreen?.().catch(() => {});
            }
        });
    }

    // Tab Switch / Visibility Detection
    let tabModalInstance = null;
    document.addEventListener('visibilitychange', async () => {
        if (document.hidden && !isSubmittingExam) {
            try {
                const body = { event_type: 'tab_switch' };
                body[csrfName] = csrfHash;
                const res = await fetch(violationUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfHash
                    },
                    body: JSON.stringify(body)
                });
                const data = await res.json();
                if (data.csrf_hash) csrfHash = data.csrf_hash;
                if (data.ok) {
                    tabSwitchCount = data.tab_switch_count;
                    const badge = document.getElementById('tabSwitchBadge');
                    const num = document.getElementById('tabSwitchNum');
                    const modalCount = document.getElementById('modalTabCount');
                    if (num) num.textContent = tabSwitchCount;
                    if (modalCount) modalCount.textContent = tabSwitchCount;
                    if (badge) {
                        badge.classList.remove('bg-light', 'text-muted', 'border');
                        badge.classList.add(tabSwitchCount >= 3 ? 'bg-danger' : 'bg-warning', tabSwitchCount >= 3 ? 'text-white' : 'text-dark');
                    }
                }
            } catch (_) {}
        } else if (!document.hidden && tabSwitchCount > 0 && !isSubmittingExam) {
            const modalEl = document.getElementById('tabWarningModal');
            if (modalEl && !modalEl.classList.contains('show')) {
                tabModalInstance = tabModalInstance || new bootstrap.Modal(modalEl);
                tabModalInstance.show();
            }
        }
    });

    const state = <?= json_encode($savedState) ?>;
    const slides = document.querySelectorAll('.question-slide');
    const navButtons = document.querySelectorAll('.cat-num-btn');

    function updateCounters() {
        let answered = 0, flagged = 0;
        Object.values(state).forEach(st => {
            if (st.selected) answered++;
            if (st.flagged) flagged++;
        });
        const empty = totalQuestions - answered;
        document.getElementById('countAnswered').textContent = answered;
        document.getElementById('countFlagged').textContent = flagged;
        document.getElementById('countEmpty').textContent = empty;
        document.getElementById('modalAnsweredCount').textContent = answered;
        document.getElementById('modalEmptyCount').textContent = empty;
    }

    function updateNavButton(index, qid) {
        const btn = document.querySelector(`.cat-num-btn[data-nav-index="${index}"]`);
        if (!btn) return;
        btn.classList.remove('answered', 'flagged');
        if (state[qid].flagged) {
            btn.classList.add('flagged');
        } else if (state[qid].selected) {
            btn.classList.add('answered');
        }
    }

    function goToSlide(index) {
        if (index < 0 || index >= totalQuestions || index === currentIndex) return;
        flushSlideTime(currentIndex);
        slides[currentIndex].classList.add('d-none');
        navButtons[currentIndex].classList.remove('active-q');
        currentIndex = index;
        slides[currentIndex].classList.remove('d-none');
        navButtons[currentIndex].classList.add('active-q');
        slideEnteredAt = Date.now();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    async function persistAnswer(qid, payload, slideEl) {
        const statusBadge = slideEl.querySelector('.save-status-badge');
        if (statusBadge) {
            statusBadge.innerHTML = '<i class="bi bi-arrow-repeat text-primary me-1"></i>Menyimpan...';
        }
        try {
            const body = { question_id: qid, ...payload };
            body[csrfName] = csrfHash;
            const res = await fetch(saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfHash
                },
                body: JSON.stringify(body)
            });
            const data = await res.json();
            if (data.csrf_hash) {
                csrfHash = data.csrf_hash;
                const finishInput = document.querySelector(`#finishExamForm input[name="${csrfName}"]`);
                if (finishInput) finishInput.value = csrfHash;
            }
            if (statusBadge) {
                statusBadge.innerHTML = '<i class="bi bi-cloud-check text-success me-1"></i>Tersimpan';
            }
        } catch (err) {
            if (statusBadge) {
                statusBadge.innerHTML = '<i class="bi bi-exclamation-circle text-danger me-1"></i>Gagal simpan (coba lagi)';
            }
        }
    }

    document.querySelectorAll('.cat-opt-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const qid = parseInt(btn.dataset.qid, 10);
            const idx = parseInt(btn.dataset.index, 10);
            const opt = btn.dataset.option;
            const slideEl = slides[idx];

            slideEl.querySelectorAll('.cat-opt-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');

            state[qid].selected = opt;
            updateNavButton(idx, qid);
            updateCounters();
            persistAnswer(qid, { selected_option: opt }, slideEl);
        });
    });

    document.querySelectorAll('.btn-flag').forEach(btn => {
        btn.addEventListener('click', () => {
            const qid = parseInt(btn.dataset.qid, 10);
            const idx = parseInt(btn.dataset.index, 10);
            const slideEl = slides[idx];
            const nextFlag = !state[qid].flagged;
            state[qid].flagged = nextFlag;

            btn.classList.toggle('btn-warning', nextFlag);
            btn.classList.toggle('text-dark', nextFlag);
            btn.classList.toggle('btn-outline-warning', !nextFlag);
            btn.querySelector('.flag-label').textContent = nextFlag ? 'Ditandai Ragu-Ragu' : 'Tandai Ragu-Ragu';

            updateNavButton(idx, qid);
            updateCounters();
            persistAnswer(qid, { is_flagged: nextFlag ? 1 : 0 }, slideEl);
        });
    });

    document.querySelectorAll('.btn-prev').forEach(b => b.addEventListener('click', () => goToSlide(currentIndex - 1)));
    document.querySelectorAll('.btn-next').forEach(b => b.addEventListener('click', () => goToSlide(currentIndex + 1)));
    navButtons.forEach(btn => btn.addEventListener('click', () => goToSlide(parseInt(btn.dataset.navIndex, 10))));

    // Countdown timer
    const timerBox = document.getElementById('timerBox');
    const countdownText = document.getElementById('countdownText');
    function tickTimer() {
        const hrs = Math.floor(remaining / 3600);
        const mins = Math.floor((remaining % 3600) / 60);
        const secs = remaining % 60;
        const formatted = (hrs > 0 ? String(hrs).padStart(2, '0') + ':' : '') +
            String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        countdownText.textContent = formatted;

        if (remaining <= 300) {
            timerBox.classList.remove('bg-dark');
            timerBox.classList.add('bg-danger');
        }

        if (remaining <= 0) {
            clearInterval(timerId);
            document.getElementById('finishExamForm').submit();
            return;
        }
        remaining--;
    }

    updateCounters();
    tickTimer();
    const timerId = setInterval(tickTimer, 1000);
})();
</script>
<?= $this->endSection() ?>

