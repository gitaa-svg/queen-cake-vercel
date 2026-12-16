<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\ProdukKue;
use App\Models\VarianKue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function index(): View
    {
        $kategoris = Kategori::withCount('produkKue')->orderBy('id_kategori')->get();
        $produks = ProdukKue::with(['kategori', 'varianKue'])->orderBy('id_produk')->get();

        $daftarFoto = collect(File::glob(public_path('images/produk/*.{jpg,jpeg,png,webp}'), GLOB_BRACE))
            ->map(fn (string $path) => basename($path))
            ->sort()
            ->values();

        return view('admin.katalog.index', compact('kategoris', 'produks', 'daftarFoto'));
    }

    public function storeKategori(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:60', 'unique:kategori,nama_kategori'],
            'deskripsi' => ['nullable', 'string', 'max:150'],
            'foto_pilih' => ['nullable', 'string', 'max:255'],
        ]);

        Kategori::create([
            'nama_kategori' => $data['nama_kategori'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'foto' => $data['foto_pilih'] ?: null,
        ]);

        return back()->with('success', 'Kategori kue berhasil ditambahkan.');
    }

    public function storeProduk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'nama_kue' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'in:pcs,kotak,loyang,bento,unit'],
            'bisa_ready_harian' => ['nullable', 'boolean'],
            'daya_tahan_ruang_hari' => ['required', 'integer', 'min:1', 'max:14'],
            'daya_tahan_kulkas_hari' => ['required', 'integer', 'min:1', 'max:30'],
            'deskripsi' => ['nullable', 'string', 'max:200'],
            'foto_pilih' => ['nullable', 'string', 'max:255'],
            'foto_upload' => ['nullable', 'image', 'max:3072'],
            'nama_varian_awal' => ['required', 'string', 'max:80'],
            'keterangan_ukuran_awal' => ['nullable', 'string', 'max:80'],
            'harga_jual_awal' => ['required', 'integer', 'min:500'],
        ]);

        $namaFoto = $this->resolveFoto($request, $data['nama_kue'], $data['foto_pilih'] ?? null);

        $produk = ProdukKue::create([
            'id_kategori' => $data['id_kategori'],
            'nama_kue' => $data['nama_kue'],
            'satuan' => $data['satuan'],
            'bisa_ready_harian' => (bool) ($data['bisa_ready_harian'] ?? false),
            'daya_tahan_ruang_hari' => $data['daya_tahan_ruang_hari'],
            'daya_tahan_kulkas_hari' => $data['daya_tahan_kulkas_hari'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'foto' => $namaFoto,
        ]);

        VarianKue::create([
            'id_produk' => $produk->id_produk,
            'nama_varian' => $data['nama_varian_awal'],
            'keterangan_ukuran' => $data['keterangan_ukuran_awal'] ?? null,
            'harga_jual' => $data['harga_jual_awal'],
            'foto' => $namaFoto,
        ]);

        return back()->with('success', "Produk {$produk->nama_kue} dan varian awalnya berhasil ditambahkan.");
    }

    public function storeVarian(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_produk' => ['required', 'exists:produk_kue,id_produk'],
            'nama_varian' => ['required', 'string', 'max:80'],
            'keterangan_ukuran' => ['nullable', 'string', 'max:80'],
            'harga_jual' => ['required', 'integer', 'min:500'],
            'foto_pilih' => ['nullable', 'string', 'max:255'],
            'foto_upload' => ['nullable', 'image', 'max:3072'],
        ]);

        $namaFoto = $this->resolveFoto($request, $data['nama_varian'], $data['foto_pilih'] ?? null);

        VarianKue::create([
            'id_produk' => $data['id_produk'],
            'nama_varian' => $data['nama_varian'],
            'keterangan_ukuran' => $data['keterangan_ukuran'] ?? null,
            'harga_jual' => $data['harga_jual'],
            'foto' => $namaFoto,
        ]);

        return back()->with('success', 'Varian kue berhasil ditambahkan.');
    }

    public function updateVarian(Request $request, VarianKue $varian): RedirectResponse
    {
        $data = $request->validate([
            'nama_varian' => ['required', 'string', 'max:80'],
            'keterangan_ukuran' => ['nullable', 'string', 'max:80'],
            'harga_jual' => ['required', 'integer', 'min:500'],
            'foto' => ['nullable', 'string', 'max:255'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $varian->update([
            'nama_varian' => $data['nama_varian'],
            'keterangan_ukuran' => $data['keterangan_ukuran'] ?? null,
            'harga_jual' => $data['harga_jual'],
            'foto' => ($data['foto'] ?? '') !== '' ? $data['foto'] : $varian->foto,
            'aktif' => $request->boolean('aktif'),
        ]);

        return back()->with('success', "Varian {$varian->nama_varian} berhasil diperbarui.");
    }

    private function resolveFoto(Request $request, string $slugSource, ?string $selectedFile): ?string
    {
        if ($request->hasFile('foto_upload')) {
            $file = $request->file('foto_upload');
            $filename = Str::slug($slugSource) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/produk'), $filename);
            return $filename;
        }

        return $selectedFile ?: null;
    }
}
