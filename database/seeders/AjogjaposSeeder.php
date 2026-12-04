<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AjogjaposSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('pengguna')->count() === 0) {
            DB::table('pengguna')->insert([
                [
                    'nama_lengkap' => 'Bude Imah',
                    'username' => 'pemilik',
                    'password' => '$2y$10$/FAzfSUE0vZhyvwnlJz.zuU685h2qABIKHA5OWAS0x3wjinbzjeh6',
                    'peran' => 'Pemilik',
                ],
                [
                    'nama_lengkap' => 'Kasir Satu',
                    'username' => 'kasir1',
                    'password' => '$2y$10$A.owuTacHqMWZAMMipJEM.ZCOGiCZpi9Wu0Owpwj9NA/lXXwelH8O',
                    'peran' => 'Kasir',
                ],
                [
                    'nama_lengkap' => 'Admin',
                    'username' => 'admin',
                    'password' => '$2y$10$pveufJnwdAZUxFTz1pn7Fu7t.n5Rv7nX/UJ7OofUBbwQiGYq9QmCO',
                    'peran' => 'Admin',
                ],
            ]);
        }

        if (DB::table('kategori')->count() === 0) {
            $katMakanan = DB::table('kategori')->insertGetId(['nama_kategori' => 'Makanan'], 'id_kategori');
            $katMinuman = DB::table('kategori')->insertGetId(['nama_kategori' => 'Minuman'], 'id_kategori');
            $katGorengan = DB::table('kategori')->insertGetId(['nama_kategori' => 'Gorengan'], 'id_kategori');
            $katSate = DB::table('kategori')->insertGetId(['nama_kategori' => 'Sate'], 'id_kategori');

            if (DB::table('menu')->count() === 0) {
                DB::table('menu')->insert([
                    ['id_kategori' => $katMakanan, 'nama_menu' => 'Nasi Kucing', 'harga' => 3000, 'status' => 'Tersedia', 'gambar' => 'nasi-kucing.jpg'],
                    ['id_kategori' => $katMakanan, 'nama_menu' => 'Nasi Goreng', 'harga' => 3000, 'status' => 'Tersedia', 'gambar' => 'nasi-goreng.jpg'],
                    ['id_kategori' => $katMinuman, 'nama_menu' => 'Es Teh', 'harga' => 5000, 'status' => 'Tersedia', 'gambar' => 'es-teh.jpg'],
                    ['id_kategori' => $katMinuman, 'nama_menu' => 'Kopi', 'harga' => 5000, 'status' => 'Tersedia', 'gambar' => 'kopi-joss.jpg'],
                    ['id_kategori' => $katGorengan, 'nama_menu' => 'Tempe Mendoan', 'harga' => 1000, 'status' => 'Tersedia', 'gambar' => 'mendoan.jpg'],
                    ['id_kategori' => $katSate, 'nama_menu' => 'Usus', 'harga' => 3000, 'status' => 'Tersedia', 'gambar' => 'sate-usus.jpg'],
                    ['id_kategori' => $katSate, 'nama_menu' => 'Telur Puyuh', 'harga' => 3000, 'status' => 'Tersedia', 'gambar' => 'sate-telur.jpg'],
                    ['id_kategori' => $katGorengan, 'nama_menu' => 'Bakwan', 'harga' => 1000, 'status' => 'Tersedia', 'gambar' => 'mendoan.jpg'],
                    ['id_kategori' => $katMakanan, 'nama_menu' => 'Nasi Uduk', 'harga' => 3000, 'status' => 'Tersedia', 'gambar' => 'nasi-kucing.jpg'],
                    ['id_kategori' => $katSate, 'nama_menu' => 'Ati Ampela', 'harga' => 3000, 'status' => 'Tersedia', 'gambar' => 'sate-usus.jpg'],
                    ['id_kategori' => $katGorengan, 'nama_menu' => 'Tahu Isi', 'harga' => 3000, 'status' => 'Tersedia', 'gambar' => 'mendoan.jpg'],
                    ['id_kategori' => $katSate, 'nama_menu' => 'Kerang', 'harga' => 3000, 'status' => 'Tersedia', 'gambar' => 'sate-usus.jpg'],
                    ['id_kategori' => $katMakanan, 'nama_menu' => 'Pop Mie Goreng', 'harga' => 8000, 'status' => 'Tersedia', 'gambar' => 'mendoan.jpg'],
                    ['id_kategori' => $katMakanan, 'nama_menu' => 'Telur Ceplok', 'harga' => 3000, 'status' => 'Tersedia', 'gambar' => 'sate-telur.jpg'],
                    ['id_kategori' => $katSate, 'nama_menu' => 'Bakso', 'harga' => 3000, 'status' => 'Tersedia', 'gambar' => 'mendoan.jpg'],
                ]);
            }
        }
    }
}
