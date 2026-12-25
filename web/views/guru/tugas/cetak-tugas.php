<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nilai Tugas</title>
    <link href="<?= e(url('/assets/cbt')) ?>/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <h2 class="text-center">NILAI TUGAS</h2>
    <hr>
    <table cellpadding="3">
        <tr>
            <td>Tugas</td>
            <td> : <?= e($tugas->nama_tugas) ?></td>
        </tr>
        <tr>
            <td>Mapel</td>
            <td> : <?= e($tugas->mapel->nama_mapel) ?></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td> : <?= e($tugas->kelas->nama_kelas) ?></td>
        </tr>
    </table>
    <table class="table table-bordered text-nowrap mt-3">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Status</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($tugas_siswa as $ts): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                <?php if ($ts->date_send === null): ?>
                    <tr>
                        <td><?= e($loop->iteration) ?></td>
                        <td>
                            <?= e($ts->siswa->nama_siswa) ?>
                        </td>
                        <td colspan="3">Belum dikerjakan</td>
                    </tr>
                <?php endif; ?>
                <?php if ($ts->date_send !== null): ?>
                    <tr>
                        <td><?= e($loop->iteration) ?></td>
                        <td>
                            <?= e($ts->siswa->nama_siswa) ?>
                        </td>
                        <td><?= e(($ts->is_telat == '1') ? 'Terlambat' : 'sukses') ?></td>
                        <td><?= e(($ts->nilai === null) ? 'Belum Dinilai' : $ts->nilai) ?></td>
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