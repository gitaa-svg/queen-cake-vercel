<?php

namespace Tests\Feature;

use App\Models\LogStok;
use App\Models\Pesanan;
use App\Models\ProduksiHarian;
use App\Models\User;
use App\Models\VarianKue;
use App\Services\PembayaranService;
use App\Services\PesananService;
use App\Services\ProduksiService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class QueenCakeWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_katalog_menampilkan_seluruh_produk_observasi_queen_cake(): void
    {
        $response = $this->get(route('katalog.index'));

        $response->assertOk();
        $response->assertSee('Kue Ulang Tahun (Bento)');
        $response->assertSee('Kue Ulang Tahun Standar');
        $response->assertSee('Donat');
        $response->assertSee('Pie Susu & Buah');
        $response->assertSee('Kue Soes');
        $response->assertSee('Risol Ayam');
        $response->assertSee('Pie Buah dan Pastel');
        $response->assertSee('Brownies');
        $response->assertSee('images/produk/cake-pink-ceri.jpg');
        $response->assertSee('images/produk/brownies-aneka-topping.jpg');
        $response->assertSee('images/produk/donat-aneka.jpg');
        $response->assertSee('images/produk/kue-soes.jpg');
        $response->assertSee('images/produk/risol-ayam.jpg');
        $response->assertSee('images/produk/snack-box-pie-soes-pastel.jpg');
        $response->assertSee('images/placeholder-kue.svg');
        $response->assertSee('Estimasi Total Harga');
        $response->assertSee('qc-total-harga');
        $response->assertSee('#5A2338');
        $response->assertSee('#D94E78');
        $response->assertSee('Catatan (misal: tulisan ucapan / rasa)');
        $this->assertSame(1, VarianKue::whereHas('produkKue', fn ($q) => $q->where('nama_kue', 'Pie Susu & Buah'))->count());
    }

    public function test_hak_akses_role_admin_dan_pelanggan(): void
    {
        $pelanggan = User::where('role', 'pelanggan')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->actingAs($pelanggan)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $dashResponse = $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $dashResponse->assertSee('Kebutuhan Produksi PO');
        $dashResponse->assertSee('Stok Ready &amp; Masa Simpan', false);
        $dashResponse->assertSee('images/produk/');
        $dashResponse->assertSee('images/placeholder-kue.svg');
        $dashResponse->assertDontSee('v_rekap_kebutuhan_po_harian');
        $dashResponse->assertDontSee('v_stok_ready_aktif');
        $dashResponse->assertDontSee('v_ringkasan_pesanan');

        $this->actingAs($admin)
            ->get(route('admin.katalog.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.pesanan.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.produksi.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.laporan.index'))
            ->assertOk();
    }

    public function test_alur_ready_stock_mengurangi_stok_dan_mencatat_log(): void
    {
        $varianDonat = VarianKue::where('nama_varian', 'Donat Classic')->firstOrFail();
        $stokAwal = $varianDonat->stokReadyTersedia();
        $this->assertGreaterThanOrEqual(2, $stokAwal);

        /** @var PesananService $pesananService */
        $pesananService = app(PesananService::class);
        $pesanan = $pesananService->buatPesanan([
            'nama_pelanggan' => 'Andi Wijaya',
            'no_whatsapp' => '081200001111',
            'jenis_pesanan' => 'Ready Stock',
            'bayar_langsung' => true,
            'metode_bayar' => 'Tunai',
            'items' => [
                ['id_varian' => $varianDonat->id_varian, 'jumlah' => 2],
            ],
        ]);

        $this->assertSame('Selesai', $pesanan->status_pesanan);
        $this->assertSame(0, $pesanan->sisa_tagihan);
        $this->assertSame($stokAwal - 2, $varianDonat->stokReadyTersedia());
        $this->assertTrue(
            LogStok::where('jenis_mutasi', 'Keluar Ready')
                ->where('jumlah_perubahan', -2)
                ->exists()
        );
    }

    public function test_ready_stock_ditolak_jika_stok_tidak_cukup(): void
    {
        $varianBento = VarianKue::where('nama_varian', 'Bento Kecil')->firstOrFail();

        $this->expectException(ValidationException::class);

        app(PesananService::class)->buatPesanan([
            'nama_pelanggan' => 'Dewi',
            'no_whatsapp' => '081200002222',
            'jenis_pesanan' => 'Ready Stock',
            'items' => [
                ['id_varian' => $varianBento->id_varian, 'jumlah' => 1],
            ],
        ]);
    }

    public function test_alur_po_dp_produksi_pengambilan_dan_pelunasan(): void
    {
        $varianTart = VarianKue::where('nama_varian', 'Ukuran Sedang (20 cm)')->firstOrFail();

        /** @var PesananService $pesananService */
        $pesananService = app(PesananService::class);
        $pesanan = $pesananService->buatPesanan([
            'nama_pelanggan' => 'Maya Sari',
            'no_whatsapp' => '081233334444',
            'jenis_pesanan' => 'Pre-Order',
            'tgl_ambil' => Carbon::tomorrow()->setTime(14, 0)->toDateTimeString(),
            'dp_bayar' => 50000,
            'metode_bayar' => 'Transfer',
            'items' => [
                ['id_varian' => $varianTart->id_varian, 'jumlah' => 1, 'catatan_custom' => 'HBD Ayah'],
            ],
        ]);

        $this->assertSame(150000, $pesanan->total_tagihan);
        $this->assertSame(100000, $pesanan->sisa_tagihan);

        /** @var ProduksiService $produksiService */
        $produksiService = app(ProduksiService::class);
        $batch = $produksiService->catatProduksiHarian([
            'id_varian' => $varianTart->id_varian,
            'tgl_produksi' => Carbon::today()->toDateString(),
            'jumlah_diproduksi' => 1,
            'alokasi_po' => 1,
            'metode_simpan' => 'Kulkas',
        ]);

        $this->assertSame(1, $batch->alokasi_po);
        $this->assertSame(0, $batch->sisa_stok_ready);

        /** @var PembayaranService $pembayaranService */
        $pembayaranService = app(PembayaranService::class);
        $pelunasan = $pembayaranService->catatPembayaran($pesanan, [
            'jumlah_bayar' => 100000,
            'metode_bayar' => 'Tunai',
        ]);

        $this->assertSame('Pelunasan', $pelunasan->tahap_bayar);
        $this->assertSame('Lunas', $pelunasan->status_bayar);
        $this->assertSame('Selesai', $pesanan->fresh()->status_pesanan);
        $this->assertSame(0, $batch->fresh()->alokasi_po);
        $this->assertTrue(LogStok::where('jenis_mutasi', 'Keluar PO')->exists());
    }

    public function test_perpindahan_kulkas_dan_kedaluwarsa_batch(): void
    {
        $batch = ProduksiHarian::where('metode_simpan', 'Suhu Ruang')
            ->where('sisa_stok_ready', '>', 0)
            ->firstOrFail();

        /** @var ProduksiService $produksiService */
        $produksiService = app(ProduksiService::class);
        $moved = $produksiService->pindahKeKulkas($batch);

        $this->assertSame('Kulkas', $moved->metode_simpan);
        $this->assertTrue(LogStok::where('id_produksi', $batch->id_produksi)->where('jenis_mutasi', 'Pindah Kulkas')->exists());

        $expired = $produksiService->tandaiKedaluwarsa($moved, 'Uji kadaluwarsa');
        $this->assertSame('Kedaluwarsa', $expired->status_batch);
        $this->assertSame(0, $expired->sisa_stok_ready);
        $this->assertTrue(LogStok::where('id_produksi', $batch->id_produksi)->where('jenis_mutasi', 'Kedaluwarsa')->exists());
    }
}
