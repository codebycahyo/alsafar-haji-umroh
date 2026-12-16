<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumen_jamaah', function (Blueprint $table) {
            if (! Schema::hasColumn('dokumen_jamaah', 'file_path')) {
                $table->string('file_path')->nullable();
            }
            if (! Schema::hasColumn('dokumen_jamaah', 'catatan_verifikasi')) {
                $table->string('catatan_verifikasi')->nullable();
            }
            if (! Schema::hasColumn('dokumen_jamaah', 'diunggah_at')) {
                $table->dateTime('diunggah_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('dokumen_jamaah', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'catatan_verifikasi', 'diunggah_at']);
        });
    }
};
