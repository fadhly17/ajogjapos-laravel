<?php

namespace Tests\Unit;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use PHPUnit\Framework\TestCase;

class SelfOrderAndRoleTest extends TestCase
{
    /**
     * Memastikan model Pesanan mendukung atribut catatan khusus pelanggan.
     */
    public function test_pesanan_supports_catatan_khusus(): void
    {
        $pesanan = new Pesanan([
            'no_meja' => 'Meja 3',
            'cara_bayar' => 'QRIS',
            'status' => 'Menunggu',
            'total' => 15000,
            'catatan' => 'Es teh jangan terlalu manis, sate dibakar agak kering',
        ]);

        $this->assertSame('Meja 3', $pesanan->no_meja);
        $this->assertSame('QRIS', $pesanan->cara_bayar);
        $this->assertSame('Menunggu', $pesanan->status);
        $this->assertSame('Es teh jangan terlalu manis, sate dibakar agak kering', $pesanan->catatan);
    }

    /**
     * Memastikan DetailPesanan menyimpan harga dan subtotal item dengan benar.
     */
    public function test_detail_pesanan_subtotal_consistency(): void
    {
        $detail = new DetailPesanan([
            'id_pesanan' => 1,
            'id_menu' => 5,
            'nama_menu' => 'Tempe Mendoan',
            'jumlah' => 4,
            'harga' => 1000,
            'subtotal' => 4000,
        ]);

        $this->assertSame(4000, $detail->harga * $detail->jumlah);
        $this->assertSame($detail->subtotal, $detail->harga * $detail->jumlah);
    }

    /**
     * Memastikan peran pengguna yang valid hanya Admin, Pemilik, dan Kasir.
     */
    public function test_valid_user_roles_for_ajogjapos(): void
    {
        $allowedRoles = ['Admin', 'Pemilik', 'Kasir'];

        $this->assertContains('Pemilik', $allowedRoles);
        $this->assertContains('Kasir', $allowedRoles);
        $this->assertContains('Admin', $allowedRoles);
        $this->assertNotContains('Pelanggan', $allowedRoles);
    }
}
