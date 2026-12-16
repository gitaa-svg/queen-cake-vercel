<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VarianKue extends Model
{
    protected $table = 'varian_kue';
    protected $primaryKey = 'id_varian';

    protected $fillable = [
        'id_produk',
        'nama_varian',
        'keterangan_ukuran',
        'harga_jual',
        'foto',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga_jual' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function produkKue(): BelongsTo
    {
        return $this->belongsTo(ProdukKue::class, 'id_produk', 'id_produk');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_varian', 'id_varian');
    }

    public function produksiHarian(): HasMany
    {
        return $this->hasMany(ProduksiHarian::class, 'id_varian', 'id_varian');
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('images/produk/' . $this->foto))) {
            return asset('images/produk/' . $this->foto);
        }

        if ($this->relationLoaded('produkKue') || $this->produkKue) {
            return $this->produkKue->foto_url;
        }

        return asset('images/placeholder-kue.svg');
    }

    public function stokReadyTersedia(): int
    {
        return (int) $this->produksiHarian()
            ->where('status_batch', 'Tersedia')
            ->where('sisa_stok_ready', '>', 0)
            ->sum('sisa_stok_ready');
    }
}
