@extends('layouts.app')

@section('title', 'Data Kategori')

@section('content')

    <div class="row mb-3 align-items-center page-title-row">
        <div class="col-md-8">
            <h4 class="mb-1">Data Kategori</h4>
            <p class="text-muted mb-0">
                Kelola kategori alat yang tersedia di PinjamIn.
            </p>
        </div>

        <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
            <div class="kategori-total-badge">
                <span>Total Kategori</span>
                <strong>{{ $kategoris->total() }}</strong>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('success'))
        <div class="alert alert-pinjamin alert-success alert-dismissible fade show" role="alert">

            <div class="alert-icon">
                <i data-feather="check-circle"></i>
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
                <i data-feather="alert-circle"></i>
            </div>

            <div class="alert-content">
                <strong class="alert-title">Tidak dapat diproses!</strong>
                <p class="alert-message">{{ session('error') }}</p>
            </div>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif


    {{-- TABEL KATEGORI --}}
    <div class="card">
        <div class="card-body">
            {{-- PENCARIAN DAN TAMBAH KATEGORI --}}
            <div class="row align-items-center mb-3">

                <div class="col-lg-8">
                    <form action="{{ route('kategori.index') }}" method="GET">
                        <div class="row g-2">

                            <div class="col-md-9">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari nama kategori..." value="{{ request('search') }}">
                            </div>

                            <div class="col-md-3 d-flex gap-1">
                                <button type="submit" class="btn btn-tambah-kategori btn-search-icon" title="Cari"
                                    aria-label="Cari">
                                    <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/search.svg"
                                        class="pinjamin-action-icon pinjamin-icon-white" alt="">
                                </button>

                                <a href="{{ route('kategori.index') }}" class="btn btn-light">
                                    Reset
                                </a>
                            </div>

                        </div>
                    </form>
                </div>

                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <button type="button" class="btn btn-tambah-kategori" data-bs-toggle="modal"
                        data-bs-target="#modalTambah">
                        <i data-feather="plus"></i>
                        Tambah Kategori
                    </button>
                </div>

            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle table-kategori">
                    <thead>
                        <tr>
                            <th width="70">No.</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kategoris as $kategori)
                            <tr>
                                <td>{{ $kategoris->firstItem() + $loop->index }}</td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $kategori->nama_kategori }}
                                    </span>
                                </td>

                                <td>
                                    {{ $kategori->deskripsi ?: '-' }}
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button type="button" class="btn btn-sm btn-soft-primary btn-edit-kategori"
                                            data-id="{{ $kategori->id }}" data-nama="{{ $kategori->nama_kategori }}"
                                            data-deskripsi="{{ $kategori->deskripsi }}" data-bs-toggle="modal"
                                            data-bs-target="#modalEdit" title="Edit kategori" aria-label="Edit kategori">

                                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/pencil.svg"
                                                class="pinjamin-action-icon" alt="">
                                        </button>
                                        <button type="button" class="btn btn-sm btn-soft-danger btn-hapus-kategori"
                                            data-nama="{{ $kategori->nama_kategori }}"
                                            data-action="{{ route('kategori.destroy', $kategori->id) }}"
                                            data-bs-toggle="modal" data-bs-target="#modalHapus" title="Hapus kategori"
                                            aria-label="Hapus kategori">

                                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/trash.svg"
                                                class="pinjamin-action-icon" alt="">
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i data-feather="layers" style="width:40px;height:40px;" class="text-muted mb-2"></i>

                                    <p class="text-muted mb-0">
                                        Belum ada data kategori.
                                    </p>
                                    <small class="text-muted">
                                        Klik tombol Tambah Kategori untuk membuat data baru.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($kategoris->hasPages())
                <div class="d-flex justify-content-end mt-3">
                    {{ $kategoris->links() }}
                </div>
            @endif

        </div>
    </div>


    {{-- MODAL TAMBAH --}}
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_modal" value="tambah">

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_kategori" class="form-label">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="nama_kategori" name="nama_kategori"
                                maxlength="100" placeholder="Contoh: Elektronik" required>
                        </div>

                        <div class="mb-0">
                            <label for="deskripsi" class="form-label">
                                Deskripsi
                            </label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" maxlength="1000"
                                placeholder="Tuliskan deskripsi kategori (opsional)"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-tambah-kategori">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/device-floppy.svg"
                                class="pinjamin-button-icon pinjamin-icon-white" alt="">
                            Simpan Kategori
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>


    {{-- MODAL EDIT --}}
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form id="formEdit" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal" value="edit">
                    <input type="hidden" name="kategori_id" id="edit_kategori_id">

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama_kategori" class="form-label">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="edit_nama_kategori" name="nama_kategori"
                                maxlength="100" required>
                        </div>

                        <div class="mb-0">
                            <label for="edit_deskripsi" class="form-label">
                                Deskripsi
                            </label>
                            <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3" maxlength="1000"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-pinjamin-primary">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/device-floppy.svg"
                                class="pinjamin-save-icon" alt="">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>


    {{-- MODAL HAPUS --}}
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">

                <form id="formHapus" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="modal-body text-center p-4">
                        <div class="mb-3">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/alert-triangle.svg"
                                class="pinjamin-delete-alert-icon" alt="">
                        </div>

                        <h5 class="text-danger">Hapus Kategori?</h5>

                        <p class="text-muted mb-0">
                            Apakah kamu yakin ingin menghapus kategori
                            <strong id="hapus_nama_kategori"></strong>?
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>

                    <div class="modal-footer justify-content-center border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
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


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Mengisi data pada modal edit.
            document.querySelectorAll('.btn-edit-kategori').forEach(function(button) {
                button.addEventListener('click', function() {
                    const id = this.dataset.id;

                    document.getElementById('formEdit').action =
                        '/kategori/' + id;

                    document.getElementById('edit_kategori_id').value = id;
                    document.getElementById('edit_nama_kategori').value =
                        this.dataset.nama;

                    document.getElementById('edit_deskripsi').value =
                        this.dataset.deskripsi || '';
                });
            });

            // Mengisi data pada modal hapus.
            document.querySelectorAll('.btn-hapus-kategori').forEach(function(button) {
                button.addEventListener('click', function() {
                    document.getElementById('formHapus').action =
                        this.dataset.action;

                    document.getElementById('hapus_nama_kategori').textContent =
                        this.dataset.nama;
                });
            });

            // Membuka kembali modal tambah jika validasi gagal.
            @if ($errors->any() && old('_modal') === 'tambah')
                const modalTambah = new bootstrap.Modal(
                    document.getElementById('modalTambah')
                );
                modalTambah.show();

                document.getElementById('nama_kategori').value =
                    @json(old('nama_kategori'));

                document.getElementById('deskripsi').value =
                    @json(old('deskripsi'));
            @endif

            // Membuka kembali modal edit jika validasi gagal.
            @if ($errors->any() && old('_modal') === 'edit' && old('kategori_id'))
                const idEdit = @json(old('kategori_id'));

                document.getElementById('formEdit').action =
                    '/kategori/' + idEdit;

                document.getElementById('edit_kategori_id').value = idEdit;
                document.getElementById('edit_nama_kategori').value =
                    @json(old('nama_kategori'));

                document.getElementById('edit_deskripsi').value =
                    @json(old('deskripsi'));

                const modalEdit = new bootstrap.Modal(
                    document.getElementById('modalEdit')
                );
                modalEdit.show();
            @endif

            // Memperbarui ikon Feather.
            if (window.feather) {
                feather.replace();
            }
        });
    </script>
@endpush
