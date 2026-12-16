<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('nama_kategori', 60)->unique();
            $table->string('deskripsi', 150)->nullable();
            $table->timestamps();
        });

        Schema::create('produk_kue', function (Blueprint $table) {
            $table->id('id_produk');
            $table->foreignId('id_kategori')
                ->constrained('kategori', 'id_kategori')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->string('nama_kue', 100);
            $table->enum('satuan', ['pcs', 'kotak', 'loyang', 'bento', 'unit'])->default('pcs');
            $table->boolean('bisa_ready_harian')->default(true);
            $table->unsignedTinyInteger('daya_tahan_ruang_hari')->default(2);
            $table->unsignedTinyInteger('daya_tahan_kulkas_hari')->default(7);
            $table->string('deskripsi', 200)->nullable();
            $table->timestamps();
        });

        Schema::create('varian_kue', function (Blueprint $table) {
            $table->id('id_varian');
            $table->foreignId('id_produk')
                ->constrained('produk_kue', 'id_produk')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('nama_varian', 80);
            $table->string('keterangan_ukuran', 80)->nullable();
            $table->decimal('harga_jual', 12, 0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('varian_kue');
        Schema::dropIfExists('produk_kue');
        Schema::dropIfExists('kategori');
    }
};
