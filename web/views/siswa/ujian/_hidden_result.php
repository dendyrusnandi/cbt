<div class="row">
    <div class="col-lg-12">
        <div class="widget shadow p-4 bg-white text-center" style="border-radius: 8px; border: 1px solid #e0e6ed;">
            <div class="mb-3" style="color: #1b55e2;">
                <span data-feather="check-circle" style="width: 48px; height: 48px;"></span>
            </div>
            <h5 style="font-weight: 700; color: #1e293b;">Ujian Telah Diselesaikan</h5>
            <p class="text-muted mb-3" style="max-width: 520px; margin: 0 auto;">
                Jawaban Anda untuk ujian <strong><?= e($ujian->nama) ?></strong> telah tersimpan dengan aman.
                Nilai dan pembahasan ujian saat ini <strong>disembunyikan oleh Guru / Pengawas</strong>.
            </p>
            <a href="<?= e(url('/siswa/ujian')) ?>" class="btn btn-primary btn-sm mt-2">
                Kembali ke Daftar Ujian
            </a>
        </div>
    </div>
</div>
