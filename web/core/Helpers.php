<?php

class Str
{
    public static function random(int $length = 16, ?string $pool = null): string
    {
        $chars = $pool ?: '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $max = strlen($chars) - 1;
        $out = '';
        for ($i = 0; $i < $length; $i++) {
            $out .= $chars[random_int(0, $max)];
        }
        return $out;
    }

    public static function replace(string $search, string $replace, string $subject): string
    {
        return str_replace($search, $replace, $subject);
    }

    public static function replaceLast(string $search, string $replace, string $subject): string
    {
        if ($search === '') {
            return $subject;
        }
        $pos = strrpos($subject, $search);
        if ($pos !== false) {
            return substr_replace($subject, $replace, $pos, strlen($search));
        }
        return $subject;
    }

    public static function substr(string $string, int $start, ?int $length = null): string
    {
        return $length === null ? mb_substr($string, $start) : mb_substr($string, $start, $length);
    }
}

class Hash
{
    public static function make(string $value): string
    {
        return password_hash($value, PASSWORD_BCRYPT);
    }

    public static function check(string $value, ?string $hashedValue): bool
    {
        if (!$hashedValue) {
            return false;
        }
        return password_verify($value, $hashedValue);
    }
}

class SessionManager
{
    public function get(string $key, $default = null)
    {
        if (isset($_SESSION['_flash_current'][$key])) {
            return $_SESSION['_flash_current'][$key];
        }
        return $_SESSION[$key] ?? $default;
    }

    public function put(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]) || isset($_SESSION['_flash_current'][$key]);
    }
}

function config(string $key, $default = null)
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require WEB_ROOT . '/config/config.php';
    }
    $segments = explode('.', $key);
    $val = $cfg;
    foreach ($segments as $seg) {
        if (is_array($val) && array_key_exists($seg, $val)) {
            $val = $val[$seg];
        } else {
            return $default;
        }
    }
    return $val;
}

function env(string $key, $default = null)
{
    if ($key === 'APP_NAV_TITLE') {
        return config('app.nav_title', config('app.name', 'CBT Project'));
    }
    if ($key === 'APP_NAME') {
        return config('app.name', 'CBT Project');
    }
    $val = getenv($key);
    return $val !== false ? $val : $default;
}

function url(string $path = ''): string
{
    $base = rtrim(BASE_URL, '/');
    if ($path === '' || $path === '/') {
        return $base . '/';
    }
    return $base . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url($path);
}

function route(string $name, array $params = []): string
{
    return Router::getNamedRoute($name, $params);
}

