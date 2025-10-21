<x-table-list>
    <x-slot name="header">
        <tr>
            <th>#</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Jumlah</th>
            <th class="text-nowrap">Sumber Dana</th>
            <th class="text-center text-nowrap">Kondisi</th>
            <th>Status Pinjam</th>
            <th>&nbsp;</th>
        </tr>
    </x-slot>

    @forelse ($barangs as $index => $barang)
        @php
            // Hitung jumlah yang sedang dipinjam
            $jumlahDipinjam = $barang->peminjaman()
                ->whereIn('status', ['Dipinjam', 'Terlambat'])
                ->sum('jumlah_dipinjam');
        @endphp
        <tr>
            <td>{{ $barangs->firstItem() + $index }}</td>
            <td>
                <strong>{{ $barang->kode_barang }}</strong>
                @if($barang->jenis_barang == 'Unik' && $barang->kode_induk)
                    <br><small class="text-muted">
                        <i class="bi bi-tag"></i> {{ $barang->kode_induk }}
                    </small>
                @endif
            </td>
            <td>
                <strong>{{ $barang->nama_barang }}</strong>
                <br>
                <small>
                    @if($barang->jenis_barang == 'Unik')
                        <span class="badge bg-info badge-sm">
                            <i class="bi bi-star"></i> Unik
                        </span>
                    @else
                        <span class="badge bg-success badge-sm">
                            <i class="bi bi-box-seam"></i> Massal
                        </span>
                    @endif
                </small>
            </td>
            <td>{{ $barang->kategori->nama_kategori }}</td>
            <td>
                <i class="bi bi-alt-fill text-danger"></i> 
                {{ $barang->lokasi->nama_lokasi }}
            </td>
            <td>
                <div>
                    <strong>{{ $barang->jumlah }} {{ $barang->satuan }}</strong>
                    @if($jumlahDipinjam > 0)
                        <br>
                        <small class="text-warning">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $jumlahDipinjam }} {{ $barang->satuan }} dipinjam
                        </small>
                    @endif
                </div>
            </td>
            <td class="text-center">
                <strong>{{ $barang->sumber_dana }}</strong>
            </td>
            <td class="text-center">
                @php 
                  $badgeClass = 'bg-success';
                  if ($barang->kondisi == 'Rusak Ringan') {
                    $badgeClass = 'bg-warning text-dark';
                  }
                  if ($barang->kondisi == 'Rusak Berat') {
                    $badgeClass = 'bg-danger';
                  }
                @endphp
                <div>
                    <span class="badge {{ $badgeClass }}">{{ $barang->kondisi }}</span>
                </div>
                
                @if(($barang->kondisi == 'Rusak Ringan' || $barang->kondisi == 'Rusak Berat') && $barang->keterangan_kerusakan)
                    <button type="button" 
                            class="btn btn-sm" 
                            style="padding: 2px 6px; margin-top: 4px;"
                            data-bs-toggle="modal" 
                            data-bs-target="#modalKerusakan{{ $barang->id }}"
                            title="Lihat Keterangan Kerusakan">
                        <i class="bi bi-info-circle" style="font-size: 0.9rem;"></i>
                    </button>
                    
                    <!-- Modal Keterangan Kerusakan -->
                    <div class="modal fade" id="modalKerusakan{{ $barang->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                        Keterangan Kerusakan
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <strong>Barang:</strong><br>
                                        {{ $barang->nama_barang }} ({{ $barang->kode_barang }})
                                    </div>
                                    <div class="mb-3">
                                        <strong>Kondisi:</strong><br>
                                        <span class="badge {{ $badgeClass }}">{{ $barang->kondisi }}</span>
                                    </div>
                                    <div>
                                        <strong>Keterangan Kerusakan:</strong><br>
                                        <div class="alert alert-warning mt-2">
                                            <i class="bi bi-clipboard-check me-2"></i>
                                            {{ $barang->keterangan_kerusakan }}
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </td>
            <td class="text-center">
                @if($barang->boleh_dipinjam)
                    <span class="badge bg-success badge-sm">
                        <i class="bi bi-check-circle"></i> Bisa Dipinjam
                    </span>
                @else
                    <span class="badge bg-danger badge-sm">
                        <i class="bi bi-x-circle"></i> Tidak Bisa Dipinjam
                    </span>
                @endif
            </td>
            <td class="text-center">
                <div style="display: inline-flex; gap: 8px; align-items: center; justify-content: center;">
                    @can('manage barang')
                        <x-tombol-aksi href="{{ route('barang.show', $barang->id) }}" type="show" />
                        <x-tombol-aksi href="{{ route('barang.edit', $barang->id) }}" type="edit" />
                    @endcan

                    @can('delete barang')
                        <x-tombol-aksi :href="route('barang.destroy', $barang->id)" type="delete" />
                    @endcan
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="10" class="text-center">
                <div class="alert alert-danger">
                    Data barang belum tersedia.
                </div>
            </td>
        </tr>
    @endforelse
</x-table-list>

<style>
.badge-sm {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.table td {
    vertical-align: middle;
}

.d-flex {
    display: flex;
}

.justify-content-center {
    justify-content: center;
}

.gap-2 {
    gap: 0.5rem;
}

.table th {
    white-space: nowrap;
}

.table td {
    padding: 12px 8px;
}
</style>