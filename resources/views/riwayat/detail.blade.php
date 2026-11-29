@extends('layouts.app')
@section('title', 'Struk Transaksi #' . str_pad($transaksi->id_transaksi, 6, '0', STR_PAD_LEFT))

@section('content')
<style>
    .receipt-container {
        max-width: 380px;
        margin: 0 auto;
        background: #fff;
        padding: 24px 20px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(59, 31, 8, 0.08);
        border: 1px solid #e8ddd0;
        font-family: 'Courier New', Courier, monospace;
        color: #222;
    }
    .receipt-header {
        text-align: center;
        border-bottom: 1.5px dashed #555;
        padding-bottom: 12px;
        margin-bottom: 12px;
    }
    .receipt-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #3b1f08;
        letter-spacing: 0.5px;
    }
    .receipt-meta {
        font-size: 0.8rem;
        color: #555;
        line-height: 1.4;
    }
    .receipt-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.86rem;
    }
    .receipt-table th {
        border-bottom: 1px dashed #777;
        padding: 6px 0;
        text-align: left;
    }
    .receipt-table td {
        padding: 6px 0;
        vertical-align: top;
    }
    .receipt-summary {
        border-top: 1.5px dashed #555;
        padding-top: 10px;
        margin-top: 8px;
        font-size: 0.9rem;
    }
    .receipt-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 4px;
    }
    .receipt-footer {
        text-align: center;
        border-top: 1px dashed #777;
        margin-top: 14px;
        padding-top: 12px;
        font-size: 0.78rem;
        color: #555;
    }

    @media print {
        body * {
            visibility: hidden;
        }
        .receipt-container, .receipt-container * {
            visibility: visible;
        }
        .receipt-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100% !important;
            max-width: 80mm !important;
            padding: 10px 4px !important;
            box-shadow: none !important;
            border: none !important;
            margin: 0 !important;
        }
        .no-print {
            display: none !important;
        }
        @page {
            margin: 4mm;
            size: auto;
        }
    }
</style>

<div style="max-width:500px;margin:0 auto">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:16px;" class="no-print">
        <div style="display:flex;gap:8px;">
            <a href="{{ route('kasir.index') }}" class="btn btn-secondary">🛒 Kasir Baru</a>
            <a href="{{ route('riwayat.index') }}" class="btn btn-secondary">📜 Riwayat</a>
        </div>
        <button class="btn btn-primary" onclick="window.print()">🖨️ Cetak Struk (Thermal)</button>
    </div>

    <div class="receipt-container">
        <div class="receipt-header">
            <div class="receipt-title">ANGKRINGAN JOGJA</div>
            <div class="receipt-meta">
                Jl. HR. Soebrantas, Panam, Pekanbaru<br>
                Telp: 0812-3456-7890
            </div>
            <div style="border-top: 1px dashed #bbb; margin-top:8px; padding-top:6px;" class="receipt-meta">
                <div>No: <strong>#{{ str_pad($transaksi->id_transaksi, 6, '0', STR_PAD_LEFT) }}</strong></div>
                <div>{{ date('d/m/Y H:i', strtotime($transaksi->tanggal)) }} | Kasir: {{ $transaksi->pengguna->nama_lengkap ?? '-' }}</div>
            </div>
        </div>

        <table class="receipt-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align:center">Qty</th>
                    <th style="text-align:right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->details as $d)
                <tr>
                    <td>
                        {{ $d->menu->nama_menu ?? '-' }}<br>
                        <small style="color:#666;">@ Rp {{ number_format($d->harga, 0, ',', '.') }}</small>
                    </td>
                    <td style="text-align:center">{{ $d->jumlah }}</td>
                    <td style="text-align:right">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="receipt-summary">
            <div class="receipt-row" style="font-size:1.05rem;font-weight:800;">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-row">
                <span>Bayar:</span>
                <span>Rp {{ number_format($transaksi->dibayar, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-row" style="font-weight:700;">
                <span>Kembalian:</span>
                <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="receipt-footer">
            <p style="font-weight:700;margin-bottom:4px;">MATURNUWUN! 🙏</p>
            <p>Monggo Pinarak Malih Ing Angkringan Jogja</p>
            <p style="margin-top:6px;font-size:0.7rem;color:#888;">Simpan struk ini sebagai bukti pembayaran sah.</p>
        </div>
    </div>
</div>
@endsection