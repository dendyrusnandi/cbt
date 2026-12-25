<?php

declare(strict_types=1);

define('WEB_ROOT', __DIR__);

// Compute BASE_PATH & BASE_URL dynamically so it works in /cbt10/web or any subfolder / virtual host
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$basePath = rtrim(dirname($scriptName), '/');
if ($basePath === '.' || $basePath === '/') {
    $basePath = '';
}
define('BASE_PATH', $basePath);
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('BASE_URL', $scheme . '://' . $host . BASE_PATH);

// Load core classes & helpers
require_once WEB_ROOT . '/core/Helpers.php';
date_default_timezone_set(config('app.timezone', 'Asia/Jakarta'));

if (config('app.debug', false)) {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Detect high-frequency AJAX endpoints that only read session (no flash/session writes)
$rawReqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (BASE_PATH !== '' && str_starts_with($rawReqPath, BASE_PATH)) {
    $rawReqPath = substr($rawReqPath, strlen(BASE_PATH)) ?: '/';
}
$isStatelessAjax = (bool) preg_match(
    '#^/(waktu_ujian_berakhir|siswa/(simpan_|ragu_|proctor_log|heartbeat|sync_ujian)|(guru|admin)/(ujian_monitor_data|proctor_logs|nilai_|ai_grade_))#',
    $rawReqPath
);

// Start PHP native session (immediately unlock file for high-frequency AJAX to avoid lock contention at 300+ users)
if (session_status() === PHP_SESSION_NONE) {
    if ($isStatelessAjax) {
        session_start(['read_and_close' => true]);
    } else {
        session_start();
    }
}
if (!$isStatelessAjax) {
    $_SESSION['_flash_current'] = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    $_SESSION['_old_current'] = $_SESSION['_old'] ?? [];
    unset($_SESSION['_old']);
    $_SESSION['_errors_current'] = $_SESSION['_errors'] ?? [];
    unset($_SESSION['_errors']);
}

require_once WEB_ROOT . '/core/Database.php';
require_once WEB_ROOT . '/core/DateTimeHelper.php';
require_once WEB_ROOT . '/core/Collection.php';
require_once WEB_ROOT . '/core/Model.php';
require_once WEB_ROOT . '/core/Request.php';
require_once WEB_ROOT . '/core/Response.php';
require_once WEB_ROOT . '/core/Router.php';
require_once WEB_ROOT . '/core/View.php';

// Load models
require_once WEB_ROOT . '/models/Models.php';

// Lazy-autoload controllers & heavy helpers (ExcelHelper, MailHelper, GeminiAiService) only when needed
spl_autoload_register(function (string $class): void {
    $controllerFile = WEB_ROOT . '/controllers/' . $class . '.php';
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        return;
    }
    $coreFile = WEB_ROOT . '/core/' . $class . '.php';
    if (file_exists($coreFile)) {
        require_once $coreFile;
    }
});

// ==================== ROUTES ====================

// Auth
Router::get('/', [AuthController::class, 'index'])->name('login');
Router::get('/fitur', [AuthController::class, 'fitur']);
Router::get('/install', [AuthController::class, 'install']);
Router::get('/register', [AuthController::class, 'register'])->name('register');
Router::get('/recovery', [AuthController::class, 'recovery']);
Router::get('/change_password/{token:token}', [AuthController::class, 'change_password']);
Router::get('/logout', [AuthController::class, 'logout']);
Router::post('/login', [AuthController::class, 'login']);
Router::post('/install', [AuthController::class, 'install_']);
Router::post('/register', [AuthController::class, 'register_']);
Router::post('/recovery', [AuthController::class, 'recovery_']);
Router::get('/aktivasi/{token:token}', [AuthController::class, 'aktivasi']);
Router::post('/change_password/{token:token}', [AuthController::class, 'change_password_']);

