<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class TransactionCalculationTest extends TestCase
{
    /**
     * Menghitung total belanja keranjang kasir dari beberapa item menu.
     */
    public function test_calculate_cart_grand_total(): void
    {
        $items = [
            ['nama_menu' => 'Nasi Kucing Teri', 'harga' => 3000, 'jumlah' => 2],
            ['nama_menu' => 'Sate Usus', 'harga' => 2500, 'jumlah' => 3],
            ['nama_menu' => 'Es Teh Manis', 'harga' => 4000, 'jumlah' => 1],
        ];

        $total = array_reduce($items, fn (int $carry, array $item) => $carry + ($item['harga'] * $item['jumlah']), 0);

        $this->assertSame(17500, $total);
    }

    /**
     * Menghitung kembalian otomatis untuk pembayaran tunai dan quick cash.
     */
    public function test_calculate_cash_change(): void
    {
        $total = 17500;
        $dibayar = 20000;
        $kembalian = max(0, $dibayar - $total);

        $this->assertSame(2500, $kembalian);
    }

    /**
     * Pembayaran uang pas menghasilkan kembalian nol.
     */
    public function test_exact_cash_payment_returns_zero_change(): void
    {
        $total = 15000;
        $dibayar = 15000;
        $kembalian = $dibayar - $total;

        $this->assertSame(0, $kembalian);
    }
}
