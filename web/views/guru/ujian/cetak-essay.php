<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nilai Ujian</title>
    <link href="<?= e(url('/assets/cbt')) ?>/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <h2 class="text-center">NILAI UJIAN</h2>
    <hr>
    <table cellpadding="3">
        <tr>
            <td>Ujian</td>
            <td> : <?= e($ujian->nama) ?> | <?= e(($ujian->jenis == 14) ? 'Soal Objektif' : 'Soal Subjektif') ?></td>
        </tr>
        <tr>
            <td>Mapel</td>
            <td> : <?= e($ujian->mapel->nama_mapel) ?></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td> : <?= e($ujian->kelas->nama_kelas) ?></td>
        </tr>
        <tr>
            <td>Total Soal</td>
            <td> : <?= e($ujian->detailessay->count()) ?> soal</td>
        </tr>
    </table>
    <table class="table table-bordered text-nowrap mt-3">
        <thead>
            <tr class="text-center">
                <th>Nama Siswa</th>
                <th>Soal Dijawab</th>
                <th>Tidak dijawab</th>
                <th>Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian->waktuujian as $s): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                <?php if ($s->selesai == null): ?>
                    <tr class="text-center">
                        <td><?= e($s->siswa->nama_siswa) ?></td>
                        <td colspan="3">Belum Mengerjakan Ujian</td>
                    </tr>
                <?php else: ?>
                    <tr class="text-center">
                        <?php
                            $soalDijawab = 0;
                            $tidakDijawab = 0;
                        ?>
                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($s->essaysiswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                            <?php if ($soal->kode == $ujian->kode): ?>
                                <?php if ($soal->jawaban === null): ?>
                                    <?php $tidakDijawab++ ?>
                                <?php endif; ?>
                                <?php if ($soal->jawaban !== null): ?>
                                    <?php $soalDijawab++ ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                        <td><?= e($s->siswa->nama_siswa) ?></td>
                        <td><?= e($soalDijawab) ?></td>
                        <td><?= e($tidakDijawab) ?></td>
                        <td><?= e($s->essaysiswa->sum('nilai')) ?></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
        </tbody>
    </table>
    <script>
        window.print();
    </script>
</body>
</html>