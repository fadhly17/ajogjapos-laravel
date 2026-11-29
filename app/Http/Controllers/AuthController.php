<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        $tab = $request->query('tab', 'masuk');
        return view('auth.login', compact('tab'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = Pengguna::where('username', $credentials['username'])->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user, $request->has('ingat'));
            $request->session()->regenerate();

            if ($user->peran === 'Kasir') {
                return redirect()->route('kasir.index');
            }
            return redirect()->route('dashboard');
        }

        return back()->with('loginError', 'Username atau password salah. Periksa kembali lalu coba lagi.')->withInput();
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username'     => 'required|string|min:4|max:50|unique:pengguna,username',
            'peran'        => 'required|in:Pemilik,Kasir,Admin',
            'password'     => 'required|min:6',
            'konfirmasi'   => 'required|same:password',
        ], [
            'username.unique'  => 'Username sudah digunakan.',
            'konfirmasi.same'  => 'Konfirmasi password tidak cocok.',
            'password.min'     => 'Password minimal 6 karakter.',
        ]);

        Pengguna::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'password'     => Hash::make($request->password),
            'peran'        => $request->peran,
        ]);

        return redirect()->route('login', ['tab' => 'masuk'])->with('successMsg', 'Akun berhasil dibuat. Silakan masuk.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
