<?php

namespace App\Http\Controllers;

use App\Models\ProductData;
use App\Models\TransaksiData;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function penjualan()
    {
        $summary = DB::table('v_ringkasan_penjualan')
            ->select('total_penjualan', 'total_pendapatan', 'penjualan_bulan_ini', 'pendapatan_hari_ini')
            ->first() ?? (object) [
                'total_penjualan' => 0,
                'total_pendapatan' => 0,
                'penjualan_bulan_ini' => 0,
                'pendapatan_hari_ini' => 0,
            ];

        $transaksi = TransaksiData::where('status', '<>', 'dibatalkan')
            ->orderByDesc('tanggal')
            ->get([
                'kode_transaksi',
                'nama_produk',
                'nama_pembeli',
                'email_pembeli',
                'jumlah',
                'harga_satuan',
                'total',
                'metode_pembayaran',
                'status',
                'tanggal',
            ]);

        $tanggalCetak = date('d F Y, H:i');

        $pdf = Pdf::loadView('dashboard.laporan.penjualan', compact('summary', 'transaksi', 'tanggalCetak'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-penjualan-' . date('Ymd-His') . '.pdf');
    }

    public function produk()
    {
        $products = ProductData::orderByDesc('created_at')->get([
            'id',
            'nama_produk',
            'kategori',
            'deskripsi',
            'harga',
            'stok',
            'status_pengajuan',
            'created_at',
        ]);

        $statsRow = DB::selectOne("
            SELECT COUNT(*) AS total,
                   COALESCE(SUM(CASE WHEN status_pengajuan = 'disetujui' THEN 1 ELSE 0 END), 0) AS aktif,
                   COALESCE(SUM(CASE WHEN status_pengajuan = 'menunggu'  THEN 1 ELSE 0 END), 0) AS menunggu,
                   COALESCE(SUM(CASE WHEN status_pengajuan = 'ditolak'   THEN 1 ELSE 0 END), 0) AS ditolak
            FROM product_data
        ") ?? (object) ['total' => 0, 'aktif' => 0, 'menunggu' => 0, 'ditolak' => 0];

        $tanggalCetak = date('d F Y, H:i');

        $pdf = Pdf::loadView('dashboard.laporan.produk', compact('products', 'statsRow', 'tanggalCetak'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-produk-' . date('Ymd-His') . '.pdf');
    }
}
