<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBanksoalController;
use App\Http\Controllers\AdminMateriController;
use App\Http\Controllers\AdminTugasController;
use App\Http\Controllers\BanksoalController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TugasGuruController;
use App\Http\Controllers\UjianGuruController;
use App\Http\Controllers\MateriGuruController;
use App\Http\Controllers\SummernoteController;
use App\Http\Controllers\TugasSiswaController;
use App\Http\Controllers\MateriSiswaController;
use App\Http\Controllers\UjianSiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Route Auth
// ==>View
Route::get('/', [AuthController::class, 'index']);
Route::get('/install', [AuthController::class, 'install']);
Route::get('/register', [AuthController::class, 'register']);
Route::get('/recovery', [AuthController::class, 'recovery']);
Route::get('/change_password/{token:token}', [AuthController::class, 'change_password']);
Route::get('/logout', [AuthController::class, 'logout']);
// ==>Function
Route::post('/login', [AuthController::class, 'login']);
Route::post('/install', [AuthController::class, 'install_']);
Route::post('/register', [AuthController::class, 'register_']);
Route::post('/recovery', [AuthController::class, 'recovery_']);
Route::get('/aktivasi/{token:token}', [AuthController::class, 'aktivasi']);
Route::post('/change_password/{token:token}', [AuthController::class, 'change_password_']);


// START::ROUTE ADMIN
Route::get('/admin', [AdminController::class, 'index'])->middleware('is_admin');
Route::get('/admin/profile', [AdminController::class, 'profile'])->middleware('is_admin');
Route::post('/admin/edit_profile/{admin:id}', [AdminController::class, 'edit_profile'])->middleware('is_admin');
Route::post('/admin/edit_password/{admin:id}', [AdminController::class, 'edit_password'])->middleware('is_admin');
Route::post('/admin/smtp_email/{id}', [AdminController::class, 'smtp_email'])->middleware('is_admin');
// =============SISWA
// ==>View
Route::get('/admin/siswa', [AdminController::class, 'siswa'])->middleware('is_admin');
Route::get('/admin/edit_siswa', [AdminController::class, 'edit_siswa'])->name('ajaxsiswa')->middleware('is_admin');
Route::get('/admin/impor_siswa', [AdminController::class, 'impor_siswa'])->middleware('is_admin');
Route::get('/admin/ekspor_siswa', [AdminController::class, 'ekspor_siswa'])->middleware('is_admin');

// ==>Function
Route::post('/admin/tambah_siswa', [AdminController::class, 'tambah_siswa_'])->middleware('is_admin');
Route::post('/admin/edit_siswa', [AdminController::class, 'edit_siswa_'])->middleware('is_admin');
Route::post('/admin/impor_siswa', [AdminController::class, 'impor_siswa_'])->middleware('is_admin');
Route::get('/admin/hapus_siswa/{siswa:nis}', [AdminController::class, 'hapus_siswa'])->middleware('is_admin');

// ============GURU
// ==>View
Route::get('/admin/guru', [AdminController::class, 'guru'])->middleware('is_admin');
Route::get('/admin/edit_guru', [AdminController::class, 'edit_guru'])->name('ajaxguru')->middleware('is_admin');
Route::get('/admin/impor_guru', [AdminController::class, 'impor_guru'])->middleware('is_admin');
Route::get('/admin/ekspor_guru', [AdminController::class, 'ekspor_guru'])->middleware('is_admin');

// ==>Function
Route::post('/admin/tambah_guru', [AdminController::class, 'tambah_guru_'])->middleware('is_admin');
Route::post('/admin/edit_guru', [AdminController::class, 'edit_guru_'])->middleware('is_admin');
Route::post('/admin/impor_guru', [AdminController::class, 'impor_guru_'])->middleware('is_admin');
Route::get('/admin/hapus_guru/{guru:id}', [AdminController::class, 'hapus_guru'])->middleware('is_admin');

