@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
<div class="stats-grid" style="margin-bottom:24px;">
    @php
        $total   = $penggunaList->count();
        $admins  = $penggunaList->where('peran', 'Admin')->count();
        $pemilik = $penggunaList->where('peran', 'Pemilik')->count();
        $kasir   = $penggunaList->where('peran', 'Kasir')->count();
    @endphp
    <div class="stat-card"><div class="label">👥 Total Pengguna</div><div class="value">{{ $total }}</div></div>
    <div class="stat-card"><div class="label">🛡️ Admin</div><div class="value">{{ $admins }}</div></div>
    <div class="stat-card"><div class="label">🏪 Pemilik</div><div class="value">{{ $pemilik }}</div></div>
    <div class="stat-card"><div class="label">🧾 Kasir</div><div class="value">{{ $kasir }}</div></div>
</div>

<div class="card">
    <div class="card-title">👥 Daftar Pengguna Sistem</div>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Peran</th>
                <th>Total Transaksi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penggunaList as $i => $p)
            @php $isSelf = $p->id_pengguna == auth()->user()->id_pengguna; @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>
                    <strong>{{ $p->nama_lengkap }}</strong>
                    @if($isSelf) <span class="badge badge-primary">Saya</span> @endif
                </td>
                <td><code>{{ $p->username }}</code></td>
                <td>
                    @php
                    $warna = match($p->peran) {
                        'Admin'   => '#6c3483',
                        'Pemilik' => '#1a5276',
                        default   => '#1e8449',
                    };
                    @endphp
                    <span style="background:{{ $warna }};color:#fff;padding:3px 10px;border-radius:12px;font-size:0.8rem;font-weight:600;">
                        {{ $p->peran }}
                    </span>
                </td>
                <td>{{ $p->transaksi_count }} transaksi</td>
                <td>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <button class="btn btn-sm btn-info" onclick="showReset({{ $p->id_pengguna }}, '{{ $p->nama_lengkap }}')">🔑 Reset Password</button>

                        @if(!$isSelf)
                        <form method="POST" action="{{ route('pengguna.destroy', $p->id_pengguna) }}" style="display:inline" onsubmit="return confirm('Hapus pengguna {{ $p->nama_lengkap }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">🗑️</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Reset Password -->
<div id="modal-reset" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="card" style="width:100%;max-width:400px;margin:20px;">
        <div class="card-title">🔑 Reset Password</div>
        <p style="margin-bottom:16px;color:#555;">Reset password untuk: <strong id="modal-nama"></strong></p>
        <form method="POST" id="form-reset" action="">
            @csrf
            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="konfirmasi" class="form-control" placeholder="Ulangi password baru" required>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary" style="flex:1">💾 Simpan</button>
                <button type="button" class="btn btn-secondary" onclick="hideReset()">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function showReset(id, nama) {
    document.getElementById('form-reset').action = "{{ url('/pengguna') }}/" + id + "/reset";
    document.getElementById('modal-nama').textContent = nama;
    document.getElementById('modal-reset').style.display = 'flex';
}
function hideReset() {
    document.getElementById('modal-reset').style.display = 'none';
}
</script>
@endsection