// Admin
Router::get('/admin', [AdminController::class, 'index'])->middleware('is_admin');
Router::get('/admin/profile', [AdminController::class, 'profile'])->middleware('is_admin');
Router::post('/admin/edit_profile/{admin:id}', [AdminController::class, 'edit_profile'])->middleware('is_admin');
Router::post('/admin/edit_password/{admin:id}', [AdminController::class, 'edit_password'])->middleware('is_admin');
Router::post('/admin/smtp_email/{id}', [AdminController::class, 'smtp_email'])->middleware('is_admin');
Router::post('/admin/ai_settings', [AiGradingController::class, 'save_settings'])->middleware('is_admin');
Router::post('/admin/ai_test', [AiGradingController::class, 'test_api'])->middleware('is_admin');
Router::get('/admin/ai_grade_students/{kode}', [AiGradingController::class, 'list_gradable_students'])->middleware('is_admin');
Router::post('/admin/ai_grade_essay/{kode}/{siswa_id}', [AiGradingController::class, 'grade_student'])->middleware('is_admin');
Router::post('/admin/nilai_campuran_essay', [UjianGuruController::class, 'nilai_campuran_essay'])->middleware('is_admin');

// Admin - Siswa
Router::get('/admin/siswa', [AdminController::class, 'siswa'])->middleware('is_admin');
Router::get('/admin/edit_siswa', [AdminController::class, 'edit_siswa'])->name('ajaxsiswa')->middleware('is_admin');
Router::get('/admin/impor_siswa', [AdminController::class, 'impor_siswa'])->middleware('is_admin');
Router::get('/admin/ekspor_siswa', [AdminController::class, 'ekspor_siswa'])->middleware('is_admin');
Router::post('/admin/tambah_siswa', [AdminController::class, 'tambah_siswa_'])->middleware('is_admin');
Router::post('/admin/edit_siswa', [AdminController::class, 'edit_siswa_'])->middleware('is_admin');
Router::post('/admin/impor_siswa', [AdminController::class, 'impor_siswa_'])->middleware('is_admin');
Router::get('/admin/hapus_siswa/{siswa:nis}', [AdminController::class, 'hapus_siswa'])->middleware('is_admin');

// Admin - Guru
Router::get('/admin/guru', [AdminController::class, 'guru'])->middleware('is_admin');
Router::get('/admin/edit_guru', [AdminController::class, 'edit_guru'])->name('ajaxguru')->middleware('is_admin');
Router::get('/admin/impor_guru', [AdminController::class, 'impor_guru'])->middleware('is_admin');
Router::get('/admin/ekspor_guru', [AdminController::class, 'ekspor_guru'])->middleware('is_admin');
Router::post('/admin/tambah_guru', [AdminController::class, 'tambah_guru_'])->middleware('is_admin');
Router::post('/admin/edit_guru', [AdminController::class, 'edit_guru_'])->middleware('is_admin');
Router::post('/admin/impor_guru', [AdminController::class, 'impor_guru_'])->middleware('is_admin');
Router::get('/admin/hapus_guru/{guru:id}', [AdminController::class, 'hapus_guru'])->middleware('is_admin');

// Admin - Kelas
Router::get('/admin/kelas', [AdminController::class, 'kelas'])->middleware('is_admin');
Router::post('/admin/tambah_kelas', [AdminController::class, 'tambah_kelas'])->middleware('is_admin');
Router::post('/admin/edit_kelas', [AdminController::class, 'edit_kelas'])->middleware('is_admin');
Router::get('/admin/hapus_kelas/{kelas:id}', [AdminController::class, 'hapus_kelas'])->middleware('is_admin');

// Admin - Mapel
Router::get('/admin/mapel', [AdminController::class, 'mapel'])->middleware('is_admin');
Router::post('/admin/tambah_mapel', [AdminController::class, 'tambah_mapel'])->middleware('is_admin');
Router::post('/admin/edit_mapel', [AdminController::class, 'edit_mapel'])->middleware('is_admin');
Router::get('/admin/hapus_mapel/{mapel:id}', [AdminController::class, 'hapus_mapel'])->middleware('is_admin');

// Admin - Relasi
Router::get('/admin/relasi', [AdminController::class, 'relasi'])->middleware('is_admin');
Router::get('/admin/relasi_guru/{guru:id}', [AdminController::class, 'relasi_guru'])->middleware('is_admin');
Router::get('/admin/guru_kelas', [AdminController::class, 'guru_kelas'])->name('guru_kelas')->middleware('is_admin');
Router::get('/admin/guru_mapel', [AdminController::class, 'guru_mapel'])->name('guru_mapel')->middleware('is_admin');