// ============KELAS
// ==>View
Route::get('/admin/kelas', [AdminController::class, 'kelas'])->middleware('is_admin');
// ==>Function
Route::post('/admin/tambah_kelas', [AdminController::class, 'tambah_kelas'])->middleware('is_admin');
Route::post('/admin/edit_kelas', [AdminController::class, 'edit_kelas'])->middleware('is_admin');
Route::get('/admin/hapus_kelas/{kelas:id}', [AdminController::class, 'hapus_kelas'])->middleware('is_admin');

// ============MAPEL
// ==>View
Route::get('/admin/mapel', [AdminController::class, 'mapel'])->middleware('is_admin');
// ==>Function
Route::post('/admin/tambah_mapel', [AdminController::class, 'tambah_mapel'])->middleware('is_admin');
Route::post('/admin/edit_mapel', [AdminController::class, 'edit_mapel'])->middleware('is_admin');
Route::get('/admin/hapus_mapel/{mapel:id}', [AdminController::class, 'hapus_mapel'])->middleware('is_admin');

// ============RELASI
// ==>View
Route::get('/admin/relasi', [AdminController::class, 'relasi'])->middleware('is_admin');
Route::get('/admin/relasi_guru/{guru:id}', [AdminController::class, 'relasi_guru'])->middleware('is_admin');
// ==>Function
Route::get('/admin/guru_kelas', [AdminController::class, 'guru_kelas'])->name('guru_kelas')->middleware('is_admin');
Route::get('/admin/guru_mapel', [AdminController::class, 'guru_mapel'])->name('guru_mapel')->middleware('is_admin');

// ============UJIAN
// ==>Create (harus sebelum {ujian:kode} agar tidak clash)
Route::get('/admin/ujian/create', [AdminBanksoalController::class, 'create_ujian'])->middleware('is_admin');
Route::post('/admin/ujian/create', [AdminBanksoalController::class, 'store_ujian'])->middleware('is_admin');
Route::get('/admin/ujian/create_essay', [AdminBanksoalController::class, 'create_ujian_essay'])->middleware('is_admin');
Route::post('/admin/ujian/create_essay', [AdminBanksoalController::class, 'store_ujian_essay'])->middleware('is_admin');
// ==>View
Route::get('/admin/ujian', [AdminController::class, 'ujian'])->middleware('is_admin');
Route::get('/admin/ujian/{ujian:kode}', [AdminController::class, 'show_ujian'])->middleware('is_admin');
Route::get('/admin/ujian_essay/{ujian:kode}', [AdminController::class, 'show_ujian_essay'])->middleware('is_admin');
// ==>Function
Route::post('/admin/edit_soal_pg/{id}', [AdminController::class, 'edit_soal_pg'])->middleware('is_admin');
Route::post('/admin/edit_soal_essay/{id}', [AdminController::class, 'edit_soal_essay'])->middleware('is_admin');
Route::get('/admin/hapus_ujian/{ujian:kode}', [AdminController::class, 'hapus_ujian'])->middleware('is_admin');
// ============BANK SOAL ADMIN
Route::get('/admin/bank_soal', [AdminBanksoalController::class, 'index'])->middleware('is_admin');
Route::get('/admin/bank_soal/create', [AdminBanksoalController::class, 'create'])->middleware('is_admin');
Route::post('/admin/bank_soal', [AdminBanksoalController::class, 'store'])->middleware('is_admin');
Route::get('/admin/bank_soal/{bank_soal:kode}', [AdminBanksoalController::class, 'show'])->middleware('is_admin');
Route::get('/admin/bank_soal/{bank_soal:kode}/edit', [AdminBanksoalController::class, 'edit'])->middleware('is_admin');
Route::put('/admin/bank_soal/{bank_soal:kode}', [AdminBanksoalController::class, 'update'])->middleware('is_admin');
Route::delete('/admin/bank_soal/{bank_soal:kode}', [AdminBanksoalController::class, 'destroy'])->middleware('is_admin');
Route::get('/admin/bank_soal_essay', [AdminBanksoalController::class, 'create_essay'])->middleware('is_admin');
Route::post('/admin/bank_soal_essay', [AdminBanksoalController::class, 'store_essay'])->middleware('is_admin');
Route::get('/admin/bank_soal_essay/{bank_soal:kode}', [AdminBanksoalController::class, 'show_essay'])->middleware('is_admin');
Route::get('/admin/bank_soal_essay/{bank_soal:kode}/edit', [AdminBanksoalController::class, 'edit_essay'])->middleware('is_admin');
Route::put('/admin/bank_soal_essay/{bank_soal:kode}', [AdminBanksoalController::class, 'update_essay'])->middleware('is_admin');
// ============MATERI ADMIN
Route::resource('/admin/materi', AdminMateriController::class)->middleware('is_admin');
// ============TUGAS ADMIN
Route::get('/admin/tugas', [AdminTugasController::class, 'index'])->middleware('is_admin');
Route::get('/admin/tugas/create', [AdminTugasController::class, 'create'])->middleware('is_admin');
Route::post('/admin/tugas', [AdminTugasController::class, 'store'])->middleware('is_admin');
Route::get('/admin/tugas/{tuga:kode}', [AdminTugasController::class, 'show'])->middleware('is_admin');
Route::get('/admin/tugas/{tuga:kode}/edit', [AdminTugasController::class, 'edit'])->middleware('is_admin');
Route::put('/admin/tugas/{tuga:kode}', [AdminTugasController::class, 'update'])->middleware('is_admin');
Route::delete('/admin/tugas/{tuga:kode}', [AdminTugasController::class, 'destroy'])->middleware('is_admin');
// END::ROUTE ADMIN


