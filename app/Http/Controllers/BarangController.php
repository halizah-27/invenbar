<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BarangController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware('permission:manage barang', except: ['destroy']),
            new Middleware('permission:delete barang', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $search = $request->search;

        $barangs = Barang::with(['kategori', 'lokasi'])
            ->when($search, function ($query, $search) {
                $query->where('nama_barang', 'like', '%' . $search . '%')
                    ->orWhere('kode_barang', 'like', '%' . $search . '%');
            })
            ->latest()->paginate()->withQueryString();

        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        $lokasi = Lokasi::all();
        $barang = new Barang();

        return view('barang.create', compact('barang', 'kategori', 'lokasi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:50',
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi_id'   => 'required|exists:lokasis,id',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|string|max:20',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'keterangan_kerusakan' => 'required_if:kondisi,Rusak Ringan,Rusak Berat|nullable|string|max:1000',
            'tanggal_pengadaan' => 'required|date',
            'sumber_dana' => 'required|in:Pemerintah,Swadaya,Donatur',
            'boleh_dipinjam' => 'required|boolean',
            'jenis_barang' => 'required|in:Unik,Massal',
            'kode_induk' => 'required_if:jenis_barang,Unik|nullable|string|max:10',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'keterangan_kerusakan.required_if' => 'Keterangan kerusakan wajib diisi untuk barang yang rusak',
        ]);

        DB::beginTransaction();
        try {
            $jumlah = $validated['jumlah'];
            $jenisBarang = $validated['jenis_barang'];
            
            // ✅ LOGIKA BARU: Auto set boleh_dipinjam = false jika Rusak Berat
            if ($validated['kondisi'] === 'Rusak Berat') {
                $validated['boleh_dipinjam'] = false;
            }

            // Handle upload gambar
            if ($request->hasFile('gambar')) {
                $validated['gambar'] = $request->file('gambar')->store(null, 'gambar-barang');
            }

            if ($jenisBarang === 'Unik') {
                // Barang Unik: Buat multiple records dengan kode unik
                $kodeInduk = strtoupper($validated['kode_induk']);
                
                // Cek berapa banyak barang dengan kode induk yang sama
                $existingCount = Barang::where('kode_induk', $kodeInduk)->count();

                for ($i = 0; $i < $jumlah; $i++) {
                    $kodeBarang = Barang::generateKodeUnik($kodeInduk, $existingCount + $i);
                    
                    Barang::create([
                        'kode_barang' => $kodeBarang,
                        'nama_barang' => $validated['nama_barang'],
                        'kategori_id' => $validated['kategori_id'],
                        'lokasi_id' => $validated['lokasi_id'],
                        'jumlah' => 1, // Setiap barang unik jumlahnya 1
                        'satuan' => $validated['satuan'],
                        'kondisi' => $validated['kondisi'],
                        'keterangan_kerusakan' => $validated['keterangan_kerusakan'] ?? null,
                        'tanggal_pengadaan' => $validated['tanggal_pengadaan'],
                        'sumber_dana' => $validated['sumber_dana'],
                        'boleh_dipinjam' => $validated['boleh_dipinjam'],
                        'jenis_barang' => 'Unik',
                        'kode_induk' => $kodeInduk,
                        'gambar' => $validated['gambar'] ?? null,
                    ]);
                }

                $message = "Berhasil menambahkan {$jumlah} barang unik dengan kode {$kodeInduk}001 - {$kodeInduk}" . str_pad($jumlah, 3, '0', STR_PAD_LEFT);
            } else {
                // Barang Massal: Buat 1 record dengan jumlah sesuai input
                $kodeBarang = $this->generateKodeBarangMassal($validated['nama_barang']);
                
                $validated['kode_barang'] = $kodeBarang;
                $validated['kode_induk'] = null;
                
                Barang::create($validated);

                $message = "Data barang massal berhasil ditambahkan dengan kode {$kodeBarang}";
            }

            DB::commit();

            return redirect()->route('barang.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Barang $barang)
    {
        $barang->load(['kategori', 'lokasi']);

        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $kategori = Kategori::all();
        $lokasi = Lokasi::all();

        return view('barang.edit', compact('barang', 'kategori', 'lokasi'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:50',
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi_id'   => 'required|exists:lokasis,id',
            'satuan' => 'required|string|max:20',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'keterangan_kerusakan' => 'required_if:kondisi,Rusak Ringan,Rusak Berat|nullable|string|max:1000',
            'tanggal_pengadaan' => 'required|date',
            'sumber_dana' => 'required|in:Pemerintah,Swadaya,Donatur',
            'boleh_dipinjam' => 'required|boolean',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'keterangan_kerusakan.required_if' => 'Keterangan kerusakan wajib diisi untuk barang yang rusak',
        ]);

        // ✅ LOGIKA BARU: Auto set boleh_dipinjam = false jika Rusak Berat
        if ($validated['kondisi'] === 'Rusak Berat') {
            $validated['boleh_dipinjam'] = false;
        }

        if ($request->hasFile('gambar')) {
            if ($barang->gambar) {
                Storage::disk('gambar-barang')->delete($barang->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store(null, 'gambar-barang');
        }

        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->gambar) {
            Storage::disk('gambar-barang')->delete($barang->gambar);
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }

    public function cetakLaporan()
    {
        $barangs = Barang::with(['kategori', 'lokasi'])->get();

        $data = [
            'title' => 'Laporan Data Barang Inventaris',
            'date' => date('d F Y'),
            'barangs' => $barangs
        ];

        $pdf = Pdf::loadView('barang.laporan', $data);

        return $pdf->stream('laporan-inventaris-barang.pdf');
    }

    // ✅ Helper: Generate kode barang untuk barang massal
    private function generateKodeBarangMassal($namaBarang)
    {
        // Ambil 3 huruf pertama dari nama barang
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $namaBarang), 0, 3));
        
        // Cari kode terakhir dengan prefix yang sama
        $lastBarang = Barang::where('kode_barang', 'like', $prefix . '%')
            ->where('jenis_barang', 'Massal')
            ->orderBy('kode_barang', 'desc')
            ->first();

        if ($lastBarang) {
            // Ambil nomor dari kode terakhir dan tambahkan 1
            $lastNumber = intval(substr($lastBarang->kode_barang, strlen($prefix)));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}