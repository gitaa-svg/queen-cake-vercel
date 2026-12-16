<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\ProdukKue;
use App\Models\VarianKue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SyncKueBasahSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $katBasah = Kategori::where('nama_kategori', 'Kue Basah & Jajanan')->first();

            // 1. Update foto Kue Soes -> kue-soes.jpg
            $soes = ProdukKue::where('nama_kue', 'Kue Soes')->first();
            if ($soes) {
                $soes->update(['foto' => 'kue-soes.jpg']);
                VarianKue::where('id_produk', $soes->id_produk)->update(['foto' => 'kue-soes.jpg']);
            }

            // 2. Ubah "Risol Ayam & Pastel" -> "Risol Ayam"
            $risol = ProdukKue::whereIn('nama_kue', ['Risol Ayam & Pastel', 'Risol Ayam'])->first();
            if ($risol) {
                $risol->update([
                    'nama_kue' => 'Risol Ayam',
                    'deskripsi' => 'Risol ayam gurih produksi harian.',
                    'foto' => 'risol-ayam.jpg',
                ]);
                VarianKue::where('id_produk', $risol->id_produk)
                    ->where('nama_varian', 'Risol Ayam')
                    ->update(['foto' => 'risol-ayam.jpg']);
            }

            // 3. Pindahkan varian "Pastel" menjadi produk tersendiri "Pie Buah dan Pastel"
            if ($katBasah) {
                $pieBuahPastel = ProdukKue::firstOrCreate(
                    ['nama_kue' => 'Pie Buah dan Pastel'],
                    [
                        'id_kategori' => $katBasah->id_kategori,
                        'satuan' => 'pcs',
                        'bisa_ready_harian' => true,
                        'daya_tahan_ruang_hari' => 2,
                        'daya_tahan_kulkas_hari' => 7,
                        'deskripsi' => 'Pie buah dan pastel gurih produksi harian.',
                        'foto' => 'snack-box-pie-soes-pastel.jpg',
                    ]
                );

                $pieBuahPastel->update(['foto' => 'snack-box-pie-soes-pastel.jpg']);

                $varianPastel = VarianKue::whereIn('nama_varian', ['Pastel', 'Pie Buah dan Pastel'])->first();
                if ($varianPastel) {
                    $varianPastel->update([
                        'id_produk' => $pieBuahPastel->id_produk,
                        'nama_varian' => 'Pie Buah dan Pastel',
                        'keterangan_ukuran' => 'Per pcs',
                        'foto' => 'snack-box-pie-soes-pastel.jpg',
                    ]);
                }
            }
        });
    }
}
