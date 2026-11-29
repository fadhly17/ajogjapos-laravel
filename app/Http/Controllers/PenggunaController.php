<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PenggunaController extends Controller
{
    public function index()
    {
        if (Auth::user()->peran !== 'Admin') {
            abort(403, 'Akses khusus Administrator.');
        }

        $penggunaList = Pengguna::withCount('transaksi')->orderBy('peran')->get();
        return view('pengguna.index', compact('penggunaList'));
    }

    public function resetPassword(Request $request, $id)
    {
        if (Auth::user()->peran !== 'Admin') {
            abort(403);
        }

        $request->validate([
            'password_baru' => 'required|min:6',
            'konfirmasi'    => 'required|same:password_baru',
        ]);

        $user = Pengguna::findOrFail($id);
        $user->password = Hash::make($request->password_baru);
        $user->save();

        return back()->with('success', "Password untuk {$user->nama_lengkap} berhasil direset.");
    }

    public function destroy($id)
    {
        if (Auth::user()->peran !== 'Admin') {
            abort(403);
        }

        if ($id == Auth::user()->id_pengguna) {
            return back()->with('error', 'Tidak bisa menghapus akun Anda sendiri.');
        }

        $user = Pengguna::withCount('transaksi')->findOrFail($id);
        if ($user->transaksi_count > 0) {
            return back()->with('error', 'Pengguna tidak bisa dihapus karena memiliki riwayat transaksi.');
        }

        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
