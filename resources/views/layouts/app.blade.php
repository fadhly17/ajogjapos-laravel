<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'aJogjaPOS') — Angkringan Jogja</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <span class="brand-icon">🛒</span>
        <span class="brand-name">aJogjaPOS</span>
    </div>

    <nav class="sidebar-nav">
        @if(in_array(auth()->user()->peran, ['Pemilik', 'Admin']))
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">📊</span> Dashboard
        </a>
        @endif

        <a href="{{ route('kasir.index') }}" class="nav-item {{ request()->routeIs('kasir.*') ? 'active' : '' }}">
            <span class="nav-icon">🧾</span> Kasir
        </a>

        <a href="{{ route('riwayat.index') }}" class="nav-item {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
            <span class="nav-icon">📋</span> Riwayat
        </a>

        <a href="{{ route('pesanan.index') }}" class="nav-item {{ request()->routeIs('pesanan.*') ? 'active' : '' }}" style="display:flex;align-items:center;justify-content:space-between;">
            <span><span class="nav-icon">🔔</span> Antrian Pesanan</span>
            @php $menungguCount = \App\Models\Pesanan::where('status', 'Menunggu')->count(); @endphp
            <span id="badge-antrian" style="background:#e74c3c;color:#fff;font-size:0.72rem;font-weight:800;padding:2px 7px;border-radius:12px;{{ $menungguCount > 0 ? '' : 'display:none;' }}">{{ $menungguCount }}</span>
        </a>

        <a href="{{ route('order.qr') }}" class="nav-item {{ request()->routeIs('order.qr') ? 'active' : '' }}">
            <span class="nav-icon">📱</span> QR Menu Kasir
        </a>

        @if(in_array(auth()->user()->peran, ['Pemilik', 'Admin']))
        <div class="nav-divider">— Kelola —</div>

        <a href="{{ route('kategori.index') }}" class="nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <span class="nav-icon">🏷️</span> Kategori
        </a>

        <a href="{{ route('menu.index') }}" class="nav-item {{ request()->routeIs('menu.*') ? 'active' : '' }}">
            <span class="nav-icon">🍽️</span> Menu
        </a>
        @endif

        @if(auth()->user()->peran === 'Admin')
        <div class="nav-divider">— Admin —</div>
        <a href="{{ route('pengguna.index') }}" class="nav-item {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
            <span class="nav-icon">👥</span> Kelola Pengguna
        </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}</div>
            <div class="user-detail">
                <div class="user-name">{{ auth()->user()->nama_lengkap }}</div>
                <div class="user-role">{{ auth()->user()->peran }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout" title="Keluar" style="border:none;cursor:pointer;">⏻</button>
        </form>
    </div>
</aside>

<!-- MAIN WRAPPER -->
<div class="main-wrapper">
    <header class="topbar">
        <button class="sidebar-toggle" onclick="toggleSidebar()" title="Toggle Sidebar">☰</button>
        <h1 class="topbar-title">@yield('title')</h1>
        <div class="topbar-right">
            <span class="topbar-user">👤 {{ auth()->user()->nama_lengkap }} ({{ auth()->user()->peran }})</span>
        </div>
    </header>

    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">⚠️ {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                ⚠️ <strong>Gagal menyimpan:</strong>
                <ul style="margin:6px 0 0 18px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="{{ asset('assets/js/main.js') }}"></script>
<script>
    (function() {
        let lastMenunggu = {{ $menungguCount ?? 0 }};
        const badge = document.getElementById('badge-antrian');
        if (!badge) return;

        function playNotifBeep() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, ctx.currentTime);
                gain.gain.setValueAtTime(0.1, ctx.currentTime);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.15);
            } catch (e) {}
        }

        setInterval(function() {
            fetch('{{ route('pesanan.cek_baru') }}')
                .then(r => r.json())
                .then(data => {
                    const count = parseInt(data.menunggu) || 0;
                    if (count > 0) {
                        badge.textContent = count;
                        badge.style.display = 'inline-block';
                    } else {
                        badge.style.display = 'none';
                    }
                    if (count > lastMenunggu) {
                        playNotifBeep();
                    }
                    lastMenunggu = count;
                })
                .catch(() => {});
        }, 5000);
    })();
</script>
@yield('scripts')
</body>
</html>