// Admin - Ujian
Router::get('/admin/ujian/create', [AdminBanksoalController::class, 'create_ujian'])->middleware('is_admin');
Router::post('/admin/ujian/create', [AdminBanksoalController::class, 'store_ujian'])->middleware('is_admin');
Router::get('/admin/ujian/create_essay', [AdminBanksoalController::class, 'create_ujian_essay'])->middleware('is_admin');
Router::post('/admin/ujian/create_essay', [AdminBanksoalController::class, 'store_ujian_essay'])->middleware('is_admin');
Router::get('/admin/ujian', [AdminController::class, 'ujian'])->middleware('is_admin');
Router::get('/admin/ujian/{ujian:kode}', [AdminController::class, 'show_ujian'])->middleware('is_admin');
Router::get('/admin/ujian_essay/{ujian:kode}', [AdminController::class, 'show_ujian_essay'])->middleware('is_admin');
Router::post('/admin/edit_soal_pg/{id}', [AdminController::class, 'edit_soal_pg'])->middleware('is_admin');
Router::post('/admin/edit_soal_essay/{id}', [AdminController::class, 'edit_soal_essay'])->middleware('is_admin');
Router::get('/admin/hapus_ujian/{ujian:kode}', [AdminController::class, 'hapus_ujian'])->middleware('is_admin');
Router::get('/admin/ujian_reset/{kode}/{siswa_id}', [AdminController::class, 'ujian_reset'])->middleware('is_admin');
Router::get('/admin/ujian_reset/{kode}', [AdminController::class, 'ujian_reset_all'])->middleware('is_admin');
Router::get('/admin/ujian_monitor/{ujian:kode}', [ProctorController::class, 'monitor'])->middleware('is_admin');
Router::get('/admin/ujian_monitor_data/{kode}', [ProctorController::class, 'monitor_data'])->middleware('is_admin');
Router::get('/admin/proctor_logs/{kode}/{siswa_id}', [ProctorController::class, 'student_logs'])->middleware('is_admin');
Router::post('/admin/ujian_pengaturan/{kode}', [ProctorController::class, 'update_settings'])->middleware('is_admin');
Router::post('/admin/ujian_tambah_waktu/{kode}/{siswa_id}', [ProctorController::class, 'tambah_waktu'])->middleware('is_admin');
Router::post('/admin/ujian_paksa_selesai/{kode}/{siswa_id}', [ProctorController::class, 'paksa_selesai'])->middleware('is_admin');

// Admin - Bank Soal
Router::get('/admin/bank_soal', [AdminBanksoalController::class, 'index'])->middleware('is_admin');
Router::get('/admin/bank_soal/create', [AdminBanksoalController::class, 'create'])->middleware('is_admin');
Router::post('/admin/bank_soal', [AdminBanksoalController::class, 'store'])->middleware('is_admin');
Router::get('/admin/bank_soal/{bank_soal:kode}', [AdminBanksoalController::class, 'show'])->middleware('is_admin');
Router::get('/admin/bank_soal/{bank_soal:kode}/edit', [AdminBanksoalController::class, 'edit'])->middleware('is_admin');
Router::put('/admin/bank_soal/{bank_soal:kode}', [AdminBanksoalController::class, 'update'])->middleware('is_admin');
Router::delete('/admin/bank_soal/{bank_soal:kode}', [AdminBanksoalController::class, 'destroy'])->middleware('is_admin');
Router::get('/admin/bank_soal_essay', [AdminBanksoalController::class, 'create_essay'])->middleware('is_admin');
Router::post('/admin/bank_soal_essay', [AdminBanksoalController::class, 'store_essay'])->middleware('is_admin');
Router::get('/admin/bank_soal_essay/{bank_soal:kode}', [AdminBanksoalController::class, 'show_essay'])->middleware('is_admin');
Router::get('/admin/bank_soal_essay/{bank_soal:kode}/edit', [AdminBanksoalController::class, 'edit_essay'])->middleware('is_admin');
Router::put('/admin/bank_soal_essay/{bank_soal:kode}', [AdminBanksoalController::class, 'update_essay'])->middleware('is_admin');

