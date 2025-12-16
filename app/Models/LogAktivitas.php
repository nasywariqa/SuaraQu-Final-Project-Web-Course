<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    protected $fillable = ['admin_id', 'aksi', 'detail'];

    public function admin() {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
