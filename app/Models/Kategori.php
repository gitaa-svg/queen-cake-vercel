<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'foto',
    ];

    public function produkKue(): HasMany
    {
        return $this->hasMany(ProdukKue::class, 'id_kategori', 'id_kategori');
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('images/produk/' . $this->foto))) {
            return asset('images/produk/' . $this->foto);
        }

        return asset('images/placeholder-kue.svg');
    }
}
