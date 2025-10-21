<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'lokasi_id',
        'jumlah',
        'satuan',
        'kondisi',
        'keterangan_kerusakan',
        'tanggal_pengadaan',
        'gambar',
        'sumber_dana',
        'boleh_dipinjam',
        'jenis_barang',
        'kode_induk'
    ];

    protected $casts = [
        'tanggal_pengadaan' => 'date',
        'boleh_dipinjam' => 'boolean',
    ];

    // Relationships
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'barang_id');
    }

    // ✅ Helper: Get jumlah yang sedang dipinjam
    public function getJumlahDipinjamAttribute()
    {
        return $this->peminjaman()
            ->whereIn('status', ['Dipinjam', 'Terlambat'])
            ->sum('jumlah_dipinjam');
    }

    // ✅ Helper: Get jumlah tersedia
    public function getJumlahTersediaAttribute()
    {
        return $this->jumlah;
    }

    // ✅ Helper: Get jumlah total
    public function getJumlahTotalAttribute()
    {
        return $this->jumlah + $this->jumlah_dipinjam;
    }

    // ✅ Helper: Cek apakah stok tersedia
    public function isStokTersedia($jumlah = 1)
    {
        return $this->jumlah >= $jumlah;
    }

    // ✅ NEW: Generate kode barang untuk barang unik
    public static function generateKodeUnik($kodeInduk, $existingCount = 0)
    {
        $nomor = $existingCount + 1;
        return $kodeInduk . str_pad($nomor, 3, '0', STR_PAD_LEFT);
    }

    // ✅ NEW: Get all barang dengan kode induk yang sama
    public static function getBarangByKodeInduk($kodeInduk)
    {
        return self::where('kode_induk', $kodeInduk)->get();
    }
}