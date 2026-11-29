<?php

namespace App\Http\Controllers;

use App\Models\AdminData;
use App\Models\TransaksiData;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = DB::table('v_ringkasan_penjualan')
            ->select('total_penjualan', 'total_pendapatan', 'penjualan_bulan_ini', 'pendapatan_hari_ini')
            ->first() ?? (object) [
                'total_penjualan' => 0,
                'total_pendapatan' => 0,
                'penjualan_bulan_ini' => 0,
                'pendapatan_hari_ini' => 0,
            ];

        $widgetStats = DB::selectOne("
            SELECT
                (SELECT COUNT(*) FROM product_data WHERE status_pengajuan = 'disetujui') AS total_produk_aktif,
                (SELECT COUNT(*) FROM product_data WHERE status_pengajuan = 'menunggu') AS produk_menunggu,
                (SELECT COUNT(*) FROM booking_data WHERE status = 'menunggu') AS booking_menunggu,
                (SELECT COUNT(*) FROM booking_data WHERE status = 'dikonfirmasi') AS booking_dikonfirmasi,
                (SELECT COUNT(*) FROM akun_data) AS total_pengguna,
                (SELECT COUNT(*) FROM feedback_data) AS total_feedback
        ") ?? (object) [
            'total_produk_aktif' => 0,
            'produk_menunggu' => 0,
            'booking_menunggu' => 0,
            'booking_dikonfirmasi' => 0,
            'total_pengguna' => 0,
            'total_feedback' => 0,
        ];

        $adminProfile = AdminData::orderBy('id')->first() ?? (object) [
            'id' => 0,
            'nama_admin' => 'Admin Irish',
            'email_admin' => 'admin@irish.id',
        ];

        $transactions = TransaksiData::orderByDesc('tanggal')->get([
            'kode_transaksi',
            'nama_produk',
            'nama_pembeli',
            'email_pembeli',
            'jumlah',
            'total',
            'metode_pembayaran',
            'status',
            'tanggal',
        ]);

        return view('dashboard.admin', compact('summary', 'widgetStats', 'adminProfile', 'transactions'));
    }
}
