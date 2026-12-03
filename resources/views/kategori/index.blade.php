@extends('layouts.app')

@section('title', 'Data Kategori')
@section('page-title', 'Data Kategori')

@section('content')

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h4 class="mb-1">Data Kategori</h4>
                    <p class="text-muted mb-0">
                        Kelola kategori alat yang tersedia di PinjamIn.
                    </p>
                </div>

                <a href="{{ route('kategori.create') }}" class="btn btn-primary">
                    <i data-feather="plus" class="me-1"></i>
                    Tambah Kategori
                </a>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Category Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div>
                            <h5 class="card-title mb-1">Daftar Kategori</h5>
                            <p class="text-muted mb-0">
                                Berikut adalah seluruh kategori alat.
                            </p>
                        </div>

                        <span class="badge bg-light text-dark">
                            Total: {{ $kategoris->count() }} kategori
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 70px;">No.</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($kategoris as $kategori)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <span class="fw-semibold">
                                                {{ $kategori->nama_kategori }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $kategori->deskripsi ?: '-' }}
                                        </td>

                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="{{ route('kategori.edit', $kategori->id) }}"
                                                    class="btn btn-sm btn-outline-primary" title="Edit kategori">
                                                    <i data-feather="edit-2"></i>
                                                </a>

                                                <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        title="Hapus kategori">
                                                        <i data-feather="trash-2"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <i data-feather="folder-open" class="text-muted mb-2"
                                                style="width: 35px; height: 35px;"></i>

                                            <p class="text-muted mb-1">
                                                Belum ada kategori alat.
                                            </p>

                                            <small class="text-muted">
                                                Klik tombol Tambah Kategori untuk menambahkan data.
                                            </small>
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
