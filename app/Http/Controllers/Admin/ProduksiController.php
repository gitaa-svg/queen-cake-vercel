<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\LogStok;
use App\Models\ProduksiHarian;
use App\Models\VarianKue;
use App\Services\ProduksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProduksiController extends Controller
{
    public function index(): View
    {
        $varians = VarianKue::with('produkKue.kategori')
            ->where('aktif', true)
            ->orderBy('id_produk')
            ->orderBy('harga_jual')
            ->get();

        $batches = ProduksiHarian::with('varianKue.produkKue')
            ->orderByDesc('tgl_produksi')
            ->orderBy('tgl_kedaluwarsa')
            ->paginate(15);

        if (DB::connection()->getDriverName() === 'mysql') {
            $rekapPo = DB::table('v_rekap_kebutuhan_po_harian')
                ->orderBy('tgl_target_ambil')
                ->get();
        } else {
            $rekapPo = DetailPesanan::query()
                ->join('pesanan', 'pesanan.id_pesanan', '=', 'detail_pesanan.id_pesanan')
                ->join('varian_kue', 'varian_kue.id_varian', '=', 'detail_pesanan.id_varian')
                ->join('produk_kue', 'produk_kue.id_produk', '=', 'varian_kue.id_produk')
                ->where('pesanan.jenis_pesanan', 'Pre-Order')
                ->whereIn('pesanan.status_pesanan', ['Menunggu', 'Diproses'])
                ->selectRaw('DATE(pesanan.tgl_ambil) as tgl_target_ambil, varian_kue.id_varian, produk_kue.nama_kue, varian_kue.nama_varian, produk_kue.satuan, SUM(detail_pesanan.jumlah) as total_qty_po, COUNT(DISTINCT pesanan.id_pesanan) as jumlah_pesanan_po')
                ->groupByRaw('DATE(pesanan.tgl_ambil), varian_kue.id_varian, produk_kue.nama_kue, varian_kue.nama_varian, produk_kue.satuan')
                ->orderBy('tgl_target_ambil')
                ->get();
        }

        $logs = LogStok::with('produksiHarian.varianKue.produkKue')
            ->orderByDesc('tgl_log')
            ->limit(25)
            ->get();

        return view('admin.produksi.index', compact('varians', 'batches', 'rekapPo', 'logs'));
    }

    public function store(Request $request, ProduksiService $produksiService): RedirectResponse
    {
        $data = $request->validate([
            'id_varian' => ['required', 'exists:varian_kue,id_varian'],
            'tgl_produksi' => ['required', 'date'],
            'jumlah_diproduksi' => ['required', 'integer', 'min:1'],
            'alokasi_po' => ['required', 'integer', 'min:0'],
            'metode_simpan' => ['required', 'in:Suhu Ruang,Kulkas'],
            'tgl_kedaluwarsa' => ['nullable', 'date'],
        ]);

        $batch = $produksiService->catatProduksiHarian($data);

        return back()->with(
            'success',
            "Batch produksi {$batch->varianKue->produkKue->nama_kue} ({$batch->varianKue->nama_varian}) berhasil dicatat."
        );
    }

    public function pindahKulkas(ProduksiHarian $batch, ProduksiService $produksiService): RedirectResponse
    {
        $updated = $produksiService->pindahKeKulkas($batch);

        return back()->with(
            'success',
            "Batch #{$updated->id_produksi} dipindahkan ke Kulkas (batas simpan s.d. {$updated->tgl_kedaluwarsa->format('d/m/Y')})."
        );
    }

    public function kedaluwarsa(Request $request, ProduksiHarian $batch, ProduksiService $produksiService): RedirectResponse
    {
        $produksiService->tandaiKedaluwarsa($batch, $request->input('alasan'));

        return back()->with('success', "Batch #{$batch->id_produksi} ditandai kedaluwarsa dan dicatat di log stok.");
    }

    public function sesuaikanStok(Request $request, ProduksiHarian $batch, ProduksiService $produksiService): RedirectResponse
    {
        $data = $request->validate([
            'stok_baru' => ['required', 'integer', 'min:0'],
            'keterangan' => ['required', 'string', 'max:150'],
        ]);

        $produksiService->sesuaikanStokReady($batch, (int) $data['stok_baru'], $data['keterangan']);

        return back()->with('success', "Stok ready batch #{$batch->id_produksi} disesuaikan dan dicatat di log stok.");
    }

    public function cekKedaluwarsaMassal(ProduksiService $produksiService): RedirectResponse
    {
        $jumlah = $produksiService->jalankanCekKedaluwarsaMassal();

        return back()->with('success', "Pemeriksaan massal selesai: {$jumlah} batch melewati batas simpan ditandai kedaluwarsa.");
    }
}
