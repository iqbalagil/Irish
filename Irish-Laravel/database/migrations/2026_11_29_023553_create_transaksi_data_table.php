<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transaksi_data')) {
            Schema::create('transaksi_data', function (Blueprint $table) {
                $table->integer('id', true);
                $table->string('kode_transaksi', 30)->unique();
                $table->integer('akun_id')->nullable();
                $table->integer('product_id');
                $table->string('nama_produk', 100);
                $table->string('nama_pembeli', 80);
                $table->string('email_pembeli', 254);
                $table->integer('jumlah');
                $table->integer('harga_satuan');
                $table->integer('total');
                $table->string('metode_pembayaran', 30);
                $table->string('status', 30)->default('dibayar');
                $table->dateTime('tanggal')->useCurrent()->index();

                $table->foreign('akun_id')
                    ->references('id')->on('akun_data')
                    ->nullOnDelete();
                $table->foreign('product_id')
                    ->references('id')->on('product_data')
                    ->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_data');
    }
};
