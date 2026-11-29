@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
<style>
    .btn-quick-cash {
        background: #fdf8f2;
        border: 1.5px solid #d4c2b2;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.84rem;
        font-weight: 700;
        color: #5c3818;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-quick-cash:hover {
        background: #7B3F00;
        color: #fff;
        border-color: #7B3F00;
    }
</style>
<div style="max-width:700px;margin:0 auto">
    <div class="card">
        <h2 class="card-title">📋 Ringkasan Pesanan</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Menu</th>
                    <th style="text-align:center">Jumlah</th>
                    <th style="text-align:right">Harga</th>
                    <th style="text-align:right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($keranjang as $item)
                @php $subtotal = (int)$item['harga'] * (int)$item['jumlah']; @endphp
                <tr>
                    <td>{{ $item['nama'] }}</td>
                    <td style="text-align:center">{{ $item['jumlah'] }}</td>
                    <td style="text-align:right">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td style="text-align:right">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align:right;font-weight:700;padding:12px">Total</td>
                    <td style="text-align:right;font-weight:700;font-size:1.1rem;color:#7B3F00">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="card">
        <h2 class="card-title">💳 Metode Pembayaran</h2>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:18px;">
            <button type="button" id="tab-tunai" class="btn btn-primary" onclick="pilihMetode('tunai')">💵 Tunai</button>
            <button type="button" id="tab-qris" class="btn btn-secondary" onclick="pilihMetode('qris')">📱 QRIS Dinamis</button>
        </div>

        <form method="POST" action="{{ route('kasir.simpan') }}" id="form-bayar">
            @csrf
            <input type="hidden" name="keranjang_json" value="{{ json_encode($keranjang) }}">
            <input type="hidden" name="total" value="{{ $total }}">

            <div id="panel-tunai">
                <div class="form-group">
                    <label style="font-weight:700;">Nominal Bayar (Rp)</label>
                    <input type="number" id="input-bayar" name="dibayar" class="form-control" min="{{ $total }}" required placeholder="Masukkan uang yang diterima">
                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;">
                        <button type="button" class="btn-quick-cash" onclick="setNominal({{ $total }})">⚡ Uang Pas (Rp {{ number_format($total, 0, ',', '.') }})</button>
                        @if($total <= 10000)<button type="button" class="btn-quick-cash" onclick="setNominal(10000)">Rp 10.000</button>@endif
                        @if($total <= 20000)<button type="button" class="btn-quick-cash" onclick="setNominal(20000)">Rp 20.000</button>@endif
                        @if($total <= 50000)<button type="button" class="btn-quick-cash" onclick="setNominal(50000)">Rp 50.000</button>@endif
                        <button type="button" class="btn-quick-cash" onclick="setNominal(100000)">Rp 100.000</button>
                        @if($total > 100000)<button type="button" class="btn-quick-cash" onclick="setNominal({{ ceil($total / 50000) * 50000 }})">Rp {{ number_format(ceil($total / 50000) * 50000, 0, ',', '.') }}</button>@endif
                    </div>
                </div>

                <div style="background:#fdf8f2;border-radius:8px;padding:16px;margin-bottom:16px;border:1px solid #e8ddd0;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span>Total Tagihan:</span>
                        <strong style="color:#7B3F00;">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:1.1rem;font-weight:700">
                        <span>Kembalian:</span>
                        <span id="kembalian-display" style="color:#1e8449">Rp 0</span>
                    </div>
                    <div id="kurang-display" style="display:none;color:#c0392b;font-weight:700;margin-top:6px;text-align:right"></div>
                </div>

                <button type="submit" class="btn btn-primary" id="btn-simpan" style="width:100%;margin-bottom:10px" disabled>💾 Simpan Transaksi</button>
            </div>

            <div id="panel-qris" style="display:none;text-align:center;">
                <div style="background:#fdf8f2;border:2px dashed #7B3F00;border-radius:14px;padding:20px;margin-bottom:16px;">
                    <div style="font-weight:800;font-size:1rem;color:#3b1f08;margin-bottom:4px;">QRIS Dinamis — Angkringan Jogja</div>
                    <div style="font-size:0.85rem;color:#6b5340;margin-bottom:14px;">Nominal otomatis terkunci sesuai total belanjaan:</div>
                    <div style="font-size:1.5rem;font-weight:900;color:#7B3F00;margin-bottom:14px;">Rp {{ number_format($total, 0, ',', '.') }}</div>
                    <div id="qris-kasir-qr" style="display:inline-flex;padding:12px;background:#fff;border-radius:12px;border:1px solid #e8ddd0;"></div>
                    <div style="font-size:0.78rem;color:#7a6a5a;margin-top:10px;">Berlaku untuk GoPay, OVO, DANA, ShopeePay, & Mobile Banking</div>
                </div>
                <button type="button" class="btn btn-success" onclick="konfirmasiQrisKasir()" style="width:100%;margin-bottom:10px;">✅ Pembayaran QRIS Diterima & Simpan</button>
            </div>

            <a href="{{ route('kasir.index') }}" class="btn btn-secondary" style="width:100%;display:flex;justify-content:center;box-sizing:border-box">← Kembali ke Keranjang</a>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
const total = {{ $total }};
const inputBayar = document.getElementById('input-bayar');
const kembalianEl = document.getElementById('kembalian-display');
const kurangEl = document.getElementById('kurang-display');
const btnSimpan = document.getElementById('btn-simpan');
let qrisGenerated = false;

function setNominal(val) {
    inputBayar.value = val;
    inputBayar.dispatchEvent(new Event('input'));
}

inputBayar.addEventListener('input', function() {
    const bayar = parseInt(this.value) || 0;
    const selisih = bayar - total;
    if (selisih >= 0) {
        kembalianEl.textContent = 'Rp ' + selisih.toLocaleString('id-ID');
        kembalianEl.style.color = '#1e8449';
        kurangEl.style.display = 'none';
        btnSimpan.disabled = false;
    } else {
        kembalianEl.textContent = 'Rp 0';
        kurangEl.style.display = 'block';
        kurangEl.textContent = 'Uang Kurang: Rp ' + Math.abs(selisih).toLocaleString('id-ID');
        btnSimpan.disabled = true;
    }
});

function pilihMetode(metode) {
    const isQris = metode === 'qris';
    document.getElementById('panel-tunai').style.display = isQris ? 'none' : 'block';
    document.getElementById('panel-qris').style.display = isQris ? 'block' : 'none';
    document.getElementById('tab-tunai').className = isQris ? 'btn btn-secondary' : 'btn btn-primary';
    document.getElementById('tab-qris').className = isQris ? 'btn btn-primary' : 'btn btn-secondary';

    if (isQris && !qrisGenerated) {
        const qrisPayload = 'QRIS-AJOGJAPOS|AMOUNT:' + total + '|TIME:' + Date.now();
        const container = document.getElementById('qris-kasir-qr');
        if (typeof QRCode !== 'undefined') {
            new QRCode(container, { text: qrisPayload, width: 190, height: 190, colorDark: "#3b1f08", colorLight: "#ffffff" });
        } else {
            container.innerHTML = '<img src="https://api.qrserver.com/v1/create-qr-code/?size=190x190&data=' + encodeURIComponent(qrisPayload) + '" alt="QRIS Dinamis">';
        }
        qrisGenerated = true;
    }
}

function konfirmasiQrisKasir() {
    inputBayar.value = total;
    document.getElementById('form-bayar').submit();
}
</script>
@endsection
