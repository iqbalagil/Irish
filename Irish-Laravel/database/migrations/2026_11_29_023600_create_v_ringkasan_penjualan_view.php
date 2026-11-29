<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW v_ringkasan_penjualan AS
            SELECT
                COUNT(*) AS total_penjualan,
                COALESCE(SUM(total), 0) AS total_pendapatan,
                COALESCE(SUM(CASE WHEN MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE()) THEN 1 ELSE 0 END), 0) AS penjualan_bulan_ini,
                COALESCE(SUM(CASE WHEN DATE(tanggal) = CURDATE() THEN total ELSE 0 END), 0) AS pendapatan_hari_ini
            FROM transaksi_data
            WHERE status <> 'dibatalkan'
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_ringkasan_penjualan');
    }
};