// Admin - Materi & Tugas
Router::resource('/admin/materi', AdminMateriController::class, 'is_admin');
Router::get('/admin/tugas', [AdminTugasController::class, 'index'])->middleware('is_admin');
Router::get('/admin/tugas/create', [AdminTugasController::class, 'create'])->middleware('is_admin');
Router::post('/admin/tugas', [AdminTugasController::class, 'store'])->middleware('is_admin');
Router::get('/admin/tugas/{tuga:kode}', [AdminTugasController::class, 'show'])->middleware('is_admin');
Router::get('/admin/tugas/{tuga:kode}/edit', [AdminTugasController::class, 'edit'])->middleware('is_admin');
Router::put('/admin/tugas/{tuga:kode}', [AdminTugasController::class, 'update'])->middleware('is_admin');
Router::delete('/admin/tugas/{tuga:kode}', [AdminTugasController::class, 'destroy'])->middleware('is_admin');

// Summernote
Router::post('/summernote/upload', [SummernoteController::class, 'upload'])->name('summernote_upload');
Router::post('/summernote/delete', [SummernoteController::class, 'delete'])->name('summernote_delete');
Router::get('/summernote/unduh/{file}', [SummernoteController::class, 'unduh']);
Router::post('/summernote/delete_file', [SummernoteController::class, 'delete_file']);

// Guru
Router::get('/guru', [GuruController::class, 'index'])->middleware('is_guru');
Router::get('/guru/profile', [GuruController::class, 'profile'])->middleware('is_guru');
Router::post('/guru/edit_profile/{guru:id}', [GuruController::class, 'edit_profile'])->middleware('is_guru');
Router::post('/guru/edit_password/{guru:id}', [GuruController::class, 'edit_password'])->middleware('is_guru');
Router::resource('/guru/materi', MateriGuruController::class, 'is_guru');
Router::resource('/guru/tugas', TugasGuruController::class, 'is_guru');
Router::get('/guru/tugas_siswa/{id}', [TugasGuruController::class, 'tugas_siswa'])->middleware('is_guru');
Router::post('/guru/nilai_tugas/{id}/{kode}', [TugasGuruController::class, 'nilai_tugas'])->middleware('is_guru');
Router::get('/guru/tugas_cetak/{tugas:kode}', [TugasGuruController::class, 'tugas_cetak'])->middleware('is_guru');