function session(?string $key = null, $default = null)
{
    static $mgr = null;
    if ($mgr === null) {
        $mgr = new SessionManager();
    }
    if ($key === null) {
        return $mgr;
    }
    return $mgr->get($key, $default);
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function method_field(string $method): string
{
    return '<input type="hidden" name="_method" value="' . e(strtoupper($method)) . '">';
}

function old(string $key, $default = '')
{
    $old = $_SESSION['_old_current'] ?? [];
    return array_key_exists($key, $old) ? $old[$key] : $default;
}

function validation_error(string $field): ?string
{
    return $_SESSION['_errors_current'][$field] ?? null;
}

function has_error(string $field): bool
{
    return isset($_SESSION['_errors_current'][$field]);
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function bcrypt(string $value): string
{
    return Hash::make($value);
}

function view(string $name, array $data = []): string
{
    return View::render($name, $data);
}

function redirect(string $path): RedirectResponse
{
    return new RedirectResponse($path);
}

function json_response($data, int $status = 200): JsonResponse
{
    return new JsonResponse($data, $status);
}

function download_response(string $filePath, ?string $name = null): DownloadResponse
{
    return new DownloadResponse($filePath, $name);
}

function abort(int $code = 404, string $message = ''): void
{
    http_response_code($code);
    $viewFile = WEB_ROOT . "/views/errors/{$code}.php";
    if (file_exists($viewFile)) {
        echo View::render("errors.{$code}", ['message' => $message]);
    } else {
        echo "<h1>Error {$code}</h1><p>" . e($message ?: 'Page not found') . "</p>";
    }
    exit;
}

function swal_msg(string $title, string $text, string $type = 'success'): string
{
    $t = addslashes($title);
    $txt = str_replace(["\r", "\n", "'"], ['', ' ', "\\'"], $text);
    return "
        <script>
            swal({
                title: '{$t}',
                text: '{$txt}',
                type: '{$type}',
                padding: '2em'
            })
        </script>
    ";
}

function check_kelas($id_guru, $id_kelas): string
{
    $res = Gurukelas::where(['guru_id' => $id_guru, 'kelas_id' => $id_kelas])->get();
    return count($res) > 0 ? "checked='checked'" : '';
}

function check_mapel($id_guru, $id_mapel): string
{
    $res = Gurumapel::where(['guru_id' => $id_guru, 'mapel_id' => $id_mapel])->get();
    return count($res) > 0 ? "checked='checked'" : '';
}

function delete_public_file(string $relativePath): void
{
    $full = WEB_ROOT . '/' . ltrim($relativePath, '/');
    if (file_exists($full) && is_file($full)) {
        @unlink($full);
    }
}

function ujian_has_campuran_essay(Ujian $ujian): bool
{
    foreach ($ujian->detailujian as $d) {
        if ((int) ($d->tipe_soal ?? 0) === 15) {
            return true;
        }
    }
    return false;
}

/**
 * Format exam schedule (date & time) clearly in Indonesian for Siswa, Guru, and Admin dashboards.
 * Returns ['tanggal' => string, 'jam' => string, 'is_scheduled' => bool]
 */
function format_jadwal_ujian($waktuMulai, $waktuSelesai, $createdAt = null): array
{
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $fmtDate = function (int $ts) use ($bulan): string {
        return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    };

    $mulaiTs = !empty($waktuMulai) ? strtotime((string) $waktuMulai) : false;
    $selesaiTs = !empty($waktuSelesai) ? strtotime((string) $waktuSelesai) : false;

    if ($mulaiTs && $selesaiTs) {
        if (date('Y-m-d', $mulaiTs) === date('Y-m-d', $selesaiTs)) {
            return [
                'tanggal' => $fmtDate($mulaiTs),
                'jam' => date('H:i', $mulaiTs) . ' – ' . date('H:i', $selesaiTs) . ' WIB',
                'is_scheduled' => true,
            ];
        }
        return [
            'tanggal' => $fmtDate($mulaiTs) . ' – ' . $fmtDate($selesaiTs),
            'jam' => date('H:i', $mulaiTs) . ' – ' . date('H:i', $selesaiTs) . ' WIB',
            'is_scheduled' => true,
        ];
    }

    if ($mulaiTs) {
        return [
            'tanggal' => 'Mulai ' . $fmtDate($mulaiTs),
            'jam' => date('H:i', $mulaiTs) . ' WIB',
            'is_scheduled' => true,
        ];
    }

    if ($selesaiTs) {
        return [
            'tanggal' => 'Sampai ' . $fmtDate($selesaiTs),
            'jam' => date('H:i', $selesaiTs) . ' WIB',
            'is_scheduled' => true,
        ];
    }

    $createdStr = ($createdAt instanceof DateTimeHelper) ? (string) $createdAt : (string) ($createdAt ?? '');
    $createdTs = trim($createdStr) !== '' ? strtotime($createdStr) : false;
    if ($createdTs) {
        return [
            'tanggal' => $fmtDate($createdTs),
            'jam' => date('H:i', $createdTs) . ' WIB (Bebas)',
            'is_scheduled' => false,
        ];
    }

    return [
        'tanggal' => 'Jadwal Bebas',
        'jam' => 'Aktif',
        'is_scheduled' => false,
    ];
}

/**
 * Eager-load all relations on an Ujian (detailujian/detailessay, waktuujian, siswa, pgsiswa/essaysiswa)
 * in 4 SQL queries instead of 15,000+ N+1 queries at 300 students.
 */
function preload_ujian_full(Ujian $ujian): Ujian
{
    $kode = $ujian->kode;
    $isEssay = ((int) $ujian->jenis === 1);

    $waktus = WaktuUjian::where('kode', $kode)->get();
    $ujian->setRelation('waktuujian', $waktus);
    Model::preloadRelation($waktus, 'siswa', Siswa::class, 'siswa_id', 'id');

    if ($isEssay) {
        $details = DetailEssay::where('kode', $kode)->get();
        $ujian->setRelation('detailessay', $details);
        $detailMap = [];
        foreach ($details as $d) {
            $detailMap[(string) $d->id] = $d;
        }
        $allAns = EssaySiswa::where('kode', $kode)->get();
        $bySiswa = [];
        foreach ($allAns as $a) {
            $a->setRelation('detailessay', $detailMap[(string) $a->detail_ujian_id] ?? null);
            $bySiswa[(string) $a->siswa_id][] = $a;
        }
        foreach ($waktus as $w) {
            $w->setRelation('essaysiswa', new Collection($bySiswa[(string) $w->siswa_id] ?? []));
        }
    } else {
        $details = DetailUjian::where('kode', $kode)->get();
        $ujian->setRelation('detailujian', $details);
        $detailMap = [];
        foreach ($details as $d) {
            $detailMap[(string) $d->id] = $d;
        }
        $allAns = PgSiswa::where('kode', $kode)->get();
        $bySiswa = [];
        foreach ($allAns as $a) {
            $a->setRelation('detailujian', $detailMap[(string) $a->detail_ujian_id] ?? null);
            $bySiswa[(string) $a->siswa_id][] = $a;
        }
        foreach ($waktus as $w) {
            $w->setRelation('pgsiswa', new Collection($bySiswa[(string) $w->siswa_id] ?? []));
        }
    }

    return $ujian;
}

function hitung_skor_campuran(Ujian $ujian, $pgSiswaList): array
{
    $bobotObjektif = 0;
    $bobotEssay = 0;
    $hasEssay = false;

    foreach ($ujian->detailujian as $d) {
        $tipe = (int) ($d->tipe_soal ?? 1);
        if ($tipe === 13) {
            $bobotObjektif += max(1, (int) ($d->bobot ?: 1));
        } elseif ($tipe === 15) {
            $hasEssay = true;
            $bobotEssay += max(1, (int) ($d->bobot ?: 10));
        } else {
            $bobotObjektif += 1;
        }
    }

    $benar = 0;
    $salah = 0;
    $tidakDijawab = 0;
    $skorEssay = 0;
    $essayDijawab = 0;
    $essayTidakDijawab = 0;
    $essayBelumDinilai = 0;

    foreach ($pgSiswaList as $jawaban) {
        if ($jawaban->kode != $ujian->kode) continue;
        $du = $jawaban->detailujian;
        if (!$du) continue;
        $tipe = (int) ($du->tipe_soal ?? 1);

        if ($tipe === 13) {
            $b = max(1, (int) ($du->bobot ?: 1));
            $cekDijawab = (int) (strlen((string) ($jawaban->jawaban ?? '')) / 2);
            $bBenar = (int) ($jawaban->benar ?? 0);
            $benar += $bBenar;
            $tidakDijawab += max(0, $b - $cekDijawab);
            $salah += max(0, $cekDijawab - $bBenar);
        } elseif ($tipe === 15) {
            $jwb = trim((string) ($jawaban->jawaban ?? ''));
            if ($jwb === '') {
                $essayTidakDijawab++;
            } else {
                $essayDijawab++;
            }
            if ($jawaban->nilai_essay === null) {
                $essayBelumDinilai++;
            } else {
                $skorEssay += (int) $jawaban->nilai_essay;
            }
        } else {
            if ($jawaban->benar === null) {
                $tidakDijawab++;
            } elseif ((int) $jawaban->benar === 1) {
                $benar++;
            } else {
                $salah++;
            }
        }
    }

    $totalBobot = $bobotObjektif + $bobotEssay;
    $totalSkor = $benar + $skorEssay;
    $nilaiAkhir = $totalBobot > 0 ? round(($totalSkor / $totalBobot) * 100) : 0;

    return [
        'has_essay' => $hasEssay,
        'benar' => $benar,
        'salah' => $salah,
        'tidak_dijawab' => $tidakDijawab,
        'bobot_objektif' => $bobotObjektif,
        'skor_essay' => $skorEssay,
        'bobot_essay' => $bobotEssay,
        'essay_dijawab' => $essayDijawab,
        'essay_tidak_dijawab' => $essayTidakDijawab,
        'essay_belum_dinilai' => $essayBelumDinilai,
        'total_bobot' => $totalBobot,
        'total_skor' => $totalSkor,
        'nilai' => $nilaiAkhir,
    ];
}
