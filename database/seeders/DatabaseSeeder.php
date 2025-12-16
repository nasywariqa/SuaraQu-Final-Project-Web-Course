<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
            User::create([
                'name'     => $user['name'],
                'email'    => $user['email'],
                'password' => Hash::make($user['password']),
                'role'     => $user['role'],
            ]);
        }
    }
}
