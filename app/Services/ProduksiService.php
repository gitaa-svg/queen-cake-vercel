<?php

namespace App\Services;

use App\Models\LogStok;
use App\Models\ProduksiHarian;
use App\Models\VarianKue;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProduksiService
{
    public function catatProduksiHarian(array $data): ProduksiHarian
    {
        return DB::transaction(function () use ($data): ProduksiHarian {
            $varian = VarianKue::with('produkKue')->findOrFail($data['id_varian']);
            $jumlah = (int) $data['jumlah_diproduksi'];
            $alokasiPo = (int) ($data['alokasi_po'] ?? 0);

            if ($alokasiPo > $jumlah) {
                throw ValidationException::withMessages([
                    'alokasi_po' => 'Alokasi PO tidak boleh melebihi total jumlah produksi.',
                ]);
            }

            $sisaReady = $jumlah - $alokasiPo;
            $tglProd = Carbon::parse($data['tgl_produksi']);
            $metode = $data['metode_simpan'];
            $hariSimpan = $metode === 'Kulkas'
                ? (int) $varian->produkKue->daya_tahan_kulkas_hari
                : (int) $varian->produkKue->daya_tahan_ruang_hari;

            $tglExp = ! empty($data['tgl_kedaluwarsa'])
                ? Carbon::parse($data['tgl_kedaluwarsa'])
                : $tglProd->copy()->addDays($hariSimpan);

            $batch = ProduksiHarian::create([
                'id_varian' => $varian->id_varian,
                'tgl_produksi' => $tglProd->toDateString(),
                'jumlah_diproduksi' => $jumlah,
                'alokasi_po' => $alokasiPo,
                'sisa_stok_ready' => $sisaReady,
                'metode_simpan' => $metode,
                'tgl_kedaluwarsa' => $tglExp->toDateString(),
                'status_batch' => ($sisaReady === 0 && $alokasiPo === 0) ? 'Habis' : 'Tersedia',
            ]);

            // Trigger MySQL otomatis mengisi log_stok; fallback untuk SQLite saat unit test
            if (DB::connection()->getDriverName() !== 'mysql') {
                LogStok::create([
                    'id_produksi' => $batch->id_produksi,
                    'tgl_log' => now(),
                    'jenis_mutasi' => 'Masuk Produksi',
                    'jumlah_perubahan' => $jumlah,
                    'stok_ready_sebelum' => 0,
                    'stok_ready_sesudah' => $sisaReady,
                    'keterangan' => "Produksi harian batch {$tglProd->toDateString()} (PO: {$alokasiPo}, Ready: {$sisaReady})",
                ]);
            }

            return $batch->fresh(['varianKue.produkKue']);
        });
    }

    public function pindahKeKulkas(ProduksiHarian $batch): ProduksiHarian
    {
        return DB::transaction(function () use ($batch): ProduksiHarian {
            $locked = ProduksiHarian::with('varianKue.produkKue')
                ->where('id_produksi', $batch->id_produksi)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status_batch === 'Kedaluwarsa') {
                throw ValidationException::withMessages([
                    'batch' => 'Batch yang sudah kedaluwarsa tidak dapat dipindahkan ke kulkas.',
                ]);
            }

            $hariKulkas = (int) $locked->varianKue->produkKue->daya_tahan_kulkas_hari;
            $tglBaru = Carbon::parse($locked->tgl_produksi)->addDays($hariKulkas);
            if ($tglBaru->lt(Carbon::today()->addDays(3))) {
                $tglBaru = Carbon::today()->addDays($hariKulkas);
            }

            $stokReady = (int) $locked->sisa_stok_ready;
            $locked->update([
                'metode_simpan' => 'Kulkas',
                'tgl_kedaluwarsa' => $tglBaru->toDateString(),
            ]);

            LogStok::create([
                'id_produksi' => $locked->id_produksi,
                'tgl_log' => now(),
                'jenis_mutasi' => 'Pindah Kulkas',
                'jumlah_perubahan' => 0,
                'stok_ready_sebelum' => $stokReady,
                'stok_ready_sesudah' => $stokReady,
                'keterangan' => "Dipindahkan ke kulkas; batas simpan diperpanjang s.d. {$tglBaru->format('d/m/Y')}",
            ]);

            return $locked->fresh();
        });
    }

    public function tandaiKedaluwarsa(ProduksiHarian $batch, ?string $alasan = null): ProduksiHarian
    {
        return DB::transaction(function () use ($batch, $alasan): ProduksiHarian {
            $locked = ProduksiHarian::where('id_produksi', $batch->id_produksi)
                ->lockForUpdate()
                ->firstOrFail();

            $sebelum = (int) $locked->sisa_stok_ready;
            $locked->update([
                'sisa_stok_ready' => 0,
                'status_batch' => 'Kedaluwarsa',
            ]);

            LogStok::create([
                'id_produksi' => $locked->id_produksi,
                'tgl_log' => now(),
                'jenis_mutasi' => 'Kedaluwarsa',
                'jumlah_perubahan' => -$sebelum,
                'stok_ready_sebelum' => $sebelum,
                'stok_ready_sesudah' => 0,
                'keterangan' => $alasan ?: 'Melewati batas masa simpan / berjamur',
            ]);

            return $locked->fresh();
        });
    }

    public function sesuaikanStokReady(ProduksiHarian $batch, int $stokBaru, string $keterangan): ProduksiHarian
    {
        return DB::transaction(function () use ($batch, $stokBaru, $keterangan): ProduksiHarian {
            $locked = ProduksiHarian::where('id_produksi', $batch->id_produksi)
                ->lockForUpdate()
                ->firstOrFail();

            $sebelum = (int) $locked->sisa_stok_ready;
            $selisih = $stokBaru - $sebelum;

            $locked->sisa_stok_ready = max(0, $stokBaru);
            if ($locked->sisa_stok_ready === 0 && (int) $locked->alokasi_po === 0 && $locked->status_batch !== 'Kedaluwarsa') {
                $locked->status_batch = 'Habis';
            } elseif ($locked->sisa_stok_ready > 0 && $locked->status_batch === 'Habis') {
                $locked->status_batch = 'Tersedia';
            }
            $locked->save();

            LogStok::create([
                'id_produksi' => $locked->id_produksi,
                'tgl_log' => now(),
                'jenis_mutasi' => 'Penyesuaian',
                'jumlah_perubahan' => $selisih,
                'stok_ready_sebelum' => $sebelum,
                'stok_ready_sesudah' => (int) $locked->sisa_stok_ready,
                'keterangan' => $keterangan,
            ]);

            return $locked->fresh();
        });
    }

    public function jalankanCekKedaluwarsaMassal(): int
    {
        $today = Carbon::today()->toDateString();

        if (DB::connection()->getDriverName() === 'mysql') {
            $count = ProduksiHarian::where('status_batch', 'Tersedia')
                ->where('tgl_kedaluwarsa', '<', $today)
                ->count();

            DB::statement('CALL sp_tandai_batch_kedaluwarsa(?)', [$today]);

            return $count;
        }

        $overdue = ProduksiHarian::where('status_batch', 'Tersedia')
            ->where('tgl_kedaluwarsa', '<', $today)
            ->get();

        foreach ($overdue as $batch) {
            $this->tandaiKedaluwarsa($batch, 'Batch melewati batas simpan otomatis');
        }

        return $overdue->count();
    }
}
