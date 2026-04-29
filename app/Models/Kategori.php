<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Alat;

class Kategori extends Model
{
    protected $fillable = [
        'nama_kategori',
    ];

    public function alat()
    {
        return $this->hasMany(Alat::class);
    }
}
