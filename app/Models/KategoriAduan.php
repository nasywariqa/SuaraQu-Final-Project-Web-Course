<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriAduan extends Model
{
    protected $fillable = ['nama_kategori', 'deskripsi'];

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class, 'kategori_id');
    }
}
