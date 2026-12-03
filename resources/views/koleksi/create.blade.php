@extends('layouts.main')
@section('title', 'Tambah Koleksi - Hotwheels Collector')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Tambah Item Koleksi Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{route('koleksi.store')}}" method="POST">
                    @csrf
                    {{-- INPUT ITEM --}}
                    <div class="mb-3">
                        <label for="nama_item" class="form-label">Nama Item <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_item') is-invalid @enderror" id="nama_item" name="nama_item" value="{{old('nama_item')}}" placeholder="Contoh: Nissan Skyline GTR R34" required>
                        @error('nama_item')
                            <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="row">
                        {{-- Pilihan Kategori --}}
                        <div class="col-md-6 mb-3">
                            <label for="kategori_id" class="form-label">Kategori Kendaraan <span class="text-danger">*</span></label>
                            <select class="form-select @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $kat)
                                    <option value="{{$kat->id}}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>
                        {{-- INPUT TAHUN RILIS --}}
                        <div class="col-md-3 mb-3">
                            <label for="TahunRilis" class="form-label">Tahun Rilis</label>
                            <input type="number" class="form-control @error('TahunRilis') is-invalid @enderror" id="TahunRilis" name="TahunRilis" value="{{old('TahunRilis')}}" placeholder="2024">
                            @error('TahunRilis')
                                <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>
                        {{-- KONDISI DIECAST --}}
                         <div class="col-md-3 mb-3">
                            <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
                            <select class="form-select @error('kondisi') is-invalid @enderror" id="kondisi" name="kondisi" required>
                                @foreach (['Card Mint', 'Loose', 'Card Rusak', 'Custom'] as $kondisi)
                                    <option value="{{$kondisi}}" {{old('kondisi') == $kondisi ? 'selected' : ''}}>
                                        {{$kondisi}}
                                    </option>
                                @endforeach
                            </select>
                            @error('kondisi')
                                <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                         </div>
                    </div>
                    <div class="row">
                        {{-- INPUT HARGA BELI --}}
                        <div class="col-md-6 mb-3">
                            <label for="HargaBeli" class="form-label">Harga Beli (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('HargaBeli') is-invalid @enderror" id="HargaBeli" name="HargaBeli" value="{{old('HargaBeli')}}" placeholder="50000" min="0" required>
                            @error('HargaBeli')
                                <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>

                        {{-- INPUT HARGA GORENGAN --}}
                        <div class="col-md-6 mb-3">
                            <label for="HargaGorengan" class="form-label">Harga Gorengan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('HargaGorengan') is-invalid @enderror" id="HargaGorengan" name="HargaGorengan" value="{{old('HargaGorengan')}}" placeholder="120000" min="0" required>
                            @error('HargaGorengan')
                                <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- CATATAN --}}
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="2" placeholder="Contoh: Treasure Hunt(TH)">{{old('catatan')}}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    {{-- Button simpan dan batal --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{route('koleksi.index')}}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Koleksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection