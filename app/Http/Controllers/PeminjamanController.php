<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['barang.kategori', 'barang.lokasi']);

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_peminjaman', 'like', "%{$search}%")
                  ->orWhere('nama_peminjam', 'like', "%{$search}%")
                  ->orWhereHas('barang', function($q) use ($search) {
                      $q->where('nama_barang', 'like', "%{$search}%");
                  });
            });
        }

        // Filter status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Update status terlambat
        $this->updateStatusTerlambat();

        $peminjaman = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        // ✅ FILTER: Hanya barang yang boleh dipinjam dan stok > 0
        $barangs = Barang::with(['kategori', 'lokasi'])
            ->where('boleh_dipinjam', true)  // ← FILTER BARU
            ->where('jumlah', '>', 0)
            ->orderBy('nama_barang')
            ->get();
        
        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'nama_peminjam' => 'required|string|max:100',
            'email_peminjam' => 'nullable|email|max:100',
            'telepon_peminjam' => 'nullable|string|max:20',
            'jumlah_dipinjam' => 'required|integer|min:1',
            'tanggal_kembali_rencana' => 'required|date_format:Y-m-d\TH:i|after_or_equal:now',
            'kondisi_pinjam' => 'required|in:Baik,Rusak Ringan',
            'keterangan_kerusakan' => 'required_if:kondisi_pinjam,Rusak Ringan|nullable|string|max:500',
            'keterangan' => 'nullable|string'
        ], [
            'tanggal_kembali_rencana.date_format' => 'Format tanggal dan waktu tidak valid. Gunakan date picker.',
            'tanggal_kembali_rencana.after_or_equal' => 'Tanggal kembali harus lebih besar atau sama dengan waktu sekarang',
            'keterangan_kerusakan.required_if' => 'Keterangan kerusakan wajib diisi jika kondisi barang rusak ringan',
            'keterangan_kerusakan.max' => 'Keterangan kerusakan maksimal 500 karakter'
        ]);

        DB::beginTransaction();
        try {
            $barang = Barang::findOrFail($request->barang_id);

            // ✅ VALIDASI: Cek apakah barang boleh dipinjam
            if (!$barang->boleh_dipinjam) {
                return back()
                    ->withInput()
                    ->with('error', 'Barang ini tidak dapat dipinjam!');
            }

            // Validasi stok
            if ($request->jumlah_dipinjam > $barang->jumlah) {
                return back()
                    ->withInput()
                    ->with('error', 'Stok tidak mencukupi! Tersedia: ' . $barang->jumlah . ' ' . $barang->satuan);
            }

            $kodePeminjaman = Peminjaman::generateKode();

            $status = 'Dipinjam';
            if (Carbon::parse($request->tanggal_kembali_rencana)->isPast()) {
                $status = 'Terlambat';
            }

            Peminjaman::create([
                'kode_peminjaman' => $kodePeminjaman,
                'barang_id' => $request->barang_id,
                'nama_peminjam' => $request->nama_peminjam,
                'email_peminjam' => $request->email_peminjam,
                'telepon_peminjam' => $request->telepon_peminjam,
                'jumlah_dipinjam' => $request->jumlah_dipinjam,
                'tanggal_pinjam' => now(),
                'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
                'kondisi_pinjam' => $request->kondisi_pinjam,
                'keterangan_kerusakan' => $request->keterangan_kerusakan,
                'status' => $status,
                'keterangan' => $request->keterangan
            ]);

            $barang->decrement('jumlah', $request->jumlah_dipinjam);

            DB::commit();
            return redirect()->route('peminjaman.index')
                ->with('success', 'Peminjaman berhasil ditambahkan dengan kode: ' . $kodePeminjaman);
            
        } catch (\Exception $e) {
            DB::rollback();
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['barang.kategori', 'barang.lokasi'])->findOrFail($id);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::with(['barang'])->findOrFail($id);
        
        if ($peminjaman->status == 'Dikembalikan') {
            return back()->with('error', 'Barang sudah dikembalikan!');
        }

        return view('peminjaman.kembalikan', compact('peminjaman'));
    }

    public function updateKembali(Request $request, $id)
    {
        $request->validate([
            'kondisi_kembali' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'keterangan_kembali' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status == 'Dikembalikan') {
                return back()->with('error', 'Barang sudah dikembalikan!');
            }

            // Update peminjaman
            $keteranganLengkap = $peminjaman->keterangan;
            if ($request->keterangan_kembali) {
                $keteranganLengkap .= "\n\nKeterangan Pengembalian: " . $request->keterangan_kembali;
            }

            $peminjaman->update([
                'tanggal_kembali_aktual' => now(),
                'kondisi_kembali' => $request->kondisi_kembali,
                'status' => 'Dikembalikan',
                'keterangan' => $keteranganLengkap
            ]);

            // ✅ KEMBALIKAN STOK BARANG
            $barang = $peminjaman->barang;
            $barang->increment('jumlah', $peminjaman->jumlah_dipinjam);

            // Update kondisi barang jika rusak
            if ($request->kondisi_kembali != 'Baik') {
                $barang->update(['kondisi' => $request->kondisi_kembali]);
            }

            DB::commit();
            return redirect()->route('peminjaman.index')
                ->with('success', 'Barang berhasil dikembalikan!');
            
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);
            
            if ($peminjaman->status == 'Dipinjam' || $peminjaman->status == 'Terlambat') {
                return back()->with('error', 'Tidak dapat menghapus peminjaman yang masih aktif!');
            }

            $peminjaman->delete();
            return redirect()->route('peminjaman.index')
                ->with('success', 'Data peminjaman berhasil dihapus!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Helper: Update status terlambat
    private function updateStatusTerlambat()
    {
        Peminjaman::where('status', 'Dipinjam')
            ->where('tanggal_kembali_rencana', '<', Carbon::now())
            ->update(['status' => 'Terlambat']);
    }

    // API: Get barang info
    public function getBarangInfo($id)
    {
        $barang = Barang::with(['kategori', 'lokasi'])->findOrFail($id);
        
        // ✅ TAMBAHKAN: Info boleh_dipinjam, jenis_barang, sumber_dana
        $jumlahDipinjam = Peminjaman::where('barang_id', $id)
            ->whereIn('status', ['Dipinjam', 'Terlambat'])
            ->sum('jumlah_dipinjam');
        
        $jumlahTotal = $barang->jumlah + $jumlahDipinjam;
        
        return response()->json([
            'success' => true,
            'data' => [
                'nama' => $barang->nama_barang,
                'kode' => $barang->kode_barang,
                'kategori' => $barang->kategori->nama_kategori ?? '-',
                'lokasi' => $barang->lokasi->nama_lokasi ?? '-',
                'jumlah_total' => $jumlahTotal,
                'jumlah_dipinjam' => $jumlahDipinjam,
                'jumlah_tersedia' => $barang->jumlah,
                'kondisi' => $barang->kondisi,
                'satuan' => $barang->satuan,
                'boleh_dipinjam' => $barang->boleh_dipinjam,
                'jenis_barang' => $barang->jenis_barang,
                'kode_induk' => $barang->kode_induk,
                'sumber_dana' => $barang->sumber_dana
            ]
        ]);
    }

    public function Cetaklaporan(Request $request)
    {
        $query = Peminjaman::with('barang')
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan periode tanggal
        if ($request->filled('dari')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->sampai);
        }

        // Ambil semua data tanpa pagination untuk laporan
        $peminjaman = $query->get();

        return view('peminjaman.laporan', compact('peminjaman'));
    }
}