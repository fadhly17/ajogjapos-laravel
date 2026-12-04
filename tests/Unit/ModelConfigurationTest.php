<?php

namespace Tests\Unit;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\Transaksi;
use PHPUnit\Framework\TestCase;

class ModelConfigurationTest extends TestCase
{
    public function test_pengguna_model_configuration(): void
    {
        $pengguna = new Pengguna();

        $this->assertSame('pengguna', $pengguna->getTable());
        $this->assertSame('id_pengguna', $pengguna->getKeyName());
        $this->assertFalse($pengguna->timestamps);
        $this->assertContains('password', $pengguna->getHidden());
        $this->assertSame(['nama_lengkap', 'username', 'password', 'peran'], $pengguna->getFillable());
    }

    public function test_menu_and_kategori_model_configuration(): void
    {
        $menu = new Menu();
        $kategori = new Kategori();

        $this->assertSame('menu', $menu->getTable());
        $this->assertSame('id_menu', $menu->getKeyName());
        $this->assertSame(['id_kategori', 'nama_menu', 'harga', 'status', 'gambar'], $menu->getFillable());

        $this->assertSame('kategori', $kategori->getTable());
        $this->assertSame('id_kategori', $kategori->getKeyName());
    }

    public function test_pesanan_and_transaksi_model_configuration(): void
    {
        $pesanan = new Pesanan();
        $transaksi = new Transaksi();

        $this->assertSame('pesanan', $pesanan->getTable());
        $this->assertSame('id_pesanan', $pesanan->getKeyName());
        $this->assertContains('catatan', $pesanan->getFillable());

        $this->assertSame('transaksi', $transaksi->getTable());
        $this->assertSame('id_transaksi', $transaksi->getKeyName());
        $this->assertSame(['id_pengguna', 'tanggal', 'total', 'dibayar', 'kembalian'], $transaksi->getFillable());
    }
}
