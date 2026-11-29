<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Menu;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = date('Y-m-d');
        $bulanIni = date('m');
        $tahunIni = date('Y');

        $trx_hari = Transaksi::whereDate('tanggal', $hariIni)->count();
        $penjualan_hari = Transaksi::whereDate('tanggal', $hariIni)->sum('total');

        $trx_bulan = Transaksi::whereMonth('tanggal', $bulanIni)->whereYear('tanggal', $tahunIni)->count();
        $penjualan_bulan = Transaksi::whereMonth('tanggal', $bulanIni)->whereYear('tanggal', $tahunIni)->sum('total');

        $menu_aktif = Menu::where('status', 'Tersedia')->count();

        $transaksi_terbaru = Transaksi::with('pengguna')
            ->orderBy('tanggal', 'desc')
            ->take(5)
            ->get();

        $menu_terlaris = DetailTransaksi::select('id_menu', DB::raw('SUM(jumlah) as total_terjual'))
            ->with('menu')
            ->groupBy('id_menu')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // Data Grafik 7 Hari Terakhir
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chartLabels[] = date('d M', strtotime($date));
            $omzet = Transaksi::whereDate('tanggal', $date)->sum('total');
            $chartData[] = (int) $omzet;
        }

        // Data Pie Chart Menu Terlaris
        $topMenuLabels = [];
        $topMenuData = [];
        foreach ($menu_terlaris as $item) {
            $topMenuLabels[] = $item->menu->nama_menu ?? ('Menu #' . $item->id_menu);
            $topMenuData[] = (int) $item->total_terjual;
        }

        return view('dashboard', compact(
            'trx_hari', 'penjualan_hari', 'trx_bulan', 'penjualan_bulan',
            'menu_aktif', 'transaksi_terbaru', 'menu_terlaris',
            'chartLabels', 'chartData', 'topMenuLabels', 'topMenuData'
        ));
    }
}
