<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\ProduksiHarian;
use App\Models\VarianKue;
use App\Services\PembayaranService;
use App\Services\PesananService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $jenis = $request->query('jenis');

        $pesanans = Pesanan::with(['pelanggan', 'detailPesanan.varianKue.produkKue', 'pembayaran'])
            ->when($status, fn ($q) => $q->where('status_pesanan', $status))
            ->when($jenis, fn ($q) => $q->where('jenis_pesanan', $jenis))
            ->orderByDesc('tgl_pesan')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pesanan.index', compact('pesanans', 'status', 'jenis'));
    }

    public function create(): View
    {
        $varians = VarianKue::with('produkKue.kategori')
            ->where('aktif', true)
            ->orderBy('id_produk')
            ->orderBy('harga_jual')
            ->get();

        $stokReady = ProduksiHarian::query()
            ->where('status_batch', 'Tersedia')
            ->where('sisa_stok_ready', '>', 0)
            ->selectRaw('id_varian, SUM(sisa_stok_ready) as total_ready')
            ->groupBy('id_varian')
            ->pluck('total_ready', 'id_varian');

        $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();

        return view('admin.pesanan.create', compact('varians', 'stokReady', 'pelanggans'));
    }

    public function store(Request $request, PesananService $pesananService): RedirectResponse
    {
        $data = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_whatsapp' => ['required', 'string', 'max:20'],
            'jenis_pesanan' => ['required', 'in:Pre-Order,Ready Stock'],
            'tgl_ambil' => ['nullable', 'date'],
            'catatan_pesanan' => ['nullable', 'string', 'max:500'],
            'dp_bayar' => ['nullable', 'integer', 'min:0'],
            'bayar_langsung' => ['nullable', 'boolean'],
            'metode_bayar' => ['nullable', 'in:Tunai,Transfer,QRIS'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_varian' => ['required', 'exists:varian_kue,id_varian'],
            'items.*.jumlah' => ['required', 'integer', 'min:0'],
            'items.*.harga_kustom' => ['nullable', 'integer', 'min:500'],
            'items.*.catatan_custom' => ['nullable', 'string', 'max:150'],
        ]);

        $data['bayar_langsung'] = $request->boolean('bayar_langsung');
        $pesanan = $pesananService->buatPesanan($data);

        return redirect()
            ->route('admin.pesanan.show', $pesanan)
            ->with('success', "Pesanan {$pesanan->kode_pesanan} berhasil dicatat.");
    }

    public function show(Pesanan $pesanan): View
    {
        $pesanan->load(['pelanggan', 'detailPesanan.varianKue.produkKue', 'pembayaran']);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan, PesananService $pesananService): RedirectResponse
    {
        $data = $request->validate([
            'status_pesanan' => ['required', 'in:Menunggu,Diproses,Siap Diambil,Selesai,Dibatalkan'],
        ]);

        $pesananService->ubahStatus($pesanan, $data['status_pesanan']);

        return back()->with('success', "Status pesanan {$pesanan->kode_pesanan} diubah menjadi {$data['status_pesanan']}.");
    }

    public function storePembayaran(Request $request, Pesanan $pesanan, PembayaranService $pembayaranService): RedirectResponse
    {
        $data = $request->validate([
            'jumlah_bayar' => ['required', 'integer', 'min:1'],
            'metode_bayar' => ['required', 'in:Tunai,Transfer,QRIS'],
            'catatan' => ['nullable', 'string', 'max:150'],
        ]);

        $pembayaran = $pembayaranService->catatPembayaran($pesanan, $data);

        return back()->with(
            'success',
            "Pembayaran Rp " . number_format($pembayaran->jumlah_bayar, 0, ',', '.') . " ({$pembayaran->tahap_bayar}) berhasil dicatat."
        );
    }
}
