<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->string('kode_peminjaman')
                ->nullable()
                ->unique()
                ->after('id');

            $table->date('tanggal_pengajuan')
                ->nullable()
                ->after('user_id');

            // Satu pengajuan nantinya dapat berisi banyak alat.
            // Kolom lama dipertahankan untuk kompatibilitas data.
            $table->foreignId('alat_id')
                ->nullable()
                ->change();

            $table->date('tanggal_pinjam')
                ->nullable()
                ->change();

            $table->date('tanggal_kembali')
                ->nullable()
                ->change();

            $table->integer('jumlah_pinjam')
                ->nullable()
                ->change();

            $table->string('status')->default('Menunggu')->change();
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropUnique(['kode_peminjaman']);
            $table->dropColumn([
                'kode_peminjaman',
                'tanggal_pengajuan',
            ]);

            // Kolom lama tidak dikembalikan menjadi NOT NULL
            // agar data lama tetap aman.
        });
    }
};