// Guru - Ujian (all 6 types)
Router::resource('/guru/ujian', UjianGuruController::class, 'is_guru');
Router::post('/guru/pg_excel', [UjianGuruController::class, 'pg_excel'])->middleware('is_guru');
Router::get('/guru/ujian/{kode}/{siswa_id}', [UjianGuruController::class, 'pg_siswa'])->middleware('is_guru');
Router::get('/guru/ujian_cetak/{kode}', [UjianGuruController::class, 'ujian_cetak'])->middleware('is_guru');
Router::get('/guru/ujian_ekspor/{kode}', [UjianGuruController::class, 'ujian_ekspor'])->middleware('is_guru');
Router::get('/guru/ujian_essay', [UjianGuruController::class, 'create_essay'])->middleware('is_guru');
Router::post('/guru/ujian_essay', [UjianGuruController::class, 'store_essay'])->middleware('is_guru');
Router::get('/guru/ujian_essay/{ujian:kode}', [UjianGuruController::class, 'show_essay'])->middleware('is_guru');
Router::get('/guru/ujian_essay/{kode}/{siswa_id}', [UjianGuruController::class, 'essay_siswa'])->middleware('is_guru');
Router::post('/guru/nilai_essay', [UjianGuruController::class, 'nilai_essay'])->middleware('is_guru');
Router::post('/guru/nilai_campuran_essay', [UjianGuruController::class, 'nilai_campuran_essay'])->middleware('is_guru');
Router::get('/guru/ai_grade_students/{kode}', [AiGradingController::class, 'list_gradable_students'])->middleware('is_guru');
Router::post('/guru/ai_grade_essay/{kode}/{siswa_id}', [AiGradingController::class, 'grade_student'])->middleware('is_guru');
Router::get('/guru/essay_cetak/{kode}', [UjianGuruController::class, 'essay_cetak'])->middleware('is_guru');
Router::get('/guru/essay_ekspor/{kode}', [UjianGuruController::class, 'essay_ekspor'])->middleware('is_guru');
Router::get('/guru/ujian_reset/{kode}/{siswa_id}', [UjianGuruController::class, 'ujian_reset'])->middleware('is_guru');
Router::get('/guru/ujian_reset/{kode}', [UjianGuruController::class, 'ujian_reset_all'])->middleware('is_guru');
Router::get('/guru/ujian_monitor/{ujian:kode}', [ProctorController::class, 'monitor'])->middleware('is_guru');
Router::get('/guru/ujian_monitor_data/{kode}', [ProctorController::class, 'monitor_data'])->middleware('is_guru');
Router::get('/guru/proctor_logs/{kode}/{siswa_id}', [ProctorController::class, 'student_logs'])->middleware('is_guru');
Router::post('/guru/ujian_pengaturan/{kode}', [ProctorController::class, 'update_settings'])->middleware('is_guru');
Router::post('/guru/ujian_tambah_waktu/{kode}/{siswa_id}', [ProctorController::class, 'tambah_waktu'])->middleware('is_guru');
Router::post('/guru/ujian_paksa_selesai/{kode}/{siswa_id}', [ProctorController::class, 'paksa_selesai'])->middleware('is_guru');
Router::post('/guru/pg_bank_soal', [UjianGuruController::class, 'store_bank_pg'])->middleware('is_guru');
Router::post('/guru/essay_bank_soal', [UjianGuruController::class, 'store_bank_essay'])->middleware('is_guru');
Router::post('/guru/edit_soal_pg/{id}', [UjianGuruController::class, 'edit_soal_pg'])->middleware('is_guru');
Router::post('/guru/edit_soal_essay/{id}', [UjianGuruController::class, 'edit_soal_essay'])->middleware('is_guru');
Router::post('/guru/essay_excel', [UjianGuruController::class, 'essay_excel'])->middleware('is_guru');

// Guru - PG Multiple Choice
Router::get('/guru/ujian_pg_multiple_choice', [UjianGuruController::class, 'create_pg_multiple_choice'])->middleware('is_guru');
Router::post('/guru/ujian_pg_multiple_choice', [UjianGuruController::class, 'store_pg_multiple_choice'])->middleware('is_guru');
Router::get('/guru/ujian_pg_multiple_choice/{ujian:kode}', [UjianGuruController::class, 'show_pg_multiple_choice'])->middleware('is_guru');
Router::get('/guru/ujian_pg_multiple_choice/{kode}/{siswa_id}', [UjianGuruController::class, 'pg_multiple_choice_siswa'])->middleware('is_guru');
Router::get('/guru/pg_multiple_choice_cetak/{kode}', [UjianGuruController::class, 'pg_multiple_choice_cetak'])->middleware('is_guru');
Router::get('/guru/pg_multiple_choice_ekspor/{kode}', [UjianGuruController::class, 'pg_multiple_choice_ekspor'])->middleware('is_guru');
Router::post('/guru/pg_multiple_choice_bank_soal', [UjianGuruController::class, 'store_bank_pg_multiple_choice'])->middleware('is_guru');
Router::post('/guru/pg_multiple_choice_excel', [UjianGuruController::class, 'pg_multiple_choice_excel'])->middleware('is_guru');

// Guru - Benar Salah
Router::get('/guru/ujian_benar_salah', [UjianGuruController::class, 'create_benar_salah'])->middleware('is_guru');
Router::post('/guru/ujian_benar_salah', [UjianGuruController::class, 'store_benar_salah'])->middleware('is_guru');
Router::get('/guru/ujian_benar_salah/{ujian:kode}', [UjianGuruController::class, 'show_benar_salah'])->middleware('is_guru');
Router::get('/guru/ujian_benar_salah/{kode}/{siswa_id}', [UjianGuruController::class, 'benar_salah_siswa'])->middleware('is_guru');
Router::get('/guru/benar_salah_cetak/{kode}', [UjianGuruController::class, 'benar_salah_cetak'])->middleware('is_guru');
Router::get('/guru/benar_salah_ekspor/{kode}', [UjianGuruController::class, 'benar_salah_ekspor'])->middleware('is_guru');
Router::post('/guru/benar_salah_bank_soal', [UjianGuruController::class, 'store_bank_benar_salah'])->middleware('is_guru');
Router::post('/guru/benar_salah_excel', [UjianGuruController::class, 'benar_salah_excel'])->middleware('is_guru');

