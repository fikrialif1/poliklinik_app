<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profile dan form ganti password untuk user yang sedang login.
     */
    public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Memvalidasi dan memperbarui password milik user yang sedang login saja.
     */
    public function updatePassword(Request $request)
    {
        // Validasi input password dengan rule bawaan Laravel dan pesan error bahasa Indonesia
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'different:current_password'],
            'password_confirmation' => ['required', 'same:password'],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.different' => 'Password baru tidak boleh sama dengan password lama.',
            'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
            'password_confirmation.same' => 'Konfirmasi password tidak cocok.',
        ]);

        // Ambil user dari session Auth (bukan dari input form) agar user tidak bisa mengubah password user lain
        $user = Auth::user();

        // Konsisten menggunakan Hash::make() seperti modul AuthController & CRUD user lainnya
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Regenerate session ID setelah perubahan kredensial tanpa memaksa user login ulang
        $request->session()->regenerate();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Password berhasil diganti.');
    }
}
