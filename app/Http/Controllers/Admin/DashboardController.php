<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\LogStok;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\ProduksiHarian;
use App\Models\VarianKue;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today()->toDateString();
        $isMysql = DB::connection()->getDriverName() === 'mysql';

        $pesananAktifCount = Pesanan::whereIn('status_pesanan', ['Menunggu', 'Diproses', 'Siap Diambil'])->count();
        $siapDiambilCount = Pesanan::where('status_pesanan', 'Siap Diambil')->count();
        $pemasukanHariIni = (int) Pembayaran::whereDate('tgl_bayar', $today)->sum('jumlah_bayar');
        $totalStokReady = (int) ProduksiHarian::where('status_batch', 'Tersedia')->sum('sisa_stok_ready');

        if ($isMysql) {
            $kebutuhanPo = DB::table('v_rekap_kebutuhan_po_harian')
                ->orderBy('tgl_target_ambil')
                ->limit(8)
                ->get();

            $stokReadyAktif = DB::table('v_stok_ready_aktif')
                ->orderBy('sisa_hari_simpan')
                ->limit(8)
                ->get();

            $ringkasanPesanan = DB::table('v_ringkasan_pesanan')
                ->whereIn('status_pesanan', ['Menunggu', 'Diproses', 'Siap Diambil'])
                ->orderBy('tgl_ambil')
                ->limit(8)
                ->get();
        } else {
            $kebutuhanPo = DetailPesanan::query()
                ->join('pesanan', 'pesanan.id_pesanan', '=', 'detail_pesanan.id_pesanan')
                ->join('varian_kue', 'varian_kue.id_varian', '=', 'detail_pesanan.id_varian')
                ->join('produk_kue', 'produk_kue.id_produk', '=', 'varian_kue.id_produk')
                ->where('pesanan.jenis_pesanan', 'Pre-Order')
                ->whereIn('pesanan.status_pesanan', ['Menunggu', 'Diproses'])
                ->selectRaw('DATE(pesanan.tgl_ambil) as tgl_target_ambil, varian_kue.id_varian, produk_kue.nama_kue, varian_kue.nama_varian, produk_kue.satuan, SUM(detail_pesanan.jumlah) as total_qty_po, COUNT(DISTINCT pesanan.id_pesanan) as jumlah_pesanan_po')
                ->groupByRaw('DATE(pesanan.tgl_ambil), varian_kue.id_varian, produk_kue.nama_kue, varian_kue.nama_varian, produk_kue.satuan')
                ->orderBy('tgl_target_ambil')
                ->limit(8)
                ->get();

            $stokReadyAktif = ProduksiHarian::with('varianKue.produkKue.kategori')
                ->where('status_batch', 'Tersedia')
                ->where('sisa_stok_ready', '>', 0)
                ->orderBy('tgl_kedaluwarsa')
                ->limit(8)
                ->get()
                ->map(fn (ProduksiHarian $b) => (object) [
                    'id_produksi' => $b->id_produksi,
                    'id_varian' => $b->id_varian,
                    'nama_kue' => $b->varianKue->produkKue->nama_kue,
                    'nama_varian' => $b->varianKue->nama_varian,
                    'satuan' => $b->varianKue->produkKue->satuan,
                    'sisa_stok_ready' => $b->sisa_stok_ready,
                    'metode_simpan' => $b->metode_simpan,
                    'tgl_kedaluwarsa' => $b->tgl_kedaluwarsa->toDateString(),
                    'sisa_hari_simpan' => $b->sisa_hari_simpan,
                    'status_kesegaran' => $b->status_kesegaran,
                ]);

            $ringkasanPesanan = Pesanan::with(['pelanggan', 'detailPesanan', 'pembayaran'])
                ->whereIn('status_pesanan', ['Menunggu', 'Diproses', 'Siap Diambil'])
                ->orderBy('tgl_ambil')
                ->limit(8)
                ->get()
                ->map(fn (Pesanan $p) => (object) [
                    'id_pesanan' => $p->id_pesanan,
                    'kode_pesanan' => $p->kode_pesanan,
                    'jenis_pesanan' => $p->jenis_pesanan,
                    'nama_pelanggan' => $p->pelanggan->nama_pelanggan,
                    'no_whatsapp' => $p->pelanggan->no_whatsapp,
                    'tgl_ambil' => $p->tgl_ambil->toDateTimeString(),
                    'status_pesanan' => $p->status_pesanan,
                    'total_tagihan' => $p->total_tagihan,
                    'total_terbayar' => $p->total_terbayar,
                    'sisa_tagihan' => $p->sisa_tagihan,
                    'status_pembayaran_ringkas' => $p->sisa_tagihan === 0 ? 'Lunas' : ($p->total_terbayar > 0 ? 'DP / Sebagian' : 'Belum Bayar'),
                ]);
        }

        $logTerbaru = LogStok::with('produksiHarian.varianKue.produkKue')
            ->orderByDesc('tgl_log')
            ->limit(8)
            ->get();

        $varianIds = collect($kebutuhanPo)->pluck('id_varian')
            ->merge(collect($stokReadyAktif)->pluck('id_varian'))
            ->filter()
            ->unique()
            ->values();

        $varianFotoMap = VarianKue::with('produkKue')
            ->whereIn('id_varian', $varianIds)
            ->get()
            ->mapWithKeys(fn (VarianKue $v) => [$v->id_varian => $v->foto_url]);

        return view('admin.dashboard', compact(
            'pesananAktifCount',
            'siapDiambilCount',
            'pemasukanHariIni',
            'totalStokReady',
            'kebutuhanPo',
            'stokReadyAktif',
            'ringkasanPesanan',
            'logTerbaru',
            'varianFotoMap'
        ));
    }
}
