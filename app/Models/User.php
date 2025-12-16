<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    // Relasi ke profile
    public function profile() {
        return $this->hasOne(Profile::class);
    }

    // Relasi ke pengaduan (hanya masyarakat)
    public function pengaduan() {
        return $this->hasMany(Pengaduan::class);
    }

    // Relasi ke log aktivitas admin
    public function logAktivitas() {
        return $this->hasMany(LogAktivitas::class, 'admin_id');
    }
    // role checkers
    public function isMasyarakat()
    {
        return $this->role === 'masyarakat';
    }

    public function isPetugas()
    {   
        return $this->role === 'petugas';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
