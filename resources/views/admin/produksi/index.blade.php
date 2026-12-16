@extends('layouts.app')

@section('title', 'Produksi Harian, Masa Simpan & Log Stok — Queen Cake')

@section('content')
<div class="flex-between mb-3">
    <div>
        <h1 style="margin:0; font-size:23px;">Produksi Harian, Masa Simpan &amp; Log Stok</h1>
        <span class="text-muted">Produksi tanpa pengawet (2–3 hari suhu ruang, 7+ hari kulkas), alokasi PO, stok ready &amp; audit mutasi.</span>
    </div>
    <form method="POST" action="{{ route('admin.produksi.cek-kedaluwarsa') }}">
        @csrf
        <button type="submit" class="btn btn-amber">Jalankan Stored Procedure Cek Kedaluwarsa</button>
    </form>
</div>

<div class="grid grid-2 mb-3">
    <div class="card">
        <h3>+ Catat Batch Produksi Harian</h3>
        <form method="POST" action="{{ route('admin.produksi.store') }}">
            @csrf
            <div class="form-row">
                <label>Produk &amp; Varian</label>
                <select name="id_varian" required>
                    @foreach($varians as $v)
                        <option value="{{ $v->id_varian }}">
                            {{ $v->produkKue->nama_kue }} — {{ $v->nama_varian }} (Ruang {{ $v->produkKue->daya_tahan_ruang_hari }} hr / Kulkas {{ $v->produkKue->daya_tahan_kulkas_hari }} hr)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Tanggal Produksi</label>
                    <input type="date" name="tgl_produksi" value="{{ now()->toDateString() }}" required>
                </div>
                <div class="form-row">
                    <label>Metode Simpan Awal</label>
                    <select name="metode_simpan">
                        <option value="Suhu Ruang">Suhu Ruang (2–3 hari)</option>
                        <option value="Kulkas">Kulkas (7+ hari)</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Total Diproduksi</label>
                    <input type="number" name="jumlah_diproduksi" min="1" value="20" required>
                </div>
                <div class="form-row">
                    <label>Alokasi Terikat PO</label>
                    <input type="number" name="alokasi_po" min="0" value="0" required>
                </div>
            </div>
            <div class="form-row">
                <label>Batas Kedaluwarsa (Kosongkan untuk hitung otomatis)</label>
                <input type="date" name="tgl_kedaluwarsa">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Batch Produksi</button>
        </form>
    </div>

    <div class="card">
        <h3>Rekap Kebutuhan Produksi PO (dari Order Aktif)</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tgl Ambil</th>
                        <th>Kue &amp; Varian</th>
                        <th>Qty PO</th>
                        <th>Order</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapPo as $po)
                        <tr>
                            <td><strong>{{ \Carbon\Carbon::parse($po->tgl_target_ambil)->format('d/m/Y') }}</strong></td>
                            <td>{{ $po->nama_kue }} — {{ $po->nama_varian }}</td>
                            <td><span class="badge badge-blue">{{ $po->total_qty_po }} {{ $po->satuan }}</span></td>
                            <td>{{ $po->jumlah_pesanan_po }} order</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Belum ada antrean PO aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-3">
    <h3>Daftar Batch Produksi Harian &amp; Status Masa Simpan</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Batch</th>
                    <th>Kue &amp; Varian</th>
                    <th>Produksi / Simpan</th>
                    <th>PO / Ready</th>
                    <th>Kesegaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($batches as $b)
                    <tr>
                        <td>#{{ $b->id_produksi }}<div class="text-muted">{{ $b->status_batch }}</div></td>
                        <td>
                            <strong>{{ $b->varianKue->produkKue->nama_kue }}</strong>
                            <div class="text-muted">{{ $b->varianKue->nama_varian }}</div>
                        </td>
                        <td>
                            {{ $b->tgl_produksi->format('d/m/Y') }}<br>
                            <span class="badge badge-slate">{{ $b->metode_simpan }}</span> s.d. {{ $b->tgl_kedaluwarsa->format('d/m/Y') }}
                        </td>
                        <td>
                            Total: {{ $b->jumlah_diproduksi }}<br>
                            PO: <strong>{{ $b->alokasi_po }}</strong> | Ready: <strong>{{ $b->sisa_stok_ready }}</strong>
                        </td>
                        <td>
                            @if($b->status_batch === 'Kedaluwarsa')
                                <span class="badge badge-red">Kedaluwarsa</span>
                            @elseif($b->status_batch === 'Habis')
                                <span class="badge badge-slate">Habis Terjual</span>
                            @elseif($b->sisa_hari_simpan < 0)
                                <span class="badge badge-red">{{ $b->status_kesegaran }}</span>
                            @elseif($b->sisa_hari_simpan <= 1)
                                <span class="badge badge-amber">{{ $b->status_kesegaran }}</span>
                            @else
                                <span class="badge badge-teal">Aman ({{ $b->sisa_hari_simpan }} hr)</span>
                            @endif
                        </td>
                        <td>
                            @if($b->status_batch !== 'Kedaluwarsa')
                                <div style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:6px;">
                                    @if($b->metode_simpan === 'Suhu Ruang')
                                        <form method="POST" action="{{ route('admin.produksi.kulkas', $b) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-teal">Pindah Kulkas (+7 hr)</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.produksi.kedaluwarsa', $b) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-danger">Tandai Jamur/Rusak</button>
                                    </form>
                                </div>
                                <form method="POST" action="{{ route('admin.produksi.sesuaikan', $b) }}" style="display:flex; gap:4px; align-items:center;">
                                    @csrf @method('PATCH')
                                    <input type="number" name="stok_baru" value="{{ $b->sisa_stok_ready }}" min="0" style="width:65px; padding:4px 6px;">
                                    <input type="text" name="keterangan" placeholder="Alasan ubah stok" required style="width:135px; padding:4px 6px;">
                                    <button type="submit" class="btn btn-sm btn-outline">Ubah</button>
                                </form>
                            @else
                                <span class="text-muted">Batch ditutup</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $batches->links() }}</div>
</div>

<div class="card">
    <h3>Audit Log Perubahan Stok (<code>log_stok</code>)</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Batch &amp; Kue</th>
                    <th>Jenis Mutasi</th>
                    <th>Perubahan</th>
                    <th>Stok Ready (Sebelum → Sesudah)</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                    <tr>
                        <td>{{ $log->tgl_log->format('d/m/Y H:i') }}</td>
                        <td>#{{ $log->id_produksi }} — {{ $log->produksiHarian->varianKue->produkKue->nama_kue }} ({{ $log->produksiHarian->varianKue->nama_varian }})</td>
                        <td><span class="badge badge-slate">{{ $log->jenis_mutasi }}</span></td>
                        <td><strong>{{ $log->jumlah_perubahan > 0 ? '+' . $log->jumlah_perubahan : $log->jumlah_perubahan }}</strong></td>
                        <td>{{ $log->stok_ready_sebelum }} → {{ $log->stok_ready_sesudah }}</td>
                        <td>{{ $log->keterangan }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
