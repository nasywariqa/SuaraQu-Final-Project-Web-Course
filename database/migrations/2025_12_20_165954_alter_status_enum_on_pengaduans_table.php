<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan nilai status lama masih valid sebelum alter.
        // Status lama: pending/diproses/selesai
        // Kita mapping: pending -> belum_divalidasi
        DB::statement("UPDATE pengaduans SET status = 'belum_divalidasi' WHERE status = 'pending'");

        // Ubah enum menjadi 4 status final
        DB::statement("ALTER TABLE pengaduans MODIFY status ENUM(
            'belum_divalidasi','sudah_divalidasi','diproses','selesai'
        ) NOT NULL DEFAULT 'belum_divalidasi'");
    }

    public function down(): void
    {
        // Kembalikan mapping: belum_divalidasi -> pending
        DB::statement("UPDATE pengaduans SET status = 'pending' WHERE status = 'belum_divalidasi'");

        DB::statement("ALTER TABLE pengaduans MODIFY status ENUM(
            'pending','diproses','selesai'
        ) NOT NULL DEFAULT 'pending'");
    }
};
