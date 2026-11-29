<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Menu — Angkringan Jogja</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        body { background: #fdf8f2; color: #2c1a0e; font-family: 'Segoe UI', sans-serif; padding-bottom: 160px; }
        .header { background: #3b1f08; padding: 16px 20px; display: flex; align-items: center; gap: 14px; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        .header img { height: 48px; border-radius: 8px; object-fit: cover; }
        .header-info h1 { font-size: 1.1rem; font-weight: 800; color: #fff; }
        .header-info p  { font-size: 0.8rem; color: rgba(255,255,255,0.65); }
        .filter-wrap { padding: 14px 16px; background: #fff; border-bottom: 1px solid #e8ddd0; overflow-x: auto; white-space: nowrap; }
        .filter-btn { display: inline-block; padding: 7px 16px; border-radius: 20px; border: 1.5px solid #7B3F00; font-size: 0.85rem; font-weight: 600; cursor: pointer; margin-right: 8px; background: #fff; color: #7B3F00; }
        .filter-btn.active { background: #7B3F00; color: #fff; }
        .section-title { padding: 16px 16px 8px; font-size: 0.8rem; font-weight: 700; color: #7a6a5a; text-transform: uppercase; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px; padding: 0 16px 16px; }
        .menu-card { background: #fff; border-radius: 12px; padding: 16px 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); border: 2px solid transparent; cursor: pointer; position: relative; }
        .menu-card:hover { border-color: #F5A623; }
        .menu-card.in-cart { border-color: #7B3F00; }
        .menu-nama { font-weight: 700; font-size: 0.95rem; margin-bottom: 4px; }
        .menu-harga { font-size: 0.9rem; font-weight: 700; color: #7B3F00; }
        .menu-qty-badge { position: absolute; top: 8px; right: 8px; background: #7B3F00; color: #fff; border-radius: 50%; width: 22px; height: 22px; font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .keranjang-bar { position: fixed; bottom: 0; left: 0; right: 0; background: #fff; border-top: 1px solid #e8ddd0; padding: 12px 16px; box-shadow: 0 -4px 20px rgba(0,0,0,0.1); z-index: 200; }
        .keranjang-toggle { display: flex; justify-content: space-between; align-items: center; cursor: pointer; }
        .keranjang-icon { background: #7B3F00; color: #fff; width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; position: relative; }
        .keranjang-count { position: absolute; top: -6px; right: -6px; background: #F5A623; color: #3b1f08; border-radius: 50%; width: 20px; height: 20px; font-size: 0.72rem; font-weight: 800; display: flex; align-items: center; justify-content: center; }
        .keranjang-panel { display: none; margin-top: 12px; border-top: 1px solid #e8ddd0; padding-top: 12px; }
        .keranjang-panel.open { display: block; }
        .keranjang-item { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid #f0ebe4; }
        .ki-nama { flex: 1; font-size: 0.9rem; font-weight: 600; }
        .qty-ctrl { display: flex; align-items: center; gap: 6px; }
        .qty-btn { width: 28px; height: 28px; border-radius: 50%; border: 1.5px solid #e8ddd0; background: #fdf8f2; cursor: pointer; font-size: 1rem; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #7B3F00; }
        .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px; }
        .btn-pesan { width: 100%; padding: 13px; background: #7B3F00; color: #fff; border: none; border-radius: 10px; font-size: 1rem; font-weight: 800; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>

<div class="header">
    <img src="{{ asset('assets/img/logo-angkringan.jpg') }}" alt="Angkringan Jogja">
    <div class="header-info">
        <h1>Angkringan Jogja</h1>
        <p>Pekanbaru — Pesan Menu</p>
    </div>
</div>

<div style="padding:10px 16px 0;background:#fff;">
    <input type="text" id="cariMenuPelanggan" placeholder="🔍 Cari makanan atau minuman..." style="width:100%;padding:10px 14px;border-radius:10px;border:1.5px solid #d4c2b2;font-size:0.92rem;box-sizing:border-box;outline:none;">
</div>

<div class="filter-wrap">
    <button class="filter-btn active" data-kat="all">🍽️ Semua</button>
    @foreach($kategoriList as $kat)
    <button class="filter-btn" data-kat="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</button>
    @endforeach
</div>

<div class="menu-grid" style="margin-top:16px;">
    @foreach($menuList as $menu)
    <div class="menu-card" data-id="{{ $menu->id_menu }}" data-nama="{{ $menu->nama_menu }}" data-harga="{{ $menu->harga }}" data-kat="{{ $menu->id_kategori }}" onclick="tambah({{ $menu->id_menu }}, '{{ addslashes($menu->nama_menu) }}', {{ $menu->harga }})">
        <div style="height:100px;overflow:hidden;border-radius:8px;margin-bottom:8px;background:#f5f0ea;">
            <img src="{{ $menu->gambar ? asset('assets/img/menu/' . $menu->gambar) : asset('assets/img/logo-angkringan.jpg') }}" alt="{{ $menu->nama_menu }}" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div class="menu-nama">{{ $menu->nama_menu }}</div>
        <div class="menu-harga">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
        <div class="menu-qty-badge" id="badge-{{ $menu->id_menu }}" style="display:none">0</div>
    </div>
    @endforeach
</div>

<div class="keranjang-bar">
    <div class="keranjang-toggle" onclick="togglePanel()">
        <div style="display:flex;align-items:center;gap:10px;">
            <div class="keranjang-icon">🛒<div class="keranjang-count" id="kCount">0</div></div>
            <div>
                <div style="font-weight:700;">Keranjang</div>
                <div style="font-size:0.8rem;color:#7a6a5a;" id="kSublabel">Belum ada item</div>
            </div>
        </div>
        <div style="font-weight:800;font-size:1.1rem;color:#7B3F00;" id="kTotal">Rp 0</div>
    </div>

    <div class="keranjang-panel" id="kPanel">
        <div id="kList"><div style="text-align:center;color:#7a6a5a;padding:10px;">Keranjang kosong.</div></div>

        <form method="POST" action="{{ route('order.kirim') }}" onsubmit="return prepareSubmit()" style="margin-top:14px;">
            @csrf
            <input type="hidden" name="keranjang_json" id="kJson" value="[]">
            <input type="hidden" name="total" id="kTotalInput" value="0">

            <div class="form-row-2">
                <div>
                    <label style="font-size:0.82rem;font-weight:600;display:block;margin-bottom:4px;">Nomor Meja</label>
                    <input type="text" name="no_meja" class="form-control" placeholder="Contoh: 3" required>
                </div>
                <div>
                    <label style="font-size:0.82rem;font-weight:600;display:block;margin-bottom:4px;">Cara Bayar</label>
                    <select name="cara_bayar" class="form-control" required>
                        <option value="Tunai">💵 Tunai ke Kasir</option>
                        <option value="QRIS">📱 QRIS</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:10px;">
                <label style="font-size:0.82rem;font-weight:600;display:block;margin-bottom:4px;">Catatan Pesanan (Opsional)</label>
                <input type="text" name="catatan" class="form-control" placeholder="Contoh: Es sedikit, jangan pedas, sate bakar hangat..." style="width:100%;box-sizing:border-box;border-radius:8px;border:1.5px solid #d4c2b2;padding:8px 12px;font-size:0.88rem;">
            </div>

            <button type="submit" class="btn-pesan" id="btnPesan" disabled>🛒 Kirim Pesanan</button>
        </form>
    </div>
</div>

<script>
let keranjang = [];
let panelOpen = false;

function tambah(id, nama, harga) {
    const idx = keranjang.findIndex(i => i.id == id);
    if (idx >= 0) keranjang[idx].jumlah++;
    else keranjang.push({ id, nama, harga: parseInt(harga), jumlah: 1 });
    render();
    if (!panelOpen) togglePanel();
}
function kurang(id) {
    const idx = keranjang.findIndex(i => i.id == id);
    if (idx < 0) return;
    keranjang[idx].jumlah--;
    if (keranjang[idx].jumlah <= 0) keranjang.splice(idx, 1);
    render();
}
function render() {
    const total = keranjang.reduce((s, i) => s + i.harga * i.jumlah, 0);
    const count = keranjang.reduce((s, i) => s + i.jumlah, 0);

    document.getElementById('kCount').textContent = count;
    document.getElementById('kTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('kSublabel').textContent = count > 0 ? count + ' item' : 'Belum ada item';
    document.getElementById('kJson').value = JSON.stringify(keranjang);
    document.getElementById('kTotalInput').value = total;
    document.getElementById('btnPesan').disabled = keranjang.length === 0;

    document.querySelectorAll('.menu-card').forEach(card => {
        const id = parseInt(card.dataset.id);
        const item = keranjang.find(i => i.id == id);
        const badge = document.getElementById('badge-' + id);
        if (item && item.jumlah > 0) {
            badge.style.display = 'flex';
            badge.textContent = item.jumlah;
            card.classList.add('in-cart');
        } else {
            badge.style.display = 'none';
            card.classList.remove('in-cart');
        }
    });

    const list = document.getElementById('kList');
    if (keranjang.length === 0) {
        list.innerHTML = '<div style="text-align:center;color:#7a6a5a;padding:10px;">Keranjang kosong.</div>';
        return;
    }
    list.innerHTML = keranjang.map(item => `
        <div class="keranjang-item">
            <div class="ki-nama">${item.nama}</div>
            <div class="qty-ctrl">
                <button type="button" class="qty-btn" onclick="kurang(${item.id})">−</button>
                <span style="font-weight:700;">${item.jumlah}</span>
                <button type="button" class="qty-btn" onclick="tambah(${item.id},'${item.nama}',${item.harga})">+</button>
            </div>
            <div style="font-weight:700;color:#7B3F00;">Rp ${(item.harga * item.jumlah).toLocaleString('id-ID')}</div>
        </div>
    `).join('');
}
function togglePanel() {
    panelOpen = !panelOpen;
    document.getElementById('kPanel').classList.toggle('open', panelOpen);
}
function prepareSubmit() {
    if (keranjang.length === 0) { alert('Keranjang masih kosong!'); return false; }
    return true;
}

let activeKatOrder = 'all';
let searchKeywordOrder = '';

function filterMenuOrder() {
    const q = searchKeywordOrder.toLowerCase().trim();
    document.querySelectorAll('.menu-card').forEach(card => {
        const matchKat = (activeKatOrder === 'all' || card.dataset.kat == activeKatOrder);
        const matchSearch = !q || card.dataset.nama.toLowerCase().includes(q);
        card.style.display = (matchKat && matchSearch) ? '' : 'none';
    });
}

const inputCariOrder = document.getElementById('cariMenuPelanggan');
if (inputCariOrder) {
    inputCariOrder.addEventListener('input', function() {
        searchKeywordOrder = this.value;
        filterMenuOrder();
    });
}

document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        activeKatOrder = this.dataset.kat;
        filterMenuOrder();
    });
});
</script>
</body>
</html>
