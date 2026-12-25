@extends('template.main')
@section('content')
    @include('template.navbar.guru')

    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading">
                            <h5 class="">{{ $ujian->nama }}</h5>
                            <table class="mt-2">
                                <tr>
                                    <th>Kelas</th>
                                    <th>: {{ $ujian->kelas->nama_kelas }}</th>
                                </tr>
                                <tr>
                                    <th>Mapel</th>
                                    <th>: {{ $ujian->mapel->nama_mapel }}</th>
                                </tr>
                                <tr>
                                    <th>Jumlah Soal</th>
                                    <th>: {{ $ujian->detailujian->count() }} Soal</th>
                                </tr>
                                <tr>
                                    <th>Waktu Ujian</th>
                                    <th>: {{ $ujian->jam }} Jam {{ $ujian->menit }} Menit</th>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            {{-- soal ujian & jawaban --}}
            <div id="toggleAccordion" class="shadow">
                <div class="card">
                    <div class="card-header bg-white" id="...">
                        <section class="mb-0 mt-0">
                            <div role="menu" class="" data-toggle="collapse" data-target="#defaultAccordionOne" aria-expanded="true" aria-controls="defaultAccordionOne" style="cursor: pointer;">
                                Soal Ujian & Jawaban (Klik untuk lihat & tutup)
                            </div>
                        </section>
                    </div>

                    <div id="defaultAccordionOne" class="collapse show" aria-labelledby="..." data-parent="#toggleAccordion">
                        <div class="card-body">
                        
                            <div class="row">
                                <div class="col-lg-9">
                                    <form id="examwizard-question" action="#" method="POST">
                                        <div class="widget shadow p-2">
                                            <div>
                                                @php
                                                    $no = 1;
                                                    $soal_hidden = '';
                                                @endphp
                                                @foreach ($ujian->detailujian as $soal)
                                                    @if($soal->tipe_soal == '1')
                                                        <div class="question <?= $soal_hidden ?> question-{{ $no }}"
                                                            data-question="{{ $no }}">
                                                            <div class="widget-heading pl-2 pt-2" style="border-bottom:1px solid #e0e6ed; display:flex; justify-content:space-between; align-items:center;">
                                                                <h6 style="font-weight:bold; margin:0;">Soal No. <span class="badge badge-primary no-soal">{{ $no }}</span> <span class="badge badge-primary ml-2">Pilihan Ganda</span></h6>
                                                                <button type="button" class="btn btn-warning btn-sm btn-edit-pg"
                                                                    data-id="{{ $soal->id }}"
                                                                    data-soal="{{ htmlspecialchars(strip_tags($soal->soal)) }}"
                                                                    data-pg1="{{ substr($soal->pg_1, 3) }}"
                                                                    data-pg2="{{ substr($soal->pg_2, 3) }}"
                                                                    data-pg3="{{ substr($soal->pg_3, 3) }}"
                                                                    data-pg4="{{ substr($soal->pg_4, 3) }}"
                                                                    data-pg5="{{ substr($soal->pg_5, 3) }}"
                                                                    data-jawaban="{{ $soal->jawaban }}">✏️ Edit</button>
                                                            </div>

                                                            <div class="widget p-3 mt-3">
                                                                <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                                    <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                        {!! $soal->soal !!}
                                                                    </h6>
                                                                </div>
                                                                <div class="widget-content mt-3">
                                                                    <div class="alert alert-danger hidden"></div>
                                                                    <div class="green-radio color-green">
                                                                        <ol type="A" style="color: #000; margin-left: -20px;">
                                                                            <!-- <li class="answer-number">
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_1, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_1, 3, strlen($soal->pg_1)) }}
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_2, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_2, 3, strlen($soal->pg_2)) }}
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_3, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_3, 3, strlen($soal->pg_3)) }}
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_4, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_4, 3, strlen($soal->pg_4)) }}
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_5, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_5, 3, strlen($soal->pg_5)) }}
                                                                                </label>
                                                                            </li> -->
                                                                            @foreach (range(1, 4) as $i)
                                                                                @php
                                                                                    $pg_var = 'pg_' . $i;
                                                                                    $pg_val = $soal->$pg_var;
                                                                                @endphp
                                                                                <li class="answer-number">
                                                                                    <label
                                                                                        for="answer-{{ $soal->id }}-{{ substr($pg_val, 0, 1) }}"
                                                                                        class="answer-text" style="color: #000;">
                                                                                        @if (str_contains($pg_val, '.jpg') || str_contains($pg_val, '.png') || str_contains($pg_val, 'https'))
                                                                                            <img src="{{ substr($pg_val, 3) }}" alt="Image Option" style="height: 200px" />
                                                                                        @else
                                                                                            <span></span>{{ substr($pg_val, 3, strlen($pg_val)) }}
                                                                                        @endif
                                                                                    </label>
                                                                                </li>
                                                                            @endforeach
                                                                        </ol>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    @elseif($soal->tipe_soal == '11')
                                                        <div class="question <?= $soal_hidden ?> question-{{ $no }}"
                                                            data-question="{{ $no }}">
                                                            <div class="widget-heading pl-2 pt-2" style="border-bottom:1px solid #e0e6ed; display:flex; justify-content:space-between; align-items:center;">
                                                                <h6 style="font-weight:bold; margin:0;">Soal No. <span class="badge badge-primary no-soal">{{ $no }}</span> <span class="badge badge-primary ml-2">Multiple Choice</span></h6>
                                                                <button type="button" class="btn btn-warning btn-sm btn-edit-pg"
                                                                    data-id="{{ $soal->id }}"
                                                                    data-soal="{{ htmlspecialchars(strip_tags($soal->soal)) }}"
                                                                    data-pg1="{{ substr($soal->pg_1, 3) }}"
                                                                    data-pg2="{{ substr($soal->pg_2, 3) }}"
                                                                    data-pg3="{{ substr($soal->pg_3, 3) }}"
                                                                    data-pg4="{{ substr($soal->pg_4, 3) }}"
                                                                    data-pg5="{{ substr($soal->pg_5, 3) }}"
                                                                    data-jawaban="{{ $soal->jawaban }}">✏️ Edit</button>
                                                            </div>

                                                            <div class="widget p-3 mt-3">
                                                                <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                                    <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                        {!! $soal->soal !!}
                                                                    </h6>
                                                                </div>
                                                                <div class="widget-content mt-3">
                                                                    <div class="alert alert-danger hidden"></div>
                                                                    <div class="green-radio color-green">
                                                                        <ol type="A" style="color: #000; margin-left: -20px;">
                                                                            <!-- <li class="answer-number">
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_1, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_1, 3, strlen($soal->pg_1)) }}
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_2, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_2, 3, strlen($soal->pg_2)) }}
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_3, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_3, 3, strlen($soal->pg_3)) }}
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_4, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_4, 3, strlen($soal->pg_4)) }}
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number">
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_5, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_5, 3, strlen($soal->pg_5)) }}
                                                                                </label>
                                                                            </li> -->

                                                                            @foreach (range(1, 4) as $i)
                                                                                @php
                                                                                    $pg_var = 'pg_' . $i;
                                                                                    $pg_val = $soal->$pg_var;
                                                                                @endphp
                                                                                <li class="answer-number">
                                                                                    <label
                                                                                        for="answer-{{ $soal->id }}-{{ substr($pg_val, 0, 1) }}"
                                                                                        class="answer-text" style="color: #000;">
                                                                                        @if (str_contains($pg_val, '.jpg') || str_contains($pg_val, '.png') || str_contains($pg_val, 'https'))
                                                                                            <img src="{{ substr($pg_val, 3) }}" alt="Image Option" style="height: 200px" />
                                                                                        @else
                                                                                            <span></span>{{ substr($pg_val, 3, strlen($pg_val)) }}
                                                                                        @endif
                                                                                    </label>
                                                                                </li>
                                                                            @endforeach

                                                                        </ol>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    @elseif($soal->tipe_soal == '12')
                                                        <div class="question <?= $soal_hidden ?> question-{{ $no }}"
                                                            data-question="{{ $no }}">
                                                            <div class="widget-heading pl-2 pt-2" style="border-bottom:1px solid #e0e6ed; display:flex; justify-content:space-between; align-items:center;">
                                                                <h6 style="font-weight:bold; margin:0;">Soal No. <span class="badge badge-primary no-soal">{{ $no }}</span> <span class="badge badge-primary ml-2">Benar/Salah</span></h6>
                                                                <button type="button" class="btn btn-warning btn-sm btn-edit-pg"
                                                                    data-id="{{ $soal->id }}"
                                                                    data-soal="{{ htmlspecialchars(strip_tags($soal->soal)) }}"
                                                                    data-pg1="{{ substr($soal->pg_1, 3) }}"
                                                                    data-pg2="{{ substr($soal->pg_2, 3) }}"
                                                                    data-pg3="{{ substr($soal->pg_3, 3) }}"
                                                                    data-pg4="{{ substr($soal->pg_4, 3) }}"
                                                                    data-pg5="{{ substr($soal->pg_5, 3) }}"
                                                                    data-jawaban="{{ $soal->jawaban }}">✏️ Edit</button>
                                                            </div>

                                                            <div class="widget p-3 mt-3">
                                                                <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                                    <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                        {!! $soal->soal !!}
                                                                    </h6>
                                                                </div>
                                                                <div class="widget-content mt-3">
                                                                    <div class="alert alert-danger hidden"></div>
                                                                    <div class="green-radio color-green">
                                                                        <ol type="A" style="color: #000; margin-left: -20px;">
                                                                            <li class="answer-number" style="list-style-type: none;">
                                                                                <input type="radio" id="answer-{{ $soal->id }}-{{ substr($soal->pg_1, 0, 1) }}" name="answer[{{ $soal->id }}]" value="{{ substr($soal->pg_1, 0, 1) }}" {{ $soal->jawaban == substr($soal->pg_1, 0, 1) ? 'checked' : '' }} disabled>
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_1, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_1, 3, strlen($soal->pg_1)) }}
                                                                                </label>
                                                                            </li>
                                                                            <li class="answer-number" style="list-style-type: none;">
                                                                                <input type="radio" id="answer-{{ $soal->id }}-{{ substr($soal->pg_1, 0, 1) }}" name="answer[{{ $soal->id }}]" value="{{ substr($soal->pg_1, 0, 1) }}" {{ $soal->jawaban == substr($soal->pg_2, 0, 1) ? 'checked' : '' }} disabled>
                                                                                <label
                                                                                    for="answer-{{ $soal->id }}-{{ substr($soal->pg_2, 0, 1) }}"
                                                                                    class="answer-text" style="color: #000;">
                                                                                    <span></span>{{ substr($soal->pg_2, 3, strlen($soal->pg_2)) }}
                                                                                </label>
                                                                            </li>
                                                                        </ol>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    @elseif($soal->tipe_soal == '13')
                                                        <?php
                                                            $pg_1_soal = [];
                                                            $pg_1_answer = [];
                                                            $pg_1_lines = explode("\n", trim($soal->pg_1));

                                                            foreach ($pg_1_lines as $line) {
                                                                if(trim($line) == '') continue;

                                                                $parts = explode("", $line);
                                                                $pg_1_soal[substr($parts[0], 0, 1)] = substr($parts[0], 3);
                                                                $pg_1_answer[substr($parts[1], 0, 1)] = substr($parts[1], 3);
                                                            }

                                                            $pg_2_lines =null;
                                                            $pg_2_lines = explode("\n", trim($soal->pg_2));
                                                            $pg_pengecoh = [];

                                                            foreach ($pg_2_lines as $line) {
                                                                if(trim($line) == '') continue;

                                                                $pg_pengecoh[substr($line, 0, 1)] = substr($line, 3);
                                                            }
                                                        ?>
                                                        <div class="question <?= $soal_hidden ?> question-{{ $no }}"
                                                            data-question="{{ $no }}">
                                                            <div class="widget-heading pl-2 pt-2" style="border-bottom:1px solid #e0e6ed; display:flex; justify-content:space-between; align-items:center;">
                                                                <h6 style="font-weight:bold; margin:0;">Soal No. <span class="badge badge-primary no-soal">{{ $no }}</span> <span class="badge badge-primary ml-2">Mencocokan</span> <span class="badge badge-secondary ml-1">{{ $soal->bobot }} soal</span></h6>
                                                                <button type="button" class="btn btn-warning btn-sm btn-edit-pg"
                                                                    data-id="{{ $soal->id }}"
                                                                    data-soal="{{ htmlspecialchars(strip_tags($soal->soal)) }}"
                                                                    data-pg1="{{ substr($soal->pg_1, 3) }}"
                                                                    data-pg2="{{ substr($soal->pg_2, 3) }}"
                                                                    data-pg3="{{ substr($soal->pg_3, 3) }}"
                                                                    data-pg4="{{ substr($soal->pg_4, 3) }}"
                                                                    data-pg5="{{ substr($soal->pg_5, 3) }}"
                                                                    data-jawaban="{{ $soal->jawaban }}">✏️ Edit</button>
                                                            </div>

                                                            <div class="widget p-3 mt-3">
                                                                <div class="widget-heading" style="border-bottom: 1px solid #e0e6ed;">
                                                                    <h6 class="question-title color-green" style="word-wrap: break-word">
                                                                        {!! $soal->soal !!}
                                                                    </h6>
                                                                </div>
                                                                <div class="widget-content mt-3">
                                                                    <div class="alert alert-danger hidden"></div>
                                                                    <div class="green-radio color-green">
                                                                        @php
                                                                            $index = 1;
                                                                        @endphp
                                                                        @foreach ($pg_1_soal as $key => $pg_1)
                                                                            <div class="row">
                                                                                <div class="col-lg-6 mb-1">
                                                                                    <div class="form-control pernyataan{{ $index }}" style="cursor: pointer;">
                                                                                        <input type="radio" name="pg_{{ $index }}[]" required data-id="{{ $key }}" value="{{ $key }}" disabled>
                                                                                        <label class="text-black" style="cursor: pointer;">{{ $pg_1 }}</label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-6 mb-1">
                                                                                    <div class="form-control pernyataan{{ $index }}" style="cursor: pointer;">
                                                                                        <input type="radio" name="pg_{{ $index }}_answer[]" required data-id="{{ $key }}" value="{{ $key }}" disabled>
                                                                                        <label class="text-black" style="cursor: pointer;">{{ $pg_1_answer[$key] }}</label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            @php
                                                                                $index++;
                                                                            @endphp
                                                                        @endforeach

                                                                        @foreach ($pg_pengecoh as $key => $pg_pengecoh)
                                                                            <div class="row">
                                                                                <div class="col-lg-6 mb-1">
                                                                                </div>
                                                                                <div class="col-lg-6 mb-1">
                                                                                    <div class="form-control" style="cursor: pointer;">
                                                                                        <input type="radio" name="pg_{{ $index }}_answer[]" required data-id="{{ $key }}" value="{{ $key }}" disabled>
                                                                                        <label class="text-black" style="cursor: pointer;">{{ $pg_pengecoh }}</label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            @php
                                                                                $index++;
                                                                            @endphp
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>


                                                    @endif
                                                    @php
                                                        $soal_hidden = 'hidden';
                                                        $no++;
                                                    @endphp
                                                @endforeach
                                            </div>
                                            <!-- SOAL -->

                                            <input type="hidden" value="1" id="currentQuestionNumber" name="currentQuestionNumber" />
                                            <input type="hidden" value="{{ $ujian->detailujian->count() }}" id="totalOfQuestion"
                                                name="totalOfQuestion" />
                                            <input type="hidden" value="[]" id="markedQuestion" name="markedQuestions" />
                                            <!-- END SOAL -->
                                        </div>
                                    </form>

                                </div>

                                <div class="col-lg-3" id="quick-access-section" class="table-responsive">
                                    <div class="widget shadow p-3">
                                        <div class="widget-content">
                                            <table class="table text-center table-hover">
                                                <thead class="question-response-header">
                                                    <tr>
                                                        <th class="text-center">No. Soal</th>
                                                        <th class="text-center">Jawaban</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $no = 1;
                                                    @endphp
                                                    @foreach ($ujian->detailujian as $soal)
                                                        <tr class="question-response-rows" data-question="{{ $no }}"
                                                            style="cursor: pointer;">
                                                            <td style="font-weight: bold;">{{ $no }}</td>
                                                            <td class="question-response-rows-value" @if($soal->tipe_soal == 13) title="Klik untuk melihat jawaban Mencocokan Pernyataan" data-toggle="tooltip" @endif>{{ $soal->jawaban }}{{ $soal->bobot != null ? $soal->bobot . ' soal' : '' }}</td>
                                                        </tr>
                                                        @php
                                                            $no++;
                                                        @endphp
                                                    @endforeach

                                                </tbody>
                                            </table>
                                            <div class="text-nowrap text-center">
                                                <a href="javascript:void(0)" class="btn btn-success" id="quick-access-prev">
                                                    &laquo;
                                                </a>
                                                <span class="alert alert-info" id="quick-access-info"></span>
                                                <a href="javascript:void(0)" class="btn btn-success" id="quick-access-next">&raquo;</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Exmas Footer - Multi Step Pages Footer -->
                            <div class="row mt-3">
                                <div class="col-lg-12 exams-footer p-3">
                                    <div class="row">
                                        <div class="col-sm-1 back-to-prev-question-wrapper text-center">
                                            <a href="javascript:void(0);" id="back-to-prev-question" class="btn btn-success disabled">
                                                Back
                                            </a>
                                        </div>
                                        <div class="col-sm-2 footer-question-number-wrapper text-center">
                                            <div>
                                                <span id="current-question-number-label">1</span>
                                                <span>Dari <b>{{ $ujian->detailujian->count() }}</b></span>
                                            </div>
                                            <div>
                                                Nomor Soal
                                            </div>
                                        </div>
                                        <div class="col-sm-1 go-to-next-question-wrapper text-center">
                                            <a href="javascript:void(0);" id="go-to-next-question" class="btn btn-success">
                                                Next
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>


            {{-- Ujian siswa & nilai --}}
            <div id="iconsAccordion" class="accordion-icons shadow mt-3">
                <div class="card">
                    <div class="card-header bg-white" id="...">
                        <section class="mb-0 mt-0">
                            <div role="menu" class="" data-toggle="collapse" data-target="#iconAccordionOne" aria-expanded="true" aria-controls="iconAccordionOne" style="cursor: pointer;">
                                Nilai Siswa (Klik untuk lihat & tutup)
                            </div>
                        </section>
                    </div>

                    <div id="iconAccordionOne" class="collapse show" aria-labelledby="..." data-parent="#iconsAccordion">
                        <div class="card-body">
                        
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="widget p-3 shadow">
                                        <div class="widget-heading pl-2 pb-2" style="border-bottom: 1px solid #e0e6ed;">
                                            Nilai Siswa
                                        </div>

                                        <div class="widget-content pt-3">
                                            <a href="{{ url('/guru/campuran_cetak/' . $ujian->kode) }}" class="btn btn-info btn-sm" target="_blank"><span data-feather="printer"></span> Cetak</a>
                                            <a href="{{ url('/guru/campuran_ekspor/' . $ujian->kode) }}" class="btn btn-success btn-sm" target="_blank"><span data-feather="file-text"></span> Ekspor Excel</a>
                                            <a href="{{ url('/guru/ujian_reset/' . $ujian->kode) }}" class="btn btn-danger btn-sm reset-ujian-siswa"><span data-feather="refresh-ccw"></span> Reset Ujian Siswa</a>
                                            <div class="table-responsive mt-3">
                                                <table class="table table-bordered text-nowrap">
                                                    <thead>
                                                        <tr class="text-center">
                                                            <th>Nama Siswa</th>
                                                            <th>Benar</th>
                                                            <th>Salah</th>
                                                            <th>Tidak Dijawab</th>
                                                            <th>Nilai</th>
                                                            <th>opsi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($ujian->waktuujian as $s)
                                                            @if ($s->selesai == null)
                                                                <tr class="text-center">
                                                                    <td>{{ $s->siswa->nama_siswa }}</td>
                                                                    <td colspan="5">Belum Mengerjakan Ujian</td>
                                                                </tr>
                                                            @else
                                                                @php
                                                                    $total_soal_pg = $ujian->detailujian->count();
                                                                    $salah = 0;
                                                                    $benar = 0;
                                                                    $tidakDijawab = 0;
                                                                    foreach ($s->pgsiswa as $jawaban) {
                                                                        if ($jawaban->kode == $ujian->kode) {
                                                                            if($jawaban->detailujian->tipe_soal == 13){
                                                                                $bobot = $jawaban->detailujian->bobot;
                                                                                $total_soal_pg += $bobot - 1; 
                                                                                $cekDijawab = strlen($jawaban->jawaban) / 2;
                                                                                $benar += $jawaban->benar;
                                                                                $tidakDijawab +=  $bobot - $cekDijawab;
                                                                                $salah += $cekDijawab - $jawaban->benar;
                                                                            } else {
                                                                                if ($jawaban->benar == '0') {
                                                                                    $salah++;
                                                                                } elseif ($jawaban->benar == '1') {
                                                                                    $benar++;
                                                                                } elseif ($jawaban->benar === null) {
                                                                                    $tidakDijawab++;
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                @endphp
                                                                <tr class="text-center">
                                                                    <td>{{ $s->siswa->nama_siswa }}</td>
                                                                    <td>{{ $benar }}</td>
                                                                    <td>{{ $salah }}</td>
                                                                    <td>{{ $tidakDijawab }}</td>
                                                                    <td>
                                                                        @php
                                                                            $nilai = ($benar / $total_soal_pg) * 100;
                                                                        @endphp
                                                                        {{ round($nilai) }} / 100
                                                                    </td>
                                                                    <td>
                                                                        <a href="{{ url("/guru/ujian_campuran/" . $ujian->kode . "/" . $s->siswa->id) }}" class="btn btn-info btn-sm"><span data-feather="eye"></span></a>
                                                                        <a href="{{ url("/guru/ujian_reset/" . $ujian->kode . "/" . $s->siswa->id) }}" class="btn btn-danger btn-sm reset-ujian"><span data-feather="refresh-ccw"></span></a>
                                                                    </td>
                                                                </tr> 
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>


            <a href="{{ url('/guru/ujian') }}" class="btn btn-danger btn-sm mt-3"><span data-feather="arrow-left-circle"></span> kembali</a>
        </div>
        @include('template.footer')
    </div>
    <!--  END CONTENT AREA  -->
    {!! session('pesan') !!}
    @include('error.ew-t-p')
    <script>
        $('.reset-ujian').on('click', function(e) {
            var href = $(this).attr('href');
            e.preventDefault();
            swal({
                title: 'Reset Ujian Siswa?',
                text: "Ujian siswa berikut akan di Reset. Pastikan siswa tidak sedang berada di dalam menu ujian!",
                type: 'warning',
                showCancelButton: true,
                cancelButtonText: 'tidak',
                confirmButtonText: 'ya, reset',
                padding: '2em'
            }).then(function(result) {
                if (result.value) {
                    document.location.href = href;
                }
            });
        });
        $('.reset-ujian-siswa').on('click', function(e) {
            var href = $(this).attr('href');
            e.preventDefault();
            swal({
                title: 'Reset Ujian Semua Siswa?',
                text: "Ujian semua siswa akan di Reset. Pastikan siswa tidak sedang berada di dalam menu ujian!",
                type: 'warning',
                showCancelButton: true,
                cancelButtonText: 'tidak',
                confirmButtonText: 'ya, reset',
                padding: '2em'
            }).then(function(result) {
                if (result.value) {
                    document.location.href = href;
                }
            });
        });
    </script>

    {{-- MODAL EDIT SOAL CAMPURAN --}}
    <div class="modal fade" id="modalEditPg" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Soal</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-pg-id">
                    <div class="form-group">
                        <label>Soal</label>
                        <textarea id="edit-pg-soal" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group"><label>Pilihan A</label><input type="text" id="edit-pg-1" class="form-control"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><label>Pilihan B</label><input type="text" id="edit-pg-2" class="form-control"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><label>Pilihan C</label><input type="text" id="edit-pg-3" class="form-control"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><label>Pilihan D</label><input type="text" id="edit-pg-4" class="form-control"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><label>Pilihan E</label><input type="text" id="edit-pg-5" class="form-control"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kunci Jawaban <small class="text-muted">(A/B/C/D/E)</small></label>
                                <input type="text" id="edit-pg-jawaban" class="form-control" maxlength="5" style="text-transform:uppercase;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btn-simpan-pg">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).on('click', '.btn-edit-pg', function () {
            var btn = $(this);
            $('#edit-pg-id').val(btn.data('id'));
            $('#edit-pg-soal').val(btn.data('soal'));
            $('#edit-pg-1').val(btn.data('pg1'));
            $('#edit-pg-2').val(btn.data('pg2'));
            $('#edit-pg-3').val(btn.data('pg3'));
            $('#edit-pg-4').val(btn.data('pg4'));
            $('#edit-pg-5').val(btn.data('pg5'));
            $('#edit-pg-jawaban').val(btn.data('jawaban'));
            $('#modalEditPg').modal('show');
        });

        $('#btn-simpan-pg').on('click', function () {
            var id = $('#edit-pg-id').val();
            $.ajax({
                url: '{{ url("/guru/edit_soal_pg") }}/' + id,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    soal: $('#edit-pg-soal').val(),
                    pg_1: $('#edit-pg-1').val(),
                    pg_2: $('#edit-pg-2').val(),
                    pg_3: $('#edit-pg-3').val(),
                    pg_4: $('#edit-pg-4').val(),
                    pg_5: $('#edit-pg-5').val(),
                    jawaban: $('#edit-pg-jawaban').val().toUpperCase(),
                },
                success: function () {
                    $('#modalEditPg').modal('hide');
                    swal({ title: 'Berhasil!', text: 'Soal berhasil diperbarui.', type: 'success', padding: '2em' })
                        .then(function () { location.reload(); });
                },
                error: function () {
                    swal({ title: 'Gagal!', text: 'Terjadi kesalahan.', type: 'error', padding: '2em' });
                }
            });
        });
    </script>
@endsection
