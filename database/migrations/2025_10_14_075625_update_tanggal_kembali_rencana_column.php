<?php
// FILE: database/migrations/2025_10_14_update_tanggal_kembali_rencana_column.php
// (Nama file bisa berbeda, sesuaikan dengan timestamp saat dibuat)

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
        Schema::table('peminjaman', function (Blueprint $table) {
            // Ubah kolom tanggal_kembali_rencana dari DATE menjadi DATETIME
            $table->dateTime('tanggal_kembali_rencana')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Rollback: Ubah kembali dari DATETIME ke DATE
            $table->date('tanggal_kembali_rencana')->change();
        });
    }
};