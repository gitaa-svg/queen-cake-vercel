<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogStok extends Model
{
    protected $table = 'log_stok';
    protected $primaryKey = 'id_log';

    protected $fillable = [
        'id_produksi',
        'tgl_log',
        'jenis_mutasi',
        'jumlah_perubahan',
        'stok_ready_sebelum',
        'stok_ready_sesudah',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_log' => 'datetime',
            'jumlah_perubahan' => 'integer',
            'stok_ready_sebelum' => 'integer',
            'stok_ready_sesudah' => 'integer',
        ];
    }

    public function produksiHarian(): BelongsTo
    {
        return $this->belongsTo(ProduksiHarian::class, 'id_produksi', 'id_produksi');
    }
}
