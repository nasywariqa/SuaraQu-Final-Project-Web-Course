<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tanggapans', function (Blueprint $table) {
            // 1) Tambah kolom baru dulu
            $table->foreignId('petugas_id')
                ->nullable()
                ->after('pengaduan_id');
        });

        // 2) Migrasi data lama (admin_id -> petugas_id)
        // Karena sebelumnya admin yang isi, sekarang kita pindahkan nilainya saja biar data tidak hilang.
        DB::statement("UPDATE tanggapans SET petugas_id = admin_id WHERE petugas_id IS NULL");

        Schema::table('tanggapans', function (Blueprint $table) {
            // 3) Pasang foreign key untuk petugas_id ke users
            $table->foreign('petugas_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();

            // 4) Enforce satu tanggapan per pengaduan
            $table->unique('pengaduan_id', 'tanggapans_pengaduan_id_unique');

            // 5) Drop FK admin_id dan kolomnya
            // Nama FK default biasanya: tanggapans_admin_id_foreign
            // dropForeign by column array aman kalau namanya default.
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');

            // 6) Setelah data dipindah, jadikan NOT NULL (kalau kamu mau wajib)
            $table->unsignedBigInteger('petugas_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('tanggapans', function (Blueprint $table) {
            // Balikkan: tambahkan admin_id
            $table->foreignId('admin_id')
                ->nullable()
                ->after('pengaduan_id');
        });

        // Copy balik data
        DB::statement("UPDATE tanggapans SET admin_id = petugas_id WHERE admin_id IS NULL");

        Schema::table('tanggapans', function (Blueprint $table) {
            // Pasang FK admin_id
            $table->foreign('admin_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();

            // Drop unique
            $table->dropUnique('tanggapans_pengaduan_id_unique');

            // Drop FK & kolom petugas_id
            $table->dropForeign(['petugas_id']);
            $table->dropColumn('petugas_id');

            // Jadikan admin_id NOT NULL
            $table->unsignedBigInteger('admin_id')->nullable(false)->change();
        });
    }
};

