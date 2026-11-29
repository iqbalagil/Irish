<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_data')) {
            Schema::create('product_data', function (Blueprint $table) {
                $table->integer('id', true);
                $table->integer('akun_id')->nullable();
                $table->string('nama_produk', 100);
                $table->string('kategori', 50);
                $table->text('deskripsi');
                $table->integer('harga');
                $table->integer('stok')->default(1);
                $table->string('foto', 255);
                $table->string('status_pengajuan', 20)->default('disetujui');
                $table->dateTime('created_at')->useCurrent();

                $table->foreign('akun_id')
                    ->references('id')->on('akun_data')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_data');
    }
};
