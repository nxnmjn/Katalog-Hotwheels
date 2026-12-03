{{-- memanggil navbar --}}
@extends('layouts.main')

{{-- judul --}}
@section('title', (isset($wishlist) ? 'Edit Wishlist' : 'Tambah Wishlist') . ' - Hotwheels Collector')

{{-- isi konten yang akan dimasukan di main --}}
@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">{{ isset($wishlist) ? 'Edit Data Wishlist' : 'Tambah Wishlist Baru' }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ isset($wishlist) ? route('wishlist.update', $wishlist->id) : route('wishlist.store') }}" method="POST">
                    @csrf
                    @isset($wishlist)
                        @method('PUT')
                    @endisset

                    {{-- INPUT NAMA WISHLIST --}}
                    <div class="mb-3">
                        <label for="nama_wishlist" class="form-label">Nama Wishlist <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_wishlist') is-invalid @enderror" id="nama_wishlist" name="nama_wishlist" value="{{ old('nama_wishlist', $wishlist->nama_wishlist ?? '') }}" placeholder="Contoh: Porsche 911 GT3 RS" required>
                        @error('nama_wishlist')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        {{-- Pilihan Kategori --}}
                        <div class="col-md-6 mb-3">
                            <label for="kategori_id" class="form-label">Kategori Kendaraan <span class="text-danger">*</span></label>
                            <select class="form-select @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategori as $kat)
                                    <option value="{{ $kat->id }}" @selected(old('kategori_id', $wishlist->kategori_id ?? '') == $kat->id)>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- INPUT BUDGET --}}
                        <div class="col-md-6 mb-3">
                            <label for="budget" class="form-label">Budget (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('budget') is-invalid @enderror" id="budget" name="budget" value="{{ old('budget', $wishlist->budget ?? '') }}" placeholder="150000" min="0" required>
                            @error('budget')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        {{-- PRIORITAS --}}
                        <div class="col-md-6 mb-3">
                            <label for="prioritas" class="form-label">Prioritas <span class="text-danger">*</span></label>
                            <select class="form-select @error('prioritas') is-invalid @enderror" id="prioritas" name="prioritas" required>
                                @foreach (['Tinggi', 'Sedang', 'Rendah'] as $prioritas)
                                    <option value="{{ $prioritas }}" @selected(old('prioritas', $wishlist->prioritas ?? 'Sedang') == $prioritas)>
                                        {{ $prioritas }}
                                    </option>
                                @endforeach
                            </select>
                            @error('prioritas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- STATUS --}}
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                @foreach (['Belum', 'Booked', 'Dapat'] as $status)
                                    <option value="{{ $status }}" @selected(old('status', $wishlist->status ?? 'Belum') == $status)>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- CATATAN --}}
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="2" placeholder="Contoh: Cari yang card mulus">{{ old('catatan', $wishlist->catatan ?? '') }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Button simpan dan batal --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('wishlist.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">{{ isset($wishlist) ? 'Update Wishlist' : 'Simpan Wishlist' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
