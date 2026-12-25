<?php $this->extend('template.main'); ?>
<?php $this->section('content'); ?>
    <?php $this->includeView('template.navbar.guru'); ?>
    <?php
        $hasCampuranEssay = ujian_has_campuran_essay($ujian);
        $skorSiswa = hitung_skor_campuran($ujian, $ujian_siswa);
    ?>

    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading d-flex flex-wrap justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><?= e($ujian->nama) ?></h6>
                                <div>Nama Siswa : <strong><?= e($siswa->nama_siswa) ?></strong></div>
                                <div class="mt-1" style="font-size:13px;">
                                    Benar: <span class="badge badge-success"><?= e($skorSiswa['benar']) ?></span>
                                    Salah: <span class="badge badge-danger"><?= e($skorSiswa['salah']) ?></span>
                                    Tidak Dijawab: <span class="badge badge-light"><?= e($skorSiswa['tidak_dijawab']) ?></span>
                                    <?php if ($hasCampuranEssay): ?>
                                        | Skor Essai: <span class="badge badge-secondary"><?= e($skorSiswa['skor_essay']) ?> / <?= e($skorSiswa['bobot_essay']) ?></span>
                                    <?php endif; ?>
                                    | Nilai Akhir: <span class="badge badge-primary"><?= e($skorSiswa['nilai']) ?> / 100</span>
                                </div>
                            </div>
                            <?php if ($hasCampuranEssay): ?>
                                <div class="mt-2 mt-md-0">
                                    <button type="button" class="btn btn-dark btn-sm btn-ai-grade-one" data-siswa-id="<?= e($siswa->id) ?>" data-nama="<?= e($siswa->nama_siswa) ?>">
                                        <span data-feather="cpu"></span> Nilai Essai Siswa (AI)
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="widget-content">
                            <div class="table-responsive mt-2">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center">
                                            <th>No</th>
                                            <th>Tipe</th>
                                            <th>Kunci Jawaban</th>
                                            <th>Jawaban Siswa</th>
                                            <th>Status / Nilai</th>
                                            <th>Ragu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian_siswa as $us): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                            <?php
                                                $tipe = (int) ($us->detailujian->tipe_soal ?? 1);
                                                $tipeLabel = match ($tipe) {
                                                    1 => 'PG',
                                                    11 => 'Multi PG',
                                                    12 => 'Benar/Salah',
                                                    13 => 'Mencocokan',
                                                    15 => 'Essai',
                                                    default => 'PG',
                                                };
                                                $_cekDijawab = strlen((string)($us->jawaban ?? '')) / 2;
                                                $_tidakDijawab = ($us->detailujian->bobot ?: 1) - $_cekDijawab;
                                                $_salah = $_cekDijawab - ($us->benar ?: 0);
                                            ?>
                                            <tr class="<?= $tipe === 15 ? '' : 'text-center' ?>">
                                                <td class="text-center"><?= e($loop->iteration) ?></td>
                                                <td class="text-center"><span class="badge badge-light" style="border:1px solid #cbd5e1; color:#334155;"><?= e($tipeLabel) ?></span></td>
                                                <td>
                                                    <?php
                                                        if ($tipe === 13) {
                                                            $pg_1_lines = explode("\n", trim($us->detailujian->pg_1));
                                                            foreach ($pg_1_lines as $line) {
                                                                if (trim($line) == '') continue;
                                                                $parts = explode(strpos($line, "\x01") !== false ? "\x01" : " ", $line);
                                                                $_soal = substr($parts[0], 3);
                                                                $_jawaban = substr($parts[1] ?? '', 3);
                                                                echo e($_soal) . " &rarr; " . e($_jawaban) . "<br>";
                                                            }
                                                        } elseif ($tipe === 15) {
                                                            $kunci = trim((string) ($us->detailujian->jawaban ?? ''));
                                                            echo '<div style="max-width:260px; white-space:pre-wrap; font-size:13px;">' . ($kunci !== '' ? e($kunci) : '<span class="text-muted font-italic">(Tidak ada kunci)</span>') . '</div>';
                                                        } else {
                                                            echo e($us->detailujian->jawaban);
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        if ($tipe === 13) {
                                                            $jawaban_siswa = [];
                                                            $pg_1_answer = [];
                                                            $pg_1_lines = explode("\n", trim($us->detailujian->pg_1));
                                                            foreach ($pg_1_lines as $line) {
                                                                if (trim($line) == '') continue;
                                                                $parts = explode(strpos($line, "\x01") !== false ? "\x01" : " ", $line);
                                                                $pg_1_answer[substr($parts[1] ?? '', 0, 1)] = substr($parts[1] ?? '', 3);
                                                            }
                                                            $pg_1_answer['0'] = 'TIDAK DIJAWAB';

                                                            $pg_2_lines = explode("\n", trim($us->detailujian->pg_2));
                                                            foreach ($pg_2_lines as $line) {
                                                                if (trim($line) == '') continue;
                                                                $pg_1_answer[substr($line, 0, 1)] = substr($line, 3);
                                                            }

                                                            if (!empty($us->jawaban)) {
                                                                for ($i = 0; $i < strlen((string)($us->jawaban ?? '')) - 1; $i += 2) {
                                                                    $jawaban_siswa[substr($us->jawaban, $i, 1)] = substr($us->jawaban, $i + 1, 1);
                                                                }
                                                            }

                                                            foreach ($pg_1_lines as $line) {
                                                                if (trim($line) == '') continue;
                                                                $parts = explode(strpos($line, "\x01") !== false ? "\x01" : " ", $line);
                                                                $_soal = substr($parts[0], 3);
                                                                $ansKey = substr($parts[1] ?? '', 0, 1);
                                                                if (isset($jawaban_siswa[$ansKey])) {
                                                                    $picked = $pg_1_answer[$jawaban_siswa[$ansKey]] ?? $jawaban_siswa[$ansKey];
                                                                    if ($ansKey == $jawaban_siswa[$ansKey]) {
                                                                        echo '<span>' . e($_soal) . ' &rarr; ' . e($picked) . ' (&#10003;)</span><br>';
                                                                    } else {
                                                                        echo '<span class="text-danger">' . e($_soal) . ' &rarr; ' . e($picked) . ' (x)</span><br>';
                                                                    }
                                                                } else {
                                                                    echo '<span class="text-secondary">' . e($_soal) . ' &rarr; (tidak dijawab)</span><br>';
                                                                }
                                                            }
                                                        } elseif ($tipe === 15) {
                                                            $jwb = trim((string) ($us->jawaban ?? ''));
                                                            echo '<div style="max-width:340px; white-space:pre-wrap; font-size:13px;">' . ($jwb !== '' ? e($jwb) : '<span class="text-muted font-italic">TIDAK DIJAWAB</span>') . '</div>';
                                                            if (!empty($us->catatan_ai)) {
                                                                echo '<div class="mt-2 p-2 rounded" style="background:#f1f5f9; border:1px solid #cbd5e1; font-size:12px; color:#334155;"><strong>Catatan AI:</strong> ' . e($us->catatan_ai) . '</div>';
                                                            }
                                                        } else {
                                                            echo e(($us->jawaban === null) ? 'TIDAK DIJAWAB' : $us->jawaban);
                                                        }
                                                    ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if ($tipe === 15): ?>
                                                        <?php $bobot = max(1, (int) ($us->detailujian->bobot ?: 10)); ?>
                                                        <div class="d-flex align-items-center justify-content-center" style="gap:6px;">
                                                            <input type="number" min="0" max="<?= e($bobot) ?>" class="form-control form-control-sm input-nilai-campuran-essay text-center" style="width:74px;" data-id="<?= e($us->id) ?>" data-bobot="<?= e($bobot) ?>" value="<?= e($us->nilai_essay ?? '') ?>" placeholder="0">
                                                            <span class="text-muted" style="font-size:12px;">/ <?= e($bobot) ?></span>
                                                        </div>
                                                        <small class="d-block mt-1 status-nilai-essay-<?= e($us->id) ?> text-muted">
                                                            <?= $us->nilai_essay === null ? 'Belum dinilai' : 'Tersimpan' ?>
                                                        </small>
                                                    <?php elseif ($tipe === 13): ?>
                                                        <?php if ($us->jawaban === null): ?> TIDAK DIJAWAB &nbsp;<?php endif; ?>
                                                        <?php if ($us->benar >= 1): ?> <?= e($us->benar) ?> BENAR &nbsp;<?php endif; ?>
                                                        <?php if ($_salah >= 1): ?> <?= e($_salah) ?> SALAH &nbsp;<?php endif; ?>
                                                        <?php if ($_tidakDijawab >= 1): ?> <?= e($_tidakDijawab) ?> TIDAK DIJAWAB <?php endif; ?>
                                                    <?php else: ?>
                                                        <?php if ($us->jawaban === null || $us->benar === null): ?>
                                                            <span class="badge badge-light">TIDAK DIJAWAB</span>
                                                        <?php elseif ((int) $us->benar === 1): ?>
                                                            <span class="badge badge-success">BENAR</span>
                                                        <?php else: ?>
                                                            <span class="badge badge-danger">SALAH</span>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <?= e(($us->ragu == null) ? 'TIDAK' : 'YA') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <a href="<?= e(url('/guru/ujian_campuran/' . $ujian->kode)) ?>" class="btn btn-danger btn-sm"><span data-feather="arrow-left-circle"></span> kembali</a>

        </div>
        <?php $this->includeView('template.footer'); ?>
    </div>
    <!--  END CONTENT AREA  -->
    <?= session('pesan') ?>
    <?php $this->includeView('error.ew-t-p-s'); ?>
    <?php if ($hasCampuranEssay): ?>
        <script>
            $(document).on('change', '.input-nilai-campuran-essay', function () {
                var $inp = $(this);
                var id = $inp.data('id');
                var maxBobot = parseInt($inp.data('bobot'), 10) || 100;
                var val = parseInt($inp.val(), 10);
                if (isNaN(val) || val < 0) val = 0;
                if (val > maxBobot) { val = maxBobot; $inp.val(maxBobot); }
                var $st = $('.status-nilai-essay-' + id);
                $st.text('Menyimpan...').removeClass('text-success text-danger').addClass('text-muted');
                $.ajax({
                    url: "<?= e(url('/guru/nilai_campuran_essay')) ?>",
                    type: "POST",
                    data: {
                        id: id,
                        nilai: val,
                        _token: "<?= e(csrf_token()) ?>"
                    },
                    success: function () {
                        $st.text('Tersimpan (' + val + '/' + maxBobot + ')').removeClass('text-muted text-danger').addClass('text-success');
                    },
                    error: function () {
                        $st.text('Gagal menyimpan').removeClass('text-muted text-success').addClass('text-danger');
                    }
                });
            });
        </script>
        <?php $this->includeView('proctor._ai_grade_modal'); ?>
    <?php endif; ?>
<?php $this->endSection(); ?>
