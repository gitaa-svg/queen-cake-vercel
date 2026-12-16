@extends('layouts.app')

@section('title', 'Katalog Kue & Pemesanan — Queen Cake')

@section('content')
<div class="card mb-3" style="background:linear-gradient(135deg,#FCE7EE 0%,#FFF0F5 100%); border-color:#F5CEDB;">
    <div class="flex-between">
        <div style="flex:1; min-width:260px;">
            <h1 style="margin:0 0 6px; font-size:24px; font-weight:800; color:#5A2338;">Queen Cake — Katalog Kue &amp; Pemesanan</h1>
            <p class="text-muted" style="margin:0; color:#7A5261;">
                Diproduksi setiap hari tanpa bahan pengawet (daya tahan 2–3 hari suhu ruang, ±1 minggu di kulkas).
                Pemesanan dapat dilakukan secara <strong style="color:#5A2338;">Pre-Order</strong> maupun <strong style="color:#5A2338;">Ready Stock</strong> harian, dengan pelunasan saat pengambilan kue.
            </p>
        </div>
        <a href="{{ route('pesanan.lacak') }}" class="btn btn-outline" style="white-space:nowrap;">Lacak Kode Pesanan</a>
    </div>
</div>

<div class="grid" style="grid-template-columns: 1.45fr 1fr; align-items:start;">
    <div>
        @foreach($kategoris as $kat)
            <div class="card mb-3">
                <div class="flex-between mb-3" style="justify-content:flex-start;">
                    <img src="{{ $kat->foto_url }}"
                         alt="{{ $kat->nama_kategori }}"
                         onerror="this.onerror=null;this.src='{{ asset('images/placeholder-kue.svg') }}';"
                         style="width:54px; height:54px; object-fit:cover; border-radius:10px; border:1px solid #F7DCE3; flex-shrink:0;">
                    <div>
                        <h3 style="margin:0; color:#5A2338;">{{ $kat->nama_kategori }}</h3>
                        <span class="text-muted">{{ $kat->deskripsi }}</span>
                    </div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Kue &amp; Varian</th>
                                <th>Satuan</th>
                                <th style="white-space:nowrap;">Harga</th>
                                <th>Stok Ready Hari Ini</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kat->produkKue as $produk)
                                @foreach($produk->varianKue as $varian)
                                    @php $ready = (int) ($stokPerVarian[$varian->id_varian] ?? 0); @endphp
                                    <tr>
                                        <td style="width:76px;">
                                            <img src="{{ $varian->foto_url }}"
                                                 alt="{{ $produk->nama_kue }} - {{ $varian->nama_varian }}"
                                                 onerror="this.onerror=null;this.src='{{ asset('images/placeholder-kue.svg') }}';"
                                                 style="width:64px; height:64px; object-fit:cover; border-radius:10px; border:1px solid #F7DCE3; display:block;">
                                        </td>
                                        <td>
                                            <strong style="color:#3B1A26;">{{ $produk->nama_kue }}</strong>@if($varian->nama_varian !== $produk->nama_kue) — <span style="color:#5A2338;">{{ $varian->nama_varian }}</span>@endif
                                            @if($varian->keterangan_ukuran)
                                                <div class="text-muted">{{ $varian->keterangan_ukuran }}</div>
                                            @endif
                                            <div class="text-muted">Simpan: {{ $produk->daya_tahan_ruang_hari }} hr ruang / {{ $produk->daya_tahan_kulkas_hari }} hr kulkas</div>
                                        </td>
                                        <td style="white-space:nowrap; color:#3B1A26;">{{ $produk->satuan }}</td>
                                        <td style="white-space:nowrap; font-variant-numeric:tabular-nums;">
                                            <strong style="color:#5A2338;">Rp {{ number_format($varian->harga_jual, 0, ',', '.') }}</strong>
                                        </td>
                                        <td>
                                            @if($ready > 0)
                                                <span class="badge badge-teal">Ready: {{ $ready }} {{ $produk->satuan }}</span>
                                            @elseif($produk->bisa_ready_harian)
                                                <span class="badge badge-amber">Habis / Bisa PO</span>
                                            @else
                                                <span class="badge badge-blue">Khusus Pre-Order</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card" style="position:sticky; top:76px;">
        <h3 style="color:#5A2338;">Ajukan Pesanan Baru</h3>
        <p class="text-muted">Pesanan akan tercatat ke sistem Queen Cake untuk diproses Pemilik/Admin.</p>

        <form method="POST" action="{{ route('katalog.pesan') }}" id="form-pesan-katalog">
            @csrf
            <div class="form-row">
                <label for="nama_pelanggan">Nama Pemesan</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan"
                    value="{{ old('nama_pelanggan', auth()->user()->name ?? '') }}" required>
            </div>
            <div class="form-row">
                <label for="no_whatsapp">Nomor WhatsApp</label>
                <input type="text" id="no_whatsapp" name="no_whatsapp"
                    value="{{ old('no_whatsapp', auth()->user()->no_whatsapp ?? '') }}" placeholder="08xxxxxxxxxx" required>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label for="jenis_pesanan">Jenis Pesanan</label>
                    <select id="jenis_pesanan" name="jenis_pesanan">
                        <option value="Pre-Order" {{ old('jenis_pesanan') === 'Pre-Order' ? 'selected' : '' }}>Pre-Order (PO)</option>
                        <option value="Ready Stock" {{ old('jenis_pesanan') === 'Ready Stock' ? 'selected' : '' }}>Ready Stock</option>
                    </select>
                </div>
                <div class="form-row">
                    <label for="tgl_ambil">Tanggal &amp; Jam Ambil</label>
                    <input type="datetime-local" id="tgl_ambil" name="tgl_ambil"
                        value="{{ old('tgl_ambil', now()->addDay()->format('Y-m-d\T10:00')) }}">
                </div>
            </div>

            <div class="form-row">
                <label>Pilih Item Kue</label>
                <div style="max-height:300px; overflow-y:auto; border:1px solid #F7DCE3; border-radius:12px; padding:8px; background:#FFFDFD;">
                    @foreach($variansAktif as $idx => $v)
                        @php $ready = (int) ($stokPerVarian[$v->id_varian] ?? 0); @endphp
                        <div style="padding:8px 4px; border-bottom:1px solid #FAEAEE;">
                            <div class="flex-between" style="gap:10px;">
                                <img src="{{ $v->foto_url }}"
                                     alt="{{ $v->nama_varian }}"
                                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-kue.svg') }}';"
                                     style="width:44px; height:44px; object-fit:cover; border-radius:8px; border:1px solid #F7DCE3; flex-shrink:0;">
                                <div style="flex:1; min-width:0;">
                                    <div style="font-size:13px; font-weight:600; color:#3B1A26;">{{ $v->produkKue->nama_kue }}@if($v->nama_varian !== $v->produkKue->nama_kue) ({{ $v->nama_varian }})@endif</div>
                                    <div class="text-muted" style="font-size:12px;">
                                        Rp {{ number_format($v->harga_jual, 0, ',', '.') }} / {{ $v->produkKue->satuan }}
                                        @if($ready > 0) • <span style="color:#1E7E48; font-weight:600;">Ready: {{ $ready }}</span> @endif
                                    </div>
                                </div>
                                <input type="hidden" name="items[{{ $idx }}][id_varian]" value="{{ $v->id_varian }}">
                                <input type="number" min="0" name="items[{{ $idx }}][jumlah]"
                                    class="qc-qty-input"
                                    data-harga="{{ (int) $v->harga_jual }}"
                                    value="{{ old("items.$idx.jumlah", 0) }}"
                                    style="width:70px; text-align:center;" title="Jumlah">
                            </div>
                            <input type="text" name="items[{{ $idx }}][catatan_custom]"
                                value="{{ old("items.$idx.catatan_custom") }}"
                                placeholder="Catatan (misal: tulisan ucapan / rasa)"
                                style="margin-top:6px; font-size:12px; padding:5px 8px;">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="form-row">
                <label for="catatan_pesanan">Catatan Tambahan</label>
                <textarea id="catatan_pesanan" name="catatan_pesanan" rows="2" placeholder="Catatan umum untuk pesanan Anda">{{ old('catatan_pesanan') }}</textarea>
            </div>

            <div style="background:#FFF8FA; border:1px solid #F7DCE3; border-radius:12px; padding:12px 14px; margin-bottom:14px;">
                <div class="flex-between" style="font-size:13px; color:#7A5261; margin-bottom:4px;">
                    <span>Jumlah Item Dipilih</span>
                    <strong id="qc-total-qty" style="color:#5A2338; font-variant-numeric:tabular-nums;">0 item</strong>
                </div>
                <div class="flex-between" style="font-size:15px; color:#5A2338;">
                    <strong>Estimasi Total Harga</strong>
                    <strong id="qc-total-harga" style="font-size:18px; color:#D94E78; font-variant-numeric:tabular-nums;">Rp 0</strong>
                </div>
                <div style="font-size:11.5px; color:#7A5261; margin-top:4px;">
                    Pelunasan dilakukan saat pengambilan kue.
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; height:44px;">Kirim Pesanan</button>
        </form>
    </div>
