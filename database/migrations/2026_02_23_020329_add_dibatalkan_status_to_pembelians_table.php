<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (config('database.default') === 'mysql') {
            // Raw statement for MySQL ENUM update
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE pembelians MODIFY COLUMN status ENUM('Verifikasi', 'Proses', 'Kirim', 'Sampai', 'Selesai', 'Dibatalkan') DEFAULT 'Verifikasi'");
        } else {
            // For SQLite (testing)
            Schema::table('pembelians', function (Blueprint $table) {
                $table->string('status')->default('Verifikasi')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (config('database.default') === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE pembelians MODIFY COLUMN status ENUM('Verifikasi', 'Proses', 'Kirim', 'Sampai', 'Selesai') DEFAULT 'Verifikasi'");
        } else {
            Schema::table('pembelians', function (Blueprint $table) {
                $table->string('status')->default('Verifikasi')->change();
            });
        }
    }
};
