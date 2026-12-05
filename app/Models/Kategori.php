<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Alat;

class Kategori extends Model
{
    protected $table = 'kategoris';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function alat()
    {
        return $this->hasMany(Alat::class, 'kategori_id');
    }
}
