<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // tampilkan ringkasan koleksi & wishlist user yang login
    public function __invoke(Request $request): View
    {
        $kolektor = Auth::user();

        return view('dashboard', [
            'totalKoleksi' => $kolektor->koleksi()->count(),
            'totalModal' => $kolektor->koleksi()->sum('HargaBeli'),
            'totalEstimasi' => $kolektor->koleksi()->sum('HargaGorengan'),
            'totalWishlist' => $kolektor->wishlists()->where('status', '!=', 'Dapat')->count(),
            'totalKategori' => Kategori::count(),
            'koleksiTerbaru' => $kolektor->koleksi()->with('kategori')->latest()->take(5)->get(),
        ]);
    }
}
