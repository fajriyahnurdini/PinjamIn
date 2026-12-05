@extends('layouts.app')

@section('title', 'Data Alat')

@section('content')

    {{-- JUDUL DAN TOTAL --}}
    <div class="row mb-3 align-items-center page-title-row">
        <div class="col-md-8">
            <h4 class="mb-1">Data Alat</h4>
            <p class="text-muted mb-0">
                Kelola data alat dan perlengkapan yang tersedia di PinjamIn.
            </p>
        </div>

        <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
            <div class="kategori-total-badge">
                <span>Total Alat</span>
                <strong>{{ $totalAlat }}</strong>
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

    {{-- NOTIFIKASI VALIDASI --}}
    @if ($errors->any() && !old('_modal'))
        <div class="alert alert-pinjamin alert-danger alert-dismissible fade show" role="alert">
            <div class="alert-icon">
                <i data-feather="alert-circle"></i>
            </div>
            <div class="alert-content">
                <strong class="alert-title">Periksa kembali data!</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- DAFTAR ALAT --}}
    <div class="card">
        <div class="card-body">

            {{-- PENCARIAN DAN TAMBAH ALAT --}}
            <div class="row align-items-center mb-3">

                <div class="col-lg-8">
                    <form action="{{ route('alat.index') }}" method="GET">
                        <div class="row g-2">

                            <div class="col-md-5">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari nama atau kode alat..." value="{{ request('search') }}">
                            </div>

                            <div class="col-md-3">
                                <select name="kategori_id" class="form-select">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}"
                                            {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <select name="kondisi" class="form-select">
                                    <option value="">Semua Kondisi</option>
                                    <option value="Baik" {{ request('kondisi') == 'Baik' ? 'selected' : '' }}>
                                        Baik
                                    </option>
                                    <option value="Rusak Ringan"
                                        {{ request('kondisi') == 'Rusak Ringan' ? 'selected' : '' }}>
                                        Rusak Ringan
                                    </option>
                                    <option value="Rusak Berat"
                                        {{ request('kondisi') == 'Rusak Berat' ? 'selected' : '' }}>
                                        Rusak Berat
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2 d-flex gap-1">
                                <button type="submit" class="btn btn-tambah-kategori btn-search-icon" title="Cari"
                                    aria-label="Cari">
                                    <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/search.svg"
                                        class="pinjamin-action-icon pinjamin-icon-white" alt="">
                                </button>

                                <a href="{{ route('alat.index') }}" class="btn btn-light">
                                    Reset
                                </a>
                            </div>

                        </div>
                    </form>
                </div>

                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <button type="button" class="btn btn-tambah-kategori" data-bs-toggle="modal"
                        data-bs-target="#modalTambahAlat">
                        <i data-feather="plus"></i>
                        Tambah Alat
                    </button>
                </div>

            </div>

            {{-- TABEL ALAT --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle table-alat">
                    <thead>
                        <tr>
                            <th width="65">No.</th>
                            <th width="190" class="text-center">Foto dan Identitas Alat</th>
                            <th>Kategori</th>
                            <th width="100" class="text-center">Jumlah</th>
                            <th width="140" class="text-center">Kondisi</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($alat as $item)
                            <tr>
                                <td>
                                    {{ $alat->firstItem() + $loop->index }}
                                </td>

                                {{-- FOTO DI ATAS IDENTITAS --}}
                                <td class="text-center">
                                    <div class="d-flex flex-column align-items-center gap-2">

                                        @if ($item->foto)
                                            <img src="{{ asset('storage/' . $item->foto) }}"
                                                alt="Foto {{ $item->nama_alat }}" class="alat-thumbnail">
                                        @else
                                            <div class="alat-thumbnail-placeholder">
                                                <i data-feather="image"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <div class="fw-semibold">
                                                {{ $item->nama_alat }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $item->kode_alat }}
                                            </small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                </td>

                                <td class="text-center">
                                    {{ $item->jumlah }}
                                </td>

                                <td class="text-center">
                                    @if ($item->kondisi === 'Baik')
                                        <span class="badge bg-success-subtle text-success">
                                            Baik
                                        </span>
                                    @elseif ($item->kondisi === 'Rusak Ringan')
                                        <span class="badge bg-warning-subtle text-warning">
                                            Rusak Ringan
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">
                                            Rusak Berat
                                        </span>
                                    @endif
                                </td>

                                {{-- TOMBOL AKSI --}}
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">

                                        {{-- DETAIL --}}
                                        <button type="button" class="btn btn-sm btn-soft-primary btn-detail-alat"
                                            data-nama="{{ $item->nama_alat }}" data-kode="{{ $item->kode_alat }}"
                                            data-kategori="{{ $item->kategori->nama_kategori ?? '-' }}"
                                            data-jumlah="{{ $item->jumlah }}" data-kondisi="{{ $item->kondisi }}"
                                            data-deskripsi="{{ $item->deskripsi }}"
                                            data-foto="{{ $item->foto ? asset('storage/' . $item->foto) : '' }}"
                                            data-bs-toggle="modal" data-bs-target="#modalDetailAlat" title="Detail alat"
                                            aria-label="Detail alat">

                                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/eye.svg"
                                                class="pinjamin-action-icon" alt="">
                                        </button>

                                        {{-- EDIT --}}
                                        <button type="button" class="btn btn-sm btn-soft-primary btn-edit-alat"
                                            data-id="{{ $item->id }}" data-nama="{{ $item->nama_alat }}"
                                            data-kode="{{ $item->kode_alat }}" data-kategori="{{ $item->kategori_id }}"
                                            data-jumlah="{{ $item->jumlah }}" data-kondisi="{{ $item->kondisi }}"
                                            data-deskripsi="{{ $item->deskripsi }}"
                                            data-foto="{{ $item->foto ? asset('storage/' . $item->foto) : '' }}"
                                            data-bs-toggle="modal" data-bs-target="#modalEditAlat" title="Edit alat"
                                            aria-label="Edit alat">

                                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/pencil.svg"
                                                class="pinjamin-action-icon" alt="">
                                        </button>

                                        {{-- HAPUS --}}
                                        <button type="button" class="btn btn-sm btn-soft-danger btn-hapus-alat"
                                            data-nama="{{ $item->nama_alat }}"
                                            data-action="{{ route('alat.destroy', $item->id) }}" data-bs-toggle="modal"
                                            data-bs-target="#modalHapusAlat" title="Hapus alat" aria-label="Hapus alat">

                                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/trash.svg"
                                                class="pinjamin-action-icon" alt="">
                                        </button>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i data-feather="package" style="width:40px;height:40px;"
                                        class="text-muted mb-2"></i>

                                    <p class="text-muted mb-0">
                                        Belum ada data alat.
                                    </p>

                                    <small class="text-muted">
                                        Klik tombol Tambah Alat untuk membuat data baru.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($alat->hasPages())
                <div class="d-flex justify-content-end mt-3">
                    {{ $alat->links() }}
                </div>
            @endif

        </div>
    </div>

    {{-- MODAL TAMBAH ALAT --}}
    <div class="modal fade" id="modalTambahAlat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    <input type="hidden" name="_modal" value="tambah">

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Alat</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="nama_alat" class="form-label">
                                    Nama Alat <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="nama_alat" name="nama_alat"
                                    value="{{ old('_modal') === 'tambah' ? old('nama_alat') : '' }}" maxlength="255"
                                    placeholder="Contoh: Proyektor Epson" required>
                                @error('nama_alat')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="kode_alat" class="form-label">
                                    Kode Alat <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="kode_alat" name="kode_alat"
                                    value="{{ old('_modal') === 'tambah' ? old('kode_alat') : '' }}" maxlength="255"
                                    placeholder="Contoh: ALT-001" required>
                                @error('kode_alat')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="kategori_id" class="form-label">
                                    Kategori <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="kategori_id" name="kategori_id" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}"
                                            {{ old('_modal') === 'tambah' && old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="jumlah" class="form-label">
                                    Jumlah <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control" id="jumlah" name="jumlah"
                                    value="{{ old('_modal') === 'tambah' ? old('jumlah', 0) : 0 }}" min="0"
                                    required>
                                @error('jumlah')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="kondisi" class="form-label">
                                    Kondisi <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="kondisi" name="kondisi" required>
                                    <option value="Baik"
                                        {{ old('_modal') === 'tambah' && old('kondisi', 'Baik') === 'Baik' ? 'selected' : '' }}>
                                        Baik
                                    </option>
                                    <option value="Rusak Ringan"
                                        {{ old('_modal') === 'tambah' && old('kondisi') === 'Rusak Ringan' ? 'selected' : '' }}>
                                        Rusak Ringan
                                    </option>
                                    <option value="Rusak Berat"
                                        {{ old('_modal') === 'tambah' && old('kondisi') === 'Rusak Berat' ? 'selected' : '' }}>
                                        Rusak Berat
                                    </option>
                                </select>
                                @error('kondisi')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- FOTO --}}
                            <div class="col-12 mb-3">
                                <label for="foto" class="form-label">
                                    Foto Alat
                                </label>
                                <input type="file" class="form-control" id="foto" name="foto"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                                <small class="text-muted">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                </small>

                                <div class="mt-3 text-center">
                                    <img id="previewFotoTambah" src="" alt="Preview foto alat"
                                        class="alat-form-preview d-none">
                                </div>

                                @error('foto')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-12 mb-0">
                                <label for="deskripsi" class="form-label">
                                    Deskripsi
                                </label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" maxlength="2000"
                                    placeholder="Tuliskan deskripsi atau spesifikasi alat...">{{ old('_modal') === 'tambah' ? old('deskripsi') : '' }}</textarea>
                                @error('deskripsi')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-tambah-kategori">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/device-floppy.svg"
                                class="pinjamin-button-icon pinjamin-icon-white" alt="">
                            Simpan Alat
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL ALAT --}}
    <div class="modal fade" id="modalDetailAlat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Detail Alat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="row align-items-start">

                        <div class="col-md-5 text-center mb-3">
                            <img id="detailFoto" src="" alt="Foto alat" class="alat-detail-preview d-none">

                            <div id="detailFotoKosong" class="alat-detail-placeholder">
                                <i data-feather="image"></i>
                                <span>Foto belum tersedia</span>
                            </div>
                        </div>

                        <div class="col-md-7">
                            <h5 class="fw-semibold mb-1" id="detailNama"></h5>
                            <p class="text-muted mb-3" id="detailKode"></p>

                            <div class="mb-3">
                                <small class="text-muted d-block">Kategori</small>
                                <strong id="detailKategori"></strong>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block">Jumlah Stok</small>
                                <strong id="detailJumlah"></strong>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block">Kondisi</small>
                                <span id="detailKondisi"></span>
                            </div>

                            <div>
                                <small class="text-muted d-block">Deskripsi</small>
                                <p class="mb-0" id="detailDeskripsi"></p>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- MODAL EDIT ALAT --}}
    <div class="modal fade" id="modalEditAlat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <form id="formEditAlat" method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal" value="edit">
                    <input type="hidden" name="alat_id" id="edit_alat_id">

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Alat</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="edit_nama_alat" class="form-label">
                                    Nama Alat <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="edit_nama_alat" name="nama_alat"
                                    maxlength="255" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_kode_alat" class="form-label">
                                    Kode Alat <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="edit_kode_alat" name="kode_alat"
                                    maxlength="255" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_kategori_id" class="form-label">
                                    Kategori <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="edit_kategori_id" name="kategori_id" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}">
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="edit_jumlah" class="form-label">
                                    Jumlah <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control" id="edit_jumlah" name="jumlah"
                                    min="0" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="edit_kondisi" class="form-label">
                                    Kondisi <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="edit_kondisi" name="kondisi" required>
                                    <option value="Baik">Baik</option>
                                    <option value="Rusak Ringan">Rusak Ringan</option>
                                    <option value="Rusak Berat">Rusak Berat</option>
                                </select>
                            </div>

                            {{-- FOTO LAMA DAN FOTO BARU --}}
                            <div class="col-12 mb-3">
                                <label for="edit_foto" class="form-label">
                                    Foto Alat
                                </label>

                                <div class="mb-2">
                                    <small class="text-muted">Foto saat ini:</small>
                                </div>

                                <div class="mb-3">
                                    <img id="previewFotoEditLama" src="" alt="Foto alat saat ini"
                                        class="alat-form-preview d-none">

                                    <span id="fotoEditKosong" class="text-muted">
                                        Belum ada foto.
                                    </span>
                                </div>

                                <input type="file" class="form-control" id="edit_foto" name="foto"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                                <small class="text-muted">
                                    Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                                </small>

                                <div class="mt-3 text-center">
                                    <img id="previewFotoEditBaru" src="" alt="Preview foto baru"
                                        class="alat-form-preview d-none">
                                </div>
                            </div>

                            <div class="col-12 mb-0">
                                <label for="edit_deskripsi" class="form-label">
                                    Deskripsi
                                </label>
                                <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3" maxlength="2000"></textarea>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            Batal
                        </button>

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

    {{-- MODAL HAPUS ALAT --}}
    <div class="modal fade" id="modalHapusAlat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">

                <form id="formHapusAlat" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="modal-body text-center p-4">
                        <div class="mb-3">
                            <img src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/icons/filled/alert-triangle.svg"
                                class="pinjamin-delete-alert-icon" alt="">
                        </div>

                        <h5 class="text-danger">Hapus Alat?</h5>

                        <p class="text-muted mb-0">
                            Apakah kamu yakin ingin menghapus alat
                            <strong id="hapus_nama_alat"></strong>?
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>

                    <div class="modal-footer justify-content-center border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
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

    
<script src="{{ asset('js/app.js') }}"></script>
@endsection