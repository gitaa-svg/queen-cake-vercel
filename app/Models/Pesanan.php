<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'id_pelanggan',
        'kode_pesanan',
        'jenis_pesanan',
        'tgl_pesan',
        'tgl_ambil',
        'status_pesanan',
        'catatan_pesanan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_pesan' => 'datetime',
            'tgl_ambil' => 'datetime',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    public function getTotalTagihanAttribute(): int
    {
        return (int) $this->detailPesanan->sum(fn (DetailPesanan $d) => $d->jumlah * $d->harga_saat_pesan);
    }

    public function getTotalTerbayarAttribute(): int
    {
        return (int) $this->pembayaran->sum('jumlah_bayar');
    }

    public function getSisaTagihanAttribute(): int
    {
        return max(0, $this->total_tagihan - $this->total_terbayar);
    }
}
