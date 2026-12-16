<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id('id_pelanggan');
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users', 'id')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->string('nama_pelanggan', 100);
            $table->string('no_whatsapp', 20)->index();
            $table->string('catatan_pelanggan', 150)->nullable();
            $table->timestamps();
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('id_pelanggan')
                ->constrained('pelanggan', 'id_pelanggan')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->string('kode_pesanan', 25)->unique();
            $table->enum('jenis_pesanan', ['Pre-Order', 'Ready Stock'])->default('Pre-Order');
            $table->dateTime('tgl_pesan');
            $table->dateTime('tgl_ambil');
            $table->enum('status_pesanan', ['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'])
                ->default('Menunggu')
                ->index();
            $table->text('catatan_pesanan')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_pesanan')
                ->constrained('pesanan', 'id_pesanan')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('id_varian')
                ->constrained('varian_kue', 'id_varian')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_saat_pesan', 12, 0);
            $table->string('catatan_custom', 150)->nullable();
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_pesanan')
                ->constrained('pesanan', 'id_pesanan')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->dateTime('tgl_bayar');
            $table->enum('tahap_bayar', ['DP', 'Pelunasan', 'Lunas Langsung'])->default('Lunas Langsung');
            $table->enum('metode_bayar', ['Tunai', 'Transfer', 'QRIS'])->default('Tunai');
            $table->decimal('jumlah_bayar', 12, 0);
            $table->enum('status_bayar', ['Belum Lunas', 'Lunas'])->default('Lunas');
            $table->string('catatan', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('pelanggan');
    }
};
