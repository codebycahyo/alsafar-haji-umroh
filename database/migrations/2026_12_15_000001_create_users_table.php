<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'jamaah'])->default('jamaah');

            // FK harus sama persis dengan jamaah.id_jamaah (varchar(10)) dan staff_agen.id_staff (signed int)
            $table->string('id_jamaah', 10)->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->unique();
            $table->integer('id_staff')->nullable();

            $table->rememberToken();
            $table->timestamps();

            $table->foreign('id_jamaah')
                ->references('id_jamaah')
                ->on('jamaah')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_staff')
                ->references('id_staff')
                ->on('staff_agen')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
