<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('feedback_data')) {
            Schema::create('feedback_data', function (Blueprint $table) {
                $table->integer('id', true);
                $table->integer('akun_id')->nullable();
                $table->integer('tempat_id')->nullable();
                $table->integer('product_id')->nullable();
                $table->string('nama_pengguna', 40);
                $table->text('pesan');
                $table->dateTime('tanggal')->useCurrent();

                $table->foreign('akun_id')
                    ->references('id')->on('akun_data')
                    ->nullOnDelete();
                $table->foreign('tempat_id')
                    ->references('id')->on('tempat_booking')
                    ->nullOnDelete();
                $table->foreign('product_id')
                    ->references('id')->on('product_data')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback_data');
    }
};
