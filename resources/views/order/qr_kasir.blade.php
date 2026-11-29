@extends('layouts.app')

@section('title', 'QR Menu Kasir (Self-Order)')

@section('content')
<style>
    .qr-page-grid {
        display: grid;
        grid-template-columns: 1fr 420px;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 960px) {
        .qr-page-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Desain Stand Akrilik Meja Kasir */
    .standee-wrapper {
        display: flex;
        justify-content: center;
        padding: 10px 0;
    }
    .standee-card {
        width: 100%;
        max-width: 420px;
        background: #fdf8f2;
        border: 3px solid #7B3F00;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 12px 32px rgba(59, 31, 8, 0.16);
        text-align: center;
        color: #2c1a0e;
        position: relative;
    }
    .standee-header {
        background: linear-gradient(135deg, #3b1f08 0%, #7B3F00 100%);
        color: #fff;
        padding: 24px 20px 20px;
        border-bottom: 4px solid #F5A623;
    }
    .standee-logo {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #F5A623;
        margin-bottom: 10px;
        background: #fff;
    }
    .standee-brand {
        font-size: 1.35rem;
        font-weight: 800;
        letter-spacing: 0.5px;
        margin: 0;
    }
    .standee-subbrand {
        font-size: 0.85rem;
        color: #F5A623;
        font-weight: 600;
        margin-top: 2px;
    }
    .standee-body {
        padding: 24px 24px 20px;
    }
    .standee-cta {
        font-size: 1.25rem;
        font-weight: 900;
        color: #3b1f08;
        margin: 0 0 6px;
        letter-spacing: 0.4px;
    }
    .standee-desc {
        font-size: 0.88rem;
        color: #6b5340;
        margin-bottom: 20px;
    }
    .qr-box {
        display: inline-flex;
        padding: 14px;
        background: #fff;
        border-radius: 16px;
        border: 2px dashed #7B3F00;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        margin-bottom: 18px;
    }
    #qrcode-canvas img, #qrcode-canvas canvas {
        display: block;
        width: 220px !important;
        height: 220px !important;
    }
    .steps-list {
        text-align: left;
        background: #fff;
        border-radius: 12px;
        padding: 14px 16px;
        border: 1px solid #e8ddd0;
        margin-bottom: 16px;
    }
    .step-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #3b1f08;
        padding: 5px 0;
    }
    .step-num {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #7B3F00;
        color: #fff;
        font-size: 0.75rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .standee-footer {
        background: #f5ebd9;
        padding: 12px 16px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #7B3F00;
        border-top: 1px solid #e8ddd0;
    }

    /* Mode Cetak / Print */
    @media print {
        body * {
            visibility: hidden;
        }
        .sidebar, .topbar, .no-print {
            display: none !important;
        }
        .main-wrapper, .content {
            margin: 0 !important;
            padding: 0 !important;
        }
        .standee-card, .standee-card * {
            visibility: visible;
        }
        .standee-wrapper {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
        .standee-card {
            box-shadow: none;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="qr-page-grid">
    <!-- Panel Pengaturan & Aksi (Tidak Ikut Tercetak) -->
    <div class="card no-print">
        <div class="card-header">
            <h2 class="card-title">📱 Pengaturan QR Menu Kasir</h2>
        </div>
        <div style="padding: 20px;">
            <p style="color:#6b5340; font-size:0.92rem; line-height:1.55; margin-bottom:16px;">
                Stand QR ini diletakkan di <strong>meja kasir</strong> agar pelanggan bisa langsung melihat foto menu dan memesan mandiri lewat HP mereka, lalu mengisi nomor meja atau lesehan secara manual.
            </p>

            <div class="form-group" style="margin-bottom: 16px;">
                <label style="font-weight:700; font-size:0.88rem; display:block; margin-bottom:6px;">
                    Alamat URL Halaman Menu Pelanggan:
                </label>
                <div style="display:flex; gap:8px;">
                    <input type="text" id="qrUrlInput" class="form-control" value="{{ $orderUrl }}" oninput="updateQR()">
                    <button type="button" class="btn btn-secondary" onclick="copyUrl()" title="Salin Link">📋 Salin</button>
                </div>
                <small style="color:#7a6a5a; display:block; margin-top:6px;">
                    💡 <strong>Tips Tes via HP:</strong> Jika ingin mengetes scan dari HP (dalam 1 jaringan Wi-Fi), ganti <code>localhost</code> dengan IP laptop Anda (contoh: <code>http://192.168.1.10:8000/order</code>).
                </small>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:20px;">
                <button type="button" class="btn btn-primary" onclick="window.print()" style="flex:1; min-width:180px;">
                    🖨️ Cetak Stand Akrilik (Print)
                </button>
                <a href="{{ route('order.index') }}" target="_blank" class="btn btn-secondary" style="flex:1; min-width:180px; text-align:center;">
                    🔗 Buka Halaman Menu
                </a>
            </div>
        </div>
    </div>

    <!-- Preview Stand Akrilik -->
    <div class="standee-wrapper">
        <div class="standee-card">
            <div class="standee-header">
                <img src="{{ asset('assets/img/logo-angkringan.jpg') }}" alt="Logo Angkringan Jogja" class="standee-logo">
                <h2 class="standee-brand">Angkringan Jogja</h2>
                <div class="standee-subbrand">Pekanbaru — Self-Order Menu</div>
            </div>

            <div class="standee-body">
                <h3 class="standee-cta">SCAN MENU DI SINI</h3>
                <p class="standee-desc">Lihat foto menu lengkap & pesan langsung dari HP</p>

                <div class="qr-box">
                    <div id="qrcode-canvas"></div>
                </div>

                <div class="steps-list">
                    <div class="step-item">
                        <span class="step-num">1</span>
                        <span>Buka Kamera HP / Google Lens & Scan QR</span>
                    </div>
                    <div class="step-item">
                        <span class="step-num">2</span>
                        <span>Pilih Menu & Isi Nomor Meja / Lesehan</span>
                    </div>
                    <div class="step-item">
                        <span class="step-num">3</span>
                        <span>Kirim Pesanan & Tunggu Diantar!</span>
                    </div>
                </div>
            </div>

            <div class="standee-footer">
                💳 Pembayaran: Tunai di Kasir atau QRIS
            </div>
        </div>
    </div>
</div>

<!-- QR Code Generator Library (Client-Side) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    let qrInstance = null;

    function renderQR(url) {
        const container = document.getElementById('qrcode-canvas');
        container.innerHTML = '';

        if (typeof QRCode !== 'undefined') {
            qrInstance = new QRCode(container, {
                text: url,
                width: 220,
                height: 220,
                colorDark: "#3b1f08",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        } else {
            // Fallback jika offline dari CDN
            const img = document.createElement('img');
            img.src = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' + encodeURIComponent(url);
            img.alt = 'QR Menu Angkringan Jogja';
            container.appendChild(img);
        }
    }

    function updateQR() {
        const url = document.getElementById('qrUrlInput').value.trim();
        if (url) {
            renderQR(url);
        }
    }

    function copyUrl() {
        const input = document.getElementById('qrUrlInput');
        input.select();
        navigator.clipboard.writeText(input.value).then(() => {
            alert('Link menu berhasil disalin!');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateQR();
    });
</script>
@endsection
