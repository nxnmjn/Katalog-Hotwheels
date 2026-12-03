<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Koleksi extends Model
{
    use HasFactory;

    // Jalan Model ke DB
    protected $table = 'koleksi';

    // Kolom Koleksi
    protected $fillable = [
        'kolektor_id',
        'kategori_id',
        'nama_item',
        'TahunRilis',
        'kondisi',
        'HargaBeli',
        'HargaGorengan',
        'catatan',
    ];

    // Relasi
    // Koleksi dimiliki oleh satu kolektor
    public function kolektor(): BelongsTo
    {
        return $this->belongsTo(Kolektor::class, 'kolektor_id');
    }

    // Koleksi termasuk ke dalam satu kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
