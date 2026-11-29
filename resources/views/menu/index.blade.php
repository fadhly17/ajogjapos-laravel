@extends('layouts.app')
@section('title', 'Kelola Menu')

@section('content')
<div style="display:grid;grid-template-columns:320px 1fr;gap:24px;align-items:start;">
    <div class="card">
        <div class="card-title">{{ $editMenu ? '✏️ Edit Menu' : '➕ Tambah Menu' }}</div>
        <form method="POST" action="{{ $editMenu ? route('menu.update', $editMenu->id_menu) : route('menu.store') }}" enctype="multipart/form-data">
            @csrf
            @if($editMenu) @method('PUT') @endif

            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="nama_menu" class="form-control" required value="{{ $editMenu->nama_menu ?? '' }}" placeholder="Contoh: Nasi Kucing">
            </div>

            <div class="form-group">
                <label>Foto Menu</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                @if($editMenu && $editMenu->gambar)
                <small style="color:#7a6a5a;">Foto saat ini: {{ $editMenu->gambar }}</small>
                @endif
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" required min="0" value="{{ $editMenu->harga ?? '' }}" placeholder="Contoh: 3000">
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="id_kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoriList as $kat)
                    <option value="{{ $kat->id_kategori }}" {{ ($editMenu && $editMenu->id_kategori == $kat->id_kategori) ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Tersedia" {{ (!$editMenu || $editMenu->status === 'Tersedia') ? 'selected' : '' }}>Tersedia</option>
                    <option value="Nonaktif" {{ ($editMenu && $editMenu->status === 'Nonaktif') ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary" style="flex:1">{{ $editMenu ? '💾 Simpan' : '➕ Tambah' }}</button>
                @if($editMenu)
                <a href="{{ route('menu.index') }}" class="btn btn-secondary">Batal</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-title">🍽️ Daftar Menu</div>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menuList as $i => $menu)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        <img src="{{ $menu->gambar ? asset('assets/img/menu/' . $menu->gambar) : asset('assets/img/logo-angkringan.jpg') }}" alt="{{ $menu->nama_menu }}" style="width:48px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #e8ddd0;">
                    </td>
                    <td><strong>{{ $menu->nama_menu }}</strong></td>
                    <td>{{ $menu->kategori->nama_kategori ?? '-' }}</td>
                    <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $menu->status === 'Tersedia' ? 'badge-success' : 'badge-danger' }}">{{ $menu->status }}</span></td>
                    <td style="display:flex;gap:6px;">
                        <a href="?edit={{ $menu->id_menu }}" class="btn btn-sm btn-info">✏️</a>
                        <form method="POST" action="{{ route('menu.toggle', $menu->id_menu) }}" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-accent">{{ $menu->status === 'Tersedia' ? '🔴' : '🟢' }}</button>
                        </form>
                        <form method="POST" action="{{ route('menu.destroy', $menu->id_menu) }}" style="display:inline" onsubmit="return confirm('Hapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">🗑️</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