// Guru - Mencocokan Pernyataan
Router::get('/guru/ujian_mencocokan_pernyataan', [UjianGuruController::class, 'create_mencocokan_pernyataan'])->middleware('is_guru');
Router::post('/guru/ujian_mencocokan_pernyataan', [UjianGuruController::class, 'store_mencocokan_pernyataan'])->middleware('is_guru');
Router::get('/guru/ujian_mencocokan_pernyataan/{ujian:kode}', [UjianGuruController::class, 'show_mencocokan_pernyataan'])->middleware('is_guru');
Router::get('/guru/ujian_mencocokan_pernyataan/{kode}/{siswa_id}', [UjianGuruController::class, 'mencocokan_pernyataan_siswa'])->middleware('is_guru');
Router::get('/guru/mencocokan_pernyataan_cetak/{kode}', [UjianGuruController::class, 'mencocokan_pernyataan_cetak'])->middleware('is_guru');
Router::get('/guru/mencocokan_pernyataan_ekspor/{kode}', [UjianGuruController::class, 'mencocokan_pernyataan_ekspor'])->middleware('is_guru');
Router::post('/guru/mencocokan_pernyataan_bank_soal', [UjianGuruController::class, 'store_bank_mencocokan_pernyataan'])->middleware('is_guru');

// Guru - Campuran
Router::get('/guru/ujian_campuran', [UjianGuruController::class, 'create_campuran'])->middleware('is_guru');
Router::post('/guru/ujian_campuran', [UjianGuruController::class, 'store_campuran'])->middleware('is_guru');
Router::get('/guru/ujian_campuran/{ujian:kode}', [UjianGuruController::class, 'show_campuran'])->middleware('is_guru');
Router::get('/guru/ujian_campuran/{kode}/{siswa_id}', [UjianGuruController::class, 'campuran_siswa'])->middleware('is_guru');
Router::get('/guru/campuran_cetak/{kode}', [UjianGuruController::class, 'campuran_cetak'])->middleware('is_guru');
Router::get('/guru/campuran_ekspor/{kode}', [UjianGuruController::class, 'campuran_ekspor'])->middleware('is_guru');
Router::post('/guru/campuran_bank_soal', [UjianGuruController::class, 'store_bank_campuran'])->middleware('is_guru');
Router::post('/guru/campuran_excel', [UjianGuruController::class, 'campuran_excel'])->middleware('is_guru');

// Guru - Bank Soal (all 6 types)
Router::resource('/guru/bank_soal', BanksoalController::class, 'is_guru');
Router::post('/guru/bank_pg_excel', [BanksoalController::class, 'bank_pg_excel'])->middleware('is_guru');
Router::get('/guru/bank_soal_essay', [BanksoalController::class, 'bank_soal_essay'])->middleware('is_guru');
Router::post('/guru/bank_soal_essay', [BanksoalController::class, 'bank_soal_essay_'])->middleware('is_guru');
Router::get('/guru/bank_soal_essay/{bank_soal:kode}/edit', [BanksoalController::class, 'edit_essay'])->middleware('is_guru');
Router::put('/guru/bank_soal_essay/{bank_soal:kode}', [BanksoalController::class, 'update_essay'])->middleware('is_guru');
Router::get('/guru/bank_soal_essay/{bank_soal:kode}', [BanksoalController::class, 'show_essay'])->middleware('is_guru');
Router::post('/guru/bank_essay_excel', [BanksoalController::class, 'bank_essay_excel'])->middleware('is_guru');

