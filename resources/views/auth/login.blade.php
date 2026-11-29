<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aJogjaPOS — {{ $tab === 'masuk' ? 'Masuk' : 'Daftar' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        .auth-page { min-height: 100vh; display: flex; font-family: 'Segoe UI', sans-serif; }
        .auth-left { width: 420px; flex-shrink: 0; background: linear-gradient(160deg, #3b1f08 0%, #6b3410 60%, #8B4513 100%); padding: 48px 40px; display: flex; flex-direction: column; justify-content: space-between; color: #fff; }
        .auth-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 40px; }
        .auth-headline { font-size: 2rem; font-weight: 800; line-height: 1.25; margin-bottom: 16px; color: #fff; }
        .auth-desc { font-size: 0.95rem; color: rgba(255,255,255,0.75); line-height: 1.6; margin-bottom: 40px; }
        .auth-bullets { list-style: none; display: flex; flex-direction: column; gap: 12px; }
        .auth-bullets li { display: flex; align-items: flex-start; gap: 10px; font-size: 0.9rem; color: rgba(255,255,255,0.85); }
        .auth-bullets li::before { content: ''; width: 8px; height: 8px; background: #F5A623; border-radius: 50%; margin-top: 6px; flex-shrink: 0; }
        .auth-right { flex: 1; background: #fdf8f2; display: flex; align-items: center; justify-content: center; padding: 40px 24px; }
        .auth-box { width: 100%; max-width: 420px; }
        .auth-tabs { display: flex; border: 1.5px solid #d9ccbb; border-radius: 10px; overflow: hidden; margin-bottom: 32px; }
        .auth-tab { flex: 1; padding: 11px; text-align: center; font-size: 0.95rem; font-weight: 600; cursor: pointer; background: transparent; border: none; color: #7a6a5a; text-decoration: none; }
        .auth-tab.active { background: #fff; color: #3b1f08; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        .auth-title { font-size: 1.6rem; font-weight: 800; color: #2c1a0e; margin-bottom: 6px; }
        .auth-subtitle { font-size: 0.9rem; color: #7a6a5a; margin-bottom: 24px; }
        .auth-form .form-group { margin-bottom: 18px; }
        .auth-form label { display: block; font-size: 0.88rem; font-weight: 600; color: #2c1a0e; margin-bottom: 6px; }
        .auth-form .form-control { width: 100%; padding: 11px 14px; border: 1.5px solid #d9ccbb; border-radius: 8px; font-size: 0.95rem; background: #fff; outline: none; box-sizing: border-box; }
        .auth-form .form-control:focus { border-color: #F5A623; box-shadow: 0 0 0 3px rgba(245,166,35,0.15); }
        .pw-wrap { position: relative; }
        .pw-wrap .form-control { padding-right: 90px; }
        .pw-toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #F5A623; font-size: 0.85rem; font-weight: 700; cursor: pointer; }
        .auth-checkbox { display: flex; align-items: center; gap: 8px; font-size: 0.88rem; color: #555; margin-bottom: 20px; cursor: pointer; }
        .auth-btn { width: 100%; padding: 13px; background: #7B3F00; color: #fff; border: none; border-radius: 8px; font-size: 1rem; font-weight: 700; cursor: pointer; margin-bottom: 18px; }
        .auth-btn:hover { background: #5a2d00; }
        .auth-switch { text-align: center; font-size: 0.88rem; color: #7a6a5a; }
        .auth-switch a { color: #F5A623; font-weight: 700; text-decoration: none; }
        .field-error { font-size: 0.82rem; color: #c0392b; margin-top: 5px; }
        @media (max-width: 768px) { .auth-left { display: none; } .auth-right { padding: 24px 16px; } }
    </style>
</head>
<body>
<div class="auth-page">
    <div class="auth-left">
        <div>
            <div class="auth-brand">
                <img src="{{ asset('assets/img/logo-angkringan.jpg') }}" alt="Angkringan Jogja" style="height:64px;border-radius:10px;object-fit:cover;">
            </div>
            <h1 class="auth-headline">Kasir angkringan yang rapi dan cepat.</h1>
            <p class="auth-desc">Catat pesanan, hitung kembalian, dan lihat laporan penjualan Angkringan Jogja dalam satu aplikasi.</p>
        </div>
        <ul class="auth-bullets">
            <li>Transaksi kasir dengan keranjang dan kembalian otomatis</li>
            <li>Struk, riwayat transaksi, dan laporan penjualan</li>
            <li>Hak akses terpisah untuk Pemilik dan Kasir</li>
        </ul>
    </div>

    <div class="auth-right">
        <div class="auth-box">
            <div class="auth-tabs">
                <a href="{{ route('login', ['tab' => 'masuk']) }}" class="auth-tab {{ $tab === 'masuk' ? 'active' : '' }}">Masuk</a>
                <a href="{{ route('login', ['tab' => 'daftar']) }}" class="auth-tab {{ $tab === 'daftar' ? 'active' : '' }}">Daftar</a>
            </div>

            @if($tab === 'masuk')
            <h2 class="auth-title">Selamat datang kembali</h2>
            <p class="auth-subtitle">Masuk dengan akun Pemilik atau Kasir/Petugas.</p>

            @if(session('successMsg'))
                <div class="alert alert-success">✅ {{ session('successMsg') }}</div>
            @endif
            @if(session('loginError'))
                <div class="alert alert-error">⚠️ {{ session('loginError') }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="auth-form">
                @csrf
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" value="{{ old('username') }}" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="pw-wrap">
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        <button type="button" class="pw-toggle" onclick="togglePw('password', this)">Tampilkan</button>
                    </div>
                </div>
                <label class="auth-checkbox">
                    <input type="checkbox" name="ingat" value="1"> Ingat username saya
                </label>
                <button type="submit" class="auth-btn">Masuk</button>
            </form>
            <p class="auth-switch">Belum punya akun? <a href="{{ route('login', ['tab' => 'daftar']) }}">Daftar sekarang</a></p>

            @else
            <h2 class="auth-title">Buat akun baru</h2>
            <p class="auth-subtitle">Isi data berikut untuk mendaftar sebagai Pemilik atau Kasir.</p>

            <form method="POST" action="{{ route('register.post') }}" class="auth-form">
                @csrf
                <div class="form-group">
                    <label for="nama_lengkap">Nama lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" placeholder="Contoh: Bude Imah" required>
                    @error('nama_lengkap') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="reg_username">Username</label>
                    <input type="text" id="reg_username" name="username" class="form-control" value="{{ old('username') }}" placeholder="Minimal 4 karakter" required>
                    @error('username') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="peran">Peran</label>
                    <select id="peran" name="peran" class="form-control" required>
                        <option value="Kasir">Kasir/Petugas</option>
                        <option value="Pemilik">Pemilik</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="reg_password">Password</label>
                    <div class="pw-wrap">
                        <input type="password" id="reg_password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                        <button type="button" class="pw-toggle" onclick="togglePw('reg_password', this)">Tampilkan</button>
                    </div>
                    @error('password') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="konfirmasi">Konfirmasi password</label>
                    <div class="pw-wrap">
                        <input type="password" id="konfirmasi" name="konfirmasi" class="form-control" placeholder="Ulangi password" required>
                        <button type="button" class="pw-toggle" onclick="togglePw('konfirmasi', this)">Tampilkan</button>
                    </div>
                    @error('konfirmasi') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="auth-btn">Daftar</button>
            </form>
            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login', ['tab' => 'masuk']) }}">Masuk</a></p>
            @endif
        </div>
    </div>
</div>

<script>
function togglePw(id, btn) {
    const input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = 'Sembunyikan';
    } else {
        input.type = 'password';
        btn.textContent = 'Tampilkan';
    }
}
</script>
</body>
</html>
