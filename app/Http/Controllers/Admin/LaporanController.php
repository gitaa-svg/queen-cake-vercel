<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\LogStok;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $dari = $request->query('dari', Carbon::today()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', Carbon::today()->toDateString());

        $totalPemasukan = (int) Pembayaran::whereBetween('tgl_bayar', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->sum('jumlah_bayar');

        $perMetode = Pembayaran::whereBetween('tgl_bayar', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->selectRaw('metode_bayar, COUNT(*) as jumlah_transaksi, SUM(jumlah_bayar) as total')
            ->groupBy('metode_bayar')
            ->get();

        $perJenisPesanan = Pesanan::whereBetween('tgl_pesan', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->selectRaw('jenis_pesanan, COUNT(*) as jumlah_pesanan')
            ->groupBy('jenis_pesanan')
            ->get();

        $produkTerlaris = DetailPesanan::query()
            ->join('pesanan', 'pesanan.id_pesanan', '=', 'detail_pesanan.id_pesanan')
            ->join('varian_kue', 'varian_kue.id_varian', '=', 'detail_pesanan.id_varian')
            ->join('produk_kue', 'produk_kue.id_produk', '=', 'varian_kue.id_produk')
            ->where('pesanan.status_pesanan', '<>', 'Dibatalkan')
            ->whereBetween('pesanan.tgl_pesan', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->selectRaw('produk_kue.nama_kue, varian_kue.nama_varian, produk_kue.satuan, SUM(detail_pesanan.jumlah) as total_terjual, SUM(detail_pesanan.jumlah * detail_pesanan.harga_saat_pesan) as total_omzet')
            ->groupBy('produk_kue.nama_kue', 'varian_kue.nama_varian', 'produk_kue.satuan')
            ->orderByDesc('total_omzet')
            ->get();

        $ringkasanMutasiStok = LogStok::whereBetween('tgl_log', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->selectRaw('jenis_mutasi, COUNT(*) as frekuensi, SUM(jumlah_perubahan) as total_qty')
            ->groupBy('jenis_mutasi')
            ->get();

        return view('admin.laporan.index', compact(
            'dari',
            'sampai',
            'totalPemasukan',
            'perMetode',
            'perJenisPesanan',
            'produkTerlaris',
            'ringkasanMutasiStok'
        ));
    }
}
