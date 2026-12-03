<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordResetController extends Controller
{
    // Menampilkan form ganti password
    public function showForm(Request $request)
    {
        $username = $request->query('username');
        
        if (!$username) {
            return redirect()->route('password.request')->withErrors(['username' => 'Silakan masukkan username terlebih dahulu.']);
        }

        return view('auth.reset-password', ['username' => $username]);
    }

    // Memproses perubahan password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Pengguna::where('username', $request->username)->first();

        if (!$user) {
            return redirect()->route('password.request')->withErrors(['username' => 'Username tidak ditemukan.']);
        }

        // Ubah password
        $user->password = Hash::make($request->password);
        $user->save();

        // Arahkan ke login dengan pesan sukses
        return redirect()->route('login')->with('status', 'Password berhasil diubah! Silakan login dengan password baru Anda.');
    }
}