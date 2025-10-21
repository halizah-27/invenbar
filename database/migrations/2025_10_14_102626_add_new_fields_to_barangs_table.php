<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->enum('sumber_dana', ['Pemerintah', 'Swadaya', 'Donatur'])
                  ->default('Pemerintah')
                  ->after('tanggal_pengadaan');
            
            $table->boolean('boleh_dipinjam')
                  ->default(true)
                  ->after('sumber_dana');
            
            $table->enum('jenis_barang', ['Unik', 'Massal'])
                  ->default('Massal')
                  ->after('boleh_dipinjam')
                  ->comment('Unik: Barang yang perlu kode individual (Komputer, Proyektor). Massal: Barang umum (Spidol, Kertas)');
            
            $table->string('kode_induk', 50)
                  ->nullable()
                  ->after('jenis_barang')
                  ->comment('Kode induk untuk barang unik, misal: YT untuk komputer');
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['sumber_dana', 'boleh_dipinjam', 'jenis_barang', 'kode_induk']);
        });
    }
};