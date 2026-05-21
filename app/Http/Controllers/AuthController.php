<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'NIM/NIP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()
                ->withErrors(['username' => 'NIM/NIP tidak ditemukan.'])
                ->onlyInput('username');
        }

        if ($user->status !== 'aktif') {
            return back()
                ->withErrors(['username' => 'Akun tidak aktif. Hubungi admin jurusan.'])
                ->onlyInput('username');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors(['password' => 'Password salah.'])
                ->onlyInput('username');
        }

        if ($user->role === 'mahasiswa' && !$user->mahasiswa) {
            return back()
                ->withErrors(['username' => 'Data mahasiswa belum terhubung dengan akun user.'])
                ->onlyInput('username');
        }

        if ($user->role === 'dosen' && !$user->dosen) {
            return back()
                ->withErrors(['username' => 'Data dosen belum terhubung dengan akun user.'])
                ->onlyInput('username');
        }

        if ($user->role === 'admin' && !$user->adminJurusan) {
            return back()
                ->withErrors(['username' => 'Data admin jurusan belum terhubung dengan akun user.'])
                ->onlyInput('username');
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'dosen') {
            return redirect()->route('dosen.dashboard');
        }

        if ($user->role === 'mahasiswa') {
            return redirect()->route('mahasiswa.dashboard');
        }

        Auth::logout();

        return back()->withErrors([
            'username' => 'Role akun tidak dikenali.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}