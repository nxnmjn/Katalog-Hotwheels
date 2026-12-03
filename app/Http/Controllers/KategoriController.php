<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriController extends Controller
{
    // tampilkan semua kategori
    public function index(): View
    {
        $kategori = Kategori::latest()->get();

        return view('kategori.index', compact('kategori'));
    }

    // simpan kategori baru
    public function store(Request $request): RedirectResponse
    {
        Kategori::create($request->validate($this->rules()));

        return back()->with('success', 'Kategori Berhasil Ditambahkan.');
    }

    // buka mode edit di halaman yang sama
    public function edit(Kategori $kategori): View
    {
        return view('kategori.index', [
            'kategori' => Kategori::latest()->get(),
            'edit' => $kategori,
        ]);
    }

    // update data kategori
    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $kategori->update($request->validate($this->rules($kategori->id)));

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori Berhasil Diperbarui.');
    }

    // hapus kategori
    public function destroy(Kategori $kategori): RedirectResponse
    {
        $kategori->delete();

        return back()->with('success', 'Kategori Berhasil Dihapus.');
    }

    /**
     * @return array{nama_kategori: string, deskripsi: string}
     */
    private function rules(?int $id = null): array
    {
        return [
            'nama_kategori' => 'required|string|max:255|unique:kategori,nama_kategori'.($id ? ",$id" : ''),
            'deskripsi' => 'nullable|string',
        ];
    }
}