// SUMMERNOTE
Route::post('/summernote/upload', [SummernoteController::class, 'upload'])->name('summernote_upload');
Route::post('/summernote/delete', [SummernoteController::class, 'delete'])->name('summernote_delete');
Route::get('/summernote/unduh/{file}', [SummernoteController::class, 'unduh']);
Route::post('/summernote/delete_file', [SummernoteController::class, 'delete_file']);

// START::ROUTE GURU
Route::get('/guru', [GuruController::class, 'index'])->middleware('is_guru');
Route::get('/guru/profile', [GuruController::class, 'profile'])->middleware('is_guru');
Route::post('/guru/edit_profile/{guru:id}', [GuruController::class, 'edit_profile'])->middleware('is_guru');
Route::post('/guru/edit_password/{guru:id}', [GuruController::class, 'edit_password'])->middleware('is_guru');

// ==>Materi
Route::post('/guru/edit_password/{guru:id}', [GuruController::class, 'edit_password'])->middleware('is_guru');
Route::resource('/guru/materi', MateriGuruController::class)->middleware('is_guru');
Route::resource('/guru/tugas', TugasGuruController::class)->middleware('is_guru');
Route::get('/guru/tugas_siswa/{id}', [TugasGuruController::class, 'tugas_siswa'])->middleware('is_guru');
Route::post('/guru/nilai_tugas/{id}/{kode}', [TugasGuruController::class, 'nilai_tugas'])->middleware('is_guru');
Route::get('/guru/tugas_cetak/{tugas:kode}', [TugasGuruController::class, 'tugas_cetak'])->middleware('is_guru');

