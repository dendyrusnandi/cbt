<script>

    $(".question-response-rows").click(function () {
        var e = $(this).data("question"),
            n = ".question-" + e;
        $(".question").addClass("hidden"),
            $(n).removeClass("hidden"),
            $("input[name=currentQuestionNumber]").val(e),
            $("#current-question-number-label").text(e),
            $("#back-to-prev-question").removeClass("disabled"),
            $("#go-to-next-question").removeClass("disabled")
    });

    var examWizard = $.fn.examWizard({
        finishOption: {
            enableModal: !0
        }
    });

    <?php if ($waktu_ujian->selesai == null): ?>
        var countDownDate = new Date("<?= e($waktu_ujian->waktu_berakhir) ?>").getTime(),
            x = setInterval(function () {
                var a = (new Date).getTime(),
                    e = countDownDate - a,
                    n = Math.floor(e / 864e5),
                    t = Math.floor(e % 864e5 / 36e5),
                    a = Math.floor(e % 36e5 / 6e4);
                document.querySelector(".jam_skrng").innerHTML = n + " : " + t + " : " + a,
                    e < 0 && (clearInterval(x),
                        document.querySelector(".jam_skrng").innerHTML = "00 : 00 : 00",
                        $(".timer-check").removeClass("hidden"),
                        $(".ragu-container").addClass("hidden"))
            }, 500);

        $(".soal-pg").click(function () {
            var a = "soalId" + $(this).attr("name");
            $("#" + a).removeClass("btn-white"),
                $("#" + a).addClass("btn-info"),
                $("#" + a).addClass("text-white");
            var e = $(this).attr("name"),
                n = $(this).data("pg_siswa"),
                a = $(this).val();;

           $.ajax({
                headers: {
                    "X-CSRF-TOKEN": "<?= e(csrf_token()) ?>"
                },
                type: "POST",
                data: {
                    idDetail: e,
                    id_pg: n,
                    jawaban: a,
                    _token: "<?= e(csrf_token()) ?>"
                },
                async: !0,
                url: "<?= e(url('/siswa/simpan_pg')) ?>",
                success: function (a) {
                    if(a != "jawaban dikirim"){
                        $("#soalId" + a).addClass("btn-white"),
                            $("#soalId" + a).removeClass("btn-info"),
                            $("#soalId" + a).removeClass("text-white");
                        console.log("jawaban dikirim")
                    } else {
                        console.log("jawaban dikirim")
                    }
                }
            })
        });

        $(".soal-benar_salah").click(function () {
            var a = "soalId" + $(this).attr("name");
            $("#" + a).removeClass("btn-white"),
                $("#" + a).addClass("btn-info"),
                $("#" + a).addClass("text-white");
            var e = $(this).attr("name"),
                n = $(this).data("pg_siswa"),
                a = $(this).val();;

           $.ajax({
                headers: {
                    "X-CSRF-TOKEN": "<?= e(csrf_token()) ?>"
                },
                type: "POST",
                data: {
                    idDetail: e,
                    id_pg: n,
                    jawaban: a,
                    _token: "<?= e(csrf_token()) ?>"
                },
                async: !0,
                url: "<?= e(url('/siswa/simpan_pg')) ?>",
                success: function (a) {
                    if(a != "jawaban dikirim"){
                        $("#soalId" + a).addClass("btn-white"),
                            $("#soalId" + a).removeClass("btn-info"),
                            $("#soalId" + a).removeClass("text-white");
                        console.log("jawaban dikirim")
                    } else {
                        console.log("jawaban dikirim")
                    }
                }
            })
        });
        $(".soal-checkbox").click(function () {
            var a = "soalId" + $(this).attr("name");
            $("#" + a).removeClass("btn-white"),
                $("#" + a).addClass("btn-info"),
                $("#" + a).addClass("text-white");
            var e = $(this).attr("name"),
                n = $(this).data("pg_siswa"),
                a = "";

            // Loop through checkboxes with class 'soal-checkbox' + $(this).attr("name")
            var checkboxClass = '.soal-checkbox' + $(this).attr("name");
            var checkedCount = $(checkboxClass + ":checked").length;

            if (checkedCount > 0) {
                $(checkboxClass + ":checked").each(function () {
                    a += $(this).val();
                });
            }

           $.ajax({
                headers: {
                    "X-CSRF-TOKEN": "<?= e(csrf_token()) ?>"
                },
                type: "POST",
                data: {
                    idDetail: e,
                    id_pg: n,
                    jawaban: a,
                    _token: "<?= e(csrf_token()) ?>"
                },
                async: !0,
                url: "<?= e(url('/siswa/simpan_pg_multiple_choice')) ?>",
                success: function (a) {
                    if(a != "jawaban dikirim"){
                        $("#soalId" + a).addClass("btn-white"),
                            $("#soalId" + a).removeClass("btn-info"),
                            $("#soalId" + a).removeClass("text-white");
                        console.log("jawaban dikirim")
                    } else {
                        console.log("jawaban dikirim")
                    }
                }
            })
        });


        var stateA = [];
        var stateA_position = [];
        var stateA_id = [];
        var stateA_index = [];
        var stateJawaban = [];


        $(".soal-pernyataan").click(function (e) {
            var no_soal = $(this).data('id');
            var radioInput = $(this).find('input[type=radio]');
            if(radioInput.prop('disabled')) {
                e.preventDefault();
                return;
            }
            var id = radioInput.attr('id');
            var name = radioInput.attr('name');
            var val = radioInput.attr('value');
            // console.log('no_soal',no_soal,' ',stateA[no_soal], ' ',stateA_position[no_soal], ' ',stateA_id[no_soal], ' ',stateJawaban[no_soal], ' ', $("#jawaban_" + no_soal).val());
            radioInput.prop('checked', true);
            if (stateA[no_soal] == undefined || stateA[no_soal] == '') {
                // console.log('.soal-kiri-'+no_soal)
                var countDijawab = 0;
                $('.soal-kiri-' + no_soal).parents().each(function() {
                    if ($(this).hasClass('pernyataan-dijawab')) {
                        countDijawab++;
                    }
                });
                // console.log(countDijawab);
                stateA_index[no_soal] = stateA_index[no_soal] ?? countDijawab + 1;
                stateJawaban[no_soal] = stateJawaban[no_soal] ?? $("#jawaban_" + no_soal).val();
                stateA[no_soal] = val;
                stateA_id[no_soal] = id;
                if (radioInput.hasClass('soal-kiri')) {
                    stateA_position[no_soal] = 'soal-kiri';
                } else {
                    stateA_position[no_soal] = 'soal-kanan';
                }
                // console.log('set stateA',[no_soal])
            } else if((radioInput.hasClass('soal-kiri') && stateA_position[no_soal] == 'soal-kiri') || (radioInput.hasClass('soal-kanan') && stateA_position[no_soal] == 'soal-kanan')) {
                stateA[no_soal] = val;
                stateA_id[no_soal] = id;
                // console.log('update stateA',[no_soal])
            } else {
                var stateB = val;
                var stateB_id = id;
                if(stateA_position[no_soal] == 'soal-kiri') {
                    stateJawaban[no_soal] = stateJawaban[no_soal] + stateA[no_soal] + '|' + stateB + ';';
                } else {
                    stateJawaban[no_soal] = stateJawaban[no_soal] + stateB + '|' + stateA[no_soal] + ';';
                }
                // console.log('cocokan ', stateA[no_soal] , '=', stateB);
                $('#' + stateA_id[no_soal]).prop('checked', false).attr('disabled', true).parent().addClass('pernyataan'+stateA_index[no_soal]).addClass('pernyataan-dijawab');
                $('#' + stateB_id).prop('checked', false).attr('disabled', true).parent().addClass('pernyataan'+stateA_index[no_soal]).addClass('pernyataan-dijawab');
                stateA[no_soal]="";
                stateA_position[no_soal]="";
                stateA_id[no_soal]="";
                stateA_index[no_soal]++;

                // if(stateA_index[no_soal] > 5) {
                    var a = "soalId" + no_soal;
                    $("#" + a).removeClass("btn-white"),
                        $("#" + a).addClass("btn-info"),
                        $("#" + a).addClass("text-white");
                    var e = no_soal,
                        n = $("#" + stateB_id).parent().data("pg_siswa"),
                        a = stateJawaban[no_soal];

                    $.ajax({
                        headers: {
                            "X-CSRF-TOKEN": "<?= e(csrf_token()) ?>"
                        },
                        type: "POST",
                        data: {
                            idDetail: e,
                            id_pg: n,
                            jawaban: a,
                            _token: "<?= e(csrf_token()) ?>"
                        },
                        async: !0,
                        url: "<?= e(url('/siswa/simpan_mencocokan_pernyataan')) ?>",
                        success: function (a) {
                            console.log(a)
                        }
                    })
                // }
            }
        })


        $(".reset-soal").click(function () {
            var id = $(this).data('id');
            // console.log('reset soal', id);
            $('input[name=kiri'+id+']').prop('checked', false).attr('disabled', false).parent().removeClass('pernyataan-dijawab').removeClass('pernyataan1').removeClass('pernyataan2').removeClass('pernyataan3').removeClass('pernyataan4').removeClass('pernyataan5');
            $('input[name=kanan'+id+']').prop('checked', false).attr('disabled', false).parent().removeClass('pernyataan-dijawab').removeClass('pernyataan1').removeClass('pernyataan2').removeClass('pernyataan3').removeClass('pernyataan4').removeClass('pernyataan5')
            stateA[id]="";
            stateA_position[id]="";
            stateA_id[id]="";
            stateA_index[id]=1;
            stateJawaban[id]="";

            var a = "soalId" + id;
            $("#" + a).addClass("btn-white"),
                $("#" + a).removeClass("btn-info"),
                $("#" + a).removeClass("text-white");
            var e = id,
                n = $(this).data("pg_siswa"),
                a = stateJawaban[id];

            $.ajax({
                headers: {
                    "X-CSRF-TOKEN": "<?= e(csrf_token()) ?>"
                },
                type: "POST",
                data: {
                    idDetail: e,
                    id_pg: n,
                    jawaban: a,
                    _token: "<?= e(csrf_token()) ?>"
                },
                async: !0,
                url: "<?= e(url('/siswa/simpan_mencocokan_pernyataan')) ?>",
                success: function (a) {
                    console.log(a)
                }
            })
        })

        var essayTimers = {};
        function simpanCampuranEssay($el) {
            var idDetail = $el.attr("name");
            var idPg = $el.data("pg_siswa");
            var val = $el.val();
            var $btn = $("#soalId" + idDetail);
            if ($.trim(val) !== "") {
                $btn.removeClass("btn-white").addClass("btn-info text-white");
            } else {
                $btn.addClass("btn-white").removeClass("btn-info text-white");
            }
            $.ajax({
                headers: {
                    "X-CSRF-TOKEN": "<?= e(csrf_token()) ?>"
                },
                type: "POST",
                data: {
                    idDetail: idDetail,
                    id_pg: idPg,
                    jawaban: val,
                    _token: "<?= e(csrf_token()) ?>"
                },
                async: !0,
                url: "<?= e(url('/siswa/simpan_campuran_essay')) ?>",
                success: function (res) {
                    if (res != "jawaban dikirim") {
                        $("#soalId" + res).addClass("btn-white").removeClass("btn-info text-white");
                    }
                }
            });
        }

        $(".soal-campuran-essay").on("change blur", function () {
            var idDetail = $(this).attr("name");
            if (essayTimers[idDetail]) {
                clearTimeout(essayTimers[idDetail]);
            }
            simpanCampuranEssay($(this));
        }).on("input", function () {
            var $el = $(this);
            var idDetail = $el.attr("name");
            if ($.trim($el.val()) !== "") {
                $("#soalId" + idDetail).removeClass("btn-white").addClass("btn-info text-white");
            } else {
                $("#soalId" + idDetail).addClass("btn-white").removeClass("btn-info text-white");
            }
            clearTimeout(essayTimers[idDetail]);
            essayTimers[idDetail] = setTimeout(function () {
                simpanCampuranEssay($el);
            }, 1200);
        });

        $(".ragu").click(function () {
            var a,
                e = "soalId" + $(this).data("mark_name");
            $(this).is(":checked") ? ($("#" + e).removeClass("btn-white"),
                $("#" + e).addClass("btn-warning"),
                a = $(this).data("id_pg"),
                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": "<?= e(csrf_token()) ?>"
                    },
                    type: "POST",
                    data: {
                        ragu: 1,
                        id_pg: a,
                        _token: "<?= e(csrf_token()) ?>"
                    },
                    async: !0,
                    url: "<?= e(url('/siswa/ragu_pg')) ?>",
                    success: function (a) {
                        console.log(a)
                    }
                })) : ($("#" + e).removeClass("btn-warning"),
                $("#" + e).hasClass("btn-info") ? $("#" + e).removeClass("btn-white") : $("#" + e).addClass("btn-white"),
                a = $(this).data("id_pg"),
                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": "<?= e(csrf_token()) ?>"
                    },
                    type: "POST",
                    data: {
                        ragu: null,
                        id_pg: a,
                        _token: "<?= e(csrf_token()) ?>"
                    },
                    async: !0,
                    url: "<?= e(url('/siswa/ragu_pg')) ?>",
                    success: function (a) {
                        console.log(a)
                    }
                }))
        });

        $("#go-to-next-question").click(function () {
            var a = $("input[name=currentQuestionNumber]").val(),
                e = parseInt(a) + parseInt(1),
                a = "ragus-" + e;
            e <= "<?= e($ujian->detailujian->count()) ?>" && ($(".ragus").addClass("hidden"),
                $("." + a).removeClass("hidden"))
        });

        $("#back-to-prev-question").click(function () {
            var a = $("input[name=currentQuestionNumber]").val(),
                e = parseInt(a) - parseInt(1),
                a = "ragus-" + e;
            0 != e && ($(".ragus").addClass("hidden"),
                $("." + a).removeClass("hidden"))
        });

        $(".kirim-jawaban").on("click", function (a) {
            a.preventDefault(),
                swal({
                    title: "apakah kamu yakin?",
                    text: "pastikan anda sudah menjawab soal dengan benar!",
                    type: "warning",
                    showCancelButton: !0,
                    cancelButtonText: "tidak",
                    confirmButtonText: "ya, kirim",
                    padding: "2em"
                }).then(function (a) {
                    a.value && $("#examwizard-question").submit()
                })
        });
    <?php endif; ?>

</script>
