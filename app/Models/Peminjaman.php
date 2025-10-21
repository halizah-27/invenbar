<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'kode_peminjaman',
        'barang_id',
        'nama_peminjam',
        'email_peminjam',
        'telepon_peminjam',
        'jumlah_dipinjam',
        'tanggal_pinjam',
        'tanggal_kembali_rencana',
        'tanggal_kembali_aktual',
        'kondisi_pinjam',
        'kondisi_kembali',
        'status',
        'keterangan',
        'keterangan_kerusakan'
    ];

    // PERBAIKAN: Casting datetime tanpa format khusus
    protected $casts = [
        'tanggal_pinjam' => 'datetime',
        'tanggal_kembali_rencana' => 'datetime',
        'tanggal_kembali_aktual' => 'datetime',
    ];

    // Relationship dengan Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    // Auto generate kode peminjaman
    public static function generateKode()
    {
        $lastPeminjaman = self::orderBy('id', 'desc')->first();
        
        if (!$lastPeminjaman) {
            return 'PJM001';
        }
        
        $lastNumber = intval(substr($lastPeminjaman->kode_peminjaman, 3));
        $newNumber = $lastNumber + 1;
        
        return 'PJM' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    // Check apakah peminjaman terlambat
    public function isTerlambat()
    {
        if ($this->status == 'Dikembalikan') {
            return false;
        }
        
        return Carbon::now()->greaterThan($this->tanggal_kembali_rencana);
    }
}