<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Koleksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KoleksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $koleksi = Koleksi::with('kategori')
            ->where('kolektor_id', Auth::id())
            ->latest()
            ->get();

        return view('koleksi.index', compact('koleksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $kategori = Kategori::all();

        return view('koleksi.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateKoleksi($request);
        $validated['kolektor_id'] = Auth::id();

        Koleksi::create($validated);

        return redirect()->route('koleksi.index')
            ->with('success', 'Diecast Berhasil Ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Koleksi $koleksi): RedirectResponse
    {
        $this->authorizeKoleksi($koleksi);

        return redirect()->route('koleksi.edit', $koleksi);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Koleksi $koleksi): View
    {
        $this->authorizeKoleksi($koleksi);

        $kategori = Kategori::all();

        return view('koleksi.edit', compact('koleksi', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Koleksi $koleksi): RedirectResponse
    {
        $this->authorizeKoleksi($koleksi);

        $validated = $this->validateKoleksi($request);
        $koleksi->update($validated);

        return redirect()->route('koleksi.index')
            ->with('success', 'Diecast Berhasil Diperbarui!.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Koleksi $koleksi): RedirectResponse
    {
        $this->authorizeKoleksi($koleksi);

        $koleksi->delete();

        return redirect()->route('koleksi.index')
            ->with('success', 'Diecast Berhasil Dihapus.');
    }

    /**
     * Validate request attributes for storing or updating a koleksi item.
     *
     * @return array{kategori_id: int|string, nama_item: string, TahunRilis: int|string|null, kondisi: string, HargaBeli: float|int|string, HargaGorengan: float|int|string, catatan: ?string}
     */
    private function validateKoleksi(Request $request): array
    {
        return $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_item' => 'required|string|max:255',
            'TahunRilis' => 'nullable|integer|min:1900|max:'.date('Y'),
            'kondisi' => 'required|in:Card Mint,Loose,Card Rusak,Custom',
            'HargaBeli' => 'required|numeric|min:0',
            'HargaGorengan' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);
    }

    /**
     * Ensure the authenticated collector owns the koleksi item.
     */
    private function authorizeKoleksi(Koleksi $koleksi): void
    {
        if ((int) $koleksi->kolektor_id !== (int) Auth::id()) {
            abort(403, 'Akses Gagal.');
        }
    }
}
