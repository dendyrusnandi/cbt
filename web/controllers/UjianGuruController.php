<?php

class UjianGuruController
{
    private function createPlugin(): string
    {
        return '
            <link href="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
            <script src="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
            <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
            <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
            <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
            <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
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
        return ['menu' => 'ujian', 'expanded' => 'ujian'];
    }

    private function notifyAndPrepareWaktu(Collection $siswa, string $kode, string $namaUjian, $jam, $menit): array
    {
        $emails = [];
        $waktu = [];
        foreach ($siswa as $s) {
            $emails[] = $s->email;
            $waktu[] = ['kode' => $kode, 'siswa_id' => $s->id];
        }
        $email_settings = EmailSettings::first();
        if ($email_settings && $email_settings->notif_ujian == '1') {
            MailHelper::send($emails, 'Ujian Baru: ' . $namaUjian, "Ujian baru oleh " . session()->get('nama_guru') . " ({$jam} Jam {$menit} Menit)");
        }
        return $waktu;
    }

    private function exportPgStyleXlsx(Ujian $ujian, string $filename): void
    {
        $totalSoal = max(1, $ujian->detailujian->count());
        $rows = [];
        $no = 1;
        foreach ($ujian->waktuujian as $s) {
            $nama = $s->siswa ? $s->siswa->nama_siswa : '-';
            if ($s->selesai === null) {
                $rows[] = [$no++, $nama, 'Belum Mengerjakan Ujian', '', '', ''];
            } else {
                $salah = 0;
                $benar = 0;
                $tidakDijawab = 0;
                foreach ($s->pgsiswa as $jawaban) {
                    if ($jawaban->kode == $ujian->kode) {
                        if ($jawaban->benar === null) $tidakDijawab++;
                        elseif ((int) $jawaban->benar === 1) $benar++;
                        else $salah++;
                    }
                }
                $nilai = round(($benar / $totalSoal) * 100);
                $rows[] = [$no++, $nama, $benar, $salah, $tidakDijawab, $nilai];
            }
        }
        ExcelHelper::downloadXlsx($filename, ['No', 'Nama Siswa', 'Benar', 'Salah', 'Tidak Dijawab', 'Nilai'], $rows, true);
    }

