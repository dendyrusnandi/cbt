<?php if ($waktu_ujian && $waktu_ujian->selesai === null): ?>
<style>
    .cbt-guard-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #e0e6ed;
        border-radius: 8px;
        padding: 10px 16px;
        margin-bottom: 14px;
        font-size: 13px;
        color: #334155;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
    }
    .cbt-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-right: 6px;
        vertical-align: middle;
    }
    .cbt-dot-online { background: #16a34a; }
    .cbt-dot-saving { background: #d97706; }
    .cbt-dot-offline { background: #dc2626; }
    .cbt-viol-pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 4px;
        background: #f1f5f9;
        color: #334155;
        font-weight: 600;
        font-size: 12px;
    }
    .cbt-viol-pill.cbt-viol-warn {
        background: #fef2f2;
        color: #dc2626;
    }
    #cbt-fs-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.92);
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .cbt-fs-box {
        background: #ffffff;
        max-width: 460px;
        width: 100%;
        border-radius: 10px;
        padding: 28px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
    }
</style>

<div class="cbt-guard-bar">
    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
        <div id="cbt-conn-indicator">
            <span class="cbt-dot cbt-dot-online"></span> Online &middot; Semua jawaban tersimpan
        </div>
        <button type="button" id="cbt-btn-sync-now" class="btn btn-sm btn-outline-primary" style="display:none; font-size:11.5px; padding:2px 9px;">
            Sinkronkan Sekarang
        </button>
    </div>
    <div class="d-flex align-items-center" style="gap: 8px;">
        <span id="cbt-violation-indicator" class="cbt-viol-pill <?= ((int)($waktu_ujian->pelanggaran_count ?? 0) > 0) ? 'cbt-viol-warn' : '' ?>">
            Pelanggaran: <?= (int) ($waktu_ujian->pelanggaran_count ?? 0) ?><?= ((int)($ujian->max_pelanggaran ?? 3) > 0) ? ' / ' . (int)($ujian->max_pelanggaran ?? 3) : '' ?>
        </span>
        <?php if ((int) ($ujian->fullscreen_mode ?? 1) === 1): ?>
            <button type="button" id="cbt-btn-fs-toggle" class="btn btn-sm btn-outline-secondary" style="font-size:12px; padding:3px 10px;">
                Layar Penuh
            </button>
        <?php endif; ?>
    </div>
</div>

<?php if ((int) ($ujian->fullscreen_mode ?? 1) === 1): ?>
<div id="cbt-fs-overlay">
    <div class="cbt-fs-box">
        <h5 style="font-weight:700; color:#1e293b; margin-bottom:10px;">Mode Layar Penuh Wajib Aktif</h5>
        <p id="cbt-fs-msg" style="font-size:13.5px; color:#475569; margin-bottom:18px;">
            Ujian ini menggunakan Mode Layar Penuh (Fullscreen) dan pengawasan otomatis. Copy-paste, klik kanan, serta berpindah tab diblokir dan dicatat ke log pengawas.
        </p>
        <button type="button" id="cbt-btn-enter-fs" class="btn btn-primary btn-block" style="font-weight:600;">
            Masuk Mode Layar Penuh &amp; Lanjutkan Ujian
        </button>
    </div>
</div>
<?php endif; ?>

<script src="<?= e(url('/assets/ew/js/cbt-exam-guard.js?v=2')) ?>"></script>
<script>
    $(document).ready(function () {
        CbtExamGuard.init({
            kode: "<?= e($ujian->kode) ?>",
            siswaId: <?= (int) session()->get('id') ?>,
            csrf: "<?= e(csrf_token()) ?>",
            logUrl: "<?= e(url('/siswa/proctor_log')) ?>",
            heartbeatUrl: "<?= e(url('/siswa/heartbeat')) ?>",
            syncUrl: "<?= e(url('/siswa/sync_ujian')) ?>",
            waktuBerakhir: "<?= e($waktu_ujian->waktu_berakhir) ?>",
            fullscreenMode: <?= (int) ($ujian->fullscreen_mode ?? 1) ?>,
            pelanggaranCount: <?= (int) ($waktu_ujian->pelanggaran_count ?? 0) ?>,
            maxPelanggaran: <?= (int) ($ujian->max_pelanggaran ?? 3) ?>,
            formSelector: "#examwizard-question"
        });
    });
</script>
<?php endif; ?>
