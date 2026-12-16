<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konfirmasi_pembayaran', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();
            $table->string('no_pendaftaran', 20)->charset('utf8mb4')->collation('utf8mb4_unicode_ci');
            $table->decimal('nominal', 12, 2);
            $table->enum('metode', ['Transfer Bank', 'Virtual Account', 'Tunai', 'Kartu Debit']);
            $table->date('tgl_transfer');
            $table->string('bukti_path');
            $table->enum('status', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu');
            $table->string('catatan_admin')->nullable();
            $table->integer('id_pembayaran')->nullable();
            $table->timestamps();

            $table->foreign('no_pendaftaran')
                ->references('no_pendaftaran')
                ->on('pendaftaran')
                ->cascadeOnUpdate();

            $table->foreign('id_pembayaran')
                ->references('id_pembayaran')
                ->on('pembayaran')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konfirmasi_pembayaran');
    }
};
