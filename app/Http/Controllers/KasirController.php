<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        $menuList = Menu::with('kategori')
            ->where('status', 'Tersedia')
            ->orderBy('nama_menu')
            ->get();

        return view('transaksi.kasir', compact('kategoriList', 'menuList'));
    }

    public function bayar(Request $request)
    {
        $keranjangJson = $request->input('keranjang_json', '[]');
        $total = (int) $request->input('total', 0);
        $keranjang = json_decode($keranjangJson, true);

        if (empty($keranjang) || $total <= 0) {
            return redirect()->route('kasir.index')->with('error', 'Keranjang masih kosong!');
        }

        return view('transaksi.bayar', compact('keranjang', 'total'));
    }

    public function simpan(Request $request)
    {
        $keranjangJson = $request->input('keranjang_json', '[]');
        $total = (int) $request->input('total', 0);
        $dibayar = (int) $request->input('dibayar', 0);
        $keranjang = json_decode($keranjangJson, true);

        if (empty($keranjang) || $total <= 0 || $dibayar < $total) {
            return redirect()->route('kasir.index')->with('error', 'Data pembayaran tidak valid.');
        }

        $kembalian = $dibayar - $total;

        DB::beginTransaction();
        try {
            $transaksi = Transaksi::create([
                'id_pengguna' => Auth::user()->id_pengguna,
                'tanggal'     => now(),
                'total'       => $total,
                'dibayar'     => $dibayar,
                'kembalian'   => $kembalian,
            ]);

            foreach ($keranjang as $item) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_menu'      => $item['id'],
                    'jumlah'       => $item['jumlah'],
                    'harga'        => $item['harga'],
                    'subtotal'     => $item['harga'] * $item['jumlah'],
                ]);
            }

            DB::commit();
            return redirect()->route('riwayat.detail', $transaksi->id_transaksi)
                ->with('success', 'Transaksi berhasil disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('kasir.index')->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }
}
