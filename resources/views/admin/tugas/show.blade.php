@extends('template.main')
@section('content')
    @include('template.navbar.admin')
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading">
                            <h5>{{ $tugas->nama_tugas }}</h5>
                        </div>
                        <table class="mt-3">
                            <tr><th>Guru</th><th> : {{ $tugas->guru->nama_guru }}</th></tr>
                            <tr><th>Kelas</th><th> : {{ $tugas->kelas->nama_kelas }}</th></tr>
                            <tr><th>Mapel</th><th> : {{ $tugas->mapel->nama_mapel }}</th></tr>
                            <tr><th>Due Date</th><th> : {{ $tugas->due_date }}</th></tr>
                        </table>
                        <hr>
                        <div style="overflow-wrap:break-word;">{!! $tugas->teks !!}</div>
                        <hr>
                        @if ($files->count())
                            <div class="row">
                                @foreach ($files as $file)
                                    @php $ekstensi = pathinfo($file->nama, PATHINFO_EXTENSION); @endphp
                                    <div class="col-lg-4 mt-2">
                                        <a href="{{ url('/summernote/unduh') }}/{{ $file->nama }}" class="btn btn-outline-secondary btn-sm">Download {{ strtoupper($ekstensi) }}</a>
                                    </div>
                                @endforeach
                            </div>
                            <hr>
                        @endif

                        <h6 class="mt-3">Jawaban Siswa</h6>
                        <div class="table-responsive mt-2">
                            <table class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th>Nama Siswa</th>
                                        <th>Status</th>
                                        <th>Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tugas_siswa as $ts)
                                        <tr>
                                            <td>{{ $ts->siswa->nama_siswa }}</td>
                                            <td>
                                                @if ($ts->jawaban)
                                                    <span class="badge badge-success">Sudah Mengerjakan</span>
                                                @else
                                                    <span class="badge badge-secondary">Belum</span>
                                                @endif
                                            </td>
                                            <td>{{ $ts->nilai ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <a href="{{ url('/admin/tugas') }}" class="btn btn-primary mt-3">Kembali</a>
                        <a href="{{ url('/admin/tugas/' . $tugas->kode . '/edit') }}" class="btn btn-success mt-3">Edit</a>
                    </div>
                </div>
            </div>
        </div>
        @include('template.footer')
    </div>
    {!! session('pesan') !!}
@endsection
