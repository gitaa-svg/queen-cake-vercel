<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProdukKue extends Model
{
    protected $table = 'produk_kue';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_kategori',
        'nama_kue',
        'satuan',
        'bisa_ready_harian',
        'daya_tahan_ruang_hari',
        'daya_tahan_kulkas_hari',
        'deskripsi',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'bisa_ready_harian' => 'boolean',
            'daya_tahan_ruang_hari' => 'integer',
            'daya_tahan_kulkas_hari' => 'integer',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function varianKue(): HasMany
    {
        return $this->hasMany(VarianKue::class, 'id_produk', 'id_produk');
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('images/produk/' . $this->foto))) {
            return asset('images/produk/' . $this->foto);
        }

        return asset('images/placeholder-kue.svg');
    }
}
