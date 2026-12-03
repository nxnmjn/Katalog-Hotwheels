{{-- memanggil navbar --}}
@extends('layouts.main')

{{-- judul --}}
@section('title', 'Koleksi Saya - Hotwheels Collector')

{{-- isi konten yang akan dimasukan di main --}}
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Koleksi Diecast</h3>
    {{-- tombol ke form tambah koleksi --}}
    <a href="{{route('koleksi.create')}}" class="btn btn-primary">+ Tambah Koleksi</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>NO</th>
                        <th>Nama Item</th>
                        <th>Kategori</th>
                        <th>Kondisi</th>
                        <th>Harga Beli</th>
                        <th>Harga Gorengan</th>
                        <th>Selisih</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- perulangan baris koleksi --}}
                    @forelse ($koleksi as $index => $item)

                    {{-- untuk menjalanlan logika php pada file blade --}}
                    @php 
                        // perhitungan selisih harga beli dan gorengan
                        $selisih = $item->HargaGorengan - $item->HargaBeli;
                        // warna badge berdasarkan kondisi diecast
                        $badgeColor = match($item->kondisi){
                          'Card Mint', 'Carded Mint', 'Carded' => 'bg-success',
                          'Loose' => 'bg-primary',
                          'Card Rusak' => 'bg-warning text-dark',
                          'Custom' => 'bg-info text-dark',
                          default => 'bg-secondary',
                        };
                    @endphp
                    <tr>
                        <td>{{$index + 1}}</td>

                        <td>
                            {{-- menampilkan kolom nama item dari db --}}
                            <strong>{{$item->nama_item}}</strong>
                            {{-- menampilkan tahun rilis (jika tidak kosong) --}}
                            @if($item->TahunRilis)
                                <span class="text-muted small">({{$item->TahunRilis}})</span>
                            @endif
                            {{-- menampilkan catatan (jika user mengisi) --}}
                            @if($item->catatan)
                                <div class="text-muted small">{{$item->catatan}}</div>
                            @endif
                        </td>

                        {{-- mengambil nama kategori dari relasi --}}
                        <td>{{$item->kategori->nama_kategori ?? '-'}}</td>

                        <td>
                            {{-- memasang badge --}}
                            <span class="badge {{$badgeColor}}">{{$item->kondisi}}</span>
                        </td>

                        {{-- mengubah angkat mentah menjadi format --}}
                        <td>Rp {{number_format($item->HargaBeli, 0, ',', '.')}}</td>
                        <td>Rp {{number_format($item->HargaGorengan, 0, ',', '.')}}</td>

                        <td>
                            {{-- indikator selisih yang mendapat untung dan tidak --}}
                            @if($selisih>=0)
                                <span class="text-success fw-semibold">+Rp {{number_format($selisih, 0, ',', '.')}}</span>
                            @else
                                <span class="text-danger fw-semibold">-Rp {{number_format(abs($selisih), 0, ',', '.')}}</span>
                            @endif
                        </td>
                        
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                {{-- Edit Data --}}
                                <a href="{{route('koleksi.edit', $item->id)}}" class="btn btn-sm btn-warning">Edit</a>
                                {{-- Hapus Data --}}
                                <form action="{{route('koleksi.destroy', $item->id)}}" method="POST" onsubmit="return confirm('Yakin Ingin Menghapus?')">
                                    {{-- keamanan laravel --}}
                                    @csrf
                                    {{-- Delete --}}
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div> 
                        </td>
                    </tr>
                    {{-- tampilan pengganti jika belum ada data koleksi --}}
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data Koleksi. Klik <strong>+ Tambah Koleksi</strong> untuk mulai mencatat!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- penutup konten halaman --}}
@endsection