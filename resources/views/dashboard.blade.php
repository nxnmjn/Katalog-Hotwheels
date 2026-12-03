{{-- memanggil navbar --}}
@extends('layouts.main')

{{-- judul --}}
@section('title', 'Dashboard - Hotwheels Collector')

{{-- isi konten halaman dashboard --}}
@section('content')

{{-- header sambutan --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-1 fw-bold" style="color: #131B2B;">Dashboard Kolektor</h3>
        <p class="mb-0" style="color: #2F4A63;">Selamat datang, <strong>{{ Auth::user()->NamaKolektor }}</strong>. Pantau koleksi dan target buruanmu di sini.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('koleksi.create') }}" class="btn btn-primary btn-sm">+ Tambah Koleksi</a>
        <a href="{{ route('wishlist.create') }}" class="btn btn-secondary btn-sm">+ Tambah Wishlist</a>
    </div>
</div>

{{-- kartu ringkasan statistik --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card shadow-sm h-100 text-white" style="background-color: #131B2B;">
            <div class="card-body">
                <div class="small" style="color: #CFEAE0;">Total Koleksi</div>
                <h3 class="fw-bold mb-0 mt-1">{{ $totalKoleksi }} Item</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card shadow-sm h-100 text-white" style="background-color: #2F4A63;">
            <div class="card-body">
                <div class="small" style="color: #CFEAE0;">Total Harga Beli</div>
                <h5 class="fw-bold mb-0 mt-2">Rp {{ number_format($totalModal, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card shadow-sm h-100 text-white" style="background-color: #5B91A3;">
            <div class="card-body">
                <div class="small" style="color: #CFEAE0;">Estimasi Harga Gorengan</div>
                <h5 class="fw-bold mb-0 mt-2">Rp {{ number_format($totalEstimasi, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card shadow-sm h-100" style="background-color: #ffffff; border-left: 5px solid #2F4A63;">
            <div class="card-body">
                <div class="small" style="color: #5B91A3;">Wishlist Aktif / Kategori</div>
                <h3 class="fw-bold mb-0 mt-1" style="color: #131B2B;">{{ $totalWishlist }} <span class="fs-6 fw-normal" style="color: #2F4A63;">/ {{ $totalKategori }} Kat.</span></h3>
            </div>
        </div>
    </div>
</div>

{{-- daftar koleksi terbaru --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Koleksi Terbaru</h6>
        <a href="{{ route('koleksi.index') }}" class="btn btn-sm btn-outline-light">Lihat Semua</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>NO</th>
                        <th>Nama Item</th>
                        <th>Kategori</th>
                        <th>Kondisi</th>
                        <th>Harga Beli</th>
                        <th>Harga Gorengan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($koleksiTerbaru as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $item->nama_item }}</strong></td>
                            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td><span class="badge hc-badge-teal">{{ $item->kondisi }}</span></td>
                            <td>Rp {{ number_format($item->HargaBeli, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->HargaGorengan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada koleksi tercatat. Klik <strong>+ Tambah Koleksi</strong> untuk mulai mengisi katalog!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
