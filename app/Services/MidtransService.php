<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Midtrans ApiRequestor requires CURLOPT_HTTPHEADER key to be set if curlOptions is not empty
        Config::$curlOptions = [
            CURLOPT_HTTPHEADER     => [],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ];
    }

    /**
     * Cek apakah kunci API Midtrans sudah dikonfigurasi di .env.
     */
    public static function isConfigured(): bool
    {
        return !empty(config('services.midtrans.server_key'))
            && !empty(config('services.midtrans.client_key'));
    }

    /**
     * Membuat Snap Token Midtrans (QRIS Dinamis & e-Wallet) dengan nominal terkunci.
     */
    public function createSnapToken(string $orderId, int $grossAmount, array $items, string $tableLabel): string
    {
        $itemDetails = array_map(function ($item) {
            return [
                'id'       => (string) $item['id_menu'],
                'price'    => (int) $item['harga'],
                'quantity' => (int) $item['jumlah'],
                'name'     => substr($item['nama_menu'], 0, 50),
            ];
        }, $items);

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => 'Pelanggan ' . $tableLabel,
            ],
            'enabled_payments' => ['other_qris', 'gopay', 'shopeepay'],
        ];

        return Snap::getSnapToken($params);
    }

    /**
     * Verifikasi signature webhook notification dari server Midtrans.
     */
    public static function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = config('services.midtrans.server_key');
        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        return hash_equals($expected, $signatureKey);
    }
}
