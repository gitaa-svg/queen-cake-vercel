<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\LogStok;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\ProduksiHarian;
use App\Models\VarianKue;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananService
{
    public function buatPesanan(array $data, ?int $userId = null): Pesanan
    {
        return DB::transaction(function () use ($data, $userId): Pesanan {
            $pelanggan = Pelanggan::firstOrCreate(
                ['no_whatsapp' => trim($data['no_whatsapp'])],
                [
                    'user_id' => $userId,
                    'nama_pelanggan' => trim($data['nama_pelanggan']),
                ]
            );

            if ($pelanggan->nama_pelanggan !== trim($data['nama_pelanggan']) || ($userId && ! $pelanggan->user_id)) {
                $pelanggan->update([
                    'nama_pelanggan' => trim($data['nama_pelanggan']),
                    'user_id' => $pelanggan->user_id ?? $userId,
                ]);
            }

            $jenis = $data['jenis_pesanan'];
            $now = Carbon::now();
            $tglAmbil = $jenis === 'Ready Stock' && empty($data['tgl_ambil'])
                ? $now
                : Carbon::parse($data['tgl_ambil']);

            $kode = $this->generateKodePesanan();

            $pesanan = Pesanan::create([
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'kode_pesanan' => $kode,
                'jenis_pesanan' => $jenis,
                'tgl_pesan' => $now,
                'tgl_ambil' => $tglAmbil,
                'status_pesanan' => $jenis === 'Ready Stock' ? 'Siap Diambil' : 'Menunggu',
                'catatan_pesanan' => $data['catatan_pesanan'] ?? null,
            ]);

            $totalTagihan = 0;

            foreach ($data['items'] as $item) {
                $qty = (int) $item['jumlah'];
                if ($qty <= 0) {
                    continue;
                }

                /** @var VarianKue $varian */
                $varian = VarianKue::with('produkKue')->findOrFail($item['id_varian']);
                $hargaSaatPesan = isset($item['harga_kustom']) && $item['harga_kustom'] !== null && $item['harga_kustom'] !== ''
                    ? (int) $item['harga_kustom']
                    : (int) $varian->harga_jual;

                if ($jenis === 'Ready Stock') {
                    $this->alokasiStokReady($varian, $qty, $pesanan->kode_pesanan);
                }

                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_varian' => $varian->id_varian,
                    'jumlah' => $qty,
                    'harga_saat_pesan' => $hargaSaatPesan,
                    'catatan_custom' => $item['catatan_custom'] ?? null,
                ]);

                $totalTagihan += $qty * $hargaSaatPesan;
            }

            if ($totalTagihan <= 0) {
                throw ValidationException::withMessages([
                    'items' => 'Minimal harus memilih 1 item kue dengan jumlah lebih dari 0.',
                ]);
            }

            $dp = (int) ($data['dp_bayar'] ?? 0);
            $bayarLangsung = (bool) ($data['bayar_langsung'] ?? false);

            if ($jenis === 'Ready Stock' && $bayarLangsung) {
                Pembayaran::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'tgl_bayar' => $now,
                    'tahap_bayar' => 'Lunas Langsung',
                    'metode_bayar' => $data['metode_bayar'] ?? 'Tunai',
                    'jumlah_bayar' => $totalTagihan,
                    'status_bayar' => 'Lunas',
                    'catatan' => 'Pembayaran langsung stok ready',
                ]);
                $pesanan->update(['status_pesanan' => 'Selesai']);
            } elseif ($dp > 0) {
                $isLunas = $dp >= $totalTagihan;
                Pembayaran::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'tgl_bayar' => $now,
                    'tahap_bayar' => $isLunas ? 'Lunas Langsung' : 'DP',
                    'metode_bayar' => $data['metode_bayar'] ?? 'Transfer',
                    'jumlah_bayar' => min($dp, $totalTagihan),
                    'status_bayar' => $isLunas ? 'Lunas' : 'Belum Lunas',
                    'catatan' => $isLunas ? 'Dibayar penuh saat pesan' : 'Uang muka (DP) pesanan',
                ]);

                if ($isLunas) {
                    $pesanan->update(['status_pesanan' => 'Selesai']);
                }
            }

            return $pesanan->fresh(['pelanggan', 'detailPesanan.varianKue.produkKue', 'pembayaran']);
        });
    }

    public function ubahStatus(Pesanan $pesanan, string $statusBaru): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $statusBaru): Pesanan {
            $pesanan->update(['status_pesanan' => $statusBaru]);
            return $pesanan->fresh();
        });
    }

    private function alokasiStokReady(VarianKue $varian, int $qtyDibutuhkan, string $kodePesanan): void
    {
        $batches = ProduksiHarian::query()
            ->where('id_varian', $varian->id_varian)
            ->where('status_batch', 'Tersedia')
            ->where('sisa_stok_ready', '>', 0)
            ->orderBy('tgl_kedaluwarsa')
            ->lockForUpdate()
            ->get();

        $totalReady = (int) $batches->sum('sisa_stok_ready');
        if ($totalReady < $qtyDibutuhkan) {
            throw ValidationException::withMessages([
                'items' => "Stok ready {$varian->produkKue->nama_kue} ({$varian->nama_varian}) tersisa {$totalReady}, tidak cukup untuk {$qtyDibutuhkan}. Silakan alihkan ke Pre-Order (PO).",
            ]);
        }

        $sisaPermintaan = $qtyDibutuhkan;
        foreach ($batches as $batch) {
            if ($sisaPermintaan <= 0) {
                break;
            }

            $ambil = min($sisaPermintaan, (int) $batch->sisa_stok_ready);
            $sebelum = (int) $batch->sisa_stok_ready;
            $sesudah = $sebelum - $ambil;

            $batch->sisa_stok_ready = $sesudah;
            if ($sesudah === 0 && (int) $batch->alokasi_po === 0) {
                $batch->status_batch = 'Habis';
            }
            $batch->save();

            LogStok::create([
                'id_produksi' => $batch->id_produksi,
                'tgl_log' => now(),
                'jenis_mutasi' => 'Keluar Ready',
                'jumlah_perubahan' => -$ambil,
                'stok_ready_sebelum' => $sebelum,
                'stok_ready_sesudah' => $sesudah,
                'keterangan' => "Penjualan Ready Stock ({$kodePesanan})",
            ]);

            $sisaPermintaan -= $ambil;
        }
    }

    private function generateKodePesanan(): string
    {
        $prefix = 'QC-' . Carbon::today()->format('Ymd') . '-';
        $last = Pesanan::where('kode_pesanan', 'like', $prefix . '%')
            ->orderByDesc('id_pesanan')
            ->lockForUpdate()
            ->first();

        $nextNum = $last ? ((int) substr($last->kode_pesanan, -3)) + 1 : 1;

        return $prefix . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
    }
}
