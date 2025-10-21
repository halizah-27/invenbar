<x-main-layout :title-page="'Data Peminjaman'">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <x-notif-alert />

            <!-- Header dengan tombol dan pencarian -->
            <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
                <div class="d-flex gap-2">
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Peminjaman
                    </a>
                    <a href="{{ route('peminjaman.laporan') }}" class="btn btn-success" target="_blank">
                        <i class="bi bi-printer me-2"></i>Cetak Laporan Peminjaman
                    </a>
                </div>
                <div class="d-flex gap-2">
                <div class="d-flex gap-2">
                    <form method="GET" action="{{ route('peminjaman.index') }}" class="d-flex gap-0">
                        <input type="text" name="search" class="form-control" placeholder="Cari kode/nama peminjam/barang..." 
                               value="{{ request('search') }}" style="width: 300px; border-radius: 0.375rem 0 0 0.375rem;">
                        <button type="submit" class="btn btn-primary" style="border-radius: 0 0.375rem 0.375rem 0; margin-left: -1px;">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                    
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Semua Status
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('peminjaman.index') }}">Semua Status</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('peminjaman.index', ['status' => 'Dipinjam']) }}">
                                <i class="bi bi-hourglass-split me-2"></i>Dipinjam
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('peminjaman.index', ['status' => 'Terlambat']) }}">
                                <i class="bi bi-exclamation-circle me-2"></i>Terlambat
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('peminjaman.index', ['status' => 'Dikembalikan']) }}">
                                <i class="bi bi-check-circle me-2"></i>Dikembalikan
                            </a></li>
                        </ul>
                    </div>
                </div>
                </div>
            </div>

            <!-- Tabel Peminjaman -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-nowrap">#</th>
                            <th class="text-nowrap">Kode</th>
                            <th class="text-nowrap">Nama Barang</th>
                            <th class="text-nowrap">Peminjam</th>
                            <th class="text-nowrap">No. Telepon</th>
                            <th class="text-center text-nowrap">Jumlah</th>
                            <th class="text-center text-nowrap">Tgl Pinjam</th>
                            <th class="text-center text-nowrap">Tgl Kembali</th>
                            <th class="text-center text-nowrap">Status</th>
                            <th class="text-center text-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjaman as $index => $item)
                        <tr>
                            <td>{{ $peminjaman->firstItem() + $index }}</td>
                            <td>
                                <strong>{{ $item->kode_peminjaman }}</strong>
                            </td>
                            <td>
                                <strong>{{ $item->barang->nama_barang ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $item->barang->kode_barang ?? '-' }}</small>
                            </td>
                            <td>
                                <strong>{{ $item->nama_peminjam }}</strong>
                            </td>
                            <td>
                                {{ $item->telepon_peminjam ?? '-' }}
                            </td>
                            <td class="text-center">
                                <strong>{{ $item->jumlah_dipinjam }} Unit</strong>
                            </td>
                            <td class="text-center">
                                <strong>{{ $item->tanggal_pinjam->format('d/m/Y') }}</strong>
                            </td>
                            <td class="text-center" style="white-space: nowrap;">
                                <strong>{{ $item->tanggal_kembali_rencana->format('d/m/Y') }}</strong>
                                @if($item->tanggal_kembali_aktual)
                                <br>
                                <small class="text-success">Kembali: {{ $item->tanggal_kembali_aktual->format('d/m/Y') }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->status == 'Dipinjam')
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @elseif($item->status == 'Terlambat')
                                    <span class="badge bg-danger">Terlambat</span>
                                @else
                                    <span class="badge bg-success">Dikembalikan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div style="display: inline-flex; gap: 6px; flex-wrap: wrap; justify-content: center;">
                                    <a href="{{ route('peminjaman.show', $item->id) }}" 
                                       class="btn btn-sm btn-info" title="Lihat Detail">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    
                                    @if($item->status != 'Dikembalikan')
                                    <a href="{{ route('peminjaman.kembalikan', $item->id) }}" 
                                       class="btn btn-sm btn-success" title="Kembalikan Barang">
                                        <i class="bi bi-arrow-return-left"></i> Kembalikan
                                    </a>
                                    @endif

                                    @if($item->status == 'Dikembalikan')
                                    <form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus" 
                                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <div class="alert alert-info mb-0">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Tidak ada data peminjaman
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted small">
                    Menampilkan {{ $peminjaman->firstItem() ?? 0 }} sampai {{ $peminjaman->lastItem() ?? 0 }} 
                    dari {{ $peminjaman->total() }} data
                </div>
                {{ $peminjaman->links() }}
            </div>
        </div>
    </div>

    <style>
        .table td {
            vertical-align: middle;
            padding: 12px 8px;
        }

        .table th {
            white-space: nowrap;
            font-weight: 600;
        }

        .btn-sm {
            padding: 0.35rem 0.6rem;
            font-size: 0.875rem;
        }
    </style>
</x-main-layout>