</div>

<div class="card mt-3">
    <div class="flex-between mb-3">
        <div>
            <h3 style="margin:0; color:#5A2338;">Galeri Kreasi Kue Queen Cake</h3>
            <span class="text-muted">Dokumentasi produk kue ulang tahun, donat, brownies, dan jajanan harian Queen Cake.</span>
        </div>
    </div>
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(175px, 1fr)); gap:14px;">
        @foreach($galeriFoto as $item)
            <div style="border:1px solid #F7DCE3; border-radius:12px; overflow:hidden; background:#FFFFFF; box-shadow:0 4px 14px -6px rgba(90, 35, 56, .08);">
                <img src="{{ asset('images/produk/' . $item['file']) }}"
                     alt="{{ $item['judul'] }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-kue.svg') }}';"
                     style="width:100%; aspect-ratio:4/3; object-fit:cover; display:block;">
                <div style="padding:9px 11px; font-size:12.5px; font-weight:600; color:#3B1A26;">
                    {{ $item['judul'] }}
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    (function () {
        const qtyInputs = document.querySelectorAll('.qc-qty-input');
        const totalQtyEl = document.getElementById('qc-total-qty');
        const totalHargaEl = document.getElementById('qc-total-harga');

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
        }

        function hitungEstimasi() {
            let totalQty = 0;
            let totalHarga = 0;

            qtyInputs.forEach(function (input) {
                const qty = Math.max(0, parseInt(input.value || '0', 10) || 0);
                const harga = parseInt(input.dataset.harga || '0', 10) || 0;
                totalQty += qty;
                totalHarga += qty * harga;
            });

            if (totalQtyEl) {
                totalQtyEl.textContent = totalQty + ' item';
            }
            if (totalHargaEl) {
                totalHargaEl.textContent = formatRupiah(totalHarga);
            }
        }

        qtyInputs.forEach(function (input) {
            input.addEventListener('input', hitungEstimasi);
            input.addEventListener('change', hitungEstimasi);
        });

        hitungEstimasi();
    })();
</script>
@endsection