Router::get('/guru/bank_soal_pg_multiple_choice', [BanksoalController::class, 'bank_soal_pg_multiple_choice'])->middleware('is_guru');
Router::post('/guru/bank_soal_pg_multiple_choice', [BanksoalController::class, 'bank_soal_pg_multiple_choice_'])->middleware('is_guru');
Router::get('/guru/bank_soal_pg_multiple_choice/{bank_soal:kode}/edit', [BanksoalController::class, 'edit_pg_multiple_choice'])->middleware('is_guru');
Router::put('/guru/bank_soal_pg_multiple_choice/{bank_soal:kode}', [BanksoalController::class, 'update_pg_multiple_choice'])->middleware('is_guru');
Router::get('/guru/bank_soal_pg_multiple_choice/{bank_soal:kode}', [BanksoalController::class, 'show_pg_multiple_choice'])->middleware('is_guru');
Router::post('/guru/bank_pg_multiple_choice_excel', [BanksoalController::class, 'bank_pg_multiple_choice_excel'])->middleware('is_guru');

Router::get('/guru/bank_soal_benar_salah', [BanksoalController::class, 'bank_soal_benar_salah'])->middleware('is_guru');
Router::post('/guru/bank_soal_benar_salah', [BanksoalController::class, 'bank_soal_benar_salah_'])->middleware('is_guru');
Router::get('/guru/bank_soal_benar_salah/{bank_soal:kode}/edit', [BanksoalController::class, 'edit_benar_salah'])->middleware('is_guru');
Router::put('/guru/bank_soal_benar_salah/{bank_soal:kode}', [BanksoalController::class, 'update_benar_salah'])->middleware('is_guru');
Router::get('/guru/bank_soal_benar_salah/{bank_soal:kode}', [BanksoalController::class, 'show_benar_salah'])->middleware('is_guru');
Router::post('/guru/bank_benar_salah_excel', [BanksoalController::class, 'bank_benar_salah_excel'])->middleware('is_guru');

Router::get('/guru/bank_soal_mencocokan_pernyataan', [BanksoalController::class, 'bank_soal_mencocokan_pernyataan'])->middleware('is_guru');
Router::post('/guru/bank_soal_mencocokan_pernyataan', [BanksoalController::class, 'bank_soal_mencocokan_pernyataan_'])->middleware('is_guru');
Router::get('/guru/bank_soal_mencocokan_pernyataan/{bank_soal:kode}/edit', [BanksoalController::class, 'edit_mencocokan_pernyataan'])->middleware('is_guru');
Router::put('/guru/bank_soal_mencocokan_pernyataan/{bank_soal:kode}', [BanksoalController::class, 'update_mencocokan_pernyataan'])->middleware('is_guru');
Router::get('/guru/bank_soal_mencocokan_pernyataan/{bank_soal:kode}', [BanksoalController::class, 'show_mencocokan_pernyataan'])->middleware('is_guru');

Router::get('/guru/bank_soal_campuran', [BanksoalController::class, 'bank_soal_campuran'])->middleware('is_guru');
Router::post('/guru/bank_soal_campuran', [BanksoalController::class, 'bank_soal_campuran_'])->middleware('is_guru');
Router::get('/guru/bank_soal_campuran/{bank_soal:kode}/edit', [BanksoalController::class, 'edit_campuran'])->middleware('is_guru');
Router::put('/guru/bank_soal_campuran/{bank_soal:kode}', [BanksoalController::class, 'update_campuran'])->middleware('is_guru');
Router::get('/guru/bank_soal_campuran/{bank_soal:kode}', [BanksoalController::class, 'show_campuran'])->middleware('is_guru');
Router::post('/guru/bank_campuran_excel', [BanksoalController::class, 'bank_campuran_excel'])->middleware('is_guru');

// Chat
Router::post('/chat/ambil/{key}', [ChatController::class, 'ambil']);
Router::post('/chat/simpan/{key}', [ChatController::class, 'simpan']);

// Siswa
Router::get('/siswa', [SiswaController::class, 'index'])->middleware('is_siswa');
Router::get('/siswa/profile', [SiswaController::class, 'profile'])->middleware('is_siswa');
Router::post('/siswa/edit_profile/{siswa:id}', [SiswaController::class, 'edit_profile'])->middleware('is_siswa');
Router::post('/siswa/edit_password/{siswa:id}', [SiswaController::class, 'edit_password'])->middleware('is_siswa');
Router::resource('/siswa/materi', MateriSiswaController::class, 'is_siswa');
Router::resource('/siswa/tugas', TugasSiswaController::class, 'is_siswa');
Router::get('/siswa/tugas/kerjakan/{tugas_siswa:id}', [TugasSiswaController::class, 'kerjakan'])->middleware('is_siswa');

