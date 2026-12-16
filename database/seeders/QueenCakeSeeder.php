<?php

namespace Database\Seeders;

use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\LogStok;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\ProdukKue;
use App\Models\ProduksiHarian;
use App\Models\User;
use App\Models\VarianKue;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class QueenCakeSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna (Role: Pemilik/Admin & Pelanggan)
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@queencake.local'],
            [
                'name' => 'Pemilik/Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'no_whatsapp' => '081234567890',
            ]
        );

        $customerUser = User::updateOrCreate(
            ['email' => 'pelanggan@queencake.local'],
            [
                'name' => 'Siti Aminah',
                'password' => Hash::make('password'),
                'role' => 'pelanggan',
                'no_whatsapp' => '085711223344',
            ]
        );

        // 2. Kategori Produk
        $katTart = Kategori::create([
            'nama_kategori' => 'Kue Ulang Tahun',
            'deskripsi' => 'Kue ulang tahun bento dan ukuran standar (umumnya pre-order).',
        ]);
        $katPanggang = Kategori::create([
            'nama_kategori' => 'Donat & Brownies',
            'deskripsi' => 'Kue panggang/goreng kemasan kotak dan loyang.',
        ]);
        $katBasah = Kategori::create([
            'nama_kategori' => 'Kue Basah & Jajanan',
            'deskripsi' => 'Kue basah satuan tanpa pengawet yang rutin tersedia setiap hari.',
        ]);

        // 3. Produk Kue & Varian (100% sesuai Tabel Observasi Queen Cake)
        $bento = ProdukKue::create([
            'id_kategori' => $katTart->id_kategori,
            'nama_kue' => 'Kue Ulang Tahun (Bento)',
            'satuan' => 'bento',
            'bisa_ready_harian' => false,
            'daya_tahan_ruang_hari' => 2,
            'daya_tahan_kulkas_hari' => 7,
            'deskripsi' => 'Kue ulang tahun ukuran kecil/bento tanpa bahan pengawet.',
        ]);
        $vBento = VarianKue::create([
            'id_produk' => $bento->id_produk,
            'nama_varian' => 'Bento Kecil',
            'keterangan_ukuran' => 'Ukuran kecil',
            'harga_jual' => 35000,
        ]);

        $tartStandar = ProdukKue::create([
            'id_kategori' => $katTart->id_kategori,
            'nama_kue' => 'Kue Ulang Tahun Standar',
            'satuan' => 'unit',
            'bisa_ready_harian' => false,
            'daya_tahan_ruang_hari' => 2,
            'daya_tahan_kulkas_hari' => 7,
            'deskripsi' => 'Kue ulang tahun standar dengan harga tergantung ukuran.',
        ]);
        $vTartS = VarianKue::create([
            'id_produk' => $tartStandar->id_produk,
            'nama_varian' => 'Ukuran Kecil (16 cm)',
            'keterangan_ukuran' => 'Tergantung ukuran - Kecil',
            'harga_jual' => 75000,
        ]);
        $vTartM = VarianKue::create([
            'id_produk' => $tartStandar->id_produk,
            'nama_varian' => 'Ukuran Sedang (20 cm)',
            'keterangan_ukuran' => 'Tergantung ukuran - Sedang',
            'harga_jual' => 150000,
        ]);
        $vTartL = VarianKue::create([
            'id_produk' => $tartStandar->id_produk,
            'nama_varian' => 'Ukuran Besar (24 cm)',
            'keterangan_ukuran' => 'Tergantung ukuran - Besar',
            'harga_jual' => 250000,
        ]);

        $donat = ProdukKue::create([
            'id_kategori' => $katPanggang->id_kategori,
            'nama_kue' => 'Donat',
            'satuan' => 'kotak',
            'bisa_ready_harian' => true,
            'daya_tahan_ruang_hari' => 3,
            'daya_tahan_kulkas_hari' => 7,
            'deskripsi' => 'Donat rumahan dijual per kotak.',
        ]);
        $vDonat = VarianKue::create([
            'id_produk' => $donat->id_produk,
            'nama_varian' => 'Donat Classic',
            'keterangan_ukuran' => 'Per kotak',
            'harga_jual' => 35000,
        ]);

        $pie = ProdukKue::create([
            'id_kategori' => $katBasah->id_kategori,
            'nama_kue' => 'Pie Susu & Buah',
            'satuan' => 'pcs',
            'bisa_ready_harian' => true,
            'daya_tahan_ruang_hari' => 2,
            'daya_tahan_kulkas_hari' => 7,
            'deskripsi' => 'Pie susu dan pie buah segar harian.',
        ]);
        $vPie = VarianKue::create([
            'id_produk' => $pie->id_produk,
            'nama_varian' => 'Pie Susu & Buah',
            'keterangan_ukuran' => 'Pilihan Pie Susu / Pie Buah (Per pcs)',
            'harga_jual' => 3500,
        ]);

        $soes = ProdukKue::create([
            'id_kategori' => $katBasah->id_kategori,
            'nama_kue' => 'Kue Soes',
            'satuan' => 'pcs',
            'bisa_ready_harian' => true,
            'daya_tahan_ruang_hari' => 2,
            'daya_tahan_kulkas_hari' => 7,
            'deskripsi' => 'Kue soes lembut dengan isian vla.',
        ]);
        $vSoes = VarianKue::create([
            'id_produk' => $soes->id_produk,
            'nama_varian' => 'Kue Soes Original',
            'keterangan_ukuran' => 'Per pcs',
            'harga_jual' => 3500,
        ]);

        $risol = ProdukKue::create([
            'id_kategori' => $katBasah->id_kategori,
            'nama_kue' => 'Risol Ayam',
            'satuan' => 'pcs',
            'bisa_ready_harian' => true,
            'daya_tahan_ruang_hari' => 2,
            'daya_tahan_kulkas_hari' => 7,
            'deskripsi' => 'Risol ayam gurih produksi harian.',
        ]);
        $vRisol = VarianKue::create([
            'id_produk' => $risol->id_produk,
            'nama_varian' => 'Risol Ayam',
            'keterangan_ukuran' => 'Per pcs',
            'harga_jual' => 2500,
        ]);

        $pieBuahPastel = ProdukKue::create([
            'id_kategori' => $katBasah->id_kategori,
            'nama_kue' => 'Pie Buah dan Pastel',
            'satuan' => 'pcs',
            'bisa_ready_harian' => true,
            'daya_tahan_ruang_hari' => 2,
            'daya_tahan_kulkas_hari' => 7,
            'deskripsi' => 'Pie buah dan pastel gurih produksi harian.',
        ]);
        $vPastel = VarianKue::create([
            'id_produk' => $pieBuahPastel->id_produk,
            'nama_varian' => 'Pie Buah dan Pastel',
            'keterangan_ukuran' => 'Per pcs',
            'harga_jual' => 2500,
        ]);

        $brownies = ProdukKue::create([
            'id_kategori' => $katPanggang->id_kategori,
            'nama_kue' => 'Brownies',
            'satuan' => 'loyang',
            'bisa_ready_harian' => true,
            'daya_tahan_ruang_hari' => 3,
            'daya_tahan_kulkas_hari' => 7,
            'deskripsi' => 'Brownies tanpa pengawet dijual per loyang.',
        ]);
        $vBrownies = VarianKue::create([
            'id_produk' => $brownies->id_produk,
            'nama_varian' => 'Brownies Original',
            'keterangan_ukuran' => 'Per loyang',
            'harga_jual' => 65000,
        ]);

        // 4. Data Pelanggan WhatsApp
        $pel1 = Pelanggan::create([
            'user_id' => $customerUser->id,
            'nama_pelanggan' => 'Siti Aminah',
            'no_whatsapp' => '085711223344',
            'catatan_pelanggan' => 'Pelanggan tetap pesan via WhatsApp',
        ]);
        $pel2 = Pelanggan::create([
            'nama_pelanggan' => 'Budi Santoso',
            'no_whatsapp' => '081399887766',
            'catatan_pelanggan' => 'Sering pesan jajanan rapat & donat',
        ]);
        $pel3 = Pelanggan::create([
            'nama_pelanggan' => 'Rina Oktavia',
            'no_whatsapp' => '082144556677',
            'catatan_pelanggan' => 'Pesan kue ulang tahun keluarga',
        ]);

        // 5. Batch Produksi Harian (dengan masa simpan 2-3 hari ruang / 7+ hari kulkas)
        $today = Carbon::today();

        $batches = [
            [$vDonat->id_varian, $today, 10, 4, 6, 'Suhu Ruang', $today->copy()->addDays(3)],
            [$vPie->id_varian, $today, 40, 25, 15, 'Suhu Ruang', $today->copy()->addDays(2)],
            [$vPie->id_varian, $today, 30, 20, 10, 'Kulkas', $today->copy()->addDays(7)],
            [$vSoes->id_varian, $today, 35, 20, 15, 'Suhu Ruang', $today->copy()->addDays(2)],
            [$vRisol->id_varian, $today, 60, 40, 20, 'Suhu Ruang', $today->copy()->addDays(2)],
            [$vPastel->id_varian, $today, 50, 35, 15, 'Suhu Ruang', $today->copy()->addDays(2)],
            [$vBrownies->id_varian, $today->copy()->subDays(2), 6, 3, 3, 'Suhu Ruang', $today->copy()->addDay()],
        ];

        $isMysql = DB::connection()->getDriverName() === 'mysql';

        foreach ($batches as [$varianId, $tglProd, $jml, $po, $ready, $simpan, $tglExp]) {
            $batch = ProduksiHarian::create([
                'id_varian' => $varianId,
                'tgl_produksi' => $tglProd->toDateString(),
                'jumlah_diproduksi' => $jml,
                'alokasi_po' => $po,
                'sisa_stok_ready' => $ready,
                'metode_simpan' => $simpan,
                'tgl_kedaluwarsa' => $tglExp->toDateString(),
                'status_batch' => 'Tersedia',
            ]);

            if (! $isMysql) {
                LogStok::create([
                    'id_produksi' => $batch->id_produksi,
                    'tgl_log' => now(),
                    'jenis_mutasi' => 'Masuk Produksi',
                    'jumlah_perubahan' => $jml,
                    'stok_ready_sebelum' => 0,
                    'stok_ready_sesudah' => $ready,
                    'keterangan' => 'Produksi harian awal (seeder)',
                ]);
            }
        }

        // 6. Contoh Pesanan (PO belum lunas, PO dengan DP, dan Ready Stock lunas)
        $po1 = Pesanan::create([
            'id_pelanggan' => $pel3->id_pelanggan,
            'kode_pesanan' => 'QC-' . $today->format('Ymd') . '-001',
            'jenis_pesanan' => 'Pre-Order',
            'tgl_pesan' => now()->subDay(),
            'tgl_ambil' => $today->copy()->addDay()->setTime(15, 0),
            'status_pesanan' => 'Diproses',
            'catatan_pesanan' => 'Order via WA, pelunasan saat pengambilan kue.',
        ]);
        DetailPesanan::create([
            'id_pesanan' => $po1->id_pesanan,
            'id_varian' => $vTartM->id_varian,
            'jumlah' => 1,
            'harga_saat_pesan' => $vTartM->harga_jual,
            'catatan_custom' => 'Tulisan: Selamat Ulang Tahun Ibu',
        ]);
        DetailPesanan::create([
            'id_pesanan' => $po1->id_pesanan,
            'id_varian' => $vBento->id_varian,
            'jumlah' => 1,
            'harga_saat_pesan' => $vBento->harga_jual,
            'catatan_custom' => 'Warna pastel pink',
        ]);

        $po2 = Pesanan::create([
            'id_pelanggan' => $pel1->id_pelanggan,
            'kode_pesanan' => 'QC-' . $today->format('Ymd') . '-002',
            'jenis_pesanan' => 'Pre-Order',
            'tgl_pesan' => now()->subHours(5),
            'tgl_ambil' => $today->copy()->setTime(16, 30),
            'status_pesanan' => 'Siap Diambil',
            'catatan_pesanan' => 'Sudah DP via Transfer, pelunasan saat ambil.',
        ]);
        DetailPesanan::create([
            'id_pesanan' => $po2->id_pesanan,
            'id_varian' => $vDonat->id_varian,
            'jumlah' => 2,
            'harga_saat_pesan' => $vDonat->harga_jual,
            'catatan_custom' => 'Campur coklat & keju',
        ]);
        DetailPesanan::create([
            'id_pesanan' => $po2->id_pesanan,
            'id_varian' => $vBrownies->id_varian,
            'jumlah' => 1,
            'harga_saat_pesan' => $vBrownies->harga_jual,
            'catatan_custom' => null,
        ]);
        Pembayaran::create([
            'id_pesanan' => $po2->id_pesanan,
            'tgl_bayar' => now()->subHours(4),
            'tahap_bayar' => 'DP',
            'metode_bayar' => 'Transfer',
            'jumlah_bayar' => 50000,
            'status_bayar' => 'Belum Lunas',
            'catatan' => 'DP awal via WA',
        ]);

        $rdy = Pesanan::create([
            'id_pelanggan' => $pel2->id_pelanggan,
            'kode_pesanan' => 'QC-' . $today->format('Ymd') . '-003',
            'jenis_pesanan' => 'Ready Stock',
            'tgl_pesan' => now()->subHours(2),
            'tgl_ambil' => now()->subHours(2),
            'status_pesanan' => 'Selesai',
            'catatan_pesanan' => 'Ambil langsung stok ready harian.',
        ]);
        DetailPesanan::create([
            'id_pesanan' => $rdy->id_pesanan,
            'id_varian' => $vRisol->id_varian,
            'jumlah' => 10,
            'harga_saat_pesan' => $vRisol->harga_jual,
            'catatan_custom' => null,
        ]);
        DetailPesanan::create([
            'id_pesanan' => $rdy->id_pesanan,
            'id_varian' => $vPie->id_varian,
            'jumlah' => 6,
            'harga_saat_pesan' => $vPie->harga_jual,
            'catatan_custom' => null,
        ]);
        Pembayaran::create([
            'id_pesanan' => $rdy->id_pesanan,
            'tgl_bayar' => now()->subHours(2),
            'tahap_bayar' => 'Lunas Langsung',
            'metode_bayar' => 'Tunai',
            'jumlah_bayar' => (10 * $vRisol->harga_jual) + (6 * $vPie->harga_jual),
            'status_bayar' => 'Lunas',
            'catatan' => 'Pembayaran tunai di tempat',
        ]);

        // Catat log tambahan untuk penjualan ready di atas
        $batchRisol = ProduksiHarian::where('id_varian', $vRisol->id_varian)->first();
        if ($batchRisol) {
            LogStok::create([
                'id_produksi' => $batchRisol->id_produksi,
                'tgl_log' => now()->subHours(2),
                'jenis_mutasi' => 'Keluar Ready',
                'jumlah_perubahan' => -10,
                'stok_ready_sebelum' => 30,
                'stok_ready_sesudah' => 20,
                'keterangan' => 'Penjualan Ready Stock ' . $rdy->kode_pesanan,
            ]);
        }

        $this->call(ProdukFotoSeeder::class);
    }
}
