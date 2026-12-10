<?php

namespace App\Http\Controllers;

use App\Models\AdminData;
use App\Models\BookingData;
use App\Models\TempatBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function publicIndex()
    {
        $places = TempatBooking::where('aktif', 1)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $myBookings = session('user_id')
            ? BookingData::with('tempat:id,nama_tempat')
                ->where('akun_id', (int) session('user_id'))
                ->orderByDesc('created_at')
                ->limit(10)
                ->get()
            : collect();

        return view('booking.index', compact('places', 'myBookings'));
    }

    public function publicStore(Request $request)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()
                ->route('booking.public')
                ->with('booking_error', 'Silakan masuk menggunakan akun pengguna untuk melakukan reservasi tempat.');
        }

        $payload = $this->validatePublicBooking($request);
        if ($payload instanceof \Illuminate\Http\RedirectResponse) {
            return $payload;
        }

        BookingData::create([
            'akun_id' => (int) $userId,
            ...$payload,
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('booking.public')
            ->with('booking_success', 'Reservasi berhasil dikirim! Menunggu konfirmasi admin.');
    }

    public function publicUpdate(Request $request, int $id)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()
                ->route('booking.public')
                ->with('booking_error', 'Silakan masuk menggunakan akun pengguna untuk mengubah reservasi.');
        }

        $booking = BookingData::where('id', $id)
            ->where('akun_id', (int) $userId)
            ->first();

        if (!$booking) {
            return redirect()
                ->route('booking.public')
                ->with('booking_error', 'Reservasi tidak ditemukan.');
        }

        if ($booking->status !== 'menunggu') {
            return redirect()
                ->route('booking.public')
                ->with('booking_error', 'Hanya reservasi berstatus menunggu yang dapat diubah.');
        }

        $payload = $this->validatePublicBooking($request, $booking->id);
        if ($payload instanceof \Illuminate\Http\RedirectResponse) {
            return $payload;
        }

        $booking->update($payload);

        return redirect()
            ->route('booking.public')
            ->with('booking_success', 'Perubahan reservasi berhasil disimpan.');
    }

    public function publicCancel(int $id)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()
                ->route('booking.public')
                ->with('booking_error', 'Silakan masuk menggunakan akun pengguna untuk membatalkan reservasi.');
        }

        $booking = BookingData::where('id', $id)
            ->where('akun_id', (int) $userId)
            ->first();

        if (!$booking) {
            return redirect()
                ->route('booking.public')
                ->with('booking_error', 'Reservasi tidak ditemukan.');
        }

        if ($booking->status !== 'menunggu') {
            return redirect()
                ->route('booking.public')
                ->with('booking_error', 'Hanya reservasi berstatus menunggu yang dapat dibatalkan.');
        }

        $booking->update(['status' => 'dibatalkan']);

        return redirect()
            ->route('booking.public')
            ->with('booking_success', 'Reservasi berhasil dibatalkan.');
    }

    private function validatePublicBooking(Request $request, ?int $excludeBookingId = null)
    {
        $validated = $request->validate([
            'tempat_id' => ['required', 'integer', 'exists:tempat_booking,id'],
            'nama_pemesan' => ['required', 'string', 'max:50'],
            'nomor_hp' => ['required', 'string', 'max:15'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'keperluan' => ['required', 'string', 'max:100'],
        ], [
            'tempat_id.required' => 'Pilih tempat booking terlebih dahulu.',
            'nama_pemesan.required' => 'Nama pemesan wajib diisi.',
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal booking minimal hari ini.',
            'jam_selesai.after' => 'Jam selesai harus lebih lambat dari jam mulai.',
            'keperluan.required' => 'Keperluan booking wajib diisi.',
        ]);

        $place = TempatBooking::where('id', (int) $validated['tempat_id'])
            ->where('aktif', 1)
            ->first();

        if (!$place) {
            return back()->withInput()->with('booking_error', 'Tempat booking tidak tersedia.');
        }

        $jamMulai = $validated['jam_mulai'] . ':00';
        $jamSelesai = $validated['jam_selesai'] . ':00';

        $conflictQuery = BookingData::where('tempat_id', $place->id)
            ->where('tanggal', $validated['tanggal'])
            ->whereNotIn('status', ['ditolak', 'dibatalkan'])
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai);

        if ($excludeBookingId !== null) {
            $conflictQuery->where('id', '!=', $excludeBookingId);
        }

        if ($conflictQuery->exists()) {
            return back()->withInput()->with('booking_error', 'Jadwal pada tanggal dan jam tersebut sudah terisi.');
        }

        $seconds = strtotime($jamSelesai) - strtotime($jamMulai);
        $hours = max(1, (int) ceil($seconds / 3600));
        $totalBiaya = $hours * (int) $place->harga_sewa;

        return [
            'tempat_id' => $place->id,
            'nama_pemesan' => trim($validated['nama_pemesan']),
            'nomor_hp' => trim($validated['nomor_hp']),
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'keperluan' => trim($validated['keperluan']),
            'total_biaya' => $totalBiaya,
        ];
    }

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
            $newPath = $this->saveBookingImage($request->file('gambar'));
            $this->deleteOldUpload($place->gambar, 'asset/uploads/booking/');
            $gambarPath = $newPath;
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

        $ext = $file->extension() ?: 'jpg';
        $filename = 'room-' . date('YmdHis') . '-' . Str::random(8) . '.' . $ext;
        $file->move($dir, $filename);

        return 'asset/uploads/booking/' . $filename;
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
