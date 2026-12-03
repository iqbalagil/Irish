<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('akun_data') && !Schema::hasColumn('akun_data', 'role')) {
            Schema::table('akun_data', function (Blueprint $table) {
                $table->string('role', 20)->default('user')->after('password_hash');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('akun_data') && Schema::hasColumn('akun_data', 'role')) {
            Schema::table('akun_data', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};
