<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_pesanan',
        'id_varian',
        'jumlah',
        'harga_saat_pesan',
        'catatan_custom',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_saat_pesan' => 'integer',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function varianKue(): BelongsTo
    {
        return $this->belongsTo(VarianKue::class, 'id_varian', 'id_varian');
    }

    public function getSubtotalAttribute(): int
    {
        return $this->jumlah * $this->harga_saat_pesan;
    }
}
