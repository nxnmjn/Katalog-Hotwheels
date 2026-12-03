<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Kolektor extends Authenticatable
{
    use HasFactory, Notifiable;

    // Jalan Model ke DB
    protected $table = 'kolektor';

    public function getAuthPasswordName(): string
    {
        return 'Password';
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->Email;
    }

    public function routeNotificationForMail(): string
    {
        return $this->Email;
    }

    // User Signup/Login
    protected $fillable = ['NamaKolektor', 'Email', 'Password', 'NoHp'];

    // Hidden kolom untuk password
    protected $hidden = ['Password', 'remember_token'];

    // enkripsi password
    protected function casts(): array
    {
        return ['Password' => 'hashed'];
    }

    // Relasi
    // Kolektor punya banyak koleksi
    public function koleksi(): HasMany
    {
        return $this->hasMany(Koleksi::class, 'kolektor_id');
    }

    // Kolektor punya banyak wishlist
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class, 'kolektor_id');
    }
}
