<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar kategori.
     */
    public function index(Request $request)
    {
        abort_unless(Auth::user()?->role === 'Admin', 403);

        $query = Kategori::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('nama_kategori', 'like', "%{$search}%");
        }

        $kategoris = $query->latest()->paginate(10)->withQueryString();

        return view('kategori.index', compact('kategoris'));
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(Request $request)
    {
        abort_unless(Auth::user()?->role === 'Admin', 403);

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                'unique:kategoris,nama_kategori',
            ],
            'deskripsi' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori tersebut sudah digunakan.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);

        Kategori::create($validated);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Memperbarui kategori.
     */
    public function update(Request $request, Kategori $kategori)
    {
        abort_unless(Auth::user()?->role === 'Admin', 403);

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategoris', 'nama_kategori')->ignore($kategori->id),
            ],
            'deskripsi' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori tersebut sudah digunakan.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);

        $kategori->update($validated);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori.
     */
    public function destroy(Kategori $kategori)
    {
        abort_unless(Auth::user()?->role === 'Admin', 403);

        // Jangan hapus kategori jika masih digunakan oleh data alat.
        if ($kategori->alat()->exists()) {
            return redirect()
                ->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data alat.');
        }

        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
