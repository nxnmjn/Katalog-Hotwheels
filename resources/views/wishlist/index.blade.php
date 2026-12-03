{{-- memanggil navbar --}}
@extends('layouts.main')

{{-- judul --}}
@section('title', 'Wishlist Saya - Hotwheels Collector')

{{-- isi konten yang akan dimasukan di main --}}
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Wishlist Diecast</h3>
    {{-- tombol ke form tambah wishlist --}}
    <a href="{{ route('wishlist.create') }}" class="btn btn-primary">+ Tambah Wishlist</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>NO</th>
                        <th>Nama Wishlist</th>
                        <th>Kategori</th>
                        <th>Budget</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- perulangan baris wishlist --}}
                    @forelse ($wishlist as $index => $item)
                        @php
                            // warna badge untuk prioritas dan status
                            $prioritasColor = match($item->prioritas) {
                                'Tinggi' => 'bg-danger',
                                'Sedang' => 'bg-warning text-dark',
                                default => 'bg-secondary',
                            };
                            $statusColor = match($item->status) {
                                'Dapat' => 'bg-success',
                                'Booked' => 'bg-info text-dark',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $item->nama_wishlist }}</strong>
                                @if ($item->catatan)
                                    <div class="text-muted small">{{ $item->catatan }}</div>
                                @endif
                            </td>
                            {{-- mengambil nama kategori dari relasi --}}
                            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td>Rp {{ number_format($item->budget, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $prioritasColor }}">{{ $item->prioritas }}</span></td>
                            <td><span class="badge {{ $statusColor }}">{{ $item->status }}</span></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- Edit Data --}}
                                    <a href="{{ route('wishlist.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    {{-- Hapus Data --}}
                                    <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin Ingin Menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    {{-- tampilan pengganti jika belum ada data wishlist --}}
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data Wishlist. Klik <strong>+ Tambah Wishlist</strong> untuk mulai mencatat target buruan!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
