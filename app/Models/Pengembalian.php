<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalians';

    protected $fillable = [
        'peminjaman_id',
        'tanggal_dikembalikan',
        'kondisi_alat',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dikembalikan' => 'date',
        ];
    }

    // Relasi ke data peminjaman.
    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }
}
