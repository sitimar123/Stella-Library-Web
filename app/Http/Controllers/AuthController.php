<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(
                Auth::user()->role === 'admin' ? '/admin/dashboard' : '/'
            );
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nim'        => 'required|string|max:20|unique:anggota,nim',
            'nama'       => 'required|string|max:50',
            'jurusan'    => 'required|string|max:50',
            'alamat'     => 'nullable|string',
            'no_hp'      => 'nullable|string|max:15',
            'username'   => 'required|string|max:50|unique:users,username',
            'password'   => 'required|string|min:8',
            'konfirmasi' => 'required|string|same:password',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'username'     => trim($request->username),
                'password'     => Hash::make($request->password),
                'nama_lengkap' => trim($request->nama),
                'role'         => 'anggota',
            ]);

            Anggota::create([
                'user_id' => $user->id,
                'nim'     => trim($request->nim),
                'nama'    => trim($request->nama),
                'jurusan' => trim($request->jurusan),
                'alamat'  => trim($request->alamat ?? ''),
                'no_hp'   => trim($request->no_hp ?? ''),
            ]);
        });

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login menggunakan akun Anda.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}