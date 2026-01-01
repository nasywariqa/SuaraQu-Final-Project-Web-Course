<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id');
        });

        // Copy data lama
        DB::statement("UPDATE log_aktivitas SET user_id = admin_id WHERE user_id IS NULL");

        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();

            // Drop FK + kolom admin_id
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');

            // Optional: enforce NOT NULL
            // Kalau error karena DBAL, biarkan nullable dulu.
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->foreignId('admin_id')->nullable()->after('id');
        });

        DB::statement("UPDATE log_aktivitas SET admin_id = user_id WHERE admin_id IS NULL");

        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->foreign('admin_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();

            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');

            $table->unsignedBigInteger('admin_id')->nullable(false)->change();
        });
    }
};