    public function index()
    {
        return view('guru.ujian.index', [
            'title' => 'Data Ujian',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'ujian' => Ujian::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    // ==================== PG (jenis = 0) ====================

    public function create()
    {
        return view('guru.ujian.create', [
            'title' => 'Tambah Ujian Pilihan Ganda',
            'plugin' => $this->createPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'guru_kelas' => Gurukelas::where('guru_id', session()->get('id'))->get(),
            'guru_mapel' => Gurumapel::where('guru_id', session()->get('id'))->get(),
            'bank_soal' => BanksoalModel::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    public function store(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian/create')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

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

        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->nama, $request->jam, $request->menit);

        $waktuMulai = !empty($request->waktu_mulai) ? date('Y-m-d H:i:s', strtotime((string) $request->waktu_mulai)) : null;
        $waktuSelesai = !empty($request->waktu_selesai) ? date('Y-m-d H:i:s', strtotime((string) $request->waktu_selesai)) : null;
        $nowSql = date('Y-m-d H:i:s');

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->nama,
            'jenis' => 0,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->kelas,
            'mapel_id' => $request->mapel,
            'jam' => $request->jam,
            'menit' => $request->menit,
            'acak' => $request->acak,
            'waktu_mulai' => $waktuMulai,
            'waktu_selesai' => $waktuSelesai,
            'created_at' => $nowSql,
            'updated_at' => $nowSql,
        ]);
        if (!empty($detail)) DetailUjian::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function pg_excel(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->e_kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian/create')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

        $file = $request->file('excel');
        $rows = $file instanceof UploadedFile ? ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName()) : [];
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

        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->e_nama_ujian, $request->e_jam, $request->e_menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->e_nama_ujian,
            'jenis' => 0,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->e_kelas,
            'mapel_id' => $request->e_mapel,
            'jam' => $request->e_jam,
            'menit' => $request->e_menit,
            'acak' => $request->e_acak,
        ]);
        if (!empty($detail)) DetailUjian::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function store_bank_pg(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->b_kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian/create')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }
        $bankDetail = DetailbankpgModel::where('kode', $request->kode_bank)->get();
        if ($bankDetail->count() == 0) {
            return redirect('/guru/ujian/create')->with('pesan', swal_msg('Error!', 'Data Bank soal tidak ditemukan!', 'error'))->withInput();
        }

        $kode = Str::random(30);
        $detail = [];
        foreach ($bankDetail as $soal) {
            $detail[] = [
                'kode' => $kode,
                'soal' => $soal->soal,
                'pg_1' => $soal->pg_1,
                'pg_2' => $soal->pg_2,
                'pg_3' => $soal->pg_3,
                'pg_4' => $soal->pg_4,
                'pg_5' => $soal->pg_5,
                'jawaban' => $soal->jawaban,
            ];
        }

        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->b_nama_ujian, $request->b_jam, $request->b_menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->b_nama_ujian,
            'jenis' => 0,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->b_kelas,
            'mapel_id' => $request->b_mapel,
            'jam' => $request->b_jam,
            'menit' => $request->b_menit,
            'acak' => $request->b_acak,
        ]);
        DetailUjian::insert($detail);
        WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function show(Ujian $ujian)
    {
        preload_ujian_full($ujian);
        return view('guru.ujian.show', [
            'title' => 'Detail Ujian Pilihan Ganda',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'ujian' => $ujian,
        ]);
    }

    public function pg_siswa($kode, $siswa_id)
    {
        $ujianSiswa = PgSiswa::where('kode', $kode)->where('siswa_id', $siswa_id)->get();
        Model::preloadRelation($ujianSiswa, 'detailujian', DetailUjian::class, 'detail_ujian_id', 'id');
        return view('guru.ujian.show-siswa', [
            'title' => 'Detail Ujian Siswa',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'ujian_siswa' => $ujianSiswa,
            'ujian' => Ujian::firstWhere('kode', $kode),
            'siswa' => Siswa::firstWhere('id', $siswa_id),
        ]);
    }

    public function ujian_cetak($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        if ($ujian) preload_ujian_full($ujian);
        return view('guru.ujian.cetak-pg', ['ujian' => $ujian]);
    }

    public function ujian_ekspor($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        $nama_kelas = $ujian->kelas ? $ujian->kelas->nama_kelas : 'kelas';
        $this->exportPgStyleXlsx($ujian, "nilai-pg-kelas-{$nama_kelas}.xlsx");
    }

    // ==================== ESSAY (jenis = 1) ====================

    public function create_essay()
    {
        return view('guru.ujian.create-essay', [
            'title' => 'Tambah Ujian Subjektif',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'guru_kelas' => Gurukelas::where('guru_id', session()->get('id'))->get(),
            'guru_mapel' => Gurumapel::where('guru_id', session()->get('id'))->get(),
            'bank_soal' => BanksoalModel::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    public function store_essay(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_essay')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

        $kode = Str::random(30);
        $detail = [];
        foreach ((array) $request->soal as $index => $soal) {
            $detail[] = [
                'kode' => $kode,
                'soal' => $soal,
                'kunci_jawaban' => $request->kunci_jawaban[$index] ?? null,
                'bobot' => $request->bobot[$index] ?? 10,
            ];
        }

        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->nama, $request->jam, $request->menit);

        $waktuMulai = !empty($request->waktu_mulai) ? date('Y-m-d H:i:s', strtotime((string) $request->waktu_mulai)) : null;
        $waktuSelesai = !empty($request->waktu_selesai) ? date('Y-m-d H:i:s', strtotime((string) $request->waktu_selesai)) : null;
        $nowSql = date('Y-m-d H:i:s');

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->nama,
            'jenis' => 1,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->kelas,
            'mapel_id' => $request->mapel,
            'jam' => $request->jam,
            'menit' => $request->menit,
            'waktu_mulai' => $waktuMulai,
            'waktu_selesai' => $waktuSelesai,
            'created_at' => $nowSql,
            'updated_at' => $nowSql,
        ]);
        if (!empty($detail)) DetailEssay::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function essay_excel(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->e_kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_essay')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

        $file = $request->file('excel');
        $rows = $file instanceof UploadedFile ? ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName()) : [];
        $kode = Str::random(30);
        $detail = [];
        foreach ($rows as $row) {
            if (trim((string) ($row['soal'] ?? '')) === '') continue;
            $detail[] = [
                'kode' => $kode,
                'soal' => $row['soal'],
                'kunci_jawaban' => $row['kunci_jawaban'] ?? null,
                'bobot' => !empty($row['bobot']) ? (int) $row['bobot'] : 10,
            ];
        }

        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->e_nama_ujian, $request->e_jam, $request->e_menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->e_nama_ujian,
            'jenis' => 1,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->e_kelas,
            'mapel_id' => $request->e_mapel,
            'jam' => $request->e_jam,
            'menit' => $request->e_menit,
            'acak' => $request->e_acak,
        ]);
        if (!empty($detail)) DetailEssay::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function store_bank_essay(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->b_kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_essay')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

        $bankDetail = DetailbankessayModel::where('kode', $request->kode_bank)->get();
        $kode = Str::random(30);
        $detail = [];
        foreach ($bankDetail as $soal) {
            $detail[] = [
                'kode' => $kode,
                'soal' => $soal->soal,
                'kunci_jawaban' => $soal->kunci_jawaban ?? null,
                'bobot' => $soal->bobot ?? 10,
            ];
        }

        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->b_nama_ujian, $request->b_jam, $request->b_menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->b_nama_ujian,
            'jenis' => 1,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->b_kelas,
            'mapel_id' => $request->b_mapel,
            'jam' => $request->b_jam,
            'menit' => $request->b_menit,
        ]);
        if (!empty($detail)) DetailEssay::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function show_essay(Ujian $ujian)
    {
        preload_ujian_full($ujian);
        return view('guru.ujian.show-essay', [
            'title' => 'Detail SubjektifEssay',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'ujian' => $ujian,
        ]);
    }

    public function essay_siswa($kode, $siswa_id)
    {
        return view('guru.ujian.show-essay-siswa', [
            'title' => 'Detail Ujian Subjektif Siswa',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'ujian_siswa' => EssaySiswa::where('kode', $kode)->where('siswa_id', $siswa_id)->get(),
            'ujian' => Ujian::firstWhere('kode', $kode),
            'siswa' => Siswa::firstWhere('id', $siswa_id),
        ]);
    }

    public function nilai_essay(Request $request)
    {
        EssaySiswa::where('id', $request->id)->update(['nilai' => $request->nilai]);
        return 'berhasil dinilai';
    }

    public function essay_cetak($kode)
    {
        return view('guru.ujian.cetak-essay', ['ujian' => Ujian::firstWhere('kode', $kode)]);
    }

    public function essay_ekspor($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        $nama_kelas = $ujian->kelas ? $ujian->kelas->nama_kelas : 'kelas';
        $rows = [];
        foreach ($ujian->waktuujian as $s) {
            $nama = $s->siswa ? $s->siswa->nama_siswa : '-';
            if ($s->selesai === null) {
                $rows[] = [$nama, 'Belum Mengerjakan Ujian', '', ''];
            } else {
                $dijawab = 0;
                $tidakDijawab = 0;
                foreach ($s->essaysiswa as $soal) {
                    if ($soal->kode == $ujian->kode) {
                        if ($soal->jawaban === null) $tidakDijawab++;
                        else $dijawab++;
                    }
                }
                $rows[] = [$nama, $dijawab, $tidakDijawab, $s->essaysiswa->sum('nilai')];
            }
        }
        ExcelHelper::downloadXlsx("nilai-soal-subjektif-kelas-{$nama_kelas}.xlsx", ['Nama Siswa', 'Soal Dijawab', 'Tidak dijawab', 'Total Nilai'], $rows, true);
    }

    // ==================== DESTROY & RESET ====================

    public function destroy(Ujian $ujian)
    {
        WaktuUjian::where('kode', $ujian->kode)->delete();
        if (in_array((int) $ujian->jenis, [0, 11, 12, 13, 14], true)) {
            DetailUjian::where('kode', $ujian->kode)->delete();
            PgSiswa::where('kode', $ujian->kode)->delete();
        } else {
            DetailEssay::where('kode', $ujian->kode)->delete();
            EssaySiswa::where('kode', $ujian->kode)->delete();
        }
        Ujian::destroy($ujian->id);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian di hapus!', 'success'));
    }

    private function jenisRedirectPath(int $jenis, string $kode): string
    {
        return match ($jenis) {
            1 => '/guru/ujian_essay/' . $kode,
            11 => '/guru/ujian_pg_multiple_choice/' . $kode,
            12 => '/guru/ujian_benar_salah/' . $kode,
            13 => '/guru/ujian_mencocokan_pernyataan/' . $kode,
            14 => '/guru/ujian_campuran/' . $kode,
            default => '/guru/ujian/' . $kode,
        };
    }

    public function ujian_reset($kode, $siswa_id)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        WaktuUjian::where('kode', $kode)->where('siswa_id', $siswa_id)->update([
            'waktu_berakhir' => null,
            'selesai' => null,
            'last_activity' => null,
            'pelanggaran_count' => 0,
        ]);
        ProctorLog::where('kode', $kode)->where('siswa_id', $siswa_id)->delete();
        if ((int) $ujian->jenis === 1) {
            EssaySiswa::where('kode', $kode)->where('siswa_id', $siswa_id)->delete();
        } else {
            PgSiswa::where('kode', $kode)->where('siswa_id', $siswa_id)->delete();
        }
        return redirect($this->jenisRedirectPath((int) $ujian->jenis, $kode))
            ->with('pesan', swal_msg('Success!', 'ujian siswa di reset!', 'success'));
    }

    public function ujian_reset_all($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        WaktuUjian::where('kode', $kode)->update([
            'waktu_berakhir' => null,
            'selesai' => null,
            'last_activity' => null,
            'pelanggaran_count' => 0,
        ]);
        ProctorLog::where('kode', $kode)->delete();
        if ((int) $ujian->jenis === 1) {
            EssaySiswa::where('kode', $kode)->delete();
        } else {
            PgSiswa::where('kode', $kode)->delete();
        }
        return redirect($this->jenisRedirectPath((int) $ujian->jenis, $kode))
            ->with('pesan', swal_msg('Success!', 'ujian semua siswa di reset!', 'success'));
    }

    // ==================== PG MULTIPLE CHOICE (jenis = 11) ====================

    public function create_pg_multiple_choice()
    {
        return view('guru.ujian.create_pg_multiple_choice', [
            'title' => 'Tambah Ujian Pilihan Ganda Multiple Choice',
            'plugin' => $this->createPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'guru_kelas' => Gurukelas::where('guru_id', session()->get('id'))->get(),
            'guru_mapel' => Gurumapel::where('guru_id', session()->get('id'))->get(),
            'bank_soal' => BanksoalModel::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    public function store_pg_multiple_choice(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_pg_multiple_choice')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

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

        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->nama, $request->jam, $request->menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->nama,
            'jenis' => 11,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->kelas,
            'mapel_id' => $request->mapel,
            'jam' => $request->jam,
            'menit' => $request->menit,
            'acak' => $request->acak,
        ]);
        if (!empty($detail)) DetailUjian::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function pg_multiple_choice_excel(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->e_kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_pg_multiple_choice')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

        $file = $request->file('excel');
        $rows = $file instanceof UploadedFile ? ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName()) : [];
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

        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->e_nama_ujian, $request->e_jam, $request->e_menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->e_nama_ujian,
            'jenis' => 11,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->e_kelas,
            'mapel_id' => $request->e_mapel,
            'jam' => $request->e_jam,
            'menit' => $request->e_menit,
            'acak' => $request->e_acak,
        ]);
        if (!empty($detail)) DetailUjian::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function store_bank_pg_multiple_choice(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->b_kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_pg_multiple_choice')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }
        $bankDetail = DetailbankpgModel::where('kode', $request->kode_bank)->get();
        if ($bankDetail->count() == 0) {
            return redirect('/guru/ujian_pg_multiple_choice')->with('pesan', swal_msg('Error!', 'Data Bank soal tidak ditemukan!', 'error'))->withInput();
        }

        $kode = Str::random(30);
        $detail = [];
        foreach ($bankDetail as $soal) {
            $detail[] = [
                'kode' => $kode,
                'soal' => $soal->soal,
                'pg_1' => $soal->pg_1,
                'pg_2' => $soal->pg_2,
                'pg_3' => $soal->pg_3,
                'pg_4' => $soal->pg_4,
                'pg_5' => $soal->pg_5,
                'jawaban' => $soal->jawaban,
            ];
        }
        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->b_nama_ujian, $request->b_jam, $request->b_menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->b_nama_ujian,
            'jenis' => 11,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->b_kelas,
            'mapel_id' => $request->b_mapel,
            'jam' => $request->b_jam,
            'menit' => $request->b_menit,
            'acak' => $request->b_acak,
        ]);
        DetailUjian::insert($detail);
        WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function show_pg_multiple_choice(Ujian $ujian)
    {
        preload_ujian_full($ujian);
        return view('guru.ujian.show_pg_multiple_choice', [
            'title' => 'Detail Ujian Pilihan Ganda Multiple Choice',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'ujian' => $ujian,
        ]);
    }

    public function pg_multiple_choice_siswa($kode, $siswa_id)
    {
        return $this->pg_siswa($kode, $siswa_id);
    }

    public function pg_multiple_choice_cetak($kode)
    {
        return $this->ujian_cetak($kode);
    }

    public function pg_multiple_choice_ekspor($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        $nama_kelas = $ujian->kelas ? $ujian->kelas->nama_kelas : 'kelas';
        $this->exportPgStyleXlsx($ujian, "nilai-pg-multiple-choice-kelas-{$nama_kelas}.xlsx");
    }

    // ==================== BENAR SALAH (jenis = 12) ====================

    public function create_benar_salah()
    {
        return view('guru.ujian.create_benar_salah', [
            'title' => 'Tambah Ujian Benar Salah',
            'plugin' => $this->createPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'guru_kelas' => Gurukelas::where('guru_id', session()->get('id'))->get(),
            'guru_mapel' => Gurumapel::where('guru_id', session()->get('id'))->get(),
            'bank_soal' => BanksoalModel::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    public function store_benar_salah(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_benar_salah')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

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

        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->nama, $request->jam, $request->menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->nama,
            'jenis' => 12,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->kelas,
            'mapel_id' => $request->mapel,
            'jam' => $request->jam,
            'menit' => $request->menit,
            'acak' => $request->acak,
        ]);
        if (!empty($detail)) DetailUjian::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function benar_salah_excel(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->e_kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_benar_salah')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

        $file = $request->file('excel');
        $rows = $file instanceof UploadedFile ? ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName()) : [];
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

        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->e_nama_ujian, $request->e_jam, $request->e_menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->e_nama_ujian,
            'jenis' => 12,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->e_kelas,
            'mapel_id' => $request->e_mapel,
            'jam' => $request->e_jam,
            'menit' => $request->e_menit,
            'acak' => $request->e_acak,
        ]);
        if (!empty($detail)) DetailUjian::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function store_bank_benar_salah(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->b_kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_benar_salah')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }
        $bankDetail = DetailbankpgModel::where('kode', $request->kode_bank)->get();
        if ($bankDetail->count() == 0) {
            return redirect('/guru/ujian_benar_salah')->with('pesan', swal_msg('Error!', 'Data Bank soal tidak ditemukan!', 'error'))->withInput();
        }

        $kode = Str::random(30);
        $detail = [];
        foreach ($bankDetail as $soal) {
            $detail[] = [
                'kode' => $kode,
                'soal' => $soal->soal,
                'pg_1' => $soal->pg_1,
                'pg_2' => $soal->pg_2,
                'pg_3' => $soal->pg_3,
                'pg_4' => $soal->pg_4,
                'pg_5' => $soal->pg_5,
                'jawaban' => $soal->jawaban,
            ];
        }
        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->b_nama_ujian, $request->b_jam, $request->b_menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->b_nama_ujian,
            'jenis' => 12,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->b_kelas,
            'mapel_id' => $request->b_mapel,
            'jam' => $request->b_jam,
            'menit' => $request->b_menit,
            'acak' => $request->b_acak,
        ]);
        DetailUjian::insert($detail);
        WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function show_benar_salah(Ujian $ujian)
    {
        preload_ujian_full($ujian);
        return view('guru.ujian.show_benar_salah', [
            'title' => 'Detail Ujian Benar Salah',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'ujian' => $ujian,
        ]);
    }

    public function benar_salah_siswa($kode, $siswa_id)
    {
        return $this->pg_siswa($kode, $siswa_id);
    }

    public function benar_salah_cetak($kode)
    {
        return $this->ujian_cetak($kode);
    }

    public function benar_salah_ekspor($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        $nama_kelas = $ujian->kelas ? $ujian->kelas->nama_kelas : 'kelas';
        $this->exportPgStyleXlsx($ujian, "nilai-benar-salah-kelas-{$nama_kelas}.xlsx");
    }

    // ==================== MENCOCOKAN PERNYATAAN (jenis = 13) ====================

    public function create_mencocokan_pernyataan()
    {
        return view('guru.ujian.create_mencocokan_pernyataan', [
            'title' => 'Tambah Ujian Mencocokan Pernyataan',
            'plugin' => $this->createPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'guru_kelas' => Gurukelas::where('guru_id', session()->get('id'))->get(),
            'guru_mapel' => Gurumapel::where('guru_id', session()->get('id'))->get(),
            'bank_soal' => BanksoalModel::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    public function store_mencocokan_pernyataan(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_mencocokan_pernyataan')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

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

        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->nama, $request->jam, $request->menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->nama,
            'jenis' => 13,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->kelas,
            'mapel_id' => $request->mapel,
            'jam' => $request->jam,
            'menit' => $request->menit,
            'acak' => $request->acak,
        ]);
        if (!empty($detail)) DetailUjian::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function store_bank_mencocokan_pernyataan(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->b_kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_mencocokan_pernyataan')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }
        $bankDetail = DetailbankpgModel::where('kode', $request->kode_bank)->get();
        if ($bankDetail->count() == 0) {
            return redirect('/guru/ujian_mencocokan_pernyataan')->with('pesan', swal_msg('Error!', 'Data Bank soal tidak ditemukan!', 'error'))->withInput();
        }

        $kode = Str::random(30);
        $detail = [];
        foreach ($bankDetail as $soal) {
            $detail[] = [
                'kode' => $kode,
                'soal' => $soal->soal,
                'pg_1' => $soal->pg_1,
                'pg_2' => $soal->pg_2,
                'pg_3' => $soal->pg_3,
                'pg_4' => $soal->pg_4,
                'pg_5' => $soal->pg_5,
                'jawaban' => $soal->jawaban,
            ];
        }
        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->b_nama_ujian, $request->b_jam, $request->b_menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->b_nama_ujian,
            'jenis' => 13,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->b_kelas,
            'mapel_id' => $request->b_mapel,
            'jam' => $request->b_jam,
            'menit' => $request->b_menit,
            'acak' => $request->b_acak,
        ]);
        DetailUjian::insert($detail);
        WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function show_mencocokan_pernyataan(Ujian $ujian)
    {
        preload_ujian_full($ujian);
        return view('guru.ujian.show_mencocokan_pernyataan', [
            'title' => 'Detail Ujian Mencocokan Pernyataan',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'ujian' => $ujian,
        ]);
    }

    public function mencocokan_pernyataan_siswa($kode, $siswa_id)
    {
        return $this->pg_siswa($kode, $siswa_id);
    }

    public function mencocokan_pernyataan_cetak($kode)
    {
        return $this->ujian_cetak($kode);
    }

    public function mencocokan_pernyataan_ekspor($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        $nama_kelas = $ujian->kelas ? $ujian->kelas->nama_kelas : 'kelas';
        $this->exportPgStyleXlsx($ujian, "nilai-mencocokan-jawaban-kelas-{$nama_kelas}.xlsx");
    }

    // ==================== CAMPURAN / OBJEKTIF (jenis = 14) ====================

    public function create_campuran()
    {
        return view('guru.ujian.create_campuran', [
            'title' => 'Tambah Ujian Soal Objektif',
            'plugin' => $this->createPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'guru_kelas' => Gurukelas::where('guru_id', session()->get('id'))->get(),
            'guru_mapel' => Gurumapel::where('guru_id', session()->get('id'))->get(),
            'bank_soal' => BanksoalModel::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    public function store_campuran(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_campuran')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

        $kode = Str::random(30);
        $detail = BanksoalController::buildCampuranRows($request, $kode);
        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->nama, $request->jam, $request->menit);

        $waktuMulai = !empty($request->waktu_mulai) ? date('Y-m-d H:i:s', strtotime((string) $request->waktu_mulai)) : null;
        $waktuSelesai = !empty($request->waktu_selesai) ? date('Y-m-d H:i:s', strtotime((string) $request->waktu_selesai)) : null;
        $nowSql = date('Y-m-d H:i:s');

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->nama,
            'jenis' => 14,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->kelas,
            'mapel_id' => $request->mapel,
            'jam' => $request->jam,
            'menit' => $request->menit,
            'acak' => $request->acak,
            'waktu_mulai' => $waktuMulai,
            'waktu_selesai' => $waktuSelesai,
            'created_at' => $nowSql,
            'updated_at' => $nowSql,
        ]);
        if (!empty($detail)) DetailUjian::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function campuran_excel(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->e_kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_campuran')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

        $file = $request->file('excel');
        $rows = $file instanceof UploadedFile ? ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName()) : [];
        $kode = Str::random(30);
        $detail = BanksoalController::parseCampuranExcelRows($rows, $kode);
        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->e_nama_ujian, $request->e_jam, $request->e_menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->e_nama_ujian,
            'jenis' => 14,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->e_kelas,
            'mapel_id' => $request->e_mapel,
            'jam' => $request->e_jam,
            'menit' => $request->e_menit,
            'acak' => $request->e_acak,
        ]);
        if (!empty($detail)) DetailUjian::insert($detail);
        if (!empty($waktu)) WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function store_bank_campuran(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->b_kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/ujian_campuran')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }
        $bankDetail = DetailbankpgModel::where('kode', $request->kode_bank)->get();
        if ($bankDetail->count() == 0) {
            return redirect('/guru/ujian_campuran')->with('pesan', swal_msg('Error!', 'Data Bank soal tidak ditemukan!', 'error'))->withInput();
        }

        $kode = Str::random(30);
        $detail = [];
        foreach ($bankDetail as $soal) {
            $detail[] = [
                'kode' => $kode,
                'soal' => $soal->soal,
                'pg_1' => $soal->pg_1,
                'pg_2' => $soal->pg_2,
                'pg_3' => $soal->pg_3,
                'pg_4' => $soal->pg_4,
                'pg_5' => $soal->pg_5,
                'jawaban' => $soal->jawaban,
                'tipe_soal' => $soal->tipe_soal,
                'bobot' => $soal->bobot,
            ];
        }
        $waktu = $this->notifyAndPrepareWaktu($siswa, $kode, (string) $request->b_nama_ujian, $request->b_jam, $request->b_menit);

        Ujian::insert([
            'kode' => $kode,
            'nama' => $request->b_nama_ujian,
            'jenis' => 14,
            'guru_id' => session()->get('id'),
            'kelas_id' => $request->b_kelas,
            'mapel_id' => $request->b_mapel,
            'jam' => $request->b_jam,
            'menit' => $request->b_menit,
            'acak' => $request->b_acak,
        ]);
        DetailUjian::insert($detail);
        WaktuUjian::insert($waktu);

        return redirect('/guru/ujian')->with('pesan', swal_msg('Success!', 'ujian sudah di posting!', 'success'));
    }

    public function show_campuran(Ujian $ujian)
    {
        preload_ujian_full($ujian);
        return view('guru.ujian.show_campuran', [
            'title' => 'Detail Ujian Soal Objektif',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'ujian' => $ujian,
        ]);
    }

    public function campuran_siswa($kode, $siswa_id)
    {
        $ujianSiswa = PgSiswa::where('kode', $kode)->where('siswa_id', $siswa_id)->get();
        Model::preloadRelation($ujianSiswa, 'detailujian', DetailUjian::class, 'detail_ujian_id', 'id');
        return view('guru.ujian.show-siswa-campuran', [
            'title' => 'Detail Ujian Siswa',
            'plugin' => $this->ewPlugin(),
            'menu' => $this->baseMenu(),
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'ujian_siswa' => $ujianSiswa,
            'ujian' => Ujian::firstWhere('kode', $kode),
            'siswa' => Siswa::firstWhere('id', $siswa_id),
        ]);
    }

    public function campuran_cetak($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        if ($ujian) preload_ujian_full($ujian);
        return view('guru.ujian.cetak-campuran', ['ujian' => $ujian]);
    }

    public function campuran_ekspor($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        if ($ujian) preload_ujian_full($ujian);
        $nama_kelas = $ujian->kelas ? $ujian->kelas->nama_kelas : 'kelas';
        $hasEssay = ujian_has_campuran_essay($ujian);
        $headers = $hasEssay
            ? ['No', 'Nama Siswa', 'Objektif Benar', 'Objektif Salah', 'Tidak Dijawab', 'Skor Essai', 'Nilai Akhir']
            : ['No', 'Nama Siswa', 'Benar', 'Salah', 'Tidak Dijawab', 'Nilai'];

        $rows = [];
        $no = 1;
        foreach ($ujian->waktuujian as $s) {
            $nama = $s->siswa ? $s->siswa->nama_siswa : '-';
            if ($s->selesai === null) {
                $rows[] = $hasEssay
                    ? [$no++, $nama, 'Belum Mengerjakan Ujian', '', '', '', '']
                    : [$no++, $nama, 'Belum Mengerjakan Ujian', '', '', ''];
            } else {
                $res = hitung_skor_campuran($ujian, $s->pgsiswa);
                if ($hasEssay) {
                    $rows[] = [$no++, $nama, $res['benar'], $res['salah'], $res['tidak_dijawab'], $res['skor_essay'] . '/' . $res['bobot_essay'], $res['nilai']];
                } else {
                    $rows[] = [$no++, $nama, $res['benar'], $res['salah'], $res['tidak_dijawab'], $res['nilai']];
                }
            }
        }
        ExcelHelper::downloadXlsx("nilai-soal-campuran-kelas-{$nama_kelas}.xlsx", $headers, $rows, true);
    }

    public function nilai_campuran_essay(Request $request)
    {
        PgSiswa::where('id', $request->id)->update(['nilai_essay' => (int) $request->nilai]);
        return 'berhasil dinilai';
    }

    // ==================== EDIT SOAL INLINE ====================

    public function edit_soal_pg(Request $request, $id)
    {
        DetailUjian::where('id', $id)->update([
            'soal' => $request->soal,
            'pg_1' => 'A. ' . $request->pg_1,
            'pg_2' => 'B. ' . $request->pg_2,
            'pg_3' => 'C. ' . $request->pg_3,
            'pg_4' => 'D. ' . $request->pg_4,
            'pg_5' => 'E. ' . $request->pg_5,
            'jawaban' => strtoupper(trim((string) $request->jawaban)),
        ]);
        return json_response(['status' => 'ok']);
    }

    public function edit_soal_essay(Request $request, $id)
    {
        DetailEssay::where('id', $id)->update([
            'soal' => $request->soal,
            'kunci_jawaban' => $request->kunci_jawaban,
            'bobot' => $request->bobot ?? 10,
        ]);
        return json_response(['status' => 'ok']);
    }
}
