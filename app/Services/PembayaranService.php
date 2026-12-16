<?php

namespace App\Services;

use App\Models\LogStok;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\ProduksiHarian;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembayaranService
{
    public function catatPembayaran(Pesanan $pesanan, array $data): Pembayaran
    {
        return DB::transaction(function () use ($pesanan, $data): Pembayaran {
            $pesanan->loadMissing(['detailPesanan', 'pembayaran']);

            $totalTagihan = $pesanan->total_tagihan;
            $sudahBayar = $pesanan->total_terbayar;
            $sisaTagihan = max(0, $totalTagihan - $sudahBayar);

            if ($sisaTagihan <= 0) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Pesanan ini sudah lunas seluruhnya.',
                ]);
            }

            $nominal = (int) $data['jumlah_bayar'];
            if ($nominal <= 0) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Nominal pembayaran harus lebih dari Rp 0.',
                ]);
            }

            if ($nominal > $sisaTagihan) {
                $nominal = $sisaTagihan;
            }

            $totalBaru = $sudahBayar + $nominal;
            $isLunas = $totalBaru >= $totalTagihan;

            $tahap = $sudahBayar > 0
                ? ($isLunas ? 'Pelunasan' : 'DP')
                : ($isLunas ? 'Lunas Langsung' : 'DP');

            $pembayaran = Pembayaran::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'tgl_bayar' => now(),
                'tahap_bayar' => $tahap,
                'metode_bayar' => $data['metode_bayar'],
                'jumlah_bayar' => $nominal,
                'status_bayar' => $isLunas ? 'Lunas' : 'Belum Lunas',
                'catatan' => $data['catatan'] ?? ($isLunas ? 'Pelunasan saat pengambilan kue' : 'Pembayaran bertahap'),
            ]);

            if ($isLunas) {
                $pesanan->update(['status_pesanan' => 'Selesai']);

                if ($pesanan->jenis_pesanan === 'Pre-Order') {
                    $this->kurangiAlokasiPo($pesanan);
                }
            }

            return $pembayaran;
        });
    }

    private function kurangiAlokasiPo(Pesanan $pesanan): void
    {
        foreach ($pesanan->detailPesanan as $detail) {
            $sisa = (int) $detail->jumlah;
            $batches = ProduksiHarian::query()
                ->where('id_varian', $detail->id_varian)
                ->where('alokasi_po', '>', 0)
                ->orderBy('tgl_produksi')
                ->lockForUpdate()
                ->get();

            foreach ($batches as $batch) {
                if ($sisa <= 0) {
                    break;
                }
                $ambil = min($sisa, (int) $batch->alokasi_po);
                $batch->alokasi_po -= $ambil;
                if ((int) $batch->alokasi_po === 0 && (int) $batch->sisa_stok_ready === 0 && $batch->status_batch !== 'Kedaluwarsa') {
                    $batch->status_batch = 'Habis';
                }
                $batch->save();

                LogStok::create([
                    'id_produksi' => $batch->id_produksi,
                    'tgl_log' => now(),
                    'jenis_mutasi' => 'Keluar PO',
                    'jumlah_perubahan' => -$ambil,
                    'stok_ready_sebelum' => (int) $batch->sisa_stok_ready,
                    'stok_ready_sesudah' => (int) $batch->sisa_stok_ready,
                    'keterangan' => "Penyerahan & pelunasan PO ({$pesanan->kode_pesanan})",
                ]);

                $sisa -= $ambil;
            }
        }
    }
}
