<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('akun_data')) {
            Schema::create('akun_data', function (Blueprint $table) {
                $table->integer('id', true);
                $table->string('username', 40);
                $table->string('email', 254)->unique('uq_akun_email');
                $table->string('password_hash', 255);
                $table->dateTime('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('akun_data');
    }
};
