<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan #{{ str_pad($pesanan->id_pesanan, 5, '0', STR_PAD_LEFT) }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f1ec; min-height: 100vh; display: flex; align-items: flex-start; justify-content: center; padding: 20px 16px; }
        .struk { width: 100%; max-width: 400px; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.12); }
        .struk-header { background: linear-gradient(135deg, #3b1f08, #7B3F00); padding: 24px 20px; text-align: center; color: #fff; }
        .struk-header img { height: 70px; border-radius: 10px; margin-bottom: 10px; }
        .status-bar { padding: 14px 20px; background: {{ $pesanan->cara_bayar === 'QRIS' ? '#e8f8ef' : '#fff8e1' }}; border-bottom: 1px solid #e0d8cc; font-weight: 600; color: {{ $pesanan->cara_bayar === 'QRIS' ? '#1e8449' : '#856404' }}; }
    </style>
</head>
<body>
<div class="struk">
    <div class="struk-header">
        <img src="{{ asset('assets/img/logo-angkringan.jpg') }}" alt="Angkringan Jogja">
        <h2>Angkringan Jogja Pekanbaru</h2>
        <p>Pesanan #{{ str_pad($pesanan->id_pesanan, 5, '0', STR_PAD_LEFT) }}</p>
    </div>

    <div class="status-bar">
        {{ $pesanan->cara_bayar === 'QRIS' ? '📱 Bayar QRIS di bawah, lalu tunggu pesanan disiapkan.' : '💵 Tunjukkan struk ini ke kasir untuk membayar tunai.' }}
    </div>

    <div style="padding:16px 20px;border-bottom:1px dashed #e0d8cc;display:flex;justify-content:space-between;">
        <div><strong>🪑 Meja {{ $pesanan->no_meja }}</strong></div>
        <div>{{ $pesanan->cara_bayar }}</div>
        <div>{{ date('H:i', strtotime($pesanan->waktu)) }}</div>
    </div>

    <div style="padding:16px 20px;border-bottom:1px dashed #e0d8cc;">
        @foreach($pesanan->details as $item)
        <div style="display:flex;justify-content:space-between;padding:4px 0;font-size:0.9rem;">
            <span>{{ $item->jumlah }}× {{ $item->nama_menu }}</span>
            <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
        </div>
        @endforeach
    </div>

    @if(!empty($pesanan->catatan))
    <div style="padding:10px 20px;background:#fff9eb;border-bottom:1px dashed #e0d8cc;font-size:0.85rem;color:#854d0e;">
        📝 <strong>Catatan:</strong> {{ $pesanan->catatan }}
    </div>
    @endif

    <div style="padding:14px 20px;display:flex;justify-content:space-between;font-size:1.1rem;background:#fdf8f2;">
        <strong>Total</strong>
        <strong style="color:#7B3F00;">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong>
    </div>

    @if($pesanan->cara_bayar === 'QRIS')
    <div style="padding:20px;text-align:center;border-top:1px dashed #e0d8cc;">
        @if($pesanan->status === 'Menunggu')
            @if(!empty($snapToken))
                <h3 style="margin-bottom:4px;">📱 Pembayaran QRIS Dinamis (Midtrans)</h3>
                <p style="font-size:0.85rem;color:#7a6a5a;margin-bottom:14px;">
                    Total terkunci otomatis: <strong style="color:#7B3F00;font-size:1.05rem;">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong>
                </p>
                <button type="button" id="btn-midtrans-pay" class="btn btn-primary" style="width:100%;font-size:1rem;padding:12px;">
                    💳 Tampilkan QRIS &amp; Bayar Sekarang
                </button>
                <p style="font-size:0.75rem;color:#7a6a5a;margin-top:8px;">Powered by Midtrans Payment Gateway</p>

                <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
                <script>
                    document.getElementById('btn-midtrans-pay').addEventListener('click', function() {
                        window.snap.pay('{{ $snapToken }}', {
                            onSuccess: function() {
                                fetch('{{ route('order.qris.simulasi', $pesanan->id_pesanan) }}', {
                                    method: 'POST',
                                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                                }).then(() => location.reload());
                            },
                            onPending: function() {
                                alert('Menunggu pembayaran QRIS Anda...');
                            },
                            onError: function() {
                                alert('Pembayaran gagal, silakan coba lagi.');
                            }
                        });
                    });
                </script>
            @else
                <h3 style="margin-bottom:4px;">📱 QRIS Dinamis Otomatis</h3>
                <p style="font-size:0.85rem;color:#7a6a5a;margin-bottom:10px;">
                    Nominal otomatis terkunci: <strong style="color:#7B3F00;font-size:1rem;">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong>
                </p>
                @if(!empty($midtransError))
                    <div style="background:#fde8e8;color:#c0392b;padding:8px 12px;border-radius:8px;font-size:0.78rem;margin-bottom:10px;">
                        Midtrans Info: {{ $midtransError }}
                    </div>
                @endif
                <div id="qris-order-qr" style="display:inline-flex;padding:12px;background:#fff;border:2px dashed #7B3F00;border-radius:12px;margin-bottom:12px;"></div>
                <form method="POST" action="{{ route('order.qris.simulasi', $pesanan->id_pesanan) }}">
                    @csrf
                    <button type="submit" class="btn btn-success" style="width:100%;font-size:0.88rem;">✅ Simulasi Scan &amp; Bayar QRIS</button>
                </form>
                <p style="font-size:0.74rem;color:#7a6a5a;margin-top:8px;">
                    Mode Simulasi Aktif · Isi <code>MIDTRANS_SERVER_KEY</code> &amp; <code>MIDTRANS_CLIENT_KEY</code> di <code>.env</code> untuk Midtrans Snap.
                </p>
            @endif
        @else
            <div style="background:#e8f8ef;color:#1e8449;padding:14px;border-radius:10px;font-weight:700;">
                ✅ Pembayaran QRIS Terkonfirmasi! Pesanan sedang diproses ({{ $pesanan->status }}).
            </div>
        @endif
    </div>
    @if(empty($snapToken) && $pesanan->status === 'Menunggu')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const el = document.getElementById('qris-order-qr');
            if (!el) return;
            const payload = 'QRIS-AJOGJAPOS|ORDER:{{ $pesanan->id_pesanan }}|AMOUNT:{{ $pesanan->total }}';
            if (typeof QRCode !== 'undefined') {
                new QRCode(el, { text: payload, width: 190, height: 190, colorDark: "#3b1f08", colorLight: "#ffffff" });
            } else {
                el.innerHTML = '<img src="https://api.qrserver.com/v1/create-qr-code/?size=190x190&data=' + encodeURIComponent(payload) + '" alt="QRIS">';
            }
        });
    </script>
    @endif
    @endif

    <div style="padding:16px 20px;text-align:center;">
        <button class="btn btn-primary" onclick="window.print()" style="width:100%;margin-bottom:8px;">🖨️ Cetak Struk</button>
        <a href="{{ route('order.index') }}" class="btn btn-secondary" style="width:100%;display:block;box-sizing:border-box;">+ Pesan Lagi</a>
    </div>
</div>
</body>
</html>
