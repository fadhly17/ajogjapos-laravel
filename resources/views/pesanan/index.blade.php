@extends('layouts.app')
@section('title', 'Antrian Pesanan')

@section('content')
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
    @php
    $tabs = [
        'Menunggu'   => ['🔔', '#856404', '#fff8e1'],
        'Diproses'   => ['⚙️', '#1a5276', '#e8f0fb'],
        'Selesai'    => ['✅', '#1e8449', '#e8f8ef'],
        'Dibatalkan' => ['❌', '#c0392b', '#fde8e8'],
        'Semua'      => ['📋', '#555',    '#f0f0f0'],
    ];
    @endphp

    @foreach($tabs as $s => [$icon, $color, $bg])
    @php
        $active = $status === $s;
        $n = $countMap[$s] ?? ($s === 'Semua' ? array_sum($countMap) : 0);
    @endphp
    <a href="?status={{ $s }}" style="padding:8px 16px;border-radius:20px;font-size:0.88rem;font-weight:600;text-decoration:none;border:2px solid {{ $color }};background:{{ $active ? $color : '#fff' }};color:{{ $active ? '#fff' : $color }};">
        {{ $icon }} {{ $s }}
        @if($n > 0)
        <span style="background:{{ $active ? 'rgba(255,255,255,0.3)' : $bg }};padding:1px 7px;border-radius:10px;margin-left:4px;font-size:0.8rem;">{{ $n }}</span>
        @endif
    </a>
    @endforeach
</div>

@if($status === 'Menunggu')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
    <span style="font-size:0.82rem;color:#7a6a5a;">🔄 Halaman otomatis refresh tiap 15 detik</span>
    <button onclick="location.reload()" class="btn btn-sm btn-outline">Refresh Sekarang</button>
</div>
<script>setTimeout(() => location.reload(), 15000);</script>
@endif

<div style="display:grid;gap:16px;">
    @forelse($pesananList as $p)
    <div class="card" style="padding:0;overflow:hidden;">
        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 18px;background:#fdf8f2;border-bottom:1px solid #e8ddd0;">
            <div style="display:flex;align-items:center;gap:14px;">
                <div style="font-weight:800;font-size:1.05rem;">#{{ str_pad($p->id_pesanan, 5, '0', STR_PAD_LEFT) }}</div>
                <div style="background:#3b1f08;color:#F5A623;padding:4px 12px;border-radius:16px;font-weight:700;font-size:0.88rem;">🪑 Meja {{ $p->no_meja }}</div>
                <span class="badge {{ $p->status === 'Menunggu' ? 'badge-primary' : ($p->status === 'Diproses' ? 'badge-primary' : 'badge-success') }}">{{ $p->status }}</span>
            </div>
            <div style="text-align:right;">
                <div style="font-weight:800;font-size:1.1rem;color:#7B3F00;">Rp {{ number_format($p->total, 0, ',', '.') }}</div>
                <div style="font-size:0.78rem;color:#7a6a5a;">{{ $p->cara_bayar }} · {{ date('H:i', strtotime($p->waktu)) }}</div>
            </div>
        </div>

        <div style="padding:12px 18px;border-bottom:1px solid #e8ddd0;">
            @foreach($p->details as $d)
            <div style="display:flex;justify-content:space-between;padding:4px 0;font-size:0.9rem;">
                <span>{{ $d->jumlah }}× {{ $d->nama_menu }}</span>
                <span style="color:#7B3F00;font-weight:600;">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>

        @if(!empty($p->catatan))
        <div style="padding:8px 18px;background:#fff9eb;border-bottom:1px solid #f3e5c8;color:#854d0e;font-size:0.88rem;display:flex;align-items:center;gap:6px;">
            <span>📝 <strong>Catatan:</strong> {{ $p->catatan }}</span>
        </div>
        @endif

        <div style="padding:12px 18px;display:flex;gap:8px;flex-wrap:wrap;">
            @if($p->status === 'Menunggu')
            <form method="POST" action="{{ route('pesanan.status') }}">
                @csrf
                <input type="hidden" name="id_pesanan" value="{{ $p->id_pesanan }}">
                <input type="hidden" name="status" value="Diproses">
                <button type="submit" class="btn btn-info">⚙️ Proses</button>
            </form>
            <form method="POST" action="{{ route('pesanan.status') }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                @csrf
                <input type="hidden" name="id_pesanan" value="{{ $p->id_pesanan }}">
                <input type="hidden" name="status" value="Dibatalkan">
                <button type="submit" class="btn btn-danger">❌ Batalkan</button>
            </form>
            @elseif($p->status === 'Diproses')
            <form method="POST" action="{{ route('pesanan.status') }}">
                @csrf
                <input type="hidden" name="id_pesanan" value="{{ $p->id_pesanan }}">
                <input type="hidden" name="status" value="Selesai">
                <button type="submit" class="btn btn-success">✅ Selesai</button>
            </form>
            @else
            <span style="color:#7a6a5a;font-size:0.88rem;padding:8px 0;">Status: {{ $p->status }}</span>
            @endif
        </div>
    </div>
    @empty
    <div class="card" style="text-align:center;padding:40px;color:#7a6a5a;">
        <div style="font-size:3rem;margin-bottom:12px;">🎉</div>
        <div style="font-weight:700;font-size:1.1rem;">Tidak ada pesanan {{ strtolower($status) }}</div>
    </div>
    @endforelse
</div>
@endsection
