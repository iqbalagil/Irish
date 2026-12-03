<?php

namespace App\Http\Controllers;

use App\Models\AdminData;
use App\Models\FeedbackData;
use App\Models\ProductData;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $productId = (int) $request->query('product_id', 0);

        $query = FeedbackData::query()
            ->leftJoin('product_data as p', 'p.id', '=', 'feedback_data.product_id')
            ->select([
                'feedback_data.id',
                'feedback_data.product_id',
                'p.nama_produk',
                'feedback_data.nama_pengguna',
                'feedback_data.pesan',
                'feedback_data.tanggal',
            ])
            ->orderByDesc('feedback_data.id')
            ->limit(20);

        if ($productId > 0) {
            $query->where('feedback_data.product_id', $productId);
        }

        $rows = $query->get()->map(function ($row) {
            return [
                'id' => (int) $row->id,
                'product_id' => $row->product_id ? (int) $row->product_id : null,
                'nama_produk' => $row->nama_produk,
                'nama_pengguna' => $row->nama_pengguna,
                'pesan' => $row->pesan,
                'tanggal' => date('d M Y', strtotime($row->tanggal)),
            ];
        });

        return response()
            ->json($rows)
            ->header('Cache-Control', 'no-store, private');
    }

    public function store(Request $request)
    {
        $nama = trim((string) $request->input('nama_pengguna', ''));
        $pesan = trim((string) $request->input('pesan', ''));
        $productId = $request->input('product_id');
        $productId = ($productId !== null && $productId !== '') ? (int) $productId : null;

        if ($nama === '' || mb_strlen($nama, 'UTF-8') > 40) {
            return response()->json(['error' => 'Nama wajib diisi (maksimal 40 karakter).'], 400);
        }

        if ($pesan === '') {
            return response()->json(['error' => 'Pesan ulasan tidak boleh kosong.'], 400);
        }

        if ($productId !== null) {
            if ($productId <= 0) {
                return response()->json(['error' => 'Produk tidak valid.'], 400);
            }
            if (!ProductData::where('id', $productId)->exists()) {
                return response()->json(['error' => 'Produk tidak ditemukan.'], 404);
            }
        }

        $feedback = FeedbackData::create([
            'akun_id' => session('user_id') ? (int) session('user_id') : null,
            'tempat_id' => null,
            'product_id' => $productId,
            'nama_pengguna' => $nama,
            'pesan' => $pesan,
        ]);

        return response()->json([
            'success' => true,
            'id' => (int) $feedback->id,
            'message' => 'Terima kasih! Ulasan kamu berhasil dikirim.',
        ], 201);
    }

    public function dashboard()
    {
        $adminProfile = AdminData::orderBy('id')->first() ?? (object) [
            'id' => 0,
            'nama_admin' => 'Admin Irish',
            'email_admin' => 'admin@irish.id',
        ];

        $feedbacks = FeedbackData::with(['tempat:id,nama_tempat', 'produk:id,nama_produk'])
            ->orderByDesc('tanggal')
            ->get();

        return view('dashboard.feedback', compact('adminProfile', 'feedbacks'));
    }
}
