<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id', 'nik', 'alamat', 'no_hp', 'foto_ktp', 'is_verified'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
