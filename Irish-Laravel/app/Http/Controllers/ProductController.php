<?php

namespace App\Http\Controllers;

use App\Models\AdminData;
use App\Models\ProductData;
use App\Models\TransaksiData;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $rows = ProductData::where('status_pengajuan', 'disetujui')
            ->where('stok', '>', 0)
            ->orderBy('id')
            ->get(['id', 'nama_produk', 'kategori', 'deskripsi', 'harga', 'stok', 'foto']);

        $products = $rows->map(fn (ProductData $row) => [
            'id' => (int) $row->id,
            'name' => $row->nama_produk,
            'category' => $row->kategori,
            'description' => $row->deskripsi,
            'price' => (int) $row->harga,
            'stock' => (int) $row->stok,
            'image' => $row->foto,
        ]);

        return response()
            ->json($products)
            ->header('Cache-Control', 'no-store, private');
    }

    public function dashboard(Request $request)
    {
        $adminProfile = AdminData::orderBy('id')->first() ?? (object) [
            'id' => 0,
            'nama_admin' => 'Admin Irish',
            'email_admin' => 'admin@irish.id',
        ];

        $products = ProductData::with('akun:id,username')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $flashMessage = match ($request->query('status')) {
            'created' => 'Produk baru berhasil ditambahkan.',
            'updated' => 'Data produk berhasil diperbarui.',
            'updated_locked_price' => 'Data produk diperbarui (harga tetap dikunci karena produk sudah memiliki riwayat transaksi).',
            'deactivated' => 'Produk berhasil dinonaktifkan.',
            default => '',
        };

        return view('dashboard.produk', compact('adminProfile', 'products', 'flashMessage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'deskripsi' => ['required', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'status_pengajuan' => ['nullable', 'in:menunggu,disetujui,ditolak'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $fotoPath = $this->saveProductImage($request->file('foto'));

        ProductData::create([
            'akun_id' => session('user_id') ? (int) session('user_id') : null,
            'nama_produk' => trim($validated['nama_produk']),
            'kategori' => trim($validated['kategori']),
            'deskripsi' => trim($validated['deskripsi']),
            'harga' => (int) $validated['harga'],
            'stok' => (int) $validated['stok'],
            'foto' => $fotoPath,
            'status_pengajuan' => $validated['status_pengajuan'] ?? 'disetujui',
        ]);

        return redirect()->route('dashboard.produk', ['status' => 'created']);
    }

    public function update(Request $request, int $id)
    {
        $product = ProductData::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'deskripsi' => ['required', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'status_pengajuan' => ['required', 'in:menunggu,disetujui,ditolak'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $hasTransactions = TransaksiData::where('product_id', $product->id)->exists();
        $requestedHarga = (int) $validated['harga'];
        $finalHarga = $hasTransactions ? (int) $product->harga : $requestedHarga;

        $fotoPath = $product->foto;
        if ($request->hasFile('foto')) {
            $newFotoPath = $this->saveProductImage($request->file('foto'));
            $this->deleteOldUpload($product->foto, 'asset/uploads/products/');
            $fotoPath = $newFotoPath;
        }

        $product->update([
            'nama_produk' => trim($validated['nama_produk']),
            'kategori' => trim($validated['kategori']),
            'deskripsi' => trim($validated['deskripsi']),
            'harga' => $finalHarga,
            'stok' => (int) $validated['stok'],
            'foto' => $fotoPath,
            'status_pengajuan' => $validated['status_pengajuan'],
        ]);

        $flag = ($hasTransactions && $requestedHarga !== (int) $product->harga)
            ? 'updated_locked_price'
            : 'updated';

        return redirect()->route('dashboard.produk', ['status' => $flag]);
    }

    public function deactivate(int $id)
    {
        $product = ProductData::findOrFail($id);
        $product->update([
            'stok' => 0,
            'status_pengajuan' => 'ditolak',
        ]);

        return redirect()->route('dashboard.produk', ['status' => 'deactivated']);
    }

    private function saveProductImage($file): string
    {
        $dir = public_path('asset/uploads/products');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = $file->extension() ?: 'jpg';
        $filename = 'product-' . date('YmdHis') . '-' . Str::random(8) . '.' . $ext;
        $file->move($dir, $filename);

        return 'asset/uploads/products/' . $filename;
    }

    private function deleteOldUpload(?string $relativePath, string $allowedPrefix): void
    {
        if (!$relativePath || !str_starts_with($relativePath, $allowedPrefix)) {
            return;
        }
        $fullPath = public_path($relativePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
