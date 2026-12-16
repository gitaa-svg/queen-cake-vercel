@extends('layouts.app')

@section('title', 'Dashboard Operasional — Queen Cake')

@push('styles')
<style>
    body {
        background: #FFF8FA;
        color: #3B1A26;
    }
    .qc-dash-header {
        background: linear-gradient(135deg, #FCE7EE 0%, #FFF0F5 100%);
        border: 1px solid #F5CEDB;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 22px;
        box-shadow: 0 8px 24px -8px rgba(90, 35, 56, 0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .qc-dash-title {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 800;
        color: #5A2338;
        letter-spacing: -0.2px;
    }
    .qc-dash-sub {
        margin: 0;
        font-size: 13.5px;
        color: #7A5261;
    }
    .qc-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .qc-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 40px;
        padding: 0 16px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        border: 1px solid transparent;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .qc-btn:hover { text-decoration: none; transform: translateY(-1px); }
    .qc-btn-rose {
        background: #D94E78;
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(217, 78, 120, 0.22);
    }
    .qc-btn-rose:hover { background: #BE3B63; color: #FFFFFF; }
    .qc-btn-rose-soft {
        background: #FFFFFF;
        color: #5A2338;
        border-color: #F5CEDB;
    }
    .qc-btn-rose-soft:hover { background: #FCE7EE; color: #5A2338; border-color: #D94E78; }
    .qc-btn-panel {
        height: 34px;
        padding: 0 13px;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 600;
        background: #ffffff;
        color: #334155;
        border: 1px solid #e5d4dc;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .qc-btn-panel:hover {
        background: #fdf2f8;
        border-color: #f9a8d4;
        color: #be185d;
        text-decoration: none;
    }
    .qc-btn-panel-amber {
        background: #fffbeb;
        color: #b45309;
        border-color: #fde68a;
    }
    .qc-btn-panel-amber:hover {
        background: #fef3c7;
        border-color: #fcd34d;
        color: #92400e;
    }
    .qc-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(225px, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }
    .qc-kpi-card {
        background: #FFFFFF;
        border: 1px solid #F7DCE3;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 8px 22px -8px rgba(90, 35, 56, 0.08);
        position: relative;
        overflow: hidden;
    }
    .qc-kpi-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: #F5CEDB;
    }
    .qc-kpi-card.is-rose::before { background: #D94E78; }
    .qc-kpi-card.is-sage::before { background: #1E7E48; }
    .qc-kpi-card.is-amber::before { background: #d97706; }
    .qc-kpi-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #7A5261;
        margin-bottom: 8px;
    }
    .qc-kpi-value {
        font-size: 27px;
        font-weight: 800;
        line-height: 1.2;
        color: #5A2338;
        font-variant-numeric: tabular-nums;
        margin-bottom: 6px;
    }
    .qc-kpi-value.accent-rose { color: #D94E78; }
    .qc-kpi-value.accent-sage { color: #1E7E48; }
    .qc-kpi-value.accent-amber { color: #9C6214; }
    .qc-kpi-note {
        font-size: 12.5px;
        color: #7A5261;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .qc-panel-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(460px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    .qc-panel {
        background: #FFFFFF;
        border: 1px solid #F7DCE3;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 8px 24px -8px rgba(90, 35, 56, 0.08);
    }
    .qc-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
        padding-bottom: 12px;
        border-bottom: 1px solid #FAEAEE;
    }
    .qc-panel-title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #5A2338;
    }
    .qc-panel-sub {
        font-size: 12.5px;
        color: #7A5261;
        margin-top: 2px;
    }
    .qc-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .qc-table th {
        background: #FDF2F6;
        color: #5A2338;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 10px 10px;
        border-bottom: 1px solid #F7DCE3;
        white-space: nowrap;
    }
    .qc-table td {
        padding: 11px 10px;
        border-bottom: 1px solid #FAEAEE;
        vertical-align: middle;
        color: #3B1A26;
    }
    .qc-table tbody tr:last-child td {
        border-bottom: none;
    }
    .qc-table tbody tr:hover {
        background: #FFF8FA;
    }
    .qc-num {
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .qc-thumb-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .qc-thumb {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #F7DCE3;
        background: #FCE7EE;
        flex-shrink: 0;
        display: block;
    }
    .qc-cake-name {
        font-weight: 600;
        color: #3B1A26;
        line-height: 1.3;
    }
    .qc-cake-var {
        font-size: 12px;
        color: #7A5261;
        line-height: 1.3;
        margin-top: 2px;
    }
    .qc-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
        border: 1px solid transparent;
        font-variant-numeric: tabular-nums;
    }
    .qc-badge-rose {
        background: #FCE7EE;
        color: #B8325C;
        border-color: #F5CEDB;
    }
    .qc-badge-sage {
        background: #E6F6EC;
        color: #1E7E48;
        border-color: #CBEBD7;
    }
    .qc-badge-amber {
        background: #FEF5E2;
        color: #9C6214;
        border-color: #F6E0B5;
    }
    .qc-badge-warn {
        background: #FCE7EE;
        color: #B8325C;
        border-color: #F5CEDB;
    }
    .qc-badge-neutral {
        background: #FDF2F6;
        color: #5A2338;
        border-color: #F7DCE3;
    }
    @media (max-width: 640px) {
        .qc-panel-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="qc-dash-header">
    <div>
        <h1 class="qc-dash-title">Dashboard Operasional Queen Cake</h1>
        <p class="qc-dash-sub">Ringkasan pesanan aktif, jadwal produksi PO, kesegaran stok ready, dan pemasukan harian.</p>
    </div>
    <div class="qc-header-actions">
        <a href="{{ route('admin.pesanan.create') }}" class="qc-btn qc-btn-rose">+ Catat Pesanan</a>
        <a href="{{ route('admin.produksi.index') }}" class="qc-btn qc-btn-rose-soft">+ Catat Produksi Harian</a>
    </div>
</div>

<div class="qc-kpi-grid">
    <div class="qc-kpi-card">
        <div class="qc-kpi-label">Pesanan Aktif</div>
        <div class="qc-kpi-value">{{ $pesananAktifCount }}</div>
        <div class="qc-kpi-note">Menunggu, diproses &amp; siap ambil</div>
    </div>
    <div class="qc-kpi-card is-rose">
        <div class="qc-kpi-label">Siap Diambil</div>
        <div class="qc-kpi-value accent-rose">{{ $siapDiambilCount }}</div>
        <div class="qc-kpi-note">Menunggu pengambilan &amp; pelunasan</div>
    </div>
    <div class="qc-kpi-card is-sage">
        <div class="qc-kpi-label">Total Stok Ready</div>
        <div class="qc-kpi-value accent-sage">{{ $totalStokReady }}</div>
        <div class="qc-kpi-note">Total kue siap jual hari ini</div>
    </div>
    <div class="qc-kpi-card is-amber">
        <div class="qc-kpi-label">Pemasukan Hari Ini</div>
        <div class="qc-kpi-value accent-amber">Rp {{ number_format($pemasukanHariIni, 0, ',', '.') }}</div>
        <div class="qc-kpi-note">Akumulasi DP &amp; pelunasan masuk</div>
    </div>
</div>

<div class="qc-panel-grid">
    <div class="qc-panel">
        <div class="qc-panel-head">
            <div>
                <h3 class="qc-panel-title">Kebutuhan Produksi PO</h3>
                <div class="qc-panel-sub">Rekap kue pesanan pre-order sesuai jadwal ambil</div>
            </div>
            <a href="{{ route('admin.produksi.index') }}" class="qc-btn-panel">Kelola Produksi</a>
        </div>
        <div class="table-wrap">
            <table class="qc-table">
                <thead>
                    <tr>
                        <th>Tgl Ambil</th>
                        <th>Kue &amp; Varian</th>
                        <th class="text-right">Qty PO</th>
                        <th class="text-right">Jml Order</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kebutuhanPo as $po)
                        @php
                            $fotoPo = $varianFotoMap[$po->id_varian] ?? asset('images/placeholder-kue.svg');
                        @endphp
                        <tr>
                            <td class="qc-num">
                                <strong>{{ \Carbon\Carbon::parse($po->tgl_target_ambil)->format('d/m/Y') }}</strong>
                            </td>
                            <td>
                                <div class="qc-thumb-wrap">
                                    <img src="{{ $fotoPo }}"
                                         alt="{{ $po->nama_kue }}"
                                         onerror="this.onerror=null;this.src='{{ asset('images/placeholder-kue.svg') }}';"
                                         class="qc-thumb">
                                    <div>
                                        <div class="qc-cake-name">{{ $po->nama_kue }}</div>
                                        @if($po->nama_varian !== $po->nama_kue)
                                            <div class="qc-cake-var">{{ $po->nama_varian }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="text-right">
                                <span class="qc-badge qc-badge-rose">{{ $po->total_qty_po }} {{ $po->satuan }}</span>
                            </td>
                            <td class="text-right qc-num text-muted">{{ $po->jumlah_pesanan_po }} order</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Tidak ada antrean PO yang perlu diproduksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="qc-panel">
        <div class="qc-panel-head">
            <div>
                <h3 class="qc-panel-title">Stok Ready &amp; Masa Simpan</h3>
                <div class="qc-panel-sub">Pantauan stok siap jual dan batas kesegaran kue</div>
            </div>
            <form method="POST" action="{{ route('admin.produksi.cek-kedaluwarsa') }}" style="margin:0;">
                @csrf
                <button type="submit" class="qc-btn-panel qc-btn-panel-amber">Cek Kedaluwarsa Massal</button>
            </form>
        </div>
        <div class="table-wrap">
            <table class="qc-table">
                <thead>
                    <tr>
                        <th>Kue &amp; Varian</th>
                        <th class="text-right">Sisa Ready</th>
                        <th>Penyimpanan</th>
                        <th class="text-right">Kesegaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokReadyAktif as $st)
                        @php
                            $fotoReady = $varianFotoMap[$st->id_varian] ?? asset('images/placeholder-kue.svg');
                        @endphp
                        <tr>
                            <td>
                                <div class="qc-thumb-wrap">
                                    <img src="{{ $fotoReady }}"
                                         alt="{{ $st->nama_kue }}"
                                         onerror="this.onerror=null;this.src='{{ asset('images/placeholder-kue.svg') }}';"
                                         class="qc-thumb">
                                    <div>
                                        <div class="qc-cake-name">{{ $st->nama_kue }}</div>
                                        @if($st->nama_varian !== $st->nama_kue)
                                            <div class="qc-cake-var">{{ $st->nama_varian }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="text-right qc-num">
                                <strong>{{ $st->sisa_stok_ready }}</strong> <span class="text-muted">{{ $st->satuan }}</span>
                            </td>
                            <td>
                                <div style="font-weight:600; font-size:13px;">{{ $st->metode_simpan }}</div>
                                <div class="qc-cake-var qc-num">s.d. {{ \Carbon\Carbon::parse($st->tgl_kedaluwarsa)->format('d/m/Y') }}</div>
                            </td>
                            <td class="text-right">
                                @if($st->sisa_hari_simpan < 0)
                                    <span class="qc-badge qc-badge-warn">{{ $st->status_kesegaran }}</span>
                                @elseif($st->sisa_hari_simpan <= 1)
                                    <span class="qc-badge qc-badge-amber">Segera Kedaluwarsa ({{ $st->sisa_hari_simpan }} hr)</span>
                                @else
                                    <span class="qc-badge qc-badge-sage">Aman ({{ $st->sisa_hari_simpan }} hr)</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Belum ada stok ready aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="qc-panel-grid" style="margin-bottom:0;">
    <div class="qc-panel">
        <div class="qc-panel-head">
            <div>
                <h3 class="qc-panel-title">Pesanan Aktif</h3>
                <div class="qc-panel-sub">Daftar order berjalan dan sisa tagihan pelunasan</div>
            </div>
            <a href="{{ route('admin.pesanan.index') }}" class="qc-btn-panel">Semua Pesanan</a>
        </div>
        <div class="table-wrap">
            <table class="qc-table">
                <thead>
                    <tr>
                        <th>Kode &amp; Pelanggan</th>
                        <th>Jadwal Ambil</th>
                        <th>Status</th>
                        <th class="text-right">Sisa Tagihan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ringkasanPesanan as $p)
                        <tr>
                            <td>
                                <a href="{{ route('admin.pesanan.show', $p->id_pesanan) }}" style="font-weight:700; color:#D94E78;">{{ $p->kode_pesanan }}</a>
                                <div class="qc-cake-var">{{ $p->nama_pelanggan }} • {{ $p->jenis_pesanan }}</div>
                            </td>
                            <td class="qc-num">{{ \Carbon\Carbon::parse($p->tgl_ambil)->format('d/m/Y H:i') }}</td>
                            <td><span class="qc-badge qc-badge-rose">{{ $p->status_pesanan }}</span></td>
                            <td class="text-right qc-num">
                                @if($p->sisa_tagihan > 0)
                                    <strong>Rp {{ number_format($p->sisa_tagihan, 0, ',', '.') }}</strong>
                                    <div class="qc-cake-var">{{ $p->status_pembayaran_ringkas }}</div>
                                @else
                                    <span class="qc-badge qc-badge-sage">Lunas</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Tidak ada pesanan aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="qc-panel">
        <div class="qc-panel-head">
            <div>
                <h3 class="qc-panel-title">Log Mutasi Stok Terbaru</h3>
                <div class="qc-panel-sub">Riwayat produksi masuk, penjualan, dan penyesuaian stok</div>
            </div>
            <a href="{{ route('admin.produksi.index') }}" class="qc-btn-panel">Lihat Semua Log</a>
        </div>
        <div class="table-wrap">
            <table class="qc-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Kue &amp; Keterangan</th>
                        <th>Mutasi</th>
                        <th class="text-right">Perubahan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logTerbaru as $log)
                        <tr>
                            <td class="qc-num">{{ $log->tgl_log->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="qc-cake-name">{{ $log->produksiHarian->varianKue->produkKue->nama_kue }}</div>
                                <div class="qc-cake-var">{{ $log->keterangan }}</div>
                            </td>
                            <td><span class="qc-badge qc-badge-neutral">{{ $log->jenis_mutasi }}</span></td>
                            <td class="text-right qc-num">
                                <strong>{{ $log->jumlah_perubahan > 0 ? '+' . $log->jumlah_perubahan : $log->jumlah_perubahan }}</strong>
                                <div class="qc-cake-var">Ready: {{ $log->stok_ready_sebelum }} → {{ $log->stok_ready_sesudah }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Belum ada log mutasi stok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
