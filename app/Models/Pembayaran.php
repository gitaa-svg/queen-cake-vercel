<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_pesanan',
        'tgl_bayar',
        'tahap_bayar',
        'metode_bayar',
        'jumlah_bayar',
        'status_bayar',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_bayar' => 'datetime',
            'jumlah_bayar' => 'integer',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
