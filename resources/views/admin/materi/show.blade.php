@extends('template.main')
@section('content')
    @include('template.navbar.admin')
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow">
                        <div class="widget-content-area p-3">
                            <h5>{{ $materi->nama_materi }}</h5>
                            <table class="mt-3">
                                <tr><th>Guru</th><th> : {{ $materi->guru->nama_guru }}</th></tr>
                                <tr><th>Kelas</th><th> : {{ $materi->kelas->nama_kelas }}</th></tr>
                                <tr><th>Mapel</th><th> : {{ $materi->mapel->nama_mapel }}</th></tr>
                                <tr><th>Waktu</th><th> : {{ $materi->created_at->diffForHumans() }}</th></tr>
                            </table>
                            <hr>
                            <div style="overflow-wrap: break-word;">
                                {!! $materi->teks !!}
                            </div>
                            <hr>
                            @if ($files->count())
                                <div class="row">
                                    @foreach ($files as $file)
                                        @php $ekstensi = pathinfo(asset('assets/files/' . $file->nama), PATHINFO_EXTENSION); @endphp
                                        <div class="col-lg-4 mt-2">
                                            <ul class="list-group">
                                                <li class="list-group-item list-group-item-action" style="padding: 0px 10px;">
                                                    <div class="media" style="margin:5px 0;">
                                                        <div class="media-body">
                                                            <h6 class="tx-inverse">File {{ strtoupper($ekstensi) }}</h6>
                                                            <a href="{{ url('/summernote/unduh') }}/{{ $file->nama }}" class="btn btn-success btn-sm">Download</a>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                                <hr>
                            @endif
                            <a href="{{ url('/admin/materi') }}" class="btn btn-primary mt-3">Kembali</a>
                            <a href="{{ url('/admin/materi/' . $materi->kode . '/edit') }}" class="btn btn-success mt-3">Edit</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('template.footer')
    </div>
    {!! session('pesan') !!}
@endsection
