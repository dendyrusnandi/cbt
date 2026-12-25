<table>
    <thead>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>Gender</th>
            <th>Kelas</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($siswa as $s): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
            <tr>
                <td><?= e($loop->iteration) ?></td>
                <td><?= e($s->nis) ?></td>
                <td><?= e($s->nama_siswa) ?></td>
                <td><?= e($s->gender) ?></td>
                <td><?= e($s->kelas->nama_kelas) ?></td>
                <td><?= e($s->email) ?></td>
            </tr>
        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
    </tbody>
</table>
