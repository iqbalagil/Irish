<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admin_data')) {
            Schema::create('admin_data', function (Blueprint $table) {
                $table->integer('id', true);
                $table->string('nama_admin', 50);
                $table->string('email_admin', 254)->unique('uq_admin_email');
                $table->string('password_hash', 255);
                $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_data');
    }
};
