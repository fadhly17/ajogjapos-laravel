<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $dari = $request->input('dari', date('Y-m-d', strtotime('-7 days')));
        $sampai = $request->input('sampai', date('Y-m-d'));
        $id_kasir = $request->input('id_kasir');

        $query = Transaksi::with('pengguna')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai);

        if ($user->peran === 'Kasir') {
            $query->where('id_pengguna', $user->id_pengguna);
        } elseif ($id_kasir) {
            $query->where('id_pengguna', $id_kasir);
        }

        $stats = [
            'total_trx' => (clone $query)->count(),
            'total_omzet' => (clone $query)->sum('total'),
        ];

        $transaksi = $query->orderBy('tanggal', 'desc')->paginate(15);
        $daftarKasir = Pengguna::where('peran', 'Kasir')->get();

        return view('riwayat.index', compact('transaksi', 'dari', 'sampai', 'id_kasir', 'stats', 'daftarKasir'));
    }

    public function detail($id)
    {
        $transaksi = Transaksi::with(['pengguna', 'details.menu'])->findOrFail($id);
        return view('riwayat.detail', compact('transaksi'));
    }
}
