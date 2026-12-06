
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('peminjaman')
            ->orderBy('id')
            ->each(function ($peminjaman) {
                // Buat nomor otomatis untuk data lama.
                DB::table('peminjaman')
                    ->where('id', $peminjaman->id)
                    ->update([
                        'kode_peminjaman' => 'PJM-' .
                            str_pad($peminjaman->id, 3, '0', STR_PAD_LEFT),
                        'tanggal_pengajuan' => $peminjaman->created_at
                            ? date('Y-m-d', strtotime($peminjaman->created_at))
                            : $peminjaman->tanggal_pinjam,
                    ]);

                // Pindahkan alat lama ke tabel detail.
                if ($peminjaman->alat_id) {
                    $detailId = DB::table('detail_peminjaman')
                        ->insertGetId([
                            'peminjaman_id' => $peminjaman->id,
                            'alat_id' => $peminjaman->alat_id,
                            'jumlah_pinjam' => $peminjaman->jumlah_pinjam ?? 1,
                            'tanggal_pinjam' => $peminjaman->tanggal_pinjam,
                            'tanggal_kembali' => $peminjaman->tanggal_kembali,
                            'status_persetujuan' => in_array(
                                $peminjaman->status,
                                ['Disetujui', 'Dikembalikan', 'Dipinjam'],
                                true
                            ) ? 'Disetujui' : (
                                $peminjaman->status === 'Ditolak'
                                ? 'Ditolak'
                                : 'Menunggu'
                            ),
                            'created_at' => $peminjaman->created_at,
                            'updated_at' => $peminjaman->updated_at,
                        ]);

                    // Pindahkan catatan pengembalian lama.
                    $pengembalian = DB::table('pengembalians')
                        ->where('peminjaman_id', $peminjaman->id)
                        ->first();

                    if ($pengembalian) {
                        DB::table('detail_pengembalian')
                            ->insert([
                                'pengembalian_id' => $pengembalian->id,
                                'detail_peminjaman_id' => $detailId,
                                'jumlah_dikembalikan' => $peminjaman->jumlah_pinjam ?? 1,
                                'kondisi_alat' => $pengembalian->kondisi_alat,
                                'catatan' => $pengembalian->catatan,
                                'created_at' => $pengembalian->created_at,
                                'updated_at' => $pengembalian->updated_at,
                            ]);
                    }
                }
            });
    }

    public function down(): void
    {
        // Data hasil pemindahan tidak dihapus otomatis
        // agar tidak berisiko menghilangkan data transaksi.
    }
};
