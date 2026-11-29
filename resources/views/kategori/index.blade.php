@extends('layouts.app')
@section('title', 'Kelola Kategori')

@section('content')
<div style="display:grid;grid-template-columns:1fr 2fr;gap:24px;align-items:start;">
    <div class="card">
        <div class="card-title">➕ Tambah Kategori</div>
        <form method="POST" action="{{ route('kategori.store') }}">
            @csrf
            <div class="form-group">
                <label for="nama_kategori">Nama Kategori</label>
                <input type="text" id="nama_kategori" name="nama_kategori" class="form-control" required placeholder="Contoh: Makanan, Minuman...">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">➕ Tambahkan</button>
        </form>
    </div>

    <div class="card">
        <div class="card-title">🏷️ Daftar Kategori</div>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Menu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategoriList as $i => $kat)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $kat->nama_kategori }}</td>
                    <td><span class="badge {{ $kat->menu_count > 0 ? 'badge-success' : 'badge-muted' }}">{{ $kat->menu_count }} menu</span></td>
                    <td>
                        @if($kat->menu_count == 0)
                        <form method="POST" action="{{ route('kategori.destroy', $kat->id_kategori) }}" style="display:inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">🗑️ Hapus</button>
                        </form>
                        @else
                        <span style="color:#aaa;font-size:0.82rem;">Ada menu</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
