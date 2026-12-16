<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProduksiHarian extends Model
{
    protected $table = 'produksi_harian';
    protected $primaryKey = 'id_produksi';

    protected $fillable = [
        'id_varian',
        'tgl_produksi',
        'jumlah_diproduksi',
        'alokasi_po',
        'sisa_stok_ready',
        'metode_simpan',
        'tgl_kedaluwarsa',
        'status_batch',
    ];

    protected function casts(): array
    {
        return [
            'tgl_produksi' => 'date',
            'tgl_kedaluwarsa' => 'date',
            'jumlah_diproduksi' => 'integer',
            'alokasi_po' => 'integer',
            'sisa_stok_ready' => 'integer',
        ];
    }

    public function varianKue(): BelongsTo
    {
        return $this->belongsTo(VarianKue::class, 'id_varian', 'id_varian');
    }

    public function logStok(): HasMany
    {
        return $this->hasMany(LogStok::class, 'id_produksi', 'id_produksi');
    }

    public function getSisaHariSimpanAttribute(): int
    {
        return (int) Carbon::today()->diffInDays($this->tgl_kedaluwarsa, false);
    }

    public function getStatusKesegaranAttribute(): string
    {
        if ($this->status_batch === 'Kedaluwarsa' || $this->sisa_hari_simpan < 0) {
            return 'Melewati Batas (Risiko Jamur)';
        }

        if ($this->sisa_hari_simpan <= 1) {
            return 'Segera Kedaluwarsa';
        }

        return 'Aman';
    }
}
