<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AlatController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mengelola data alat.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(Auth::user()?->role === 'Admin', 403);
    }

    /**
     * Menampilkan daftar alat.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = Alat::with('kategori');

        // Pencarian nama atau kode alat
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_alat', 'like', "%{$search}%")
                    ->orWhere('kode_alat', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter kondisi
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $alat = $query->latest()->paginate(10)->withQueryString();

        $totalAlat = Alat::count();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('alat.index', compact(
            'alat',
            'totalAlat',
            'kategoris'
        ));
    }

    /**
     * Menyimpan alat baru.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama_alat' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in([
                'Baik',
                'Rusak Ringan',
                'Rusak Berat',
            ])],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kategori_id.required' => 'Kategori alat wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'jumlah.required' => 'Jumlah alat wajib diisi.',
            'jumlah.integer' => 'Jumlah alat harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah alat tidak boleh kurang dari 0.',
            'kondisi.required' => 'Kondisi alat wajib dipilih.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('alat', 'public');
        }

        DB::transaction(function () use ($validated) {
            // Buat kode sementara yang unik.
            $validated['kode_alat'] = 'TEMP-' . Str::uuid();

            // Simpan alat terlebih dahulu agar mendapatkan ID.
            $alat = Alat::create($validated);

            // Bentuk kode berdasarkan ID alat.
            $alat->update([
                'kode_alat' => 'ALT-' . str_pad($alat->id, 3, '0', STR_PAD_LEFT),
            ]);
        });

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data alat berhasil ditambahkan.');
    }

    /**
     * Memperbarui data alat.
     */
    public function update(Request $request, Alat $alat)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama_alat' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in([
                'Baik',
                'Rusak Ringan',
                'Rusak Berat',
            ])],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kategori_id.required' => 'Kategori alat wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'kode_alat.required' => 'Kode alat wajib diisi.',
            'kode_alat.unique' => 'Kode alat sudah digunakan.',
            'jumlah.required' => 'Jumlah alat wajib diisi.',
            'jumlah.integer' => 'Jumlah alat harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah alat tidak boleh kurang dari 0.',
            'kondisi.required' => 'Kondisi alat wajib dipilih.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Simpan foto baru jika pengguna mengunggah foto pengganti.
        if ($request->hasFile('foto')) {
            $fotoLama = $alat->foto;

            $validated['foto'] = $request->file('foto')->store('alat', 'public');

            if ($fotoLama) {
                Storage::disk('public')->delete($fotoLama);
            }
        } else {
            unset($validated['foto']);
        }

        $alat->update($validated);

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    /**
     * Menghapus data alat.
     */
    public function destroy(Alat $alat)
    {
        $this->authorizeAdmin();

        // Lindungi alat yang sudah memiliki riwayat peminjaman.
        $memilikiRiwayat = Peminjaman::where('alat_id', $alat->id)->exists();

        if ($memilikiRiwayat) {
            return redirect()
                ->route('alat.index')
                ->with('error', 'Alat tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
        }

        // Hapus file foto dari penyimpanan.
        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }

        $alat->delete();

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data alat berhasil dihapus.');
    }
}
