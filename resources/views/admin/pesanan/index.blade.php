@extends('layouts.app')

@section('title', 'Daftar Pesanan — Queen Cake')

@section('content')
<div class="flex-between mb-3">
    <div>
        <h1 style="margin:0; font-size:23px;">Manajemen Pesanan (Pre-Order &amp; Ready)</h1>
        <span class="text-muted">Pencatatan pesanan dari WhatsApp maupun pembelian langsung di toko.</span>
    </div>
    <a href="{{ route('admin.pesanan.create') }}" class="btn btn-primary">+ Catat Pesanan Baru</a>
</div>

<div class="card mb-3">
    <form method="GET" action="{{ route('admin.pesanan.index') }}" class="flex-between" style="justify-content:flex-start;">
        <div>
            <select name="jenis" style="width:170px;">
                <option value="">Semua Jenis</option>
                <option value="Pre-Order" {{ $jenis === 'Pre-Order' ? 'selected' : '' }}>Pre-Order</option>
                <option value="Ready Stock" {{ $jenis === 'Ready Stock' ? 'selected' : '' }}>Ready Stock</option>
            </select>
        </div>
        <div>
            <select name="status" style="width:180px;">
                <option value="">Semua Status</option>
                @foreach(['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'] as $st)
                    <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-outline">Filter</button>
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline">Reset</a>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Jenis &amp; Jadwal Ambil</th>
                    <th>Status</th>
                    <th>Total Tagihan</th>
                    <th>Sisa Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanans as $p)
                    <tr>
                        <td><strong>{{ $p->kode_pesanan }}</strong></td>
                        <td>
                            {{ $p->pelanggan->nama_pelanggan }}
                            <div class="text-muted">{{ $p->pelanggan->no_whatsapp }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $p->jenis_pesanan === 'Pre-Order' ? 'badge-blue' : 'badge-teal' }}">{{ $p->jenis_pesanan }}</span>
                            <div class="text-muted">Ambil: {{ $p->tgl_ambil->format('d/m/Y H:i') }}</div>
                        </td>
                        <td><span class="badge badge-pink">{{ $p->status_pesanan }}</span></td>
                        <td>Rp {{ number_format($p->total_tagihan, 0, ',', '.') }}</td>
                        <td>
                            @if($p->sisa_tagihan === 0)
                                <span class="badge badge-teal">Lunas</span>
                            @else
                                <strong style="color:var(--amber);">Rp {{ number_format($p->sisa_tagihan, 0, ',', '.') }}</strong>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.pesanan.show', $p) }}" class="btn btn-sm btn-primary">Detail / Pelunasan</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $pesanans->links() }}</div>
</div>
@endsection
