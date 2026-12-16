<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\ProdukKue;
use App\Models\VarianKue;
use Illuminate\Database\Seeder;

class ProdukFotoSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriFoto = [
            'Kue Ulang Tahun' => 'cake-putih-pita.jpg',
            'Donat & Brownies' => 'donat-tower.jpg',
            'Kue Basah & Jajanan' => 'snack-box-pie-soes-pastel.jpg',
        ];

        foreach ($kategoriFoto as $nama => $foto) {
            Kategori::where('nama_kategori', $nama)->update(['foto' => $foto]);
        }

        $produkFoto = [
            'Kue Ulang Tahun (Bento)' => 'cake-pink-ceri.jpg',
            'Kue Ulang Tahun Standar' => 'cake-cokelat-stroberi.jpg',
            'Donat' => 'donat-aneka.jpg',
            'Pie Susu & Buah' => 'snack-box-pie-soes-pastel.jpg',
            'Kue Soes' => 'kue-soes.jpg',
            'Risol Ayam' => 'risol-ayam.jpg',
            'Pie Buah dan Pastel' => 'snack-box-pie-soes-pastel.jpg',
            'Brownies' => 'brownies-aneka-topping.jpg',
        ];

        foreach ($produkFoto as $nama => $foto) {
            ProdukKue::where('nama_kue', $nama)->update(['foto' => $foto]);
        }

        $varianFoto = [
            'Bento Kecil' => 'cake-pink-ceri.jpg',
            'Ukuran Kecil (16 cm)' => 'cake-kuning-bunga.jpg',
            'Ukuran Sedang (20 cm)' => 'cake-ultah-luar-angkasa.jpg',
            'Ukuran Besar (24 cm)' => 'cake-tingkat-ungu.jpg',
            'Donat Classic' => 'donat-aneka.jpg',
            'Pie Susu & Buah' => 'snack-box-pie-soes-pastel.jpg',
            'Kue Soes Original' => 'kue-soes.jpg',
            'Risol Ayam' => 'risol-ayam.jpg',
            'Pie Buah dan Pastel' => 'snack-box-pie-soes-pastel.jpg',
            'Brownies Original' => 'brownies-aneka-topping.jpg',
        ];

        foreach ($varianFoto as $nama => $foto) {
            VarianKue::where('nama_varian', $nama)->update(['foto' => $foto]);
        }
    }
}
