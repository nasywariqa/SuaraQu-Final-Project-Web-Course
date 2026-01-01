<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriAduan;

class KategoriAduanSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            [
                'nama_kategori' => 'Jalan Rusak',
                'deskripsi' => 'Kerusakan jalan umum seperti berlubang atau retak',
            ],
            [
                'nama_kategori' => 'Lampu Jalan Mati',
                'deskripsi' => 'Lampu penerangan jalan tidak berfungsi',
            ],
            [
                'nama_kategori' => 'Drainase / Banjir',
                'deskripsi' => 'Saluran air tersumbat atau menyebabkan banjir',
            ],
            [
                'nama_kategori' => 'Fasilitas Umum',
                'deskripsi' => 'Kerusakan fasilitas umum lainnya',
            ],
            [
                'nama_kategori' => 'Keamanan Lingkungan',
                'deskripsi' => 'Gangguan keamanan dan ketertiban masyarakat',
            ],
        ];

        foreach ($kategoris as $kategori) {
            KategoriAduan::updateOrCreate(
                ['nama_kategori' => $kategori['nama_kategori']],
                ['deskripsi' => $kategori['deskripsi']]
            );
        }
    }
}
