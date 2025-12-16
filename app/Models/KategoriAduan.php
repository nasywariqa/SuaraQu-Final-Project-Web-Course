<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriAduan extends Model
{
    protected $table = 'kategori_aduan';

    protected $fillable = ['nama_kategori', 'deskripsi'];

    public function pengaduan() {
        return $this->hasMany(Pengaduan::class);
    }

}
