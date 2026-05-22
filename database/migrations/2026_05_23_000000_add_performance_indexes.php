<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // pg_siswa: queries always filter by (kode, siswa_id)
        try {
            Schema::table('pg_siswa', function (Blueprint $table) {
                $table->index(['kode', 'siswa_id'], 'idx_pg_siswa_kode_siswa');
            });
        } catch (\Exception $e) {}

        // essay_siswa: same pattern as pg_siswa
        try {
            Schema::table('essay_siswa', function (Blueprint $table) {
                $table->index(['kode', 'siswa_id'], 'idx_essay_siswa_kode_siswa');
            });
        } catch (\Exception $e) {}

        // waktu_ujian: filtered by (kode, siswa_id) for exam lookup
        // and by (siswa_id, selesai) for notification queries
        try {
            Schema::table('waktu_ujian', function (Blueprint $table) {
                $table->index(['kode', 'siswa_id'], 'idx_waktu_ujian_kode_siswa');
                $table->index(['siswa_id', 'selesai'], 'idx_waktu_ujian_siswa_selesai');
            });
        } catch (\Exception $e) {}

        // detail_ujian: frequently joined/queried by kode
        try {
            Schema::table('detail_ujian', function (Blueprint $table) {
                $table->index('kode', 'idx_detail_ujian_kode');
            });
        } catch (\Exception $e) {}

        // notifications: always filtered by siswa_id
        try {
            Schema::table('notifications', function (Blueprint $table) {
                $table->index('siswa_id', 'idx_notifications_siswa_id');
            });
        } catch (\Exception $e) {}
    }

    public function down(): void
    {
        try {
            Schema::table('pg_siswa', function (Blueprint $table) {
                $table->dropIndex('idx_pg_siswa_kode_siswa');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('essay_siswa', function (Blueprint $table) {
                $table->dropIndex('idx_essay_siswa_kode_siswa');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('waktu_ujian', function (Blueprint $table) {
                $table->dropIndex('idx_waktu_ujian_kode_siswa');
                $table->dropIndex('idx_waktu_ujian_siswa_selesai');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('detail_ujian', function (Blueprint $table) {
                $table->dropIndex('idx_detail_ujian_kode');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropIndex('idx_notifications_siswa_id');
            });
        } catch (\Exception $e) {}
    }
};
