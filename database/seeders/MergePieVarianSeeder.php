<?php

namespace Database\Seeders;

use App\Models\DetailPesanan;
use App\Models\ProdukKue;
use App\Models\ProduksiHarian;
use App\Models\VarianKue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MergePieVarianSeeder extends Seeder
{
    public function run(): void
    {
        $produkPie = ProdukKue::where('nama_kue', 'Pie Susu & Buah')->first();
        if (! $produkPie) {
            return;
        }

        DB::transaction(function () use ($produkPie): void {
            $varians = VarianKue::where('id_produk', $produkPie->id_produk)
                ->orderBy('id_varian')
                ->get();

            if ($varians->isEmpty()) {
                return;
            }

            $utama = $varians->firstWhere('nama_varian', 'Pie Susu & Buah')
                ?? $varians->firstWhere('nama_varian', 'Susu & Buah')
                ?? $varians->firstWhere('nama_varian', 'Pie Susu')
                ?? $varians->first();

            $utama->update([
                'nama_varian' => 'Pie Susu & Buah',
                'keterangan_ukuran' => 'Pilihan Pie Susu / Pie Buah (Per pcs)',
                'harga_jual' => 3500,
                'foto' => $utama->foto ?: 'snack-box-pie-soes-pastel.jpg',
                'aktif' => true,
            ]);

            $duplikatIds = $varians
                ->where('id_varian', '!=', $utama->id_varian)
                ->pluck('id_varian');

            if ($duplikatIds->isNotEmpty()) {
                DetailPesanan::whereIn('id_varian', $duplikatIds)
                    ->update(['id_varian' => $utama->id_varian]);

                ProduksiHarian::whereIn('id_varian', $duplikatIds)
                    ->update(['id_varian' => $utama->id_varian]);

                VarianKue::whereIn('id_varian', $duplikatIds)->delete();
            }
        });
    }
}
