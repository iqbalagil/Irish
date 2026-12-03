<?php

namespace App\Http\Controllers;

use App\Models\AdminData;
use Illuminate\Http\Request;

class AdminProfileController extends Controller
{
    public function update(Request $request)
    {
        $isJson = $request->expectsJson() || $request->is('api/*');

        $nama = trim((string) ($request->input('nama_admin') ?? $request->input('adminName') ?? ''));
        $email = strtolower(trim((string) ($request->input('email_admin') ?? $request->input('adminEmail') ?? '')));
        $adminId = (int) $request->input('adminId', 0);

        if ($nama === '' || mb_strlen($nama, 'UTF-8') > 50 || $email === '' || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = 'Nama dan email admin wajib diisi dengan format yang benar.';
            return $isJson
                ? response()->json(['error' => $msg], 422)
                : back()->with('profile_error', $msg);
        }

        $admin = $adminId > 0 ? AdminData::find($adminId) : AdminData::orderBy('id')->first();

        if (!$admin) {
            $msg = 'Data profil admin tidak ditemukan.';
            return $isJson
                ? response()->json(['error' => $msg], 404)
                : back()->with('profile_error', $msg);
        }

        $duplicate = AdminData::where('email_admin', $email)
            ->where('id', '<>', $admin->id)
            ->exists();
        if ($duplicate) {
            $msg = 'Email admin sudah digunakan.';
            return $isJson
                ? response()->json(['error' => $msg], 422)
                : back()->with('profile_error', $msg);
        }

        $admin->update([
            'nama_admin' => $nama,
            'email_admin' => $email,
        ]);

        if ((int) session('admin_id') === (int) $admin->id) {
            session(['username' => $admin->nama_admin]);
        }

        if ($isJson) {
            return response()->json([
                'success' => true,
                'id' => (int) $admin->id,
                'nama_admin' => $admin->nama_admin,
                'email_admin' => $admin->email_admin,
            ]);
        }

        return back()->with('profile_updated', 'Profil admin berhasil disimpan ke database.');
    }
}
