<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Halaman Pemesanan Mandiri untuk Pelanggan (Scan QR)
    public function index()
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        $menuList = Menu::where('status', 'Tersedia')->orderBy('nama_menu')->get();
        return view('order.index', compact('kategoriList', 'menuList'));
    }

    public function kirim(Request $request)
    {
        $keranjang = json_decode($request->input('keranjang_json', '[]'), true);
        $total = (int) $request->input('total', 0);
        $no_meja = $request->input('no_meja');
        $cara_bayar = $request->input('cara_bayar', 'Tunai');

        if (empty($keranjang) || $total <= 0 || empty($no_meja)) {
            return redirect()->route('order.index');
        }

        DB::beginTransaction();
        try {
            $pesanan = Pesanan::create([
                'no_meja'    => $no_meja,
                'cara_bayar' => $cara_bayar,
                'total'      => $total,
                'status'     => 'Menunggu',
                'waktu'      => now(),
                'catatan'    => $request->input('catatan'),
            ]);

            foreach ($keranjang as $item) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_menu'    => $item['id'],
                    'nama_menu'  => $item['nama'],
                    'jumlah'     => $item['jumlah'],
                    'harga'      => $item['harga'],
                    'subtotal'   => $item['harga'] * $item['jumlah'],
                ]);
            }

            DB::commit();
            return redirect()->route('order.struk', $pesanan->id_pesanan);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('order.index')->with('error', 'Pesanan gagal dikirim.');
        }
    }

    public function struk($id)
    {
        $pesanan = Pesanan::with('details')->findOrFail($id);
        $snapToken = null;
        $midtransError = null;

        if ($pesanan->cara_bayar === 'QRIS' && $pesanan->status === 'Menunggu' && \App\Services\MidtransService::isConfigured()) {
            try {
                $midtrans = new \App\Services\MidtransService();
                $orderId = 'AJOGJA-' . $pesanan->id_pesanan . '-' . strtotime($pesanan->waktu);
                $snapToken = $midtrans->createSnapToken(
                    $orderId,
                    (int) $pesanan->total,
                    $pesanan->details->toArray(),
                    'Meja ' . $pesanan->no_meja
                );
            } catch (\Exception $e) {
                $midtransError = $e->getMessage();
            }
        }

        return view('order.struk', compact('pesanan', 'snapToken', 'midtransError'));
    }

    // Halaman Antrian Pesanan Masuk (Sisi Kasir)
    public function antrian(Request $request)
    {
        $status = $request->input('status', 'Menunggu');
        $query = Pesanan::with('details');

        if ($status !== 'Semua') {
            $query->where('status', $status);
        }

        $pesananList = $query->orderBy('waktu', 'desc')->get();
        $countMap = Pesanan::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('pesanan.index', compact('pesananList', 'status', 'countMap'));
    }

    public function updateStatus(Request $request)
    {
        $pesanan = Pesanan::with('details')->findOrFail($request->id_pesanan);
        $oldStatus = $pesanan->status;
        $newStatus = $request->status;

        DB::transaction(function () use ($pesanan, $oldStatus, $newStatus) {
            $pesanan->status = $newStatus;
            $pesanan->save();

            if ($newStatus === 'Selesai' && $oldStatus !== 'Selesai') {
                $transaksi = \App\Models\Transaksi::create([
                    'id_pengguna' => auth()->user()->id_pengguna,
                    'tanggal'     => now(),
                    'total'       => $pesanan->total,
                    'dibayar'     => $pesanan->total,
                    'kembalian'   => 0,
                ]);

                foreach ($pesanan->details as $d) {
                    \App\Models\DetailTransaksi::create([
                        'id_transaksi' => $transaksi->id_transaksi,
                        'id_menu'      => $d->id_menu,
                        'jumlah'       => $d->jumlah,
                        'harga'        => $d->harga,
                        'subtotal'     => $d->subtotal,
                    ]);
                }
            }
        });

        $msg = $newStatus === 'Selesai'
            ? 'Pesanan diselesaikan & otomatis dicatat ke Riwayat / Omzet!'
            : 'Status pesanan diperbarui menjadi ' . $newStatus . '.';

        return back()->with('success', $msg);
    }

    // API ringan untuk badge notifikasi pesanan baru
    public function cekBaru()
    {
        $menunggu = Pesanan::where('status', 'Menunggu')->count();
        return response()->json(['menunggu' => $menunggu]);
    }

    // Simulasi Pembayaran QRIS Dinamis pada Self-Order Pelanggan
    public function bayarQrisSimulasi($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        if ($pesanan->status === 'Menunggu') {
            $pesanan->status = 'Diproses';
            $pesanan->save();
        }
        return redirect()->route('order.struk', $id)->with('qris_paid', true);
    }

    // Tampilan Stand Akrilik QR Menu Kasir (Siap Cetak)
    public function qrKasir()
    {
        $orderUrl = url('/order');
        return view('order.qr_kasir', compact('orderUrl'));
    }

    // Webhook Callback Otomatis dari Server Midtrans
    public function midtransCallback(Request $request)
    {
        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');
        $transactionStatus = (string) $request->input('transaction_status');

        if (!\App\Services\MidtransService::verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        if (preg_match('/^AJOGJA-(\d+)-/', $orderId, $matches)) {
            $pesanan = Pesanan::find($matches[1]);
            if ($pesanan && in_array($transactionStatus, ['settlement', 'capture']) && $pesanan->status === 'Menunggu') {
                $pesanan->status = 'Diproses';
                $pesanan->save();
            }
        }

        return response()->json(['message' => 'OK']);
    }
}