// Siswa - Ujian (all 6 types)
Router::resource('/siswa/ujian', UjianSiswaController::class, 'is_siswa');
Router::post('/siswa/simpan_pg', [UjianSiswaController::class, 'simpan_pg'])->middleware('is_siswa');
Router::post('/siswa/simpan_essay', [UjianSiswaController::class, 'simpan_essay'])->middleware('is_siswa');
Router::post('/siswa/ragu_pg', [UjianSiswaController::class, 'ragu_pg'])->middleware('is_siswa');
Router::post('/siswa/ragu_essay', [UjianSiswaController::class, 'ragu_essay'])->middleware('is_siswa');
Router::get('/siswa/ujian_essay/{ujian:kode}', [UjianSiswaController::class, 'essay'])->middleware('is_siswa');
Router::post('/siswa/ujian_essay', [UjianSiswaController::class, 'store_essay'])->middleware('is_siswa');

Router::get('/siswa/ujian_pg_multiple_choice/{ujian:kode}', [UjianSiswaController::class, 'pg_multiple_choice'])->middleware('is_siswa');
Router::post('/siswa/ujian_pg_multiple_choice', [UjianSiswaController::class, 'store_pg_multiple_choice'])->middleware('is_siswa');
Router::post('/siswa/simpan_pg_multiple_choice', [UjianSiswaController::class, 'simpan_pg_multiple_choice'])->middleware('is_siswa');
Router::post('/siswa/ragu_pg_multiple_choice', [UjianSiswaController::class, 'ragu_pg_multiple_choice'])->middleware('is_siswa');

Router::get('/siswa/ujian_benar_salah/{ujian:kode}', [UjianSiswaController::class, 'benar_salah'])->middleware('is_siswa');
Router::post('/siswa/ujian_benar_salah', [UjianSiswaController::class, 'store_benar_salah'])->middleware('is_siswa');
Router::post('/siswa/simpan_benar_salah', [UjianSiswaController::class, 'simpan_benar_salah'])->middleware('is_siswa');
Router::post('/siswa/ragu_benar_salah', [UjianSiswaController::class, 'ragu_benar_salah'])->middleware('is_siswa');

Router::get('/siswa/ujian_mencocokan_pernyataan/{ujian:kode}', [UjianSiswaController::class, 'mencocokan_pernyataan'])->middleware('is_siswa');
Router::post('/siswa/ujian_mencocokan_pernyataan', [UjianSiswaController::class, 'store_mencocokan_pernyataan'])->middleware('is_siswa');
Router::post('/siswa/simpan_mencocokan_pernyataan', [UjianSiswaController::class, 'simpan_mencocokan_pernyataan'])->middleware('is_siswa');
Router::post('/siswa/ragu_mencocokan_pernyataan', [UjianSiswaController::class, 'ragu_mencocokan_pernyataan'])->middleware('is_siswa');

Router::get('/siswa/ujian_campuran/{ujian:kode}', [UjianSiswaController::class, 'campuran'])->middleware('is_siswa');
Router::post('/siswa/ujian_campuran', [UjianSiswaController::class, 'store_campuran'])->middleware('is_siswa');
Router::post('/siswa/simpan_campuran', [UjianSiswaController::class, 'simpan_campuran'])->middleware('is_siswa');
Router::post('/siswa/simpan_campuran_essay', [UjianSiswaController::class, 'simpan_campuran_essay'])->middleware('is_siswa');
Router::post('/siswa/ragu_campuran', [UjianSiswaController::class, 'ragu_campuran'])->middleware('is_siswa');
Router::post('/siswa/proctor_log', [ProctorController::class, 'log_event'])->middleware('is_siswa');
Router::post('/siswa/heartbeat', [ProctorController::class, 'heartbeat'])->middleware('is_siswa');
Router::post('/siswa/sync_ujian', [UjianSiswaController::class, 'sync_ujian'])->middleware('is_siswa');

Router::post('/waktu_ujian_berakhir', [SiswaController::class, 'waktu_ujian_berakhir']);

// Dispatch current request
$request = new Request();
Router::dispatch($request);
