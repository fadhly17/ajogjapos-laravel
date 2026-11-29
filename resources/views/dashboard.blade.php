@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
    .charts-grid {
        display: grid;
        grid-template-columns: 1.8fr 1.2fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 900px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="stats-grid">
    <div class="stat-card">
        <div class="label">🧾 Transaksi Hari Ini</div>
        <div class="value">{{ $trx_hari }}</div>
    </div>
    <div class="stat-card">
        <div class="label">💰 Penjualan Hari Ini</div>
        <div class="value money">Rp {{ number_format($penjualan_hari, 0, ',', '.') }}</div>
    </div>
    <div class="stat-card">
        <div class="label">📅 Transaksi Bulan Ini</div>
        <div class="value">{{ $trx_bulan }}</div>
    </div>
    <div class="stat-card">
        <div class="label">🍽️ Menu Aktif</div>
        <div class="value">{{ $menu_aktif }}</div>
    </div>
</div>

<!-- Visualisasi Grafik Interaktif -->
<div class="charts-grid">
    <div class="card" style="margin-bottom:0;">
        <div class="card-title">📈 Tren Omzet 7 Hari Terakhir</div>
        <div style="position:relative; height:250px;">
            <canvas id="omzetChart"></canvas>
        </div>
    </div>
    <div class="card" style="margin-bottom:0;">
        <div class="card-title">🍢 Menu Terlaris (Porsi)</div>
        <div style="position:relative; height:250px;">
            <canvas id="menuChart"></canvas>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1.8fr 1.2fr;gap:20px;">
    <div class="card">
        <div class="card-title">Transaksi Terbaru</div>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi_terbaru as $i => $trx)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ date('d M Y H:i', strtotime($trx->tanggal)) }}</td>
                    <td>{{ $trx->pengguna->nama_lengkap ?? '-' }}</td>
                    <td>Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('riwayat.detail', $trx->id_transaksi) }}" class="btn btn-sm btn-secondary">🧾 Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:#888;">Belum ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:12px;">
            <a href="{{ route('riwayat.index') }}" class="btn btn-primary">📋 Lihat Semua Riwayat</a>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Top 5 Menu Terlaris</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Menu</th>
                    <th style="text-align:right">Terjual</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menu_terlaris as $item)
                <tr>
                    <td>{{ $item->menu->nama_menu ?? '-' }}</td>
                    <td style="text-align:right;font-weight:700;color:#7B3F00;">{{ $item->total_terjual }} porsi</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" style="text-align:center;color:#888;">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Grafik Batang & Garis Omzet 7 Hari
const ctxOmzet = document.getElementById('omzetChart').getContext('2d');
new Chart(ctxOmzet, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [{
            label: 'Omzet (Rp)',
            data: {!! json_encode($chartData) !!},
            backgroundColor: 'rgba(123, 63, 0, 0.75)',
            borderColor: '#7B3F00',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + (value >= 1000 ? (value/1000) + 'k' : value);
                    }
                }
            }
        }
    }
});

// Grafik Doughnut Menu Terlaris
const ctxMenu = document.getElementById('menuChart').getContext('2d');
const menuLabels = {!! json_encode($topMenuLabels) !!};
const menuData = {!! json_encode($topMenuData) !!};

if (menuLabels.length > 0) {
    new Chart(ctxMenu, {
        type: 'doughnut',
        data: {
            labels: menuLabels,
            datasets: [{
                data: menuData,
                backgroundColor: [
                    '#7B3F00', '#F5A623', '#2E7D32', '#C62828', '#1565C0'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12, font: { size: 11 } }
                }
            }
        }
    });
} else {
    document.getElementById('menuChart').parentElement.innerHTML = '<p style="text-align:center;color:#aaa;padding-top:80px;">Belum ada data penjualan menu.</p>';
}
</script>
@endsection