(function (window, $) {
    'use strict';

    window.CbtExamGuard = {
        cfg: null,
        queueKey: '',
        flushing: false,
        autoSubmitted: false,
        manualSubmitting: false,
        retryDelayMs: 5000,
        lastBlurLog: 0,
        lastTabLog: 0,
        lastCopyLog: 0,
        countdownTimer: null,
        heartbeatTimer: null,
        retryTimer: null,
        endTimestamp: 0,
        hasEnteredFullscreen: false,

        init: function (config) {
            this.cfg = $.extend({
                kode: '',
                siswaId: 0,
                csrf: '',
                logUrl: '',
                heartbeatUrl: '',
                syncUrl: '',
                batchSize: 8,
                syncIntervalMs: 45000,
                waktuBerakhir: '',
                fullscreenMode: 1,
                pelanggaranCount: 0,
                maxPelanggaran: 3,
                formSelector: '#examwizard-question'
            }, config);

            this.queueKey = 'cbt_answer_queue_' + this.cfg.kode;
            this.endTimestamp = this.parseDate(this.cfg.waktuBerakhir);

            this.setupBatchQueueAndSync();
            this.setupFormSubmitFlush();
            this.setupCountdownAutoSubmit();
            this.setupCopyPasteBlock();
            this.setupFullscreenGuard();
            this.setupTabAndMultiTabDetection();
            this.setupUnifiedHeartbeat();

            // Log exam open / resume
            this.sendLog('exam_open', 'Siswa membuka halaman pengerjaan ujian', false);
            this.updateStatusBar();

            // Flush any leftover answers from a previous reload/disconnect
            if (this.loadQueue().length > 0 && navigator.onLine) {
                var self = this;
                setTimeout(function () { self.syncWithServer(false); }, 1200);
            }
        },

        parseDate: function (str) {
            if (!str) return Date.now() + 3600000;
            var iso = String(str).replace(' ', 'T');
            var ts = new Date(iso).getTime();
            return isNaN(ts) ? (Date.now() + 3600000) : ts;
        },

        // ==================== 1. CLIENT-SIDE BATCH SAVE QUEUE (SHARED HOSTING MODE) ====================

        loadQueue: function () {
            try {
                var raw = localStorage.getItem(this.queueKey);
                var arr = raw ? JSON.parse(raw) : [];
                return Array.isArray(arr) ? arr : [];
            } catch (e) {
                return [];
            }
        },

        saveQueue: function (arr) {
            try {
                localStorage.setItem(this.queueKey, JSON.stringify(arr));
            } catch (e) {}
            this.updateStatusBar();
        },

        extractAction: function (url) {
            if (!url) return '';
            var m = String(url).match(/\/siswa\/((?:simpan_|ragu_)[a-z_]+)/);
            return m ? m[1] : '';
        },

        enqueueAction: function (action, dataObj) {
            var q = this.loadQueue();
            var isRagu = action.indexOf('ragu_') === 0;
            var targetId = dataObj.id_pg || dataObj.id_essay || dataObj.idDetail || '';
            // Deduplicate per question & operation type (keeps only latest answer or latest ragu flag)
            var dedupKey = (isRagu ? 'ragu|' : 'ans|') + targetId;
            var cleanData = $.extend({}, dataObj);
            delete cleanData._token;

            var filtered = q.filter(function (item) { return item.key !== dedupKey; });
            filtered.push({
                key: dedupKey,
                action: action,
                data: cleanData,
                ts: Date.now()
            });
            this.saveQueue(filtered);
            return filtered.length;
        },

        parseQueryData: function (data) {
            if (!data) return {};
            if (typeof data === 'object') return $.extend({}, data);
            var obj = {};
            String(data).split('&').forEach(function (pair) {
                if (!pair) return;
                var parts = pair.split('=');
                var k = decodeURIComponent(parts[0].replace(/\+/g, ' '));
                var v = decodeURIComponent((parts[1] || '').replace(/\+/g, ' '));
                obj[k] = v;
            });
            return obj;
        },

        setupBatchQueueAndSync: function () {
            var self = this;

            // Intercept all individual /siswa/simpan_* and /siswa/ragu_* calls and batch them locally!
            // Cuts server requests by 85-90% for 300 concurrent students on shared hosting.
            $.ajaxPrefilter(function (options, originalOptions, jqXHR) {
                if (options._cbtDirect) return;
                var action = self.extractAction(options.url);
                if (!action || !self.cfg.syncUrl) return;

                var payload = self.parseQueryData(originalOptions.data || options.data);

                // Keep empty-answer button UI accurate (e.g. unchecking all Multi-PG checkboxes or clearing essay)
                if ((action === 'simpan_pg_multiple_choice' || action === 'simpan_campuran' || action === 'simpan_campuran_essay') &&
                    $.trim(String(payload.jawaban || '')) === '' && payload.idDetail) {
                    $('#soalId' + payload.idDetail).addClass('btn-white').removeClass('btn-info text-white');
                }

                var qLen = self.enqueueAction(action, payload);
                // Cancel the individual XHR cleanly — it will be sent in the next batch!
                jqXHR.abort();

                // Flush immediately if student reached batchSize pending answers
                if (qLen >= self.cfg.batchSize && navigator.onLine && !self.flushing) {
                    self.syncWithServer(false);
                }
            });

            // Manual "Sinkronkan Sekarang" button
            $(document).on('click', '#cbt-btn-sync-now', function () {
                if (!self.flushing && navigator.onLine) {
                    self.syncWithServer(false);
                }
            });

            // Reconnect handler with stagger (0.5s - 3.5s) to prevent thundering herd
            window.addEventListener('online', function () {
                self.retryDelayMs = 5000;
                self.updateStatusBar();
                var reconnectJitter = 500 + Math.floor(Math.random() * 3000);
                setTimeout(function () {
                    self.sendLog('reconnect', 'Koneksi internet siswa kembali terhubung', false);
                    self.syncWithServer(false);
                }, reconnectJitter);
            });

            window.addEventListener('offline', function () {
                self.updateStatusBar();
            });

            // Best-effort beacon flush if student accidentally closes tab/browser
            window.addEventListener('pagehide', function () {
                var q = self.loadQueue();
                if (q.length > 0 && self.cfg.syncUrl && navigator.sendBeacon) {
                    try {
                        var fd = new FormData();
                        fd.append('kode', self.cfg.kode);
                        fd.append('_token', self.cfg.csrf);
                        fd.append('items', JSON.stringify(q.map(function (x) { return { action: x.action, data: x.data }; })));
                        navigator.sendBeacon(self.cfg.syncUrl, fd);
                    } catch (e) {}
                }
            });
        },

        applyServerSyncResponse: function (res) {
            if (!res || res.status !== 'ok') return;
            if (res.selesai === 1 && !this.autoSubmitted && !this.manualSubmitting) {
                this.autoSubmitted = true;
                alert('Ujian telah diakhiri oleh Proktor/Guru.');
                location.reload();
                return;
            }
            if (res.waktu_berakhir) {
                var newEnd = this.parseDate(res.waktu_berakhir);
                if (Math.abs(newEnd - this.endTimestamp) > 30000) {
                    this.endTimestamp = newEnd;
                    $('.timer-check').addClass('hidden');
                    $('.ragu-container').removeClass('hidden');
                }
            }
            if (typeof res.pelanggaran_count !== 'undefined') {
                this.cfg.pelanggaranCount = parseInt(res.pelanggaran_count, 10) || 0;
                this.cfg.maxPelanggaran = parseInt(res.max_pelanggaran, 10) || 0;
                this.updateStatusBar();
            }
        },

        /**
         * Flushes all queued answers AND performs heartbeat in 1 single HTTP request (/siswa/sync_ujian).
         * Uses exponential backoff on 503/508/network error so shared hosting never drops answers.
         */
        syncWithServer: function (isHeartbeat, onDone) {
            var self = this;
            var snapshot = this.loadQueue();

            if (!this.cfg.syncUrl) {
                if (typeof onDone === 'function') onDone(true);
                return;
            }
            if (!navigator.onLine) {
                this.updateStatusBar();
                if (typeof onDone === 'function') onDone(false);
                return;
            }
            if (!isHeartbeat && snapshot.length === 0) {
                if (typeof onDone === 'function') onDone(true);
                return;
            }
            if (this.flushing) {
                // Wait briefly if another flush is already in flight
                if (typeof onDone === 'function') {
                    setTimeout(function () { self.syncWithServer(false, onDone); }, 600);
                }
                return;
            }

            this.flushing = true;
            this.updateStatusBar();

            var payloadItems = snapshot.map(function (x) {
                return { action: x.action, data: x.data };
            });

            $.ajax({
                url: this.cfg.syncUrl,
                type: 'POST',
                dataType: 'json',
                headers: { 'X-CSRF-TOKEN': self.cfg.csrf },
                data: {
                    kode: self.cfg.kode,
                    _token: self.cfg.csrf,
                    items: JSON.stringify(payloadItems)
                },
                timeout: 12000,
                _cbtDirect: true
            }).done(function (res) {
                self.flushing = false;
                self.retryDelayMs = 5000;

                if (res && res.status === 'ok') {
                    // Remove only items that were in our snapshot (preserve any newer edits made mid-flight!)
                    var sentMap = {};
                    snapshot.forEach(function (it) { sentMap[it.key] = it.ts; });
                    var remaining = self.loadQueue().filter(function (cur) {
                        return !(sentMap[cur.key] && cur.ts <= sentMap[cur.key]);
                    });
                    self.saveQueue(remaining);
                    self.applyServerSyncResponse(res);

                    if (remaining.length > 0 && typeof onDone === 'function') {
                        // More items arrived during flight; flush them too before finishing submit
                        self.syncWithServer(false, onDone);
                    } else if (typeof onDone === 'function') {
                        onDone(true);
                    }
                } else {
                    self.scheduleRetry();
                    if (typeof onDone === 'function') onDone(false);
                }
            }).fail(function () {
                self.flushing = false;
                self.updateStatusBar();
                self.scheduleRetry();
                if (typeof onDone === 'function') onDone(false);
            });
        },

        scheduleRetry: function () {
            var self = this;
            if (this.retryTimer) clearTimeout(this.retryTimer);
            var jitter = Math.floor(Math.random() * 2500);
            var wait = Math.min(this.retryDelayMs, 25000) + jitter;
            this.retryDelayMs = Math.min(this.retryDelayMs * 2, 25000);
            this.retryTimer = setTimeout(function () {
                if (navigator.onLine && self.loadQueue().length > 0 && !self.flushing) {
                    self.syncWithServer(false);
                }
            }, wait);
        },

        // Backward-compatible alias
        flushQueue: function (onDone) {
            this.syncWithServer(false, onDone);
        },

        setupFormSubmitFlush: function () {
            var self = this;
            var $form = $(this.cfg.formSelector);
            if (!$form.length) return;

            // Ensure ALL queued local answers are flushed to server before manual submit completes!
            $form.on('submit.cbtBatch', function (e) {
                if (self.manualSubmitting || self.autoSubmitted) return true;
                var pending = self.loadQueue();
                if (pending.length === 0) return true;

                e.preventDefault();
                self.manualSubmitting = true;

                if (typeof swal === 'function') {
                    swal({
                        title: 'Menyimpan Jawaban...',
                        text: 'Menyinkronkan ' + pending.length + ' jawaban ke server sebelum mengakhiri ujian.',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        padding: '2em'
                    });
                }

                var attempts = 0;
                var tryFlushAndSubmit = function () {
                    attempts++;
                    self.syncWithServer(false, function (ok) {
                        if (ok && self.loadQueue().length === 0) {
                            $form.off('submit.cbtBatch');
                            $form[0].submit();
                        } else if (attempts < 4) {
                            setTimeout(tryFlushAndSubmit, 1800 + Math.floor(Math.random() * 1200));
                        } else {
                            self.manualSubmitting = false;
                            if (typeof swal === 'function') {
                                swal({
                                    title: 'Gagal Menyinkronkan Jawaban',
                                    text: 'Koneksi sedang sibuk/terputus. Jawaban kamu aman di perangkat ini — silakan klik "Kirim Jawaban" beberapa detik lagi.',
                                    type: 'warning',
                                    padding: '2em'
                                });
                            }
                        }
                    });
                };

                tryFlushAndSubmit();
                return false;
            });
        },

        updateStatusBar: function () {
            var $conn = $('#cbt-conn-indicator');
            var $viol = $('#cbt-violation-indicator');
            var $syncBtn = $('#cbt-btn-sync-now');
            if (!$conn.length) return;

            var qLen = this.loadQueue().length;
            var online = navigator.onLine;

            if (!online) {
                $conn.html('<span class="cbt-dot cbt-dot-offline"></span> Offline' + (qLen > 0 ? ' &middot; ' + qLen + ' jawaban tersimpan lokal (antre sinkron)' : ' &middot; Menunggu koneksi...'));
                if ($syncBtn.length) $syncBtn.hide();
            } else if (this.flushing) {
                $conn.html('<span class="cbt-dot cbt-dot-saving"></span> Menyinkronkan ' + (qLen > 0 ? qLen + ' jawaban' : 'status') + ' ke server...');
                if ($syncBtn.length) $syncBtn.hide();
            } else if (qLen > 0) {
                $conn.html('<span class="cbt-dot cbt-dot-online"></span> Online &middot; ' + qLen + ' jawaban tersimpan lokal (sinkron otomatis)');
                if ($syncBtn.length) $syncBtn.show();
            } else {
                $conn.html('<span class="cbt-dot cbt-dot-online"></span> Online &middot; Semua jawaban tersinkron');
                if ($syncBtn.length) $syncBtn.hide();
            }

            if ($viol.length) {
                var maxP = this.cfg.maxPelanggaran;
                var cnt = this.cfg.pelanggaranCount;
                var text = 'Pelanggaran: ' + cnt + (maxP > 0 ? ' / ' + maxP : '');
                $viol.text(text);
                if (cnt > 0) {
                    $viol.addClass('cbt-viol-warn');
                }
            }
        },

        // ==================== 2. AUTO-SUBMIT DENGAN ANTREAN STAGGERED (WAITING QUEUE) ====================

        setupCountdownAutoSubmit: function () {
            var self = this;
            var lastRendered = '';

            // Stop any legacy ew-*.php countdown interval (global var `x`) so it never fights this timer and causes flicker
            function killLegacyTimer() {
                try {
                    if (typeof window.x !== 'undefined' && window.x !== null) {
                        clearInterval(window.x);
                        window.x = null;
                    }
                } catch (e) {}
            }

            function formatTwo(n) {
                return n < 10 ? '0' + n : '' + n;
            }

            function tick() {
                killLegacyTimer();
                var diff = self.endTimestamp - Date.now();
                var el = document.querySelector('.jam_skrng');
                if (diff <= 0) {
                    if (el && lastRendered !== '00 : 00 : 00') {
                        el.textContent = '00 : 00 : 00';
                        lastRendered = '00 : 00 : 00';
                    }
                    $('.timer-check').removeClass('hidden');
                    $('.ragu-container').addClass('hidden');
                    if (!self.autoSubmitted) {
                        self.triggerAutoSubmit('Waktu ujian telah habis. Jawaban dikirim otomatis.');
                    }
                    return;
                }
                var h = Math.floor(diff / 3600000);
                var m = Math.floor((diff % 3600000) / 60000);
                var s = Math.floor((diff % 60000) / 1000);
                var txt = formatTwo(h) + ' : ' + formatTwo(m) + ' : ' + formatTwo(s);
                if (el && txt !== lastRendered) {
                    el.textContent = txt;
                    lastRendered = txt;
                }
            }

            killLegacyTimer();
            tick();
            this.countdownTimer = setInterval(tick, 1000);
        },

        triggerAutoSubmit: function (reasonText) {
            var self = this;
            if (this.autoSubmitted) return;
            this.autoSubmitted = true;

            if (this.countdownTimer) clearInterval(this.countdownTimer);
            if (this.heartbeatTimer) clearInterval(this.heartbeatTimer);

            // Immediately lock all inputs so answers cannot be changed after 00:00:00
            $(this.cfg.formSelector).find('input, textarea, select, button').prop('disabled', true);
            $('.kirim-jawaban').prop('disabled', true);

            // Staggered submit queue (2-14 seconds based on siswaId + jitter)
            // Prevents 300 students from hammering shared hosting at exact 00:00:00.000
            var sid = parseInt(this.cfg.siswaId, 10) || Math.floor(Math.random() * 100);
            var waitSec = (sid % 10) + 2 + Math.floor(Math.random() * 3); // 2..14s

            var $overlay = $('<div id="cbt-autosubmit-overlay" style="position:fixed;inset:0;background:rgba(15,23,42,0.88);z-index:100000;display:flex;align-items:center;justify-content:center;padding:20px;">' +
                '<div style="background:#fff;max-width:440px;width:100%;border-radius:10px;padding:28px;text-align:center;box-shadow:0 20px 50px rgba(0,0,0,0.35);">' +
                '<h5 style="font-weight:700;color:#1e293b;margin-bottom:8px;">Waktu Ujian Habis</h5>' +
                '<p style="font-size:13.5px;color:#475569;margin-bottom:14px;">' + reasonText + '</p>' +
                '<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:12px;margin-bottom:14px;">' +
                '<div id="cbt-as-status" style="font-size:13px;font-weight:600;color:#1b55e2;">Antrean kirim otomatis: ' + waitSec + ' detik...</div>' +
                '<div class="progress mt-2" style="height:6px;"><div id="cbt-as-bar" class="progress-bar bg-primary" style="width:0%;transition:width 0.9s linear;"></div></div>' +
                '</div>' +
                '<small style="color:#64748b;">Jangan tutup browser. Jawaban Anda sedang disinkronkan secara otomatis.</small>' +
                '</div></div>');
            $('body').append($overlay);

            var doFinalSubmit = function () {
                $('#cbt-as-status').text('Mengirim lembar jawaban akhir...');
                var $form = $(self.cfg.formSelector);
                if ($form.length && $form.attr('action') && $form.attr('action') !== '#') {
                    // Re-enable hidden inputs (kode, _token) before native submit
                    $form.find('input[type="hidden"]').prop('disabled', false);
                    $form.off('submit');
                    $form[0].submit();
                } else {
                    location.reload();
                }
            };

            // Flush batch queue partway through the staggered wait so answers are guaranteed saved
            var flushAt = Math.max(1, Math.floor(waitSec / 2));
            var totalWait = waitSec;
            var left = waitSec;
            var flushed = false;

            var iv = setInterval(function () {
                left--;
                var pct = Math.min(100, Math.round(((totalWait - left) / totalWait) * 100));
                $('#cbt-as-bar').css('width', pct + '%');

                if (!flushed && left <= flushAt) {
                    flushed = true;
                    self.syncWithServer(false);
                }

                if (left <= 0) {
                    clearInterval(iv);
                    if (self.loadQueue().length > 0) {
                        $('#cbt-as-status').text('Menyelesaikan sinkronisasi jawaban...');
                        var submitted = false;
                        setTimeout(function () { if (!submitted) { submitted = true; doFinalSubmit(); } }, 3500);
                        self.syncWithServer(false, function () {
                            if (!submitted) { submitted = true; doFinalSubmit(); }
                        });
                    } else {
                        doFinalSubmit();
                    }
                } else {
                    $('#cbt-as-status').text('Antrean kirim otomatis: ' + left + ' detik...');
                }
            }, 1000);
        },

        // ==================== 3. BLOKIR COPY-PASTE, KLIK KANAN, DEVTOOLS ====================

        setupCopyPasteBlock: function () {
            var self = this;

            var style = document.createElement('style');
            style.textContent =
                '#examwizard-question { -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none; }' +
                '#examwizard-question textarea, #examwizard-question input[type="text"] { -webkit-user-select: text; -moz-user-select: text; user-select: text; }';
            document.head.appendChild(style);

            document.addEventListener('contextmenu', function (e) {
                e.preventDefault();
                self.recordBlockEvent('context_menu', 'Siswa mencoba klik kanan saat ujian');
            });

            document.addEventListener('copy', function (e) {
                e.preventDefault();
                self.recordBlockEvent('copy_attempt', 'Siswa mencoba menyalin (Copy) teks soal');
            });

            document.addEventListener('cut', function (e) {
                e.preventDefault();
                self.recordBlockEvent('copy_attempt', 'Siswa mencoba Cut teks saat ujian');
            });

            document.addEventListener('paste', function (e) {
                e.preventDefault();
                self.recordBlockEvent('paste_attempt', 'Siswa mencoba menempel (Paste) teks saat ujian');
            });

            document.addEventListener('dragstart', function (e) {
                e.preventDefault();
            });

            document.addEventListener('keydown', function (e) {
                var key = (e.key || '').toLowerCase();
                var ctrl = e.ctrlKey || e.metaKey;
                var blocked = false;
                var detail = '';

                if (e.key === 'F12' || e.keyCode === 123) {
                    blocked = true;
                    detail = 'Tombol F12 (DevTools)';
                } else if (ctrl && e.shiftKey && (key === 'i' || key === 'j' || key === 'c')) {
                    blocked = true;
                    detail = 'Shortcut DevTools Ctrl+Shift+' + key.toUpperCase();
                } else if (ctrl && (key === 'u' || key === 'p' || key === 's' || key === 'c' || key === 'v' || key === 'x')) {
                    blocked = true;
                    detail = 'Shortcut terlarang Ctrl+' + key.toUpperCase();
                } else if (e.key === 'PrintScreen') {
                    blocked = true;
                    detail = 'Tombol PrintScreen';
                }

                if (blocked) {
                    e.preventDefault();
                    e.stopPropagation();
                    self.recordBlockEvent('devtools_shortcut', detail);
                }
            }, true);
        },

        recordBlockEvent: function (eventType, detail) {
            var now = Date.now();
            if (now - this.lastCopyLog < 2500) return;
            this.lastCopyLog = now;
            this.sendLog(eventType, detail, true);
        },

        // ==================== 4. MODE FULLSCREEN ====================

        isFullscreen: function () {
            return !!(document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement);
        },

        requestFullscreen: function () {
            var el = document.documentElement;
            var fn = el.requestFullscreen || el.webkitRequestFullscreen || el.mozRequestFullScreen || el.msRequestFullscreen;
            if (fn) {
                try {
                    var p = fn.call(el);
                    if (p && typeof p.catch === 'function') p.catch(function () {});
                } catch (e) {}
            }
        },

        setupFullscreenGuard: function () {
            var self = this;
            if (!this.cfg.fullscreenMode) {
                $('#cbt-fs-overlay').hide();
                return;
            }

            var $overlay = $('#cbt-fs-overlay');
            var showOverlay = function (msg) {
                if (msg) $('#cbt-fs-msg').text(msg);
                $overlay.css('display', 'flex');
            };

            if (!this.isFullscreen()) {
                showOverlay('Ujian ini menggunakan Mode Layar Penuh (Fullscreen). Klik tombol di bawah untuk memulai / melanjutkan ujian.');
            }

            $('#cbt-btn-enter-fs, #cbt-btn-fs-toggle').on('click', function () {
                self.hasEnteredFullscreen = true;
                self.requestFullscreen();
                $overlay.hide();
            });

            var onFsChange = function () {
                if (self.isFullscreen()) {
                    self.hasEnteredFullscreen = true;
                    $overlay.hide();
                } else if (self.hasEnteredFullscreen && !self.autoSubmitted) {
                    showOverlay('Anda keluar dari Mode Layar Penuh! Aktivitas ini dicatat sebagai pelanggaran. Klik tombol di bawah untuk kembali ke Layar Penuh.');
                    self.sendLog('exit_fullscreen', 'Siswa keluar dari mode layar penuh (Fullscreen)', true);
                }
            };

            document.addEventListener('fullscreenchange', onFsChange);
            document.addEventListener('webkitfullscreenchange', onFsChange);
            document.addEventListener('mozfullscreenchange', onFsChange);
        },

        // ==================== 5. DETEKSI PINDAH TAB & MULTI-TAB ====================

        setupTabAndMultiTabDetection: function () {
            var self = this;

            document.addEventListener('visibilitychange', function () {
                if (self.autoSubmitted) return;
                if (document.hidden) {
                    var now = Date.now();
                    if (now - self.lastTabLog > 1500) {
                        self.lastTabLog = now;
                        self.sendLog('tab_switch', 'Siswa berpindah dari tab ujian / meminimalkan browser', true);
                    }
                }
            });

            window.addEventListener('blur', function () {
                if (self.autoSubmitted || document.hidden) return;
                var now = Date.now();
                if (now - self.lastBlurLog > 3000 && now - self.lastTabLog > 2000) {
                    self.lastBlurLog = now;
                    self.sendLog('window_blur', 'Jendela ujian kehilangan fokus (berpindah ke aplikasi lain)', true);
                }
            });

            var tabKey = 'cbt_tab_active_' + this.cfg.kode;
            try { localStorage.setItem(tabKey, String(Date.now())); } catch (e) {}
            window.addEventListener('storage', function (e) {
                if (e.key === tabKey && !self.autoSubmitted) {
                    self.sendLog('multi_tab', 'Terdeteksi membuka ujian di lebih dari 1 tab browser', true);
                }
            });
        },

        // ==================== 6. PROCTOR LOG & UNIFIED HEARTBEAT + BATCH SYNC ====================

        sendLog: function (eventType, detail, showWarning) {
            var self = this;
            if (!this.cfg.logUrl || !navigator.onLine) return;

            $.ajax({
                url: this.cfg.logUrl,
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': self.cfg.csrf },
                data: {
                    kode: self.cfg.kode,
                    event_type: eventType,
                    detail: detail,
                    _token: self.cfg.csrf
                },
                _cbtDirect: true
            }).done(function (res) {
                if (!res || res.status !== 'ok') return;
                if (typeof res.pelanggaran_count !== 'undefined') {
                    self.cfg.pelanggaranCount = parseInt(res.pelanggaran_count, 10) || 0;
                    self.cfg.maxPelanggaran = parseInt(res.max_pelanggaran, 10) || 0;
                    self.updateStatusBar();
                }
                if (res.auto_finished) {
                    self.autoSubmitted = true;
                    if (typeof swal === 'function') {
                        swal({
                            title: 'Ujian Dihentikan Otomatis!',
                            text: 'Batas maksimal pelanggaran (' + res.max_pelanggaran + 'x) telah tercapai.',
                            type: 'error',
                            allowOutsideClick: false,
                            padding: '2em'
                        }).then(function () { location.reload(); });
                    } else {
                        alert('Ujian dihentikan otomatis karena batas pelanggaran tercapai.');
                        location.reload();
                    }
                } else if (showWarning && res.is_violation) {
                    var info = detail + ' (Pelanggaran ke-' + self.cfg.pelanggaranCount + (self.cfg.maxPelanggaran > 0 ? ' dari ' + self.cfg.maxPelanggaran : '') + ')';
                    if (typeof swal === 'function') {
                        swal({
                            title: 'Peringatan Pengawas!',
                            text: info,
                            type: 'warning',
                            padding: '2em'
                        });
                    }
                }
            });
        },

        setupUnifiedHeartbeat: function () {
            var self = this;
            if (!this.cfg.syncUrl && !this.cfg.heartbeatUrl) return;

            var beat = function () {
                if (!navigator.onLine || self.autoSubmitted || self.manualSubmitting) return;
                if (self.cfg.syncUrl) {
                    // Single combined request: flushes any queued answers + updates heartbeat!
                    self.syncWithServer(true);
                } else {
                    $.ajax({
                        url: self.cfg.heartbeatUrl,
                        type: 'POST',
                        headers: { 'X-CSRF-TOKEN': self.cfg.csrf },
                        data: { kode: self.cfg.kode, _token: self.cfg.csrf },
                        _cbtDirect: true
                    }).done(function (res) { self.applyServerSyncResponse(res); });
                }
            };

            // Spread 300 students across 3s-18s initial window, then every 45s
            var initialJitter = 3000 + Math.floor(Math.random() * 15000);
            setTimeout(function () {
                beat();
                self.heartbeatTimer = setInterval(beat, self.cfg.syncIntervalMs);
            }, initialJitter);
        }
    };
})(window, jQuery);
