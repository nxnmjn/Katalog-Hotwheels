<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wishlist extends Model
{
    use HasFactory;

    // jalan Model ke DB
    protected $table = 'wishlists';

    // Kolom Wishlist
    protected $fillable = [
        'kolektor_id',
        'kategori_id',
        'nama_wishlist',
        'budget',
        'prioritas',
        'status',
        'catatan',
    ];

    // Relasi
    // Wishlist dimiliki oleh satu kolektor
    public function kolektor(): BelongsTo
    {
        return $this->belongsTo(Kolektor::class, 'kolektor_id');
    }

    // Wishlist termasuk ke dalam satu kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
