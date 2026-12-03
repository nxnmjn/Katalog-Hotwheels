<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    // Jalan Model ke DB
    protected $table = 'kategori';

    // Kolom Kategori
    protected $fillable = ['nama_kategori', 'deskripsi'];

    // Relasi
    // Kategori punya banyak koleksi
    public function koleksi(): HasMany
    {
        return $this->hasMany(Koleksi::class, 'kategori_id');
    }

    // Kategori punya banyak wishlist
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class, 'kategori_id');
    }
}
