<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tempat_booking')) {
            Schema::create('tempat_booking', function (Blueprint $table) {
                $table->integer('id', true);
                $table->string('nama_tempat', 100);
                $table->text('deskripsi');
                $table->dateTime('waktu_booking');
                $table->integer('harga_sewa');
                $table->string('gambar', 255);
                $table->boolean('aktif')->default(true);
                $table->dateTime('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tempat_booking');
    }
};