// ==>Ujian
Route::resource('/guru/ujian', UjianGuruController::class)->middleware('is_guru');
Route::post('/guru/pg_excel', [UjianGuruController::class, 'pg_excel'])->middleware('is_guru');
Route::get('/guru/ujian/{kode}/{siswa_id}', [UjianGuruController::class, 'pg_siswa'])->middleware('is_guru');
Route::get('/guru/ujian_cetak/{kode}', [UjianGuruController::class, 'ujian_cetak'])->middleware('is_guru');
Route::get('/guru/ujian_ekspor/{kode}', [UjianGuruController::class, 'ujian_ekspor'])->middleware('is_guru');
Route::get('/guru/ujian_essay', [UjianGuruController::class, 'create_essay'])->middleware('is_guru');
Route::post('/guru/ujian_essay', [UjianGuruController::class, 'store_essay'])->middleware('is_guru');
Route::get('/guru/ujian_essay/{ujian:kode}', [UjianGuruController::class, 'show_essay'])->middleware('is_guru');
Route::get('/guru/ujian_essay/{kode}/{siswa_id}', [UjianGuruController::class, 'essay_siswa'])->middleware('is_guru');
Route::post('/guru/nilai_essay', [UjianGuruController::class, 'nilai_essay'])->middleware('is_guru');
Route::get('/guru/essay_cetak/{kode}', [UjianGuruController::class, 'essay_cetak'])->middleware('is_guru');
Route::get('/guru/essay_ekspor/{kode}', [UjianGuruController::class, 'essay_ekspor'])->middleware('is_guru');
Route::get('/guru/ujian_reset/{kode}/{siswa_id}', [UjianGuruController::class, 'ujian_reset'])->middleware('is_guru');
Route::get('/guru/ujian_reset/{kode}', [UjianGuruController::class, 'ujian_reset_all'])->middleware('is_guru');
Route::post('/guru/pg_bank_soal', [UjianGuruController::class, 'store_bank_pg'])->middleware('is_guru');
Route::post('/guru/essay_bank_soal', [UjianGuruController::class, 'store_bank_essay'])->middleware('is_guru');
Route::post('/guru/edit_soal_pg/{id}', [UjianGuruController::class, 'edit_soal_pg'])->middleware('is_guru');
Route::post('/guru/edit_soal_essay/{id}', [UjianGuruController::class, 'edit_soal_essay'])->middleware('is_guru');

// pg_multiple_choice
Route::get('/guru/ujian_pg_multiple_choice', [UjianGuruController::class, 'create_pg_multiple_choice'])->middleware('is_guru');
Route::post('/guru/ujian_pg_multiple_choice', [UjianGuruController::class, 'store_pg_multiple_choice'])->middleware('is_guru');
Route::get('/guru/ujian_pg_multiple_choice/{ujian:kode}', [UjianGuruController::class, 'show_pg_multiple_choice'])->middleware('is_guru');
Route::get('/guru/ujian_pg_multiple_choice/{kode}/{siswa_id}', [UjianGuruController::class, 'pg_multiple_choice_siswa'])->middleware('is_guru');
Route::get('/guru/pg_multiple_choice_cetak/{kode}', [UjianGuruController::class, 'pg_multiple_choice_cetak'])->middleware('is_guru');
Route::get('/guru/pg_multiple_choice_ekspor/{kode}', [UjianGuruController::class, 'pg_multiple_choice_ekspor'])->middleware('is_guru');
Route::post('/guru/pg_multiple_choice_bank_soal', [UjianGuruController::class, 'store_bank_pg_multiple_choice'])->middleware('is_guru');
Route::post('/guru/pg_multiple_choice_excel', [UjianGuruController::class, 'pg_multiple_choice_excel'])->middleware('is_guru');

Route::get('/siswa/ujian_pg_multiple_choice/{ujian:kode}', [UjianSiswaController::class, 'pg_multiple_choice'])->middleware('is_siswa');
Route::post('/siswa/ujian_pg_multiple_choice', [UjianSiswaController::class, 'store_pg_multiple_choice'])->middleware('is_siswa');

Route::post('/siswa/simpan_pg_multiple_choice', [UjianSiswaController::class, 'simpan_pg_multiple_choice'])->middleware('is_siswa');
Route::post('/siswa/ragu_pg_multiple_choice', [UjianSiswaController::class, 'ragu_pg_multiple_choice'])->middleware('is_siswa');

Route::get('/guru/bank_soal_pg_multiple_choice', [BanksoalController::class, 'bank_soal_pg_multiple_choice'])->middleware('is_guru');
Route::post('/guru/bank_soal_pg_multiple_choice', [BanksoalController::class, 'bank_soal_pg_multiple_choice_'])->middleware('is_guru');
Route::get('/guru/bank_soal_pg_multiple_choice/{bank_soal:kode}/edit', [BanksoalController::class, 'edit_pg_multiple_choice'])->middleware('is_guru');
Route::put('/guru/bank_soal_pg_multiple_choice/{bank_soal:kode}', [BanksoalController::class, 'update_pg_multiple_choice'])->middleware('is_guru');
Route::get('/guru/bank_soal_pg_multiple_choice/{bank_soal:kode}', [BanksoalController::class, 'show_pg_multiple_choice'])->middleware('is_guru');
Route::post('/guru/bank_pg_multiple_choice_excel', [BankSOalController::class, 'bank_pg_multiple_choice_excel'])->middleware('is_guru');


