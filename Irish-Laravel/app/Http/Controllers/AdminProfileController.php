<?php

namespace App\Http\Controllers;

use App\Models\AdminData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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

        if ($admin) {
            $admin->update([
                'nama_admin' => $nama,
                'email_admin' => $email,
            ]);
        } else {
            $admin = AdminData::create([
                'nama_admin' => $nama,
                'email_admin' => $email,
                'password_hash' => Hash::make('admin12345'),
            ]);
        }

        if ($isJson) {
            return response()->json([
                'id' => (int) $admin->id,
                'nama_admin' => $admin->nama_admin,
                'email_admin' => $admin->email_admin,
            ]);
        }

        return redirect()->route('dashboard.index', ['profile' => 'updated']);
    }
}
