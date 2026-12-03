<?php

namespace App\Http\Controllers;

use App\Models\AdminData;
use App\Models\AkunData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('username')) {
            return session('role') === 'admin'
                ? redirect()->route('dashboard.index')
                : redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        if (session('username')) {
            return session('role') === 'admin'
                ? redirect()->route('dashboard.index')
                : redirect()->route('home');
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Isi email dan kata sandi yang benar.',
            'email.email' => 'Isi email dan kata sandi yang benar.',
            'password.required' => 'Isi email dan kata sandi yang benar.',
        ]);

        $email = strtolower(trim($validated['email']));

        $admin = AdminData::where('email_admin', $email)->first();
        if ($admin && Hash::check($validated['password'], $admin->password_hash)) {
            $request->session()->regenerate();
            session([
                'admin_id' => (int) $admin->id,
                'username' => $admin->nama_admin,
                'role' => 'admin',
            ]);

            return redirect()->route('dashboard.index');
        }

        $user = AkunData::where('email', $email)->first();
        if ($user && Hash::check($validated['password'], $user->password_hash)) {
            $role = $user->role ?: 'user';
            $request->session()->regenerate();
            session([
                'user_id' => (int) $user->id,
                'username' => $user->username,
                'role' => $role,
            ]);

            return $role === 'admin'
                ? redirect()->route('dashboard.index')
                : redirect()->route('home');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Login gagal. Email atau kata sandi tidak sesuai.');
    }

    public function showRegister()
    {
        if (session('username')) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        if (session('username')) {
            return redirect()->route('home');
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:254', 'unique:akun_data,email', 'unique:admin_data,email_admin'],
            'password' => ['required', 'string', 'min:8', 'max:72'],
            'password2' => ['required', 'same:password'],
        ], [
            'nama.required' => 'Semua kolom wajib diisi.',
            'nama.max' => 'Username maksimal 40 karakter.',
            'email.required' => 'Semua kolom wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Kata sandi harus 8 sampai 72 karakter.',
            'password.max' => 'Kata sandi harus 8 sampai 72 karakter.',
            'password2.same' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $user = new AkunData([
            'username' => trim($validated['nama']),
            'email' => strtolower(trim($validated['email'])),
            'password_hash' => Hash::make($validated['password']),
        ]);
        $user->role = 'user';
        $user->save();

        return redirect()->route('login', ['registered' => 1]);
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
