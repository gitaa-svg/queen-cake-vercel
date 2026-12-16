<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produksi_harian', function (Blueprint $table) {
            $table->id('id_produksi');
            $table->foreignId('id_varian')
                ->constrained('varian_kue', 'id_varian')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->date('tgl_produksi')->index();
            $table->unsignedInteger('jumlah_diproduksi');
            $table->unsignedInteger('alokasi_po')->default(0);
            $table->unsignedInteger('sisa_stok_ready')->default(0);
            $table->enum('metode_simpan', ['Suhu Ruang', 'Kulkas'])->default('Suhu Ruang');
            $table->date('tgl_kedaluwarsa')->index();
            $table->enum('status_batch', ['Tersedia', 'Habis', 'Kedaluwarsa'])->default('Tersedia')->index();
            $table->timestamps();
        });

        Schema::create('log_stok', function (Blueprint $table) {
            $table->id('id_log');
            $table->foreignId('id_produksi')
                ->constrained('produksi_harian', 'id_produksi')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->dateTime('tgl_log')->index();
            $table->enum('jenis_mutasi', [
                'Masuk Produksi',
                'Keluar PO',
                'Keluar Ready',
                'Pindah Kulkas',
                'Kedaluwarsa',
                'Penyesuaian',
            ]);
            $table->integer('jumlah_perubahan');
            $table->unsignedInteger('stok_ready_sebelum');
            $table->unsignedInteger('stok_ready_sesudah');
            $table->string('keterangan', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_stok');
        Schema::dropIfExists('produksi_harian');
    }
};
