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
            <td> : <?= e($ujian->detailujian->count()) ?> soal</td>
        </tr>
    </table>
    <?php $hasEssay = ujian_has_campuran_essay($ujian); ?>
    <table class="table table-bordered text-nowrap mt-3">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Benar</th>
                <th>Salah</th>
                <th>Tidak Dijawab</th>
                <?php if ($hasEssay): ?>
                    <th>Skor Essai</th>
                <?php endif; ?>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian->waktuujian as $s): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                <?php if ($s->selesai == null): ?>
                    <tr class="text-center">
                        <td><?= e($loop->iteration) ?></td>
                        <td><?= e($s->siswa->nama_siswa) ?></td>
                        <td colspan="<?= $hasEssay ? 5 : 4 ?>">Belum Mengerjakan Ujian</td>
                    </tr>
                <?php else: ?>
                    <?php $skor = hitung_skor_campuran($ujian, $s->pgsiswa); ?>
                    <tr class="text-center">
                        <td><?= e($loop->iteration) ?></td>
                        <td><?= e($s->siswa->nama_siswa) ?></td>
                        <td><?= e($skor['benar']) ?></td>
                        <td><?= e($skor['salah']) ?></td>
                        <td><?= e($skor['tidak_dijawab']) ?></td>
                        <?php if ($hasEssay): ?>
                            <td><?= e($skor['skor_essay']) ?> / <?= e($skor['bobot_essay']) ?></td>
                        <?php endif; ?>
                        <td><?= e($skor['nilai']) ?></td>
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