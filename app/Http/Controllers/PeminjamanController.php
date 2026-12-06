<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /**
     * Memastikan halaman hanya dapat diakses Peminjam.
     */
    private function authorizePeminjam(): void
    {
        abort_unless(Auth::user()?->role === 'Peminjam', 403);
    }

    /**
     * Menampilkan katalog alat untuk Peminjam.
     */
    public function katalog(Request $request)
    {
        $this->authorizePeminjam();

        $query = Alat::with('kategori')
            ->where('jumlah', '>', 0)
            ->where('kondisi', 'Baik');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_alat', 'like', "%{$search}%")
                    ->orWhere('kode_alat', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $alat = $query->orderBy('nama_alat')
            ->paginate(12)
            ->withQueryString();

        $jumlahKeranjang = count(session('keranjang_peminjaman', []));

        return view('peminjaman.katalog', compact(
            'alat',
            'jumlahKeranjang'
        ));
    }

    /**
     * Menambahkan alat ke keranjang.
     */
    public function tambahKeranjang(Request $request, Alat $alat)
    {
        $this->authorizePeminjam();

        if ($alat->kondisi !== 'Baik' || $alat->jumlah < 1) {
            return back()->with('error', 'Alat tidak tersedia untuk dipinjam.');
        }

        $keranjang = session('keranjang_peminjaman', []);
        $id = (string) $alat->id;

        if (isset($keranjang[$id])) {
            $jumlahBaru = $keranjang[$id]['jumlah'] + 1;
        } else {
            $jumlahBaru = 1;
        }

        if ($jumlahBaru > $alat->jumlah) {
            return back()->with(
                'error',
                'Jumlah yang dipilih melebihi stok alat tersedia.'
            );
        }

        $keranjang[$id] = [
            'alat_id' => $alat->id,
            'nama_alat' => $alat->nama_alat,
            'kode_alat' => $alat->kode_alat,
            'foto' => $alat->foto,
            'jumlah' => $jumlahBaru,
        ];

        session(['keranjang_peminjaman' => $keranjang]);

        return back()->with('success', 'Alat berhasil ditambahkan ke keranjang.');
    }

    /**
     * Menampilkan isi keranjang.
     */
    public function keranjang()
    {
        $this->authorizePeminjam();

        $keranjang = session('keranjang_peminjaman', []);

        return view('peminjaman.keranjang', compact('keranjang'));
    }

    /**
     * Mengubah jumlah alat dalam keranjang.
     */
    public function ubahJumlah(Request $request, Alat $alat)
    {
        $this->authorizePeminjam();

        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $keranjang = session('keranjang_peminjaman', []);
        $id = (string) $alat->id;

        if (!isset($keranjang[$id])) {
            return back()->with('error', 'Alat tidak ditemukan dalam keranjang.');
        }

        if (
            $alat->kondisi !== 'Baik' ||
            $validated['jumlah'] > $alat->jumlah
        ) {
            return back()->with('error', 'Jumlah melebihi stok alat tersedia.');
        }

        $keranjang[$id]['jumlah'] = $validated['jumlah'];

        session(['keranjang_peminjaman' => $keranjang]);

        return back()->with('success', 'Jumlah alat berhasil diperbarui.');
    }

    /**
     * Menghapus alat dari keranjang.
     */
    public function hapusKeranjang(Alat $alat)
    {
        $this->authorizePeminjam();

        $keranjang = session('keranjang_peminjaman', []);
        $id = (string) $alat->id;

        unset($keranjang[$id]);

        session(['keranjang_peminjaman' => $keranjang]);

        return back()->with('success', 'Alat berhasil dihapus dari keranjang.');
    }
}
