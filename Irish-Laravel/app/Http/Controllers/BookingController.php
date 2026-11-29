<?php

namespace App\Http\Controllers;

use App\Models\AdminData;
use App\Models\BookingData;
use App\Models\TempatBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $adminProfile = AdminData::orderBy('id')->first() ?? (object) [
            'id' => 0,
            'nama_admin' => 'Admin Irish',
            'email_admin' => 'admin@irish.id',
        ];

        $places = TempatBooking::where('aktif', 1)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $bookings = BookingData::with(['akun:id,username', 'tempat:id,nama_tempat'])
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->get();

        $flashMessage = match ($request->query('status')) {
            'created' => 'Tempat booking baru berhasil ditambahkan.',
            'updated' => 'Data tempat booking berhasil diperbarui.',
            'deleted' => 'Tempat booking berhasil dinonaktifkan.',
            'booking_updated' => 'Status reservasi berhasil diperbarui.',
            default => '',
        };

        return view('dashboard.booking', compact('adminProfile', 'places', 'bookings', 'flashMessage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tempat' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'waktu_booking' => ['required', 'date'],
            'harga_sewa' => ['required', 'integer', 'min:0'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $gambarPath = $this->saveBookingImage($request->file('gambar'));

        TempatBooking::create([
            'nama_tempat' => trim($validated['nama_tempat']),
            'deskripsi' => trim($validated['deskripsi']),
            'waktu_booking' => date('Y-m-d H:i:s', strtotime($validated['waktu_booking'])),
            'harga_sewa' => (int) $validated['harga_sewa'],
            'gambar' => $gambarPath,
            'aktif' => true,
        ]);

        return redirect()->route('dashboard.booking', ['status' => 'created']);
    }

    public function update(Request $request, int $id)
    {
        $place = TempatBooking::findOrFail($id);

        $validated = $request->validate([
            'nama_tempat' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'waktu_booking' => ['required', 'date'],
            'harga_sewa' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $gambarPath = $place->gambar;
        if ($request->hasFile('gambar')) {
            $gambarPath = $this->saveBookingImage($request->file('gambar'));
        }

        $place->update([
            'nama_tempat' => trim($validated['nama_tempat']),
            'deskripsi' => trim($validated['deskripsi']),
            'waktu_booking' => date('Y-m-d H:i:s', strtotime($validated['waktu_booking'])),
            'harga_sewa' => (int) $validated['harga_sewa'],
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('dashboard.booking', ['status' => 'updated']);
    }

    public function destroy(int $id)
    {
        $place = TempatBooking::findOrFail($id);
        $place->update(['aktif' => false]);

        return redirect()->route('dashboard.booking', ['status' => 'deleted']);
    }

    public function updateBookingStatus(Request $request, int $id)
    {
        $booking = BookingData::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,dikonfirmasi,ditolak,selesai,dibatalkan'],
        ]);

        $booking->update(['status' => $validated['status']]);

        return redirect()->route('dashboard.booking', ['status' => 'booking_updated']);
    }

    private function saveBookingImage($file): string
    {
        $dir = public_path('asset/uploads/booking');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = 'room-' . date('YmdHis') . '-' . Str::random(8) . '.' . $ext;
        $file->move($dir, $filename);

        return 'asset/uploads/booking/' . $filename;
    }
}
