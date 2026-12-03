<?php

namespace App\Http\Controllers;

use App\Models\ProductData;
use App\Models\TransaksiData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function checkout(Request $request)
    {
        $payload = $request->all();

        $productId = isset($payload['productId']) ? (int) $payload['productId'] : 0;
        $buyerName = is_string($payload['buyerName'] ?? null) ? trim($payload['buyerName']) : '';
        $buyerEmail = is_string($payload['buyerEmail'] ?? null) ? strtolower(trim($payload['buyerEmail'])) : '';
        $quantity = isset($payload['quantity']) ? (int) $payload['quantity'] : 0;
        $paymentMethod = is_string($payload['paymentMethod'] ?? null) ? trim($payload['paymentMethod']) : '';

        $allowedMethods = ['Transfer bank', 'E-wallet', 'Tunai'];

        if ($productId <= 0) {
            return response()->json(['error' => 'Produk tidak valid.'], 400);
        }
        if ($buyerName === '' || mb_strlen($buyerName, 'UTF-8') > 80) {
            return response()->json(['error' => 'Nama pembeli wajib diisi (maksimal 80 karakter).'], 400);
        }
        if ($buyerEmail === '' || strlen($buyerEmail) > 254 || !filter_var($buyerEmail, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['error' => 'Format email pembeli tidak valid.'], 400);
        }
        if ($quantity < 1 || $quantity > 20) {
            return response()->json(['error' => 'Jumlah pembelian harus 1 sampai 20.'], 400);
        }
        if (!in_array($paymentMethod, $allowedMethods, true)) {
            return response()->json(['error' => 'Metode pembayaran tidak valid.'], 400);
        }

        try {
            $result = DB::transaction(function () use ($productId, $buyerName, $buyerEmail, $quantity, $paymentMethod) {
                $product = ProductData::where('id', $productId)
                    ->where('status_pengajuan', 'disetujui')
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    return ['error' => 'Produk tidak ditemukan atau belum disetujui.', 'status' => 404];
                }

                if ($product->stok < $quantity) {
                    return ['error' => 'Stok tidak mencukupi.', 'status' => 422];
                }

                $hargaSatuan = (int) $product->harga;
                $total = $quantity * $hargaSatuan;
                $kode = 'TRX-' . strtoupper(bin2hex(random_bytes(6)));

                TransaksiData::create([
                    'kode_transaksi' => $kode,
                    'akun_id' => session('user_id') ? (int) session('user_id') : null,
                    'product_id' => $product->id,
                    'nama_produk' => $product->nama_produk,
                    'nama_pembeli' => $buyerName,
                    'email_pembeli' => $buyerEmail,
                    'jumlah' => $quantity,
                    'harga_satuan' => $hargaSatuan,
                    'total' => $total,
                    'metode_pembayaran' => $paymentMethod,
                    'status' => 'dibayar',
                ]);

                $product->decrement('stok', $quantity);

                return [
                    'data' => [
                        'success' => true,
                        'id' => $kode,
                        'productName' => $product->nama_produk,
                        'message' => 'Pembelian berhasil dicatat.',
                        'kode_transaksi' => $kode,
                        'total' => $total,
                    ],
                    'status' => 201,
                ];
            });

            if (isset($result['error'])) {
                return response()->json(['error' => $result['error']], $result['status']);
            }

            return response()->json($result['data'], $result['status']);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['error' => 'Gagal memproses checkout.'], 500);
        }
    }
}
