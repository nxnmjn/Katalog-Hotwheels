<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WishlistController extends Controller
{
    // tampilkan wishlist milik user yang login
    public function index(): View
    {
        $wishlist = Auth::user()->wishlists()->with('kategori')->latest()->get();

        return view('wishlist.index', compact('wishlist'));
    }

    // buka form tambah wishlist
    public function create(): View
    {
        $kategori = Kategori::all();

        return view('wishlist.form', compact('kategori'));
    }

    // simpan wishlist baru
    public function store(Request $request): RedirectResponse
    {
        Auth::user()->wishlists()->create($request->validate($this->rules()));

        return redirect()->route('wishlist.index')
            ->with('success', 'Wishlist Berhasil Ditambahkan.');
    }

    // buka form edit wishlist
    public function edit(Wishlist $wishlist): View
    {
        $this->cekPemilik($wishlist);
        $kategori = Kategori::all();

        return view('wishlist.form', compact('wishlist', 'kategori'));
    }

    // simpan perubahan wishlist
    public function update(Request $request, Wishlist $wishlist): RedirectResponse
    {
        $this->cekPemilik($wishlist);
        $wishlist->update($request->validate($this->rules()));

        return redirect()->route('wishlist.index')
            ->with('success', 'Wishlist Berhasil Diperbarui.');
    }

    // hapus wishlist
    public function destroy(Wishlist $wishlist): RedirectResponse
    {
        $this->cekPemilik($wishlist);
        $wishlist->delete();

        return back()->with('success', 'Wishlist Berhasil Dihapus.');
    }

    /**
     * @return array{kategori_id: string, nama_wishlist: string, budget: string, prioritas: string, status: string, catatan: string}
     */
    private function rules(): array
    {
        return [
            'kategori_id' => 'required|exists:kategori,id',
            'nama_wishlist' => 'required|string|max:255',
            'budget' => 'required|numeric|min:0',
            'prioritas' => 'required|in:Tinggi,Sedang,Rendah',
            'status' => 'required|in:Dapat,Booked,Belum',
            'catatan' => 'nullable|string',
        ];
    }

    // pastiin yang ubah atau hapus cuma pemilik wishlist
    private function cekPemilik(Wishlist $wishlist): void
    {
        if ((int) $wishlist->kolektor_id !== (int) Auth::id()) {
            abort(403, 'Akses Gagal.');
        }
    }
}
