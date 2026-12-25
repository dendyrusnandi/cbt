<?php

class Admin extends Model
{
    public static string $table = 'admins';
    public static array $defaults = [
        'avatar' => 'default.png',
        'role' => 1,
        'is_active' => 1,
    ];
}

class EmailSettings extends Model
{
    public static string $table = 'email_settings';
}

class Token extends Model
{
    public static string $table = 'tokens';
    public static string $routeKey = 'token';
}

class Kelas extends Model
{
    public static string $table = 'kelas';

    public function siswa(): Collection
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }

    public function gurukelas(): Collection
    {
        return $this->hasMany(Gurukelas::class, 'kelas_id');
    }

    public function materi(): Collection
    {
        return $this->hasMany(Materi::class, 'kelas_id');
    }

    public function tugas(): Collection
    {
        return $this->hasMany(Tugas::class, 'kelas_id');
    }

    public function ujian(): Collection
    {
        return $this->hasMany(Ujian::class, 'kelas_id');
    }
}

class Mapel extends Model
{
    public static string $table = 'mapel';

    public function gurumapel(): Collection
    {
        return $this->hasMany(Gurumapel::class, 'mapel_id');
    }

    public function materi(): Collection
    {
        return $this->hasMany(Materi::class, 'mapel_id');
    }

    public function tugas(): Collection
    {
        return $this->hasMany(Tugas::class, 'mapel_id');
    }

    public function ujian(): Collection
    {
        return $this->hasMany(Ujian::class, 'mapel_id');
    }
}

class Guru extends Model
{
    public static string $table = 'guru';
    public static array $defaults = [
        'avatar' => 'default.png',
        'role' => 2,
        'is_active' => 0,
    ];

    public function gurukelas(): Collection
    {
        return $this->hasMany(Gurukelas::class, 'guru_id');
    }

    public function gurumapel(): Collection
    {
        return $this->hasMany(Gurumapel::class, 'guru_id');
    }

    public function materi(): Collection
    {
        return $this->hasMany(Materi::class, 'guru_id');
    }

    public function tugas(): Collection
    {
        return $this->hasMany(Tugas::class, 'guru_id');
    }

    public function ujian(): Collection
    {
        return $this->hasMany(Ujian::class, 'guru_id');
    }

    public function userchat(): Collection
    {
        return $this->hasMany(Userchat::class, 'email', 'email');
    }
}

class Siswa extends Model
{
    public static string $table = 'siswa';
    public static string $routeKey = 'nis';
    public static array $defaults = [
        'avatar' => 'default.png',
        'role' => 3,
        'is_active' => 0,
    ];

    public function kelas(): ?Model
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function userchat(): Collection
    {
        return $this->hasMany(Userchat::class, 'email', 'email');
    }

    public function tugassiswa(): Collection
    {
        return $this->hasMany(TugasSiswa::class, 'siswa_id');
    }

    public function waktuujian(): Collection
    {
        return $this->hasMany(WaktuUjian::class, 'siswa_id');
    }
}

class Gurukelas extends Model
{
    public static string $table = 'gurukelas';

    public function guru(): ?Model
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function kelas(): ?Model
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}

class Gurumapel extends Model
{
    public static string $table = 'gurumapel';

    public function guru(): ?Model
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function mapel(): ?Model
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }
}

class Materi extends Model
{
    public static string $table = 'materi';
    public static string $routeKey = 'kode';

    public function guru(): ?Model
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function mapel(): ?Model
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    public function kelas(): ?Model
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}

class Tugas extends Model
{
    public static string $table = 'tugas';
    public static string $routeKey = 'kode';

    public function guru(): ?Model
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function mapel(): ?Model
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    public function kelas(): ?Model
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}

class TugasSiswa extends Model
{
    public static string $table = 'tugas_siswa';

    public function siswa(): ?Model
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function tugas(): ?Model
    {
        return $this->belongsTo(Tugas::class, 'kode', 'kode');
    }
}

class FileModel extends Model
{
    public static string $table = 'files';
    public static bool $timestamps = false;
}

class Notifikasi extends Model
{
    public static string $table = 'notifications';
    public static bool $timestamps = false;

    public function materi(): ?Model
    {
        return $this->belongsTo(Materi::class, 'kode', 'kode');
    }
}

class Userchat extends Model
{
    public static string $table = 'userchat';
    public static string $routeKey = 'key';

    public function guru(): ?Model
    {
        return $this->belongsTo(Guru::class, 'email', 'email');
    }

    public function siswa(): ?Model
    {
        return $this->belongsTo(Siswa::class, 'email', 'email');
    }
}

class Ujian extends Model
{
    public static string $table = 'ujian';
    public static string $routeKey = 'kode';

    public function guru(): ?Model
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function mapel(): ?Model
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    public function kelas(): ?Model
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function waktuujian(): Collection
    {
        return $this->hasMany(WaktuUjian::class, 'kode', 'kode');
    }

    public function detailujian(): Collection
    {
        return $this->hasMany(DetailUjian::class, 'kode', 'kode');
    }

    public function detailessay(): Collection
    {
        return $this->hasMany(DetailEssay::class, 'kode', 'kode');
    }
}

class DetailUjian extends Model
{
    public static string $table = 'detail_ujian';

    public function ujian(): ?Model
    {
        return $this->belongsTo(Ujian::class, 'kode', 'kode');
    }
}

class DetailEssay extends Model
{
    public static string $table = 'detail_essay';
    public static bool $timestamps = false;

    public function ujian(): ?Model
    {
        return $this->belongsTo(Ujian::class, 'kode', 'kode');
    }
}

class WaktuUjian extends Model
{
    public static string $table = 'waktu_ujian';
    public static bool $timestamps = false;

    public function siswa(): ?Model
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function ujian(): ?Model
    {
        return $this->belongsTo(Ujian::class, 'kode', 'kode');
    }

    public function pgsiswa(): Collection
    {
        return $this->hasMany(PgSiswa::class, 'siswa_id', 'siswa_id', ['kode' => $this->attributes['kode'] ?? '']);
    }

    public function essaysiswa(): Collection
    {
        return $this->hasMany(EssaySiswa::class, 'siswa_id', 'siswa_id', ['kode' => $this->attributes['kode'] ?? '']);
    }
}

class PgSiswa extends Model
{
    public static string $table = 'pg_siswa';
    public static bool $timestamps = false;

    public function detailujian(): ?Model
    {
        return $this->belongsTo(DetailUjian::class, 'detail_ujian_id');
    }
}

class EssaySiswa extends Model
{
    public static string $table = 'essay_siswa';
    public static bool $timestamps = false;

    public function detailessay(): ?Model
    {
        return $this->belongsTo(DetailEssay::class, 'detail_ujian_id');
    }
}

class BanksoalModel extends Model
{
    public static string $table = 'bank_soal';
    public static string $routeKey = 'kode';

    public function guru(): ?Model
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
}

class DetailbankpgModel extends Model
{
    public static string $table = 'detail_bank_pg';
    public static bool $timestamps = false;
}

class DetailbankessayModel extends Model
{
    public static string $table = 'detail_bank_essay';
    public static bool $timestamps = false;
}

class ProctorLog extends Model
{
    public static string $table = 'proctor_logs';
    public static bool $timestamps = false;

    public function siswa(): ?Model
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