// benar_salah
Route::get('/guru/ujian_benar_salah', [UjianGuruController::class, 'create_benar_salah'])->middleware('is_guru');
Route::post('/guru/ujian_benar_salah', [UjianGuruController::class, 'store_benar_salah'])->middleware('is_guru');
Route::get('/guru/ujian_benar_salah/{ujian:kode}', [UjianGuruController::class, 'show_benar_salah'])->middleware('is_guru');
Route::get('/guru/ujian_benar_salah/{kode}/{siswa_id}', [UjianGuruController::class, 'benar_salah_siswa'])->middleware('is_guru');
Route::get('/guru/benar_salah_cetak/{kode}', [UjianGuruController::class, 'benar_salah_cetak'])->middleware('is_guru');
Route::get('/guru/benar_salah_ekspor/{kode}', [UjianGuruController::class, 'benar_salah_ekspor'])->middleware('is_guru');
Route::post('/guru/benar_salah_bank_soal', [UjianGuruController::class, 'store_bank_benar_salah'])->middleware('is_guru');
Route::post('/guru/benar_salah_excel', [UjianGuruController::class, 'benar_salah_excel'])->middleware('is_guru');

Route::get('/siswa/ujian_benar_salah/{ujian:kode}', [UjianSiswaController::class, 'benar_salah'])->middleware('is_siswa');
Route::post('/siswa/ujian_benar_salah', [UjianSiswaController::class, 'store_benar_salah'])->middleware('is_siswa');

Route::post('/siswa/simpan_benar_salah', [UjianSiswaController::class, 'simpan_benar_salah'])->middleware('is_siswa');
Route::post('/siswa/ragu_benar_salah', [UjianSiswaController::class, 'ragu_benar_salah'])->middleware('is_siswa');

Route::get('/guru/bank_soal_benar_salah', [BanksoalController::class, 'bank_soal_benar_salah'])->middleware('is_guru');
Route::post('/guru/bank_soal_benar_salah', [BanksoalController::class, 'bank_soal_benar_salah_'])->middleware('is_guru');
Route::get('/guru/bank_soal_benar_salah/{bank_soal:kode}/edit', [BanksoalController::class, 'edit_benar_salah'])->middleware('is_guru');
Route::put('/guru/bank_soal_benar_salah/{bank_soal:kode}', [BanksoalController::class, 'update_benar_salah'])->middleware('is_guru');
Route::get('/guru/bank_soal_benar_salah/{bank_soal:kode}', [BanksoalController::class, 'show_benar_salah'])->middleware('is_guru');
Route::post('/guru/bank_benar_salah_excel', [BankSOalController::class, 'bank_benar_salah_excel'])->middleware('is_guru');


// mencocokan_pernyataan
Route::get('/guru/ujian_mencocokan_pernyataan', [UjianGuruController::class, 'create_mencocokan_pernyataan'])->middleware('is_guru');
Route::post('/guru/ujian_mencocokan_pernyataan', [UjianGuruController::class, 'store_mencocokan_pernyataan'])->middleware('is_guru');
Route::get('/guru/ujian_mencocokan_pernyataan/{ujian:kode}', [UjianGuruController::class, 'show_mencocokan_pernyataan'])->middleware('is_guru');
Route::get('/guru/ujian_mencocokan_pernyataan/{kode}/{siswa_id}', [UjianGuruController::class, 'mencocokan_pernyataan_siswa'])->middleware('is_guru');
Route::get('/guru/mencocokan_pernyataan_cetak/{kode}', [UjianGuruController::class, 'mencocokan_pernyataan_cetak'])->middleware('is_guru');
Route::get('/guru/mencocokan_pernyataan_ekspor/{kode}', [UjianGuruController::class, 'mencocokan_pernyataan_ekspor'])->middleware('is_guru');
Route::post('/guru/mencocokan_pernyataan_bank_soal', [UjianGuruController::class, 'store_bank_mencocokan_pernyataan'])->middleware('is_guru');
// Route::post('/guru/mencocokan_pernyataan_excel', [UjianGuruController::class, 'mencocokan_pernyataan_excel'])->middleware('is_guru');

