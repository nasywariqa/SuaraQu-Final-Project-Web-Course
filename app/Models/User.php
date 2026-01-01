<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class);
    }
    public function logAktivitas()
    {
    
        return $this->hasMany(LogAktivitas::class, 'user_id');
    }

    public function tanggapans()
    {
        return $this->hasMany(Tanggapan::class, 'petugas_id');
    }

    public function isMasyarakat(): bool
    {
        return $this->role === 'masyarakat';
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
