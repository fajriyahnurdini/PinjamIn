<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\DetailPengembalian;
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

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function detailPengembalian(): HasMany
    {
        return $this->hasMany(
            DetailPengembalian::class,
            'pengembalian_id'
        );
    }
}
