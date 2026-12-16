<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('kategori', 'foto')) {
            Schema::table('kategori', function (Blueprint $table) {
                $table->string('foto', 255)->nullable()->after('deskripsi');
            });
        }

        if (! Schema::hasColumn('produk_kue', 'foto')) {
            Schema::table('produk_kue', function (Blueprint $table) {
                $table->string('foto', 255)->nullable()->after('deskripsi');
            });
        }

        if (! Schema::hasColumn('varian_kue', 'foto')) {
            Schema::table('varian_kue', function (Blueprint $table) {
                $table->string('foto', 255)->nullable()->after('harga_jual');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('varian_kue', 'foto')) {
            Schema::table('varian_kue', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }

        if (Schema::hasColumn('produk_kue', 'foto')) {
            Schema::table('produk_kue', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }

        if (Schema::hasColumn('kategori', 'foto')) {
            Schema::table('kategori', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }
    }
};
