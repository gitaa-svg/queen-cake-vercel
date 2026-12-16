@extends('layouts.app')

@section('title', 'Laporan Penjualan & Mutasi Stok — Queen Cake')

@section('content')
<div class="flex-between mb-3">
    <div>
        <h1 style="margin:0; font-size:23px;">Laporan Penjualan &amp; Mutasi Stok</h1>
        <span class="text-muted">Rekap omzet pembayaran, produk terlaris, dan pergerakan stok harian Queen Cake.</span>
    </div>
</div>

<div class="card mb-3">
    <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex-between" style="justify-content:flex-start;">
        <div>
            <label>Dari Tanggal</label>
            <input type="date" name="dari" value="{{ $dari }}">
        </div>
        <div>
            <label>Sampai Tanggal</label>
            <input type="date" name="sampai" value="{{ $sampai }}">
        </div>
        <div style="align-self:end;">
            <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
        </div>
    </form>
</div>

<div class="grid grid-3 mb-3">
    <div class="card">
        <div class="kpi-lbl">Total Pemasukan Periode</div>
        <div class="kpi-val" style="color:var(--teal);">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        <div class="text-muted">{{ $dari }} s.d. {{ $sampai }}</div>
    </div>
    <div class="card">
        <div class="kpi-lbl">Pemasukan per Metode</div>
        @forelse($perMetode as $m)
            <div class="flex-between" style="font-size:13.5px; margin-top:4px;">
                <span>{{ $m->metode_bayar }} ({{ $m->jumlah_transaksi }}x)</span>
                <strong>Rp {{ number_format($m->total, 0, ',', '.') }}</strong>
            </div>
        @empty
            <div class="text-muted">Belum ada transaksi.</div>
        @endforelse
    </div>
    <div class="card">
        <div class="kpi-lbl">Pesanan PO vs Ready</div>
        @forelse($perJenisPesanan as $j)
            <div class="flex-between" style="font-size:13.5px; margin-top:4px;">
                <span>{{ $j->jenis_pesanan }}</span>
                <strong>{{ $j->jumlah_pesanan }} pesanan</strong>
            </div>
        @empty
            <div class="text-muted">Belum ada pesanan.</div>
        @endforelse
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <h3>Produk Kue Terlaris</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kue &amp; Varian</th>
                        <th>Terjual</th>
                        <th class="text-right">Omzet</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produkTerlaris as $pt)
                        <tr>
                            <td>{{ $pt->nama_kue }} — {{ $pt->nama_varian }}</td>
                            <td>{{ $pt->total_terjual }} {{ $pt->satuan }}</td>
                            <td class="text-right"><strong>Rp {{ number_format($pt->total_omzet, 0, ',', '.') }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted">Tidak ada data penjualan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h3>Ringkasan Mutasi Stok</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Jenis Mutasi</th>
                        <th>Frekuensi</th>
                        <th class="text-right">Total Perubahan Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ringkasanMutasiStok as $ms)
                        <tr>
                            <td><span class="badge badge-slate">{{ $ms->jenis_mutasi }}</span></td>
                            <td>{{ $ms->frekuensi }}x</td>
                            <td class="text-right"><strong>{{ $ms->total_qty > 0 ? '+' . $ms->total_qty : $ms->total_qty }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted">Tidak ada log mutasi stok pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
