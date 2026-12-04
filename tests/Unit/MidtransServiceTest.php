<?php

namespace Tests\Unit;

use App\Services\MidtransService;
use Tests\TestCase;

class MidtransServiceTest extends TestCase
{
    /**
     * Verifikasi signature webhook Midtrans valid ketika payload cocok.
     */
    public function test_verify_signature_returns_true_for_valid_signature(): void
    {
        config(['services.midtrans.server_key' => 'SB-Mid-server-test-key']);

        $orderId = 'AJOGJA-10-1795955437';
        $statusCode = '200';
        $grossAmount = '15000.00';
        $validSignature = hash('sha512', $orderId . $statusCode . $grossAmount . 'SB-Mid-server-test-key');

        $this->assertTrue(
            MidtransService::verifySignature($orderId, $statusCode, $grossAmount, $validSignature)
        );
    }

    /**
     * Verifikasi signature webhook Midtrans ditolak jika signature dimanipulasi.
     */
    public function test_verify_signature_returns_false_for_invalid_signature(): void
    {
        config(['services.midtrans.server_key' => 'SB-Mid-server-test-key']);

        $this->assertFalse(
            MidtransService::verifySignature('AJOGJA-10-1795955437', '200', '15000.00', 'invalid-signature')
        );
    }

    /**
     * Cek deteksi konfigurasi Midtrans (terkonfigurasi vs kosong).
     */
    public function test_is_configured_checks_server_and_client_keys(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test',
            'services.midtrans.client_key' => 'Mid-client-test',
        ]);
        $this->assertTrue(MidtransService::isConfigured());

        config(['services.midtrans.server_key' => '']);
        $this->assertFalse(MidtransService::isConfigured());
    }
}
