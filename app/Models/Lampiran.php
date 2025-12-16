<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lampiran extends Model
{
    protected $table = 'lampiran';

    protected $fillable = ['pengaduan_id', 'file_path', 'tipe_file'];

    public function pengaduan() {
        return $this->belongsTo(Pengaduan::class);
    }
}
