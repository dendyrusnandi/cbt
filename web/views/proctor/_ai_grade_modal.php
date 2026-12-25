<?php
    $aiPrefix = (session()->get('role') === 1) ? '/admin' : '/guru';
?>
<!-- Modal Progress Penilaian AI (1 Siswa = 1 Request) -->
<div class="modal fade" id="modalAiGrading" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Penilaian Otomatis Gemini AI (1 Siswa = 1 Request)</h5>
                <button type="button" class="close" data-dismiss="modal" id="ai-modal-close-x"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between mb-1" style="font-size:13px;">
                    <span id="ai-progress-label">Menyiapkan antrean siswa...</span>
                    <strong id="ai-progress-pct">0%</strong>
                </div>
                <div class="progress mb-3" style="height:8px;">
                    <div id="ai-progress-bar" class="progress-bar bg-primary" style="width:0%;"></div>
                </div>
                <div id="ai-grade-log" style="max-height:280px; overflow-y:auto; border:1px solid #e0e6ed; border-radius:6px; padding:10px; font-size:12.5px; background:#f8fafc;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm" id="ai-btn-stop">Hentikan</button>
                <button type="button" class="btn btn-primary btn-sm" id="ai-btn-done" style="display:none;" onclick="location.reload()">Selesai &amp; Muat Ulang Nilai</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var aiBase = "<?= e(rtrim(url('/'), '/')) ?>";
        var aiPrefix = "<?= e($aiPrefix) ?>";
        var aiKode = "<?= e($ujian->kode) ?>";
        var aiCsrf = "<?= e(csrf_token()) ?>";
        var aiStop = false;

        function escHtml(s) {
            return $('<div>').text(s == null ? '' : String(s)).html();
        }

        function appendLog(html) {
            var $box = $('#ai-grade-log');
            $box.append('<div class="py-1" style="border-bottom:1px solid #e2e8f0;">' + html + '</div>');
            $box.scrollTop($box[0].scrollHeight);
        }

        // Single student AI grading button
        $(document).on('click', '.btn-ai-grade-one', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var sid = $btn.data('siswa-id');
            var nama = $btn.data('nama') || ('Siswa #' + sid);
            swal({
                title: 'Nilai Otomatis dengan Gemini AI?',
                text: 'Semua soal essai milik ' + nama + ' akan dinilai dalam 1 request API.',
                type: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Nilai AI',
                cancelButtonText: 'Batal',
                padding: '2em'
            }).then(function (r) {
                if (!r.value) return;
                $btn.prop('disabled', true).text('Menilai...');
                $.ajax({
                    url: aiBase + aiPrefix + '/ai_grade_essay/' + aiKode + '/' + sid,
                    type: 'POST',
                    dataType: 'json',
                    data: { _token: aiCsrf },
                    success: function (res) {
                        $btn.prop('disabled', false).text('Nilai AI');
                        if (res && res.ok) {
                            swal({
                                title: 'Selesai Dinilai!',
                                text: 'Total Nilai: ' + res.total_nilai + ' (' + res.used_key + ')',
                                type: 'success',
                                padding: '2em'
                            }).then(function () { location.reload(); });
                        } else {
                            swal({
                                title: 'Gagal',
                                text: (res && res.message) ? res.message : 'Gagal menilai dengan AI.',
                                type: 'error',
                                padding: '2em'
                            });
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).text('Nilai AI');
                        var msg = 'Gagal menghubungi server AI.';
                        try { var j = JSON.parse(xhr.responseText); if (j.message) msg = j.message; } catch (ex) {}
                        swal({ title: 'Gagal', text: msg, type: 'error', padding: '2em' });
                    }
                });
            });
        });

        // Batch all completed students (1 student = 1 request, queued sequentially with delay)
        $(document).on('click', '.btn-ai-grade-all', function (e) {
            e.preventDefault();
            swal({
                title: 'Nilai Semua Siswa dengan Gemini AI?',
                text: 'Setiap siswa yang sudah selesai ujian akan dinilai bertahap (1 siswa = 1 request, failover otomatis API 1 → API 2).',
                type: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Mulai Penilaian AI',
                cancelButtonText: 'Batal',
                padding: '2em'
            }).then(function (r) {
                if (!r.value) return;
                aiStop = false;
                $('#ai-grade-log').html('');
                $('#ai-progress-bar').css('width', '0%');
                $('#ai-progress-pct').text('0%');
                $('#ai-progress-label').text('Mengambil daftar siswa yang sudah selesai...');
                $('#ai-btn-stop').show().prop('disabled', false).text('Hentikan');
                $('#ai-btn-done').hide();
                $('#modalAiGrading').modal('show');

                $.getJSON(aiBase + aiPrefix + '/ai_grade_students/' + aiKode, function (res) {
                    var list = (res && res.students) ? res.students : [];
                    if (list.length === 0) {
                        $('#ai-progress-label').text('Belum ada siswa yang menyelesaikan ujian ini.');
                        $('#ai-btn-stop').hide();
                        $('#ai-btn-done').show();
                        return;
                    }

                    var total = list.length;
                    var idx = 0;

                    function nextStudent() {
                        if (aiStop || idx >= total) {
                            $('#ai-progress-label').text(aiStop ? 'Dihentikan oleh pengguna.' : ('Selesai menilai ' + idx + ' dari ' + total + ' siswa.'));
                            $('#ai-btn-stop').hide();
                            $('#ai-btn-done').show();
                            return;
                        }
                        var s = list[idx];
                        var num = idx + 1;
                        $('#ai-progress-label').text('Menilai siswa ' + num + ' / ' + total + ': ' + s.nama_siswa + '...');

                        $.ajax({
                            url: aiBase + aiPrefix + '/ai_grade_essay/' + aiKode + '/' + s.siswa_id,
                            type: 'POST',
                            dataType: 'json',
                            data: { _token: aiCsrf },
                            success: function (gr) {
                                if (gr && gr.ok) {
                                    appendLog('<strong>' + escHtml(s.nama_siswa) + '</strong> &rarr; Total Nilai: <strong>' + gr.total_nilai + '</strong> <span class="text-muted">(' + escHtml(gr.used_key) + ')</span>');
                                } else {
                                    appendLog('<strong>' + escHtml(s.nama_siswa) + '</strong> &rarr; <span class="text-danger">Gagal: ' + escHtml((gr && gr.message) || 'Error') + '</span>');
                                }
                            },
                            error: function (xhr) {
                                var msg = 'HTTP ' + xhr.status;
                                try { var j = JSON.parse(xhr.responseText); if (j.message) msg = j.message; } catch (ex) {}
                                appendLog('<strong>' + escHtml(s.nama_siswa) + '</strong> &rarr; <span class="text-danger">Gagal: ' + escHtml(msg) + '</span>');
                            },
                            complete: function () {
                                idx++;
                                var pct = Math.round((idx / total) * 100);
                                $('#ai-progress-bar').css('width', pct + '%');
                                $('#ai-progress-pct').text(pct + '%');
                                if (idx < total && !aiStop) {
                                    setTimeout(nextStudent, 2000);
                                } else {
                                    nextStudent();
                                }
                            }
                        });
                    }

                    nextStudent();
                });
            });
        });

        $('#ai-btn-stop').on('click', function () {
            aiStop = true;
            $(this).prop('disabled', true).text('Menghentikan...');
        });
    })();
</script>
