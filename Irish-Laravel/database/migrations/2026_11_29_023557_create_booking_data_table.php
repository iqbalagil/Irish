<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('booking_data')) {
            Schema::create('booking_data', function (Blueprint $table) {
                $table->integer('id', true);
                $table->integer('akun_id');
                $table->integer('tempat_id');
                $table->string('nama_pemesan', 50);
                $table->string('nomor_hp', 15);
                $table->date('tanggal');
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->string('keperluan', 100);
                $table->integer('total_biaya')->default(0);
                $table->string('status', 20)->default('menunggu');
                $table->dateTime('created_at')->useCurrent();

                $table->foreign('akun_id')
                    ->references('id')->on('akun_data')
                    ->restrictOnDelete();
                $table->foreign('tempat_id')
                    ->references('id')->on('tempat_booking')
                    ->restrictOnDelete();

                $table->index(['tempat_id', 'tanggal', 'jam_mulai', 'jam_selesai'], 'idx_booking_jadwal');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_data');
    }
};