Route::get('/siswa/ujian_mencocokan_pernyataan/{ujian:kode}', [UjianSiswaController::class, 'mencocokan_pernyataan'])->middleware('is_siswa');
Route::post('/siswa/ujian_mencocokan_pernyataan', [UjianSiswaController::class, 'store_mencocokan_pernyataan'])->middleware('is_siswa');

Route::post('/siswa/simpan_mencocokan_pernyataan', [UjianSiswaController::class, 'simpan_mencocokan_pernyataan'])->middleware('is_siswa');
Route::post('/siswa/ragu_mencocokan_pernyataan', [UjianSiswaController::class, 'ragu_mencocokan_pernyataan'])->middleware('is_siswa');

Route::get('/guru/bank_soal_mencocokan_pernyataan', [BanksoalController::class, 'bank_soal_mencocokan_pernyataan'])->middleware('is_guru');
Route::post('/guru/bank_soal_mencocokan_pernyataan', [BanksoalController::class, 'bank_soal_mencocokan_pernyataan_'])->middleware('is_guru');
Route::get('/guru/bank_soal_mencocokan_pernyataan/{bank_soal:kode}/edit', [BanksoalController::class, 'edit_mencocokan_pernyataan'])->middleware('is_guru');
Route::put('/guru/bank_soal_mencocokan_pernyataan/{bank_soal:kode}', [BanksoalController::class, 'update_mencocokan_pernyataan'])->middleware('is_guru');
Route::get('/guru/bank_soal_mencocokan_pernyataan/{bank_soal:kode}', [BanksoalController::class, 'show_mencocokan_pernyataan'])->middleware('is_guru');
// Route::post('/guru/bank_mencocokan_pernyataan_excel', [BankSOalController::class, 'bank_mencocokan_pernyataan_excel'])->middleware('is_guru');


// campuran
Route::get('/guru/ujian_campuran', [UjianGuruController::class, 'create_campuran'])->middleware('is_guru');
Route::post('/guru/ujian_campuran', [UjianGuruController::class, 'store_campuran'])->middleware('is_guru');
Route::get('/guru/ujian_campuran/{ujian:kode}', [UjianGuruController::class, 'show_campuran'])->middleware('is_guru');
Route::get('/guru/ujian_campuran/{kode}/{siswa_id}', [UjianGuruController::class, 'campuran_siswa'])->middleware('is_guru');
Route::get('/guru/campuran_cetak/{kode}', [UjianGuruController::class, 'campuran_cetak'])->middleware('is_guru');
Route::get('/guru/campuran_ekspor/{kode}', [UjianGuruController::class, 'campuran_ekspor'])->middleware('is_guru');
Route::post('/guru/campuran_bank_soal', [UjianGuruController::class, 'store_bank_campuran'])->middleware('is_guru');
Route::post('/guru/campuran_excel', [UjianGuruController::class, 'campuran_excel'])->middleware('is_guru');

Route::get('/siswa/ujian_campuran/{ujian:kode}', [UjianSiswaController::class, 'campuran'])->middleware('is_siswa');
Route::post('/siswa/ujian_campuran', [UjianSiswaController::class, 'store_campuran'])->middleware('is_siswa');

Route::post('/siswa/simpan_campuran', [UjianSiswaController::class, 'simpan_campuran'])->middleware('is_siswa');
Route::post('/siswa/ragu_campuran', [UjianSiswaController::class, 'ragu_campuran'])->middleware('is_siswa');

