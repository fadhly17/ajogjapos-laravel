@extends('layouts.app')
@section('title', 'Riwayat & Laporan Transaksi')

@section('content')
<style>
    .print-header { display: none; }
    @media print {
        .sidebar, .topbar, .no-print, .aksi-col { display: none !important; }
        .main-wrapper, .content { margin: 0 !important; padding: 0 !important; }
        .print-header { display: block; text-align: center; margin-bottom: 20px; border-bottom: 2px solid #3b1f08; padding-bottom: 12px; }
        .card { box-shadow: none !important; border: 1px solid #ddd; }
    }
</style>

<div class="print-header">
    <h2 style="margin:0;color:#3b1f08;">LAPORAN PENJUALAN — ANGKRINGAN JOGJA PEKANBARU</h2>
    <p style="margin:4px 0 0;color:#555;">Periode: {{ date('d M Y', strtotime($dari)) }} s/d {{ date('d M Y', strtotime($sampai)) }}</p>
</div>

<div class="card mb-4 no-print">
    <div class="card-title">🔍 Filter &amp; Cetak Laporan</div>
    <form method="GET" action="" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
        <div>
            <label style="display:block;font-size:0.85rem;margin-bottom:4px;">Dari Tanggal</label>
            <input type="date" name="dari" value="{{ $dari }}" class="form-control">
        </div>
        <div>
            <label style="display:block;font-size:0.85rem;margin-bottom:4px;">Sampai Tanggal</label>
            <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
        </div>
        @if(auth()->user()->peran !== 'Kasir')
        <div>
            <label style="display:block;font-size:0.85rem;margin-bottom:4px;">Kasir</label>
            <select name="id_kasir" class="form-control">
                <option value="">Semua Kasir</option>
                @foreach($daftarKasir as $k)
                <option value="{{ $k->id_pengguna }}" {{ $id_kasir == $k->id_pengguna ? 'selected' : '' }}>{{ $k->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('riwayat.index') }}" class="btn btn-secondary">Reset</a>
            <button type="button" class="btn btn-success" onclick="window.print()">🖨️ Cetak Laporan</button>
        </div>
    </form>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="label">Total Transaksi</div>
        <div class="value">{{ $stats['total_trx'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Total Penjualan</div>
        <div class="value money">Rp {{ number_format($stats['total_omzet'], 0, ',', '.') }}</div>
    </div>
</div>

<div class="card">
    <div class="card-title">📋 Daftar Riwayat Transaksi</div>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Total</th>
                <th>Dibayar</th>
                <th>Kembalian</th>
                <th style="text-align:center" class="aksi-col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $i => $t)
            <tr>
                <td>{{ $transaksi->firstItem() + $i }}</td>
                <td>{{ date('d M Y H:i', strtotime($t->tanggal)) }}</td>
                <td>{{ $t->pengguna->nama_lengkap ?? '-' }}</td>
                <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($t->dibayar, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($t->kembalian, 0, ',', '.') }}</td>
                <td style="text-align:center" class="aksi-col">
                    <a href="{{ route('riwayat.detail', $t->id_transaksi) }}" class="btn btn-sm btn-info">🧾 Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:#888;padding:20px;">Tidak ada riwayat transaksi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:16px;" class="no-print">
        {{ $transaksi->links() }}
    </div>
</div>
@endsection
