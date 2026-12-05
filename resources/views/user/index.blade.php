@extends('layouts.app')

@section('title', 'Data Pengguna')

@section('content')

    {{-- JUDUL HALAMAN DAN TOTAL PENGGUNA --}}
    <div class="row mb-3 align-items-center page-title-row">
        <div class="col-md-8">
            <h4 class="mb-1">Data Pengguna</h4>
            <p class="text-muted mb-0">
                Kelola data Admin, Petugas, dan Peminjam PinjamIn.
            </p>
        </div>

        <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
            <div class="page-total-badge">
                <span>Total Pengguna</span>
                <strong>{{ $users->total() }}</strong>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('success'))
        <div class="alert alert-pinjamin alert-success alert-dismissible fade show" role="alert">
            <div class="alert-icon">
                <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/circle-check.svg"
                    class="pinjamin-alert-icon" alt="">
            </div>
            <div class="alert-content">
                <strong class="alert-title">Berhasil!</strong>
                <p class="alert-message">{{ session('success') }}</p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- NOTIFIKASI GAGAL --}}
    @if (session('error'))
        <div class="alert alert-pinjamin alert-danger alert-dismissible fade show" role="alert">
            <div class="alert-icon">
                <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/alert-circle.svg"
                    class="pinjamin-alert-icon" alt="">
            </div>
            <div class="alert-content">
                <strong class="alert-title">Tidak dapat diproses!</strong>
                <p class="alert-message">{{ session('error') }}</p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-start gap-2">
                <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/alert-triangle.svg"
                    class="pinjamin-alert-icon" alt="">
                <div>
                    <strong>Periksa kembali data yang dimasukkan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            {{-- PENCARIAN DAN FILTER --}}
            <div class="row align-items-center mb-3">
                <div class="col-lg-8">
                    <form action="{{ route('user.index') }}" method="GET">
                        <div class="row g-2">
                            <div class="col-md-7">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari nama atau email..." value="{{ request('search') }}">
                            </div>

                            <div class="col-md-3">
                                <select name="role" class="form-select">
                                    <option value="">Semua Role</option>
                                    <option value="Admin" @selected(request('role') === 'Admin')>
                                        Admin
                                    </option>
                                    <option value="Petugas" @selected(request('role') === 'Petugas')>
                                        Petugas
                                    </option>
                                    <option value="Peminjam" @selected(request('role') === 'Peminjam')>
                                        Peminjam
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2 d-flex gap-2">
                                <button type="submit" class="btn btn-pinjamin-primary btn-search-icon" title="Cari"
                                    aria-label="Cari">
                                    <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/search.svg"
                                        class="pinjamin-action-icon pinjamin-icon-white" alt="">
                                </button>

                                <a href="{{ route('user.index') }}" class="btn btn-light btn-search-reset">
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <button type="button" class="btn btn-tambah-kategori" data-bs-toggle="modal"
                        data-bs-target="#modalTambahUser">
                        <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/plus.svg"
                            class="pinjamin-button-icon pinjamin-icon-white" alt="">
                        Tambah Pengguna
                    </button>
                </div>
            </div>

            {{-- TABEL PENGGUNA --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle table-kategori">
                    <thead>
                        <tr>
                            <th width="60">No.</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th width="150">Tanggal Dibuat</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $index => $user)
                            <tr>
                                <td>{{ $users->firstItem() + $index }}</td>

                                <td>{{ $user->name }}</td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    @if ($user->role === 'Admin')
                                        <span class="badge" style="background:#290044;">
                                            Admin
                                        </span>
                                    @elseif ($user->role === 'Petugas')
                                        <span class="badge" style="background:#8A2A78;">
                                            Petugas
                                        </span>
                                    @else
                                        <span class="badge" style="background:#500071;">
                                            Peminjam
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $user->created_at?->format('d/m/Y') }}</td>

                                <td>
                                    {{-- TOMBOL EDIT --}}
                                    <button type="button" class="btn btn-light pinjamin-action-btn btn-edit"
                                        data-bs-toggle="modal" data-bs-target="#modalEditUser"
                                        data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                        data-email="{{ $user->email }}" data-role="{{ $user->role }}"
                                        title="Edit pengguna" aria-label="Edit pengguna">

                                        <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/pencil.svg"
                                            class="pinjamin-action-icon" alt="">
                                    </button>

                                    {{-- TOMBOL HAPUS --}}
                                    @if (auth()->id() !== $user->id)
                                        <button type="button" class="btn btn-light pinjamin-action-btn btn-delete"
                                            data-bs-toggle="modal" data-bs-target="#modalHapusUser"
                                            data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                            title="Hapus pengguna" aria-label="Hapus pengguna">

                                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/trash.svg"
                                                class="pinjamin-action-icon" alt="">
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Data pengguna tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>

    {{-- MODAL TAMBAH PENGGUNA --}}
    <div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('user.store') }}" method="POST">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control"
                                placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Ulangi password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role Pengguna</label>
                            <select name="role" class="form-select" required>
                                <option value="">Pilih Role</option>
                                <option value="Admin">Admin</option>
                                <option value="Petugas">Petugas</option>
                                <option value="Peminjam">Peminjam</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/x.svg"
                                class="pinjamin-button-icon" alt="">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-tambah-kategori">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/device-floppy.svg"
                                class="pinjamin-button-icon pinjamin-icon-white" alt="">
                            Simpan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT PENGGUNA --}}
    <div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formEditUser" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" id="editName" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="editEmail" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role Pengguna</label>
                            <select name="role" id="editRole" class="form-select" required>
                                <option value="Admin">Admin</option>
                                <option value="Petugas">Petugas</option>
                                <option value="Peminjam">Peminjam</option>
                            </select>
                        </div>

                        <hr>

                        <p class="text-muted small">
                            Kosongkan password jika tidak ingin menggantinya.
                        </p>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control"
                                placeholder="Minimal 8 karakter">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/x.svg"
                                class="pinjamin-button-icon" alt="">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-tambah-kategori">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/device-floppy.svg"
                                class="pinjamin-button-icon pinjamin-icon-white" alt="">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL HAPUS PENGGUNA --}}
    <div class="modal fade" id="modalHapusUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <form id="formHapusUser" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="modal-body text-center p-4">
                        <div class="mb-3">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/alert-triangle.svg"
                                class="pinjamin-delete-alert-icon" alt="">
                        </div>

                        <h5>Hapus Pengguna?</h5>

                        <p class="text-muted mb-0">
                            Apakah Anda yakin ingin menghapus pengguna
                            <strong id="hapusNamaUser"></strong>?
                        </p>
                    </div>

                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/x.svg"
                                class="pinjamin-button-icon" alt="">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-pinjamin-danger">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/trash.svg"
                                class="pinjamin-button-icon pinjamin-icon-white" alt="">
                            Ya, Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
