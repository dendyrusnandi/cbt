<?php

class BanksoalController
{
    private function editorPlugin(): string
    {
        return '
            <link href="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
            <script src="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
            <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
            <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
        ';
    }

    private function ewPlugin(): string
    {
        return '
            <link href="' . url('/assets') . '/ew/css/style.css" rel="stylesheet" type="text/css" />
            <script src="' . url('/assets') . '/ew/js/examwizard.js"></script>
        ';
    }

    private function baseMenu(): array
    {
        return ['menu' => 'bank_soal', 'expanded' => 'bank_soal'];
    }

    public function index()
    {
        return view('guru.bank-soal.index', [
            'title' => 'Data Bank Soal',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => BanksoalModel::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    // ==================== PG (jenis = 0) ====================

    public function create()
    {
        return view('guru.bank-soal.create', [
            'title' => 'Tambah Bank Soal Pilihan Ganda',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
        ]);
    }

    public function store(Request $request)
    {
        $kode = Str::random(30);
        $detail = [];
        $index = 0;
        foreach ((array) $request->soal as $soal) {
            $detail[] = [
                'kode' => $kode,
                'soal' => $soal,
                'pg_1' => 'A. ' . ($request->pg_1[$index] ?? ''),
                'pg_2' => 'B. ' . ($request->pg_2[$index] ?? ''),
                'pg_3' => 'C. ' . ($request->pg_3[$index] ?? ''),
                'pg_4' => 'D. ' . ($request->pg_4[$index] ?? ''),
                'pg_5' => 'E. ' . ($request->pg_5[$index] ?? ''),
                'jawaban' => $request->jawaban[$index] ?? '',
            ];
            $index++;
        }

        BanksoalModel::create([
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 0,
            'total_soal' => $index,
        ]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di simpan!', 'success'));
    }

    public function bank_pg_excel(Request $request)
    {
        $file = $request->file('excel');
        if (!$file instanceof UploadedFile) {
            return redirect('/guru/bank_soal/create')->with('pesan', swal_msg('Info!', 'tidak ada file yang di upload', 'info'));
        }
        $rows = ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName());
        if (empty($rows)) {
            return redirect('/guru/bank_soal/create')->with('pesan', swal_msg('Info!', 'tidak ada data di dalam file yang di upload', 'info'));
        }
        $kode = Str::random(30);
        $detail = [];
        foreach ($rows as $row) {
            if (trim((string) ($row['soal'] ?? '')) === '') continue;
            $detail[] = [
                'kode' => $kode,
                'soal' => $row['soal'],
                'pg_1' => 'A. ' . ($row['pg_1'] ?? ''),
                'pg_2' => 'B. ' . ($row['pg_2'] ?? ''),
                'pg_3' => 'C. ' . ($row['pg_3'] ?? ''),
                'pg_4' => 'D. ' . ($row['pg_4'] ?? ''),
                'pg_5' => 'E. ' . ($row['pg_5'] ?? ''),
                'jawaban' => $row['jawaban'] ?? '',
            ];
        }
        BanksoalModel::create([
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->e_nama,
            'jenis' => 0,
            'total_soal' => count($detail),
        ]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di simpan!', 'success'));
    }

    public function show(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.show', [
            'title' => 'Detail Bank Soal Pilihan Ganda',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankpgModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function edit(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.edit', [
            'title' => 'Edit Bank Soal Pilihan Ganda',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankpgModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function update(Request $request, BanksoalModel $bank_soal)
    {
        $detail = [];
        $index = 0;
        foreach ((array) $request->soal as $soal) {
            $detail[] = [
                'kode' => $bank_soal->kode,
                'soal' => $soal,
                'pg_1' => 'A. ' . ($request->pg_1[$index] ?? ''),
                'pg_2' => 'B. ' . ($request->pg_2[$index] ?? ''),
                'pg_3' => 'C. ' . ($request->pg_3[$index] ?? ''),
                'pg_4' => 'D. ' . ($request->pg_4[$index] ?? ''),
                'pg_5' => 'E. ' . ($request->pg_5[$index] ?? ''),
                'jawaban' => $request->jawaban[$index] ?? '',
            ];
            $index++;
        }

        DetailbankpgModel::where('kode', $bank_soal->kode)->delete();
        BanksoalModel::where('kode', $bank_soal->kode)->update(['nama' => $request->nama, 'total_soal' => $index]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di edit!', 'success'));
    }

    // ==================== ESSAY (jenis = 1) ====================

    public function bank_soal_essay()
    {
        return view('guru.bank-soal.create-essay', [
            'title' => 'Tambah Bank Soal Subjektif',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
        ]);
    }

    public function bank_soal_essay_(Request $request)
    {
        $kode = Str::random(30);
        $detail = [];
        $index = 0;
        foreach ((array) $request->soal as $soal) {
            $detail[] = ['kode' => $kode, 'soal' => $soal];
            $index++;
        }

        BanksoalModel::create([
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 1,
            'total_soal' => $index,
        ]);
        if (!empty($detail)) DetailbankessayModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di simpan!', 'success'));
    }

    public function bank_essay_excel(Request $request)
    {
        $file = $request->file('excel');
        if (!$file instanceof UploadedFile) {
            return redirect('/guru/bank_soal_essay')->with('pesan', swal_msg('Info!', 'tidak ada file yang di upload', 'info'));
        }
        $rows = ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName());
        if (empty($rows)) {
            return redirect('/guru/bank_soal_essay')->with('pesan', swal_msg('Info!', 'tidak ada data di dalam file yang di upload', 'info'));
        }
        $kode = Str::random(30);
        $detail = [];
        foreach ($rows as $row) {
            if (trim((string) ($row['soal'] ?? '')) === '') continue;
            $detail[] = ['kode' => $kode, 'soal' => $row['soal']];
        }
        BanksoalModel::create([
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->e_nama,
            'jenis' => 1,
            'total_soal' => count($detail),
        ]);
        if (!empty($detail)) DetailbankessayModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di simpan!', 'success'));
    }

    public function show_essay(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.show-essay', [
            'title' => 'Detail Bank Soal Subjektif',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankessayModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function edit_essay(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.edit-essay', [
            'title' => 'Edit Bank Soal Subjektif',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankessayModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function update_essay(Request $request, BanksoalModel $bank_soal)
    {
        $detail = [];
        $index = 0;
        foreach ((array) $request->soal as $soal) {
            $detail[] = ['kode' => $bank_soal->kode, 'soal' => $soal];
            $index++;
        }

        DetailbankessayModel::where('kode', $bank_soal->kode)->delete();
        BanksoalModel::where('kode', $bank_soal->kode)->update(['nama' => $request->nama, 'total_soal' => $index]);
        if (!empty($detail)) DetailbankessayModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di edit!', 'success'));
    }

    public function destroy(BanksoalModel $bank_soal)
    {
        if (in_array((int) $bank_soal->jenis, [0, 11, 12, 13, 14], true)) {
            DetailbankpgModel::where('kode', $bank_soal->kode)->delete();
            BanksoalModel::destroy($bank_soal->id);
        } elseif ((int) $bank_soal->jenis === 1) {
            DetailbankessayModel::where('kode', $bank_soal->kode)->delete();
            BanksoalModel::destroy($bank_soal->id);
        }

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di hapus!', 'success'));
    }

    // ==================== PG MULTIPLE CHOICE (jenis = 11) ====================

    public function bank_soal_pg_multiple_choice()
    {
        return view('guru.bank-soal.create_pg_multiple_choice', [
            'title' => 'Tambah Bank Soal Pilihan Ganda Multiple Choice',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
        ]);
    }

    public function bank_soal_pg_multiple_choice_(Request $request)
    {
        $kode = Str::random(30);
        $detail = [];
        $index = 0;
        foreach ((array) $request->soal as $soal) {
            $detail[] = [
                'kode' => $kode,
                'soal' => $soal,
                'pg_1' => 'A. ' . ($request->pg_1[$index] ?? ''),
                'pg_2' => 'B. ' . ($request->pg_2[$index] ?? ''),
                'pg_3' => 'C. ' . ($request->pg_3[$index] ?? ''),
                'pg_4' => 'D. ' . ($request->pg_4[$index] ?? ''),
                'pg_5' => 'E. ' . ($request->pg_5[$index] ?? ''),
                'jawaban' => strtoupper(preg_replace('/[^A-Ea-e]/', '', (string) ($request->jawaban[$index] ?? ''))),
            ];
            $index++;
        }

        BanksoalModel::create([
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 11,
            'total_soal' => $index,
        ]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di simpan!', 'success'));
    }

    public function show_pg_multiple_choice(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.show_pg_multiple_choice', [
            'title' => 'Detail Bank Soal Pilihan Ganda Multiple Choice',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankpgModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function bank_pg_multiple_choice_excel(Request $request)
    {
        $file = $request->file('excel');
        if (!$file instanceof UploadedFile) {
            return redirect('/guru/bank_soal/create')->with('pesan', swal_msg('Info!', 'tidak ada file yang di upload', 'info'));
        }
        $rows = ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName());
        if (empty($rows)) {
            return redirect('/guru/bank_soal/create')->with('pesan', swal_msg('Info!', 'tidak ada data di dalam file yang di upload', 'info'));
        }
        $kode = Str::random(30);
        $detail = [];
        foreach ($rows as $row) {
            if (trim((string) ($row['soal'] ?? '')) === '') continue;
            $detail[] = [
                'kode' => $kode,
                'soal' => $row['soal'],
                'pg_1' => 'A. ' . ($row['pg_1'] ?? ''),
                'pg_2' => 'B. ' . ($row['pg_2'] ?? ''),
                'pg_3' => 'C. ' . ($row['pg_3'] ?? ''),
                'pg_4' => 'D. ' . ($row['pg_4'] ?? ''),
                'pg_5' => 'E. ' . ($row['pg_5'] ?? ''),
                'jawaban' => strtoupper(preg_replace('/[^A-Ea-e]/', '', (string) ($row['jawaban'] ?? ''))),
            ];
        }
        BanksoalModel::create([
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->e_nama,
            'jenis' => 11,
            'total_soal' => count($detail),
        ]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di simpan!', 'success'));
    }

    public function edit_pg_multiple_choice(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.edit_pg_multiple_choice', [
            'title' => 'Edit Bank Soal Pilihan Ganda Multiple Choice',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankpgModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function update_pg_multiple_choice(Request $request, BanksoalModel $bank_soal)
    {
        $detail = [];
        $index = 0;
        foreach ((array) $request->soal as $soal) {
            $detail[] = [
                'kode' => $bank_soal->kode,
                'soal' => $soal,
                'pg_1' => 'A. ' . ($request->pg_1[$index] ?? ''),
                'pg_2' => 'B. ' . ($request->pg_2[$index] ?? ''),
                'pg_3' => 'C. ' . ($request->pg_3[$index] ?? ''),
                'pg_4' => 'D. ' . ($request->pg_4[$index] ?? ''),
                'pg_5' => 'E. ' . ($request->pg_5[$index] ?? ''),
                'jawaban' => strtoupper(preg_replace('/[^A-Ea-e]/', '', (string) ($request->jawaban[$index] ?? ''))),
            ];
            $index++;
        }

        DetailbankpgModel::where('kode', $bank_soal->kode)->delete();
        BanksoalModel::where('kode', $bank_soal->kode)->update(['nama' => $request->nama, 'total_soal' => $index]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di edit!', 'success'));
    }

    // ==================== BENAR SALAH (jenis = 12) ====================

    public function bank_soal_benar_salah()
    {
        return view('guru.bank-soal.create_benar_salah', [
            'title' => 'Tambah Bank Soal Benar Salah',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
        ]);
    }

    public function bank_soal_benar_salah_(Request $request)
    {
        $kode = Str::random(30);
        $detail = [];
        $index = 0;
        foreach ((array) $request->soal as $soal) {
            $detail[] = [
                'kode' => $kode,
                'soal' => $soal,
                'pg_1' => 'B. Benar',
                'pg_2' => 'S. Salah',
                'pg_3' => '',
                'pg_4' => '',
                'pg_5' => '',
                'jawaban' => strtoupper(preg_replace('/[^BSbs]/', '', (string) ($request->jawaban[$index] ?? ''))),
            ];
            $index++;
        }

        BanksoalModel::create([
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 12,
            'total_soal' => $index,
        ]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di simpan!', 'success'));
    }

    public function show_benar_salah(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.show_benar_salah', [
            'title' => 'Detail Bank Soal Benar Salah',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankpgModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function bank_benar_salah_excel(Request $request)
    {
        $file = $request->file('excel');
        if (!$file instanceof UploadedFile) {
            return redirect('/guru/bank_soal/create')->with('pesan', swal_msg('Info!', 'tidak ada file yang di upload', 'info'));
        }
        $rows = ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName());
        if (empty($rows)) {
            return redirect('/guru/bank_soal/create')->with('pesan', swal_msg('Info!', 'tidak ada data di dalam file yang di upload', 'info'));
        }
        $kode = Str::random(30);
        $detail = [];
        foreach ($rows as $row) {
            if (trim((string) ($row['soal'] ?? '')) === '') continue;
            $jwb = trim((string) ($row['jawaban'] ?? ''));
            $detail[] = [
                'kode' => $kode,
                'soal' => $row['soal'],
                'pg_1' => 'B. Benar',
                'pg_2' => 'S. Salah',
                'pg_3' => '',
                'pg_4' => '',
                'pg_5' => '',
                'jawaban' => $jwb === '' ? 'B' : strtoupper(preg_replace('/[^BSbs]/', '', $jwb)),
            ];
        }
        BanksoalModel::create([
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->e_nama,
            'jenis' => 12,
            'total_soal' => count($detail),
        ]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di simpan!', 'success'));
    }

    public function edit_benar_salah(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.edit_benar_salah', [
            'title' => 'Edit Bank Soal Benar Salah',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankpgModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function update_benar_salah(Request $request, BanksoalModel $bank_soal)
    {
        $detail = [];
        $index = 0;
        foreach ((array) $request->soal as $soal) {
            $detail[] = [
                'kode' => $bank_soal->kode,
                'soal' => $soal,
                'pg_1' => 'B. Benar',
                'pg_2' => 'S. Salah',
                'pg_3' => '',
                'pg_4' => '',
                'pg_5' => '',
                'jawaban' => strtoupper(preg_replace('/[^BSbs]/', '', (string) ($request->jawaban[$index] ?? ''))),
            ];
            $index++;
        }

        DetailbankpgModel::where('kode', $bank_soal->kode)->delete();
        BanksoalModel::where('kode', $bank_soal->kode)->update(['nama' => $request->nama, 'total_soal' => $index]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di edit!', 'success'));
    }

    // ==================== MENCOCOKAN PERNYATAAN (jenis = 13) ====================

    public function bank_soal_mencocokan_pernyataan()
    {
        return view('guru.bank-soal.create_mencocokan_pernyataan', [
            'title' => 'Tambah Bank Soal Mencocokan Pernyataan',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
        ]);
    }

    public function bank_soal_mencocokan_pernyataan_(Request $request)
    {
        $kode = Str::random(30);
        $detail = [];
        $index = 0;
        foreach ((array) $request->pg_1 as $soal) {
            $detail[] = [
                'kode' => $kode,
                'soal' => 'Cocokanlah pernyataan di bawah ini:',
                'pg_1' => 'A. ' . ($request->pg_1[$index] ?? '') . "\x01" . 'A. ' . ($request->pg_1_answer[$index] ?? ''),
                'pg_2' => 'B. ' . ($request->pg_2[$index] ?? '') . "\x01" . 'B. ' . ($request->pg_2_answer[$index] ?? ''),
                'pg_3' => 'C. ' . ($request->pg_3[$index] ?? '') . "\x01" . 'C. ' . ($request->pg_3_answer[$index] ?? ''),
                'pg_4' => 'D. ' . ($request->pg_4[$index] ?? '') . "\x01" . 'D. ' . ($request->pg_4_answer[$index] ?? ''),
                'pg_5' => 'E. ' . ($request->pg_5[$index] ?? '') . "\x01" . 'E. ' . ($request->pg_5_answer[$index] ?? ''),
                'jawaban' => '',
            ];
            $index++;
        }

        BanksoalModel::create([
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 13,
            'total_soal' => $index,
        ]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di simpan!', 'success'));
    }

    public function show_mencocokan_pernyataan(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.show_mencocokan_pernyataan', [
            'title' => 'Detail Bank Soal Mencocokan Pernyataan',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankpgModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function edit_mencocokan_pernyataan(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.edit_mencocokan_pernyataan', [
            'title' => 'Edit Bank Soal Mencocokan Pernyataan',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankpgModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function update_mencocokan_pernyataan(Request $request, BanksoalModel $bank_soal)
    {
        $detail = [];
        $index = 0;
        foreach ((array) $request->pg_1 as $soal) {
            $detail[] = [
                'kode' => $bank_soal->kode,
                'soal' => 'Cocokanlah pernyataan di bawah ini:',
                'pg_1' => 'A. ' . ($request->pg_1[$index] ?? '') . "\x01" . 'A. ' . ($request->pg_1_answer[$index] ?? ''),
                'pg_2' => 'B. ' . ($request->pg_2[$index] ?? '') . "\x01" . 'B. ' . ($request->pg_2_answer[$index] ?? ''),
                'pg_3' => 'C. ' . ($request->pg_3[$index] ?? '') . "\x01" . 'C. ' . ($request->pg_3_answer[$index] ?? ''),
                'pg_4' => 'D. ' . ($request->pg_4[$index] ?? '') . "\x01" . 'D. ' . ($request->pg_4_answer[$index] ?? ''),
                'pg_5' => 'E. ' . ($request->pg_5[$index] ?? '') . "\x01" . 'E. ' . ($request->pg_5_answer[$index] ?? ''),
                'jawaban' => '',
            ];
            $index++;
        }

        DetailbankpgModel::where('kode', $bank_soal->kode)->delete();
        BanksoalModel::where('kode', $bank_soal->kode)->update(['nama' => $request->nama, 'total_soal' => $index]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di edit!', 'success'));
    }

    // ==================== CAMPURAN / OBJEKTIF (jenis = 14) ====================

    public static function buildCampuranRows(Request $request, string $kode): array
    {
        $detail = [];
        $index = 0;
        $index_13 = 0;
        $index_15 = 0;
        foreach ((array) $request->soal as $soal) {
            $tipe = (string) ($request->tipe_soal[$index] ?? '1');
            if ($tipe === '1' || $tipe === '11') {
                $detail[] = [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => (int) $tipe,
                    'pg_1' => 'A. ' . ($request->pg_1[$index] ?? ''),
                    'pg_2' => 'B. ' . ($request->pg_2[$index] ?? ''),
                    'pg_3' => 'C. ' . ($request->pg_3[$index] ?? ''),
                    'pg_4' => 'D. ' . ($request->pg_4[$index] ?? ''),
                    'pg_5' => 'E. ' . ($request->pg_5[$index] ?? ''),
                    'jawaban' => strtoupper(preg_replace('/[^A-Ea-e]/', '', (string) ($request->jawaban[$index] ?? ''))),
                    'bobot' => null,
                ];
            } elseif ($tipe === '12') {
                $detail[] = [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => 12,
                    'pg_1' => 'B. Benar',
                    'pg_2' => 'S. Salah',
                    'pg_3' => '',
                    'pg_4' => '',
                    'pg_5' => '',
                    'jawaban' => strtoupper(preg_replace('/[^BSbs]/', '', (string) ($request->jawaban[$index] ?? ''))),
                    'bobot' => null,
                ];
            } elseif ($tipe === '13') {
                $el = $request->no_soal_13[$index_13] ?? '';
                $pernyataan = '';
                $abcd = range('A', 'Z');
                $bobot = 0;
                $leftItems = (array) ($request->{'pg_1_' . $el} ?? []);
                $rightItems = (array) ($request->{'pg_1_' . $el . '_answer'} ?? []);
                foreach ($leftItems as $key => $value) {
                    $bobot++;
                    $pernyataan .= $abcd[$key] . '. ' . $value . "\x01" . $abcd[$key] . '. ' . ($rightItems[$key] ?? '') . "\n";
                }

                $rawPengecoh = trim((string) ($request->{'pg_1_' . $el . '_pengecoh'} ?? ''));
                $pengecohArr = $rawPengecoh === '' ? [] : explode("\n", $rawPengecoh);
                $pengecohOut = [];
                foreach ($pengecohArr as $pIdx => $pVal) {
                    $pVal = trim($pVal);
                    if ($pIdx < 10 && $pVal !== '') {
                        $pengecohOut[] = $pIdx . '. ' . $pVal;
                    }
                }

                $detail[] = [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => 13,
                    'pg_1' => $pernyataan,
                    'pg_2' => implode("\n", $pengecohOut),
                    'pg_3' => '',
                    'pg_4' => '',
                    'pg_5' => '',
                    'jawaban' => '',
                    'bobot' => $bobot,
                ];
                $index_13++;
            } elseif ($tipe === '15') {
                $bobotVal = (int) ($request->bobot_essay[$index_15] ?? 10);
                if ($bobotVal < 1) $bobotVal = 10;
                $detail[] = [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => 15,
                    'pg_1' => '',
                    'pg_2' => '',
                    'pg_3' => '',
                    'pg_4' => '',
                    'pg_5' => '',
                    'jawaban' => trim((string) ($request->jawaban[$index] ?? '')),
                    'bobot' => $bobotVal,
                ];
                $index_15++;
            }
            $index++;
        }
        return $detail;
    }

    public static function parseCampuranExcelRows(array $rows, string $kode): array
    {
        $detail = [];
        foreach ($rows as $row) {
            $tipe = trim((string) ($row['tipe_soal'] ?? ''));
            $soal = trim((string) ($row['soal'] ?? ''));
            if ($soal === '' || $tipe === '') continue;

            if ($tipe === 'PG') {
                if (!trim((string) ($row['pg_1'] ?? '')) || !trim((string) ($row['pg_2'] ?? '')) || !trim((string) ($row['pg_3'] ?? '')) || !trim((string) ($row['pg_4'] ?? '')) || !trim((string) ($row['pg_5'] ?? '')) || !trim((string) ($row['jawaban'] ?? ''))) {
                    continue;
                }
                $detail[] = [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => 1,
                    'pg_1' => 'A. ' . trim((string) $row['pg_1']),
                    'pg_2' => 'B. ' . trim((string) $row['pg_2']),
                    'pg_3' => 'C. ' . trim((string) $row['pg_3']),
                    'pg_4' => 'D. ' . trim((string) $row['pg_4']),
                    'pg_5' => 'E. ' . trim((string) $row['pg_5']),
                    'jawaban' => trim(strtoupper((string) $row['jawaban'])),
                    'bobot' => null,
                ];
            } elseif ($tipe === 'PGMULTI') {
                if (!trim((string) ($row['pg_1'] ?? '')) || !trim((string) ($row['pg_2'] ?? '')) || !trim((string) ($row['pg_3'] ?? '')) || !trim((string) ($row['pg_4'] ?? '')) || !trim((string) ($row['pg_5'] ?? '')) || !trim((string) ($row['jawaban'] ?? ''))) {
                    continue;
                }
                $detail[] = [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => 11,
                    'pg_1' => 'A. ' . trim((string) $row['pg_1']),
                    'pg_2' => 'B. ' . trim((string) $row['pg_2']),
                    'pg_3' => 'C. ' . trim((string) $row['pg_3']),
                    'pg_4' => 'D. ' . trim((string) $row['pg_4']),
                    'pg_5' => 'E. ' . trim((string) $row['pg_5']),
                    'jawaban' => strtoupper(trim((string) $row['jawaban'])),
                    'bobot' => null,
                ];
            } elseif ($tipe === 'BENARSALAH') {
                if (!trim((string) ($row['jawaban'] ?? ''))) continue;
                $detail[] = [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => 12,
                    'pg_1' => 'B. Benar',
                    'pg_2' => 'S. Salah',
                    'pg_3' => '',
                    'pg_4' => '',
                    'pg_5' => '',
                    'jawaban' => strtoupper(trim((string) $row['jawaban'])),
                    'bobot' => null,
                ];
            } elseif ($tipe === 'MENCOCOKAN') {
                if (!trim((string) ($row['pg_1'] ?? '')) || !trim((string) ($row['pg_2'] ?? ''))) continue;
                $pg1Arr = explode("\n", trim((string) $row['pg_1']));
                $pg2Arr = explode("\n", trim((string) $row['pg_2']));
                $pg3Raw = trim((string) ($row['pg_3'] ?? ''));
                $pg3Arr = $pg3Raw === '' ? [] : explode("\n", $pg3Raw);

                $pernyataan = '';
                $abcd = range('A', 'Z');
                $bobot = 0;
                foreach ($pg1Arr as $idx => $val) {
                    if (isset($pg2Arr[$idx])) {
                        $bobot++;
                        $pernyataan .= $abcd[$idx] . '. ' . trim($val) . "\x01" . $abcd[$idx] . '. ' . trim($pg2Arr[$idx]) . "\n";
                    }
                }
                $pengecohOut = [];
                foreach ($pg3Arr as $idx => $val) {
                    $val = trim($val);
                    if ($idx < 10 && $val !== '') {
                        $pengecohOut[] = $idx . '. ' . $val;
                    }
                }
                $detail[] = [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => 13,
                    'pg_1' => $pernyataan,
                    'pg_2' => implode("\n", $pengecohOut),
                    'pg_3' => '',
                    'pg_4' => '',
                    'pg_5' => '',
                    'jawaban' => '',
                    'bobot' => $bobot,
                ];
            } elseif ($tipe === 'ESSAY' || $tipe === 'ESSAI') {
                $bobotVal = (int) ($row['bobot'] ?? (is_numeric($row['pg_1'] ?? '') ? $row['pg_1'] : 10));
                if ($bobotVal < 1) $bobotVal = 10;
                $detail[] = [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => 15,
                    'pg_1' => '',
                    'pg_2' => '',
                    'pg_3' => '',
                    'pg_4' => '',
                    'pg_5' => '',
                    'jawaban' => trim((string) ($row['jawaban'] ?? '')),
                    'bobot' => $bobotVal,
                ];
            }
        }
        return $detail;
    }

    public function bank_soal_campuran()
    {
        return view('guru.bank-soal.create_campuran', [
            'title' => 'Tambah Bank Soal Objektif',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
        ]);
    }

    public function bank_soal_campuran_(Request $request)
    {
        $kode = Str::random(30);
        $detail = self::buildCampuranRows($request, $kode);

        BanksoalModel::create([
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 14,
            'total_soal' => count($detail),
        ]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di simpan!', 'success'));
    }

    public function show_campuran(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.show_campuran', [
            'title' => 'Detail Bank Soal Objektif',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankpgModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function bank_campuran_excel(Request $request)
    {
        $file = $request->file('excel');
        if (!$file instanceof UploadedFile) {
            return redirect('/guru/bank_soal_campuran')->with('pesan', swal_msg('Info!', 'tidak ada file yang di upload', 'info'));
        }
        $rows = ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName());
        if (empty($rows)) {
            return redirect('/guru/bank_soal_campuran')->with('pesan', swal_msg('Info!', 'tidak ada data di dalam file yang di upload', 'info'));
        }
        $kode = Str::random(30);
        $detail = self::parseCampuranExcelRows($rows, $kode);

        BanksoalModel::create([
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->e_nama,
            'jenis' => 14,
            'total_soal' => count($detail),
        ]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di simpan!', 'success'));
    }

    public function edit_campuran(BanksoalModel $bank_soal)
    {
        return view('guru.bank-soal.edit_campuran', [
            'title' => 'Edit Bank Soal Objektif',
            'plugin' => $this->editorPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => DetailbankpgModel::where('kode', $bank_soal->kode)->get(),
        ]);
    }

    public function update_campuran(Request $request, BanksoalModel $bank_soal)
    {
        $detail = self::buildCampuranRows($request, $bank_soal->kode);

        DetailbankpgModel::where('kode', $bank_soal->kode)->delete();
        BanksoalModel::where('kode', $bank_soal->kode)->update(['nama' => $request->nama, 'total_soal' => count($detail)]);
        if (!empty($detail)) DetailbankpgModel::insert($detail);

        return redirect('/guru/bank_soal')->with('pesan', swal_msg('Success!', 'Bank Soal di edit!', 'success'));
    }
}
