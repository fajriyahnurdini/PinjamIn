@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- Judul halaman --}}
        <div class="row align-items-center page-title-row">
            <div class="col-md-8">
                <h4 class="mb-1">Pilih Alat</h4>
                <p class="text-muted mb-0">
                    Pilih alat yang ingin kamu pinjam dan masukkan ke keranjang.
                </p>
            </div>

            <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
                <a href="{{ route('peminjaman.keranjang') }}" class="btn btn-tambah-kategori position-relative">
                    <i data-feather="shopping-cart" class="me-1"></i>
                    Keranjang

                    @if ($jumlahKeranjang > 0)
                        <span class="badge bg-danger ms-1">
                            {{ $jumlahKeranjang }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

        {{-- Daftar alat --}}
        <div class="card">
            <div class="card-body">

                {{-- Pencarian --}}
                <form action="{{ route('peminjaman.katalog') }}" method="GET" class="mb-4">

                    <div class="row g-2">
                        <div class="col-md-10">
                            <input type="text" name="search" class="form-control"
                                placeholder="Cari nama atau kode alat..." value="{{ request('search') }}">
                        </div>

                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-tambah-kategori flex-fill">
                                <i data-feather="search"></i>
                            </button>

                            <a href="{{ route('peminjaman.katalog') }}" class="btn btn-light">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

                {{-- Kartu alat --}}
                <div class="row g-3">
                    @forelse ($alat as $item)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="card h-100 border">

                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" class="card-img-top"
                                        alt="{{ $item->nama_alat }}" style="height: 180px; object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light"
                                        style="height: 180px;">
                                        <i data-feather="image" style="width: 40px; height: 40px;" class="text-muted"></i>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            {{ $item->kode_alat }}
                                        </small>

                                        <h5 class="mb-1">
                                            {{ $item->nama_alat }}
                                        </h5>

                                        <small class="text-muted">
                                            {{ $item->kategori->nama_kategori ?? '-' }}
                                        </small>
                                    </div>

                                    <div class="mt-auto">
                                        <p class="mb-3">
                                            <span class="badge bg-success">
                                                Tersedia: {{ $item->jumlah }}
                                            </span>
                                        </p>

                                        <form action="{{ route('peminjaman.keranjang.tambah', $item->id) }}"
                                            method="POST">
                                            @csrf

                                            <button type="submit" class="btn btn-tambah-kategori w-100">
                                                <i data-feather="plus" class="me-1"></i>
                                                Pinjam
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i data-feather="package" style="width: 48px; height: 48px;" class="text-muted mb-3"></i>

                            <h5>Alat tidak ditemukan</h5>
                            <p class="text-muted mb-0">
                                Belum ada alat yang tersedia atau sesuai pencarian.
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $alat->links() }}
                </div>

            </div>
        </div>

    </div>
@endsection
