@extends('layouts.app')

@section('title', 'Catat Pesanan Baru — Queen Cake')

@section('content')
<div class="flex-between mb-3">
    <h1 style="margin:0; font-size:23px;">Catat Pesanan Baru (WhatsApp / Walk-In)</h1>
    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline">← Kembali</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('admin.pesanan.store') }}">
        @csrf
        <div class="grid grid-4">
            <div class="form-row">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required>
            </div>
            <div class="form-row">
                <label>No. WhatsApp</label>
                <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp') }}" placeholder="08xxxxxxxxxx" required>
            </div>
            <div class="form-row">
                <label>Jenis Pesanan</label>
                <select name="jenis_pesanan">
                    <option value="Pre-Order" {{ old('jenis_pesanan') === 'Pre-Order' ? 'selected' : '' }}>Pre-Order (PO)</option>
                    <option value="Ready Stock" {{ old('jenis_pesanan') === 'Ready Stock' ? 'selected' : '' }}>Ready Stock (Ambil Langsung)</option>
                </select>
            </div>
            <div class="form-row">
                <label>Tanggal &amp; Jam Ambil</label>
                <input type="datetime-local" name="tgl_ambil" value="{{ old('tgl_ambil', now()->addDay()->format('Y-m-d\T14:00')) }}">
            </div>
        </div>

        <h3 class="mt-3">Item Pesanan</h3>
        <div class="table-wrap mb-3">
            <table>
                <thead>
                    <tr>
                        <th>Produk &amp; Varian</th>
                        <th>Harga Katalog</th>
                        <th>Stok Ready</th>
                        <th>Jumlah</th>
                        <th>Harga Kesepakatan (Opsional)</th>
                        <th>Catatan Custom</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($varians as $idx => $v)
                        @php $ready = (int) ($stokReady[$v->id_varian] ?? 0); @endphp
                        <tr>
                            <td>
                                <div style="display:flex; gap:10px; align-items:center;">
                                    <img src="{{ $v->foto_url }}"
                                         alt="{{ $v->nama_varian }}"
                                         onerror="this.onerror=null;this.src='{{ asset('images/placeholder-kue.svg') }}';"
                                         style="width:44px; height:44px; object-fit:cover; border-radius:6px; border:1px solid var(--border); flex-shrink:0;">
                                    <div>
                                        <strong>{{ $v->produkKue->nama_kue }}</strong>@if($v->nama_varian !== $v->produkKue->nama_kue) — {{ $v->nama_varian }}@endif
                                        <div class="text-muted">{{ $v->produkKue->kategori->nama_kategori }} • per {{ $v->produkKue->satuan }}</div>
                                    </div>
                                </div>
                                <input type="hidden" name="items[{{ $idx }}][id_varian]" value="{{ $v->id_varian }}">
                            </td>
                            <td>Rp {{ number_format($v->harga_jual, 0, ',', '.') }}</td>
                            <td>
                                @if($ready > 0)
                                    <span class="badge badge-teal">{{ $ready }}</span>
                                @else
                                    <span class="badge badge-slate">0</span>
                                @endif
                            </td>
                            <td>
                                <input type="number" min="0" name="items[{{ $idx }}][jumlah]" value="{{ old("items.$idx.jumlah", 0) }}" style="width:80px;">
                            </td>
                            <td>
                                <input type="number" min="500" name="items[{{ $idx }}][harga_kustom]" value="{{ old("items.$idx.harga_kustom") }}" placeholder="{{ $v->harga_jual }}" style="width:125px;">
                            </td>
                            <td>
                                <input type="text" name="items[{{ $idx }}][catatan_custom]" value="{{ old("items.$idx.catatan_custom") }}" placeholder="Ucapan / topping / rasa">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid grid-3">
            <div class="form-row">
                <label>DP Awal (Rp, opsional jika ada DP)</label>
                <input type="number" min="0" name="dp_bayar" value="{{ old('dp_bayar', 0) }}">
            </div>
            <div class="form-row">
                <label>Metode Pembayaran</label>
                <select name="metode_bayar">
                    <option value="Tunai">Tunai</option>
                    <option value="Transfer">Transfer</option>
                    <option value="QRIS">QRIS</option>
                </select>
            </div>
            <div class="form-row">
                <label>Pembayaran Langsung (Ready Stock)</label>
                <label style="display:flex; align-items:center; gap:6px; font-weight:500; margin-top:8px;">
                    <input type="checkbox" name="bayar_langsung" value="1" style="width:auto;"> Lunas langsung saat ini
                </label>
            </div>
        </div>

        <div class="form-row">
            <label>Catatan Pesanan</label>
            <textarea name="catatan_pesanan" rows="2">{{ old('catatan_pesanan') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
    </form>
</div>
@endsection
