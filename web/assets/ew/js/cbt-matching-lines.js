(function (window, $) {
    'use strict';

    var PAIR_COLORS = [
        '#2563eb', // 1 Blue
        '#16a34a', // 2 Green
        '#d97706', // 3 Amber
        '#9333ea', // 4 Purple
        '#e11d48', // 5 Rose
        '#0891b2', // 6 Cyan
        '#ea580c', // 7 Orange
        '#4f46e5', // 8 Indigo
        '#65a30d', // 9 Lime
        '#c026d3'  // 10 Fuchsia
    ];

    function getColor(idx) {
        return PAIR_COLORS[(idx - 1) % PAIR_COLORS.length];
    }

    function drawForContainer(containerEl) {
        var $host = $(containerEl);
        if (!$host.is(':visible')) return;

        $host.addClass('cbt-match-host');
        var svg = $host.children('svg.cbt-match-svg')[0];
        if (!svg) {
            svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('class', 'cbt-match-svg');
            $host.prepend(svg);
        }

        while (svg.firstChild) {
            svg.removeChild(svg.firstChild);
        }

        // Only draw horizontal connectors when left and right columns sit side-by-side
        var hostRect = containerEl.getBoundingClientRect();
        if (hostRect.width <= 0 || hostRect.height <= 0) return;

        for (var k = 1; k <= 20; k++) {
            var $boxes = $host.find('.pernyataan' + k);
            if ($boxes.length < 2) continue;

            var leftEl = null;
            var rightEl = null;

            $boxes.each(function () {
                var $b = $(this);
                if ($b.find('.soal-kiri').length > 0 || $b.find('input[name^="pg_"][name$="[]"]').length > 0) {
                    leftEl = this;
                } else if ($b.find('.soal-kanan').length > 0 || $b.find('input[name*="_answer"]').length > 0) {
                    rightEl = this;
                }
            });

            if (!leftEl || !rightEl) {
                leftEl = $boxes[0];
                rightEl = $boxes[1];
            }

            var rL = leftEl.getBoundingClientRect();
            var rR = rightEl.getBoundingClientRect();
            if (rL.width === 0 || rR.width === 0) continue;

            // Skip line if stacked vertically on very small mobile screen
            if (rR.left < rL.right - 10) continue;

            var x1 = rL.right - hostRect.left;
            var y1 = (rL.top + rL.height / 2) - hostRect.top;
            var x2 = rR.left - hostRect.left;
            var y2 = (rR.top + rR.height / 2) - hostRect.top;
            var dx = Math.max(24, (x2 - x1) * 0.5);
            var color = getColor(k);

            var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            path.setAttribute('d', 'M ' + x1 + ' ' + y1 + ' C ' + (x1 + dx) + ' ' + y1 + ', ' + (x2 - dx) + ' ' + y2 + ', ' + x2 + ' ' + y2);
            path.setAttribute('fill', 'none');
            path.setAttribute('stroke', color);
            path.setAttribute('stroke-width', '2.5');
            path.setAttribute('stroke-linecap', 'round');
            svg.appendChild(path);

            var dotL = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            dotL.setAttribute('cx', x1);
            dotL.setAttribute('cy', y1);
            dotL.setAttribute('r', '4.5');
            dotL.setAttribute('fill', color);
            dotL.setAttribute('stroke', '#ffffff');
            dotL.setAttribute('stroke-width', '1.5');
            svg.appendChild(dotL);

            var dotR = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            dotR.setAttribute('cx', x2);
            dotR.setAttribute('cy', y2);
            dotR.setAttribute('r', '4.5');
            dotR.setAttribute('fill', color);
            dotR.setAttribute('stroke', '#ffffff');
            dotR.setAttribute('stroke-width', '1.5');
            svg.appendChild(dotR);
        }
    }

    function drawAllMatchingLines() {
        $('.question:not(.hidden) .green-radio').each(function () {
            if ($(this).find('.soal-pernyataan, [class*="pernyataan"]').length > 0) {
                drawForContainer(this);
            }
        });
    }

    window.CbtDrawMatchingLines = drawAllMatchingLines;

    $(document).ready(function () {
        if ($('.soal-pernyataan, [class*="pernyataan1"]').length === 0) return;

        // Initial draw (covers already-saved answers, finished review, and Guru/Bank Soal preview)
        setTimeout(drawAllMatchingLines, 80);

        // Highlight active picked box & redraw lines after click handler finishes
        $(document).on('click', '.soal-pernyataan', function () {
            var $box = $(this);
            var $q = $box.closest('.question');
            setTimeout(function () {
                $q.find('.soal-pernyataan').removeClass('pernyataan-aktif');
                $q.find('.soal-pernyataan input[type="radio"]:checked:not(:disabled)').each(function () {
                    $(this).closest('.soal-pernyataan').addClass('pernyataan-aktif');
                });
                drawAllMatchingLines();
            }, 30);
        });

        // Clean extra pernyataan6..20 classes & redraw (clear) lines on Reset
        $(document).on('click', '.reset-soal', function () {
            var $q = $(this).closest('.question');
            setTimeout(function () {
                var extraClasses = 'pernyataan-aktif';
                for (var k = 6; k <= 20; k++) extraClasses += ' pernyataan' + k;
                $q.find('.soal-pernyataan').removeClass(extraClasses);
                drawAllMatchingLines();
            }, 30);
        });

        // Redraw when navigating between questions
        $(document).on('click', '#go-to-next-question, #back-to-prev-question, .question-response-rows', function () {
            setTimeout(drawAllMatchingLines, 50);
        });

        // Redraw on window resize
        var rTimer = null;
        $(window).on('resize', function () {
            clearTimeout(rTimer);
            rTimer = setTimeout(drawAllMatchingLines, 100);
        });
    });
})(window, jQuery);
