<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('detail_essay', function (Blueprint $table) {
            $table->text('kunci_jawaban')->nullable()->after('soal');
            $table->unsignedTinyInteger('bobot')->default(10)->after('kunci_jawaban');
        });
    }

    public function down(): void
    {
        Schema::table('detail_essay', function (Blueprint $table) {
            $table->dropColumn(['kunci_jawaban', 'bobot']);
        });
    }
};
