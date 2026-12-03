{{-- memanggil navbar --}}
@extends('layouts.main')

{{-- judul --}}
@section('title', 'Kategori - Hotwheels Collector')

{{-- isi konten yang akan dimasukan di main --}}
@section('content')

<div class="row g-4">
    {{-- form tambah atau edit kategori --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">{{ isset($edit) ? 'Edit Kategori' : 'Tambah Kategori' }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ isset($edit) ? route('kategori.update', $edit->id) : route('kategori.store') }}" method="POST">
                    @csrf
                    @isset($edit)
                        @method('PUT')
                    @endisset

                    {{-- INPUT NAMA KATEGORI --}}
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $edit->nama_kategori ?? '') }}" placeholder="Contoh: JDM / Classic Car" required>
                        @error('nama_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- INPUT DESKRIPSI --}}
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi (Opsional)</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3" placeholder="Keterangan singkat kategori">{{ old('deskripsi', $edit->deskripsi ?? '') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Button simpan dan batal --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            {{ isset($edit) ? 'Update Kategori' : 'Simpan Kategori' }}
                        </button>
                        @isset($edit)
                            <a href="{{ route('kategori.index') }}" class="btn btn-secondary btn-sm">Batal</a>
                        @endisset
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- tabel daftar kategori --}}
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>NO</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- perulangan baris kategori --}}
                            @forelse ($kategori as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $item->nama_kategori }}</strong></td>
                                    <td class="text-muted small">{{ $item->deskripsi ?? '-' }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            {{-- Edit Data --}}
                                            <a href="{{ route('kategori.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            {{-- Hapus Data --}}
                                            <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus? Koleksi dan wishlist di kategori ini juga ikut terhapus!')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            {{-- tampilan pengganti jika belum ada data kategori --}}
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Belum ada data Kategori. Silakan tambah kategori di sebelah kiri!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
