<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KategoriAduanSeeder::class,
        ]);
        
        $users = [
            [
                'name' => 'Admin Utama',
                'email' => 'admin@example.com',
                'password' => 'admin123',
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas 1',
                'email' => 'petugas@example.com',
                'password' => 'petugas123',
                'role' => 'petugas',
            ],
            [
                'name' => 'User Masyarakat',
                'email' => 'user@example.com',
                'password' => 'user123',
                'role' => 'masyarakat',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make($user['password']),
                    'role' => $user['role'],
                    'email_verified_at' => Carbon::now(),
                ]
            );
        }
    }
}
