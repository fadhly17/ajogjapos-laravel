@extends('layouts.app')
@section('title', 'Transaksi Kasir')

@section('content')
<div class="kasir-grid">
    <div class="kasir-menu">
        <div class="card">
            <h2 class="card-title">🍢 Pilih Menu</h2>
            <div style="margin-bottom:12px;">
                <input type="text" id="cariMenuKasir" class="form-control" placeholder="🔍 Cari menu (misal: sate, kopi, nasi)..." style="border-radius:10px;border:1.5px solid #d4c2b2;padding:10px 14px;font-size:0.92rem;">
            </div>
            <div style="margin-bottom:16px;display:flex;flex-wrap:wrap;gap:8px">
                <button class="filter-btn active" data-kategori="all" style="padding:6px 14px;border-radius:20px;border:1px solid #7B3F00;cursor:pointer;background:#7B3F00;color:#fff;font-size:0.85rem">Semua</button>
                @foreach($kategoriList as $kat)
                <button class="filter-btn" data-kategori="{{ $kat->id_kategori }}" style="padding:6px 14px;border-radius:20px;border:1px solid #7B3F00;cursor:pointer;background:#fff;color:#7B3F00;font-size:0.85rem">
                    {{ $kat->nama_kategori }}
                </button>
                @endforeach
            </div>

            <div class="menu-grid">
                @foreach($menuList as $menu)
                <div class="menu-card" data-id="{{ $menu->id_menu }}" data-nama="{{ $menu->nama_menu }}" data-harga="{{ $menu->harga }}" data-kategori="{{ $menu->id_kategori }}" onclick="tambahKeKeranjang({{ $menu->id_menu }}, '{{ addslashes($menu->nama_menu) }}', {{ $menu->harga }})">
                    <div style="height:95px;overflow:hidden;border-radius:8px;margin-bottom:8px;background:#f5f0ea;">
                        <img src="{{ $menu->gambar ? asset('assets/img/menu/' . $menu->gambar) : asset('assets/img/logo-angkringan.jpg') }}" alt="{{ $menu->nama_menu }}" style="width:100%;height:100%;object-fit:cover;">
                    </div>
                    <div class="menu-nama">{{ $menu->nama_menu }}</div>
                    <div class="menu-harga">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                    <div class="menu-kat">{{ $menu->kategori->nama_kategori ?? '' }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="kasir-keranjang">
        <div class="card">
            <h2 class="card-title">🛒 Keranjang</h2>
            <div id="keranjang-list" style="min-height:120px;">
                <p style="text-align:center;color:#aaa;padding:20px">Keranjang kosong.<br>Pilih menu di sebelah kiri.</p>
            </div>

            <div class="total-bar">
                <span class="total-label">Total:</span>
                <span class="total-nilai" id="total-display">Rp 0</span>
            </div>

            <form method="POST" action="{{ route('kasir.bayar') }}">
                @csrf
                <input type="hidden" id="keranjang-data" name="keranjang_json" value="[]">
                <input type="hidden" id="total-hidden" name="total" value="0">
                <button type="submit" class="btn btn-primary" style="width:100%;margin-bottom:8px">💳 Lanjut ke Pembayaran</button>
                <button type="button" class="btn btn-secondary" style="width:100%" onclick="clearKeranjang()">🗑️ Bersihkan Keranjang</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let keranjang = [];
function tambahKeKeranjang(id, nama, harga) {
    const idx = keranjang.findIndex(i => i.id == id);
    if (idx >= 0) keranjang[idx].jumlah++;
    else keranjang.push({id, nama, harga: parseInt(harga), jumlah: 1});
    renderKeranjang();
}
function kurangItem(id) {
    const idx = keranjang.findIndex(i => i.id == id);
    if (idx >= 0) {
        keranjang[idx].jumlah--;
        if (keranjang[idx].jumlah <= 0) keranjang.splice(idx, 1);
    }
    renderKeranjang();
}
function hapusItem(id) {
    keranjang = keranjang.filter(i => i.id != id);
    renderKeranjang();
}
function clearKeranjang() {
    keranjang = [];
    renderKeranjang();
}
function renderKeranjang() {
    const list = document.getElementById('keranjang-list');
    const totalEl = document.getElementById('total-display');
    const totalHidden = document.getElementById('total-hidden');
    const dataHidden = document.getElementById('keranjang-data');

    if (keranjang.length === 0) {
        list.innerHTML = '<p style="text-align:center;color:#aaa;padding:20px">Keranjang kosong.<br>Pilih menu di sebelah kiri.</p>';
        totalEl.textContent = 'Rp 0';
        totalHidden.value = 0;
        dataHidden.value = '[]';
        return;
    }

    let html = '';
    let total = 0;
    keranjang.forEach(item => {
        const sub = item.harga * item.jumlah;
        total += sub;
        html += `<div class="keranjang-item">
            <div class="keranjang-nama">${item.nama}<br><small style="color:#7B3F00">Rp ${item.harga.toLocaleString('id-ID')} × ${item.jumlah}</small></div>
            <div style="display:flex;align-items:center;gap:6px">
                <span class="keranjang-total">Rp ${sub.toLocaleString('id-ID')}</span>
                <button type="button" class="qty-btn" onclick="kurangItem(${item.id})">−</button>
                <button type="button" class="qty-btn" style="color:#c62828" onclick="hapusItem(${item.id})">✕</button>
            </div>
        </div>`;
    });

    list.innerHTML = html;
    totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
    totalHidden.value = total;
    dataHidden.value = JSON.stringify(keranjang);
}

let activeKategori = 'all';
let searchKeyword = '';

function filterMenu() {
    const q = searchKeyword.toLowerCase().trim();
    document.querySelectorAll('.menu-card').forEach(item => {
        const matchKat = (activeKategori === 'all' || item.dataset.kategori == activeKategori);
        const matchSearch = !q || item.dataset.nama.toLowerCase().includes(q);
        item.style.display = (matchKat && matchSearch) ? '' : 'none';
    });
}

const inputCari = document.getElementById('cariMenuKasir');
if (inputCari) {
    inputCari.addEventListener('input', function() {
        searchKeyword = this.value;
        filterMenu();
    });
}

document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.style.background = '#fff';
            b.style.color = '#7B3F00';
        });
        this.style.background = '#7B3F00';
        this.style.color = '#fff';
        activeKategori = this.dataset.kategori;
        filterMenu();
    });
});
</script>
@endsection