Route::get('/guru/bank_soal_campuran', [BanksoalController::class, 'bank_soal_campuran'])->middleware('is_guru');
Route::post('/guru/bank_soal_campuran', [BanksoalController::class, 'bank_soal_campuran_'])->middleware('is_guru');
Route::get('/guru/bank_soal_campuran/{bank_soal:kode}/edit', [BanksoalController::class, 'edit_campuran'])->middleware('is_guru');
Route::put('/guru/bank_soal_campuran/{bank_soal:kode}', [BanksoalController::class, 'update_campuran'])->middleware('is_guru');
Route::get('/guru/bank_soal_campuran/{bank_soal:kode}', [BanksoalController::class, 'show_campuran'])->middleware('is_guru');
Route::post('/guru/bank_campuran_excel', [BankSOalController::class, 'bank_campuran_excel'])->middleware('is_guru');


Route::post('/guru/essay_excel', [UjianGuruController::class, 'essay_excel'])->middleware('is_guru');
Route::post('/guru/bank_essay_excel', [BankSOalController::class, 'bank_essay_excel'])->middleware('is_guru');


//  ==> BANK SOAL


// END ROUTE GURU
Route::resource('/guru/bank_soal', BanksoalController::class)->middleware('is_guru');
Route::post('/guru/bank_pg_excel', [BanksoalController::class, 'bank_pg_excel'])->middleware('is_guru');
Route::get('/guru/bank_soal_essay', [BanksoalController::class, 'bank_soal_essay'])->middleware('is_guru');
Route::post('/guru/bank_soal_essay', [BanksoalController::class, 'bank_soal_essay_'])->middleware('is_guru');
Route::get('/guru/bank_soal_essay/{bank_soal:kode}/edit', [BanksoalController::class, 'edit_essay'])->middleware('is_guru');
Route::put('/guru/bank_soal_essay/{bank_soal:kode}', [BanksoalController::class, 'update_essay'])->middleware('is_guru');
Route::get('/guru/bank_soal_essay/{bank_soal:kode}', [BanksoalController::class, 'show_essay'])->middleware('is_guru');

// START ;; CHAT CONTROLLER
Route::post('/chat/ambil/{key}', [ChatController::class, 'ambil']);
Route::post('/chat/simpan/{key}', [ChatController::class, 'simpan']);
// END :: CHAT CONTROLLER

// START::ROUTE SISWA
Route::get('/siswa', [SiswaController::class, 'index'])->middleware('is_siswa');
Route::get('/siswa/profile', [SiswaController::class, 'profile'])->middleware('is_siswa');
Route::post('/siswa/edit_profile/{siswa:id}', [SiswaController::class, 'edit_profile'])->middleware('is_siswa');
Route::post('/siswa/edit_password/{siswa:id}', [SiswaController::class, 'edit_password'])->middleware('is_siswa');

// ==>Materi
Route::resource('/siswa/materi', MateriSiswaController::class)->middleware('is_siswa');
// ==>Tugas
Route::resource('/siswa/tugas', TugasSiswaController::class)->middleware('is_siswa');
Route::get('/siswa/tugas/kerjakan/{tugas_siswa:id}', [TugasSiswaController::class, 'kerjakan'])->middleware('is_siswa');
// ==Ujian
Route::resource('/siswa/ujian', UjianSiswaController::class)->middleware('is_siswa');
Route::post('/siswa/simpan_pg', [UjianSiswaController::class, 'simpan_pg'])->middleware('is_siswa');
Route::post('/siswa/simpan_essay', [UjianSiswaController::class, 'simpan_essay'])->middleware('is_siswa');
Route::post('/siswa/ragu_pg', [UjianSiswaController::class, 'ragu_pg'])->middleware('is_siswa');
Route::post('/siswa/ragu_essay', [UjianSiswaController::class, 'ragu_essay'])->middleware('is_siswa');

Route::get('/siswa/ujian_essay/{ujian:kode}', [UjianSiswaController::class, 'essay'])->middleware('is_siswa');
Route::post('/siswa/ujian_essay', [UjianSiswaController::class, 'store_essay'])->middleware('is_siswa');

// tambahan
Route::post('/waktu_ujian_berakhir', [SiswaController::class, 'waktu_ujian_berakhir']);
// END 