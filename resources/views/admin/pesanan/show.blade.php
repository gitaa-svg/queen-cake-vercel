@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan . ' — Queen Cake')

@section('content')
<div class="flex-between mb-3">
    <div>
        <h1 style="margin:0; font-size:23px;">Pesanan {{ $pesanan->kode_pesanan }}</h1>
        <span class="text-muted">Pelanggan: <strong>{{ $pesanan->pelanggan->nama_pelanggan }}</strong> ({{ $pesanan->pelanggan->no_whatsapp }})</span>
    </div>
    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline">← Daftar Pesanan</a>
</div>

<div class="grid grid-2 mb-3">
    <div class="card">
        <h3>Informasi &amp; Status Pesanan</h3>
        <p>
            Jenis: <span class="badge badge-blue">{{ $pesanan->jenis_pesanan }}</span>
            Status Saat Ini: <span class="badge badge-pink">{{ $pesanan->status_pesanan }}</span>
        </p>
        <p class="text-muted">
            Tgl Pesan: {{ $pesanan->tgl_pesan->format('d/m/Y H:i') }}<br>
            Tgl Ambil: <strong>{{ $pesanan->tgl_ambil->format('d/m/Y H:i') }}</strong><br>
            Catatan: {{ $pesanan->catatan_pesanan ?: '-' }}
        </p>

        <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}" class="flex-between" style="justify-content:flex-start;">
            @csrf
            @method('PATCH')
            <select name="status_pesanan" style="width:200px;">
                @foreach(['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'] as $st)
                    <option value="{{ $st }}" {{ $pesanan->status_pesanan === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline">Ubah Status</button>
        </form>
    </div>

    <div class="card">
        <h3>Pelunasan &amp; Pembayaran Saat Pengambilan</h3>
        <div class="grid grid-3 mb-3">
            <div>
                <div class="kpi-lbl">Total Tagihan</div>
                <div style="font-size:18px; font-weight:800;">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</div>
            </div>
            <div>
                <div class="kpi-lbl">Terbayar</div>
                <div style="font-size:18px; font-weight:800; color:var(--teal);">Rp {{ number_format($pesanan->total_terbayar, 0, ',', '.') }}</div>
            </div>
            <div>
                <div class="kpi-lbl">Sisa Tagihan</div>
                <div style="font-size:18px; font-weight:800; color:var(--amber);">Rp {{ number_format($pesanan->sisa_tagihan, 0, ',', '.') }}</div>
            </div>
        </div>

        @if($pesanan->sisa_tagihan > 0)
            <form method="POST" action="{{ route('admin.pesanan.pembayaran', $pesanan) }}">
                @csrf
                <div class="grid grid-2">
                    <div class="form-row">
                        <label>Nominal Bayar (Rp)</label>
                        <input type="number" name="jumlah_bayar" value="{{ $pesanan->sisa_tagihan }}" min="1" max="{{ $pesanan->sisa_tagihan }}" required>
                    </div>
                    <div class="form-row">
                        <label>Metode</label>
                        <select name="metode_bayar">
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer">Transfer</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <label>Catatan Pembayaran</label>
                    <input type="text" name="catatan" value="Pelunasan saat pengambilan kue">
                </div>
                <button type="submit" class="btn btn-teal">Catat Pembayaran / Lunasi</button>
            </form>
        @else
            <div class="alert alert-success" style="margin:0;">Pesanan ini sudah <strong>LUNAS</strong> seluruhnya.</div>
        @endif
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <h3>Rincian Item Kue</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kue &amp; Varian</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanan->detailPesanan as $d)
                        <tr>
                            <td>
                                <strong>{{ $d->varianKue->produkKue->nama_kue }}</strong> — {{ $d->varianKue->nama_varian }}
                                @if($d->catatan_custom)
                                    <div class="text-muted">Custom: {{ $d->catatan_custom }}</div>
                                @endif
                            </td>
                            <td>{{ $d->jumlah }} {{ $d->varianKue->produkKue->satuan }}</td>
                            <td>Rp {{ number_format($d->harga_saat_pesan, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h3>Riwayat Pembayaran</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Tahap</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanan->pembayaran as $bayar)
                        <tr>
                            <td>{{ $bayar->tgl_bayar->format('d/m/Y H:i') }}</td>
                            <td>{{ $bayar->tahap_bayar }}</td>
                            <td>{{ $bayar->metode_bayar }}</td>
                            <td>Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $bayar->status_bayar === 'Lunas' ? 'badge-teal' : 'badge-amber' }}">{{ $bayar->status_bayar }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Belum ada pembayaran (pelunasan saat pengambilan kue).</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
