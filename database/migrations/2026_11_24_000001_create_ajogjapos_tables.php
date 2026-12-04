<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pengguna')) {
            Schema::create('pengguna', function (Blueprint $table) {
                $table->increments('id_pengguna');
                $table->string('nama_lengkap', 100);
                $table->string('username', 50)->unique();
                $table->string('password', 255);
                $table->string('peran', 20);
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (!Schema::hasTable('kategori')) {
            Schema::create('kategori', function (Blueprint $table) {
                $table->increments('id_kategori');
                $table->string('nama_kategori', 50)->unique();
            });
        }

        if (!Schema::hasTable('menu')) {
            Schema::create('menu', function (Blueprint $table) {
                $table->increments('id_menu');
                $table->unsignedInteger('id_kategori');
                $table->string('nama_menu', 100);
                $table->integer('harga');
                $table->string('status', 20)->default('Tersedia');
                $table->string('gambar', 255)->nullable();

                $table->foreign('id_kategori')->references('id_kategori')->on('kategori');
            });
        }

        if (!Schema::hasTable('pesanan')) {
            Schema::create('pesanan', function (Blueprint $table) {
                $table->increments('id_pesanan');
                $table->string('no_meja', 20);
                $table->string('cara_bayar', 20);
                $table->string('status', 20)->default('Menunggu');
                $table->integer('total');
                $table->dateTime('waktu')->useCurrent();
                $table->text('catatan')->nullable();
            });
        }

        if (!Schema::hasTable('detail_pesanan')) {
            Schema::create('detail_pesanan', function (Blueprint $table) {
                $table->increments('id_detail');
                $table->unsignedInteger('id_pesanan');
                $table->unsignedInteger('id_menu');
                $table->string('nama_menu', 100);
                $table->integer('jumlah');
                $table->integer('harga');
                $table->integer('subtotal');

                $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan');
                $table->foreign('id_menu')->references('id_menu')->on('menu');
            });
        }

        if (!Schema::hasTable('transaksi')) {
            Schema::create('transaksi', function (Blueprint $table) {
                $table->increments('id_transaksi');
                $table->unsignedInteger('id_pengguna');
                $table->dateTime('tanggal')->useCurrent();
                $table->integer('total');
                $table->integer('dibayar');
                $table->integer('kembalian');

                $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna');
            });
        }

        if (!Schema::hasTable('detail_transaksi')) {
            Schema::create('detail_transaksi', function (Blueprint $table) {
                $table->increments('id_detail');
                $table->unsignedInteger('id_transaksi');
                $table->unsignedInteger('id_menu');
                $table->integer('jumlah');
                $table->integer('harga');
                $table->integer('subtotal');

                $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi');
                $table->foreign('id_menu')->references('id_menu')->on('menu');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('menu');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('pengguna');
    }
};
