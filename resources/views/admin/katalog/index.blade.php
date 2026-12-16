@extends('layouts.app')

@section('title', 'Kelola Katalog Kue — Queen Cake')

@section('content')
<div class="flex-between mb-3">
    <div>
        <h1 style="margin:0; font-size:23px;">Kelola Kategori, Produk &amp; Varian Kue</h1>
        <span class="text-muted">Struktur 3NF: <code>kategori</code> (1) → <code>produk_kue</code> (1) → <code>varian_kue</code> (N).</span>
    </div>
</div>

<div class="grid grid-3 mb-3">
    <div class="card">
        <h3>+ Tambah Kategori</h3>
        <form method="POST" action="{{ route('admin.katalog.kategori.store') }}">
            @csrf
            <div class="form-row">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" required>
            </div>
            <div class="form-row">
                <label>Deskripsi</label>
                <input type="text" name="deskripsi">
            </div>
            <div class="form-row">
                <label>Foto Kategori (Opsional)</label>
                <select name="foto_pilih">
                    <option value="">-- Gunakan Placeholder --</option>
                    @foreach($daftarFoto as $file)
                        <option value="{{ $file }}">{{ $file }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Kategori</button>
        </form>
    </div>

    <div class="card">
        <h3>+ Tambah Produk &amp; Varian Awal</h3>
        <form method="POST" action="{{ route('admin.katalog.produk.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <label>Kategori</label>
                <select name="id_kategori" required>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Nama Kue</label>
                    <input type="text" name="nama_kue" required>
                </div>
                <div class="form-row">
                    <label>Satuan</label>
                    <select name="satuan">
                        <option value="pcs">pcs</option>
                        <option value="kotak">kotak</option>
                        <option value="loyang">loyang</option>
                        <option value="bento">bento</option>
                        <option value="unit">unit</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Tahan Ruang (Hari)</label>
                    <input type="number" name="daya_tahan_ruang_hari" value="2" min="1" required>
                </div>
                <div class="form-row">
                    <label>Tahan Kulkas (Hari)</label>
                    <input type="number" name="daya_tahan_kulkas_hari" value="7" min="1" required>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Nama Varian Awal</label>
                    <input type="text" name="nama_varian_awal" placeholder="Original" required>
                </div>
                <div class="form-row">
                    <label>Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual_awal" min="500" required>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Pilih Foto</label>
                    <select name="foto_pilih">
                        <option value="">-- Placeholder --</option>
                        @foreach($daftarFoto as $file)
                            <option value="{{ $file }}">{{ $file }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <label>Atau Upload Foto</label>
                    <input type="file" name="foto_upload" accept="image/*" style="padding:5px;">
                </div>
            </div>
            <div class="form-row">
                <label style="display:flex; align-items:center; gap:6px; font-weight:500;">
                    <input type="checkbox" name="bisa_ready_harian" value="1" checked style="width:auto;"> Bisa tersedia Ready Stock harian
                </label>
            </div>
            <button type="submit" class="btn btn-teal">Simpan Produk</button>
        </form>
    </div>

    <div class="card">
        <h3>+ Tambah Varian / Ukuran</h3>
        <form method="POST" action="{{ route('admin.katalog.varian.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <label>Pilih Produk Kue</label>
                <select name="id_produk" required>
                    @foreach($produks as $p)
                        <option value="{{ $p->id_produk }}">{{ $p->nama_kue }} ({{ $p->satuan }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <label>Nama Varian / Ukuran</label>
                <input type="text" name="nama_varian" placeholder="misal: Ukuran 22 cm" required>
            </div>
            <div class="form-row">
                <label>Keterangan Ukuran</label>
                <input type="text" name="keterangan_ukuran" placeholder="opsional">
            </div>
            <div class="form-row">
                <label>Harga Jual (Rp)</label>
                <input type="number" name="harga_jual" min="500" required>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Pilih Foto</label>
                    <select name="foto_pilih">
                        <option value="">-- Ikut Produk --</option>
                        @foreach($daftarFoto as $file)
                            <option value="{{ $file }}">{{ $file }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <label>Atau Upload Foto</label>
                    <input type="file" name="foto_upload" accept="image/*" style="padding:5px;">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Varian</button>
        </form>
    </div>
</div>

<div class="card">
    <h3>Daftar Produk, Foto &amp; Varian Harga</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Foto Produk</th>
                    <th>Kategori &amp; Produk Kue</th>
                    <th>Masa Simpan</th>
                    <th>Varian, Foto &amp; Edit Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produks as $p)
                    <tr>
                        <td style="width:82px;">
                            <img src="{{ $p->foto_url }}"
                                 alt="{{ $p->nama_kue }}"
                                 onerror="this.onerror=null;this.src='{{ asset('images/placeholder-kue.svg') }}';"
                                 style="width:68px; height:68px; object-fit:cover; border-radius:8px; border:1px solid var(--border); display:block;">
                        </td>
                        <td>
                            <span class="badge badge-blue">{{ $p->kategori->nama_kategori }}</span><br>
                            <strong>{{ $p->nama_kue }}</strong> ({{ $p->satuan }})
                            <div class="text-muted">{{ $p->bisa_ready_harian ? 'Bisa Ready Harian' : 'Khusus PO' }}</div>
                        </td>
                        <td>
                            {{ $p->daya_tahan_ruang_hari }} hr ruang<br>
                            {{ $p->daya_tahan_kulkas_hari }} hr kulkas
                        </td>
                        <td>
                            @foreach($p->varianKue as $v)
                                <form method="POST" action="{{ route('admin.katalog.varian.update', $v) }}" style="display:flex; gap:6px; align-items:center; margin-bottom:8px; flex-wrap:wrap;">
                                    @csrf
                                    @method('PUT')
                                    <img src="{{ $v->foto_url }}"
                                         alt="{{ $v->nama_varian }}"
                                         onerror="this.onerror=null;this.src='{{ asset('images/placeholder-kue.svg') }}';"
                                         style="width:40px; height:40px; object-fit:cover; border-radius:6px; border:1px solid var(--border); flex-shrink:0;">
                                    <input type="text" name="nama_varian" value="{{ $v->nama_varian }}" style="width:145px;">
                                    <input type="text" name="keterangan_ukuran" value="{{ $v->keterangan_ukuran }}" style="width:130px;" placeholder="Keterangan">
                                    <input type="number" name="harga_jual" value="{{ $v->harga_jual }}" style="width:95px;">
                                    <select name="foto" style="width:165px;">
                                        <option value="">-- Ikut Produk --</option>
                                        @foreach($daftarFoto as $file)
                                            <option value="{{ $file }}" {{ $v->foto === $file ? 'selected' : '' }}>{{ $file }}</option>
                                        @endforeach
                                    </select>
                                    <label style="display:flex; align-items:center; gap:4px; margin:0; font-weight:500;">
                                        <input type="checkbox" name="aktif" value="1" {{ $v->aktif ? 'checked' : '' }} style="width:auto;"> Aktif
                                    </label>
                                    <button type="submit" class="btn btn-sm btn-outline">Simpan</button>
                                </form>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
