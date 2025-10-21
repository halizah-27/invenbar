<x-main-layout :title-page="'Detail Peminjaman'">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <h5 class="mb-0 text-white fw-bold">
                <i class="bi bi-info-circle-fill me-2"></i>Informasi Peminjaman
            </h5>
            <span class="badge fs-6 px-3 py-2 shadow-sm {{ $peminjaman->status == 'Dipinjam' ? 'bg-warning text-dark' : ($peminjaman->status == 'Terlambat' ? 'bg-danger' : 'bg-success') }}">
                {{ $peminjaman->status }}
            </span>
        </div>
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="bi bi-calendar-check text-primary me-2"></i>Data Peminjaman
                        </h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="45%">Kode Peminjaman</th>
                                <td>: <strong class="text-primary">{{ $peminjaman->kode_peminjaman }}</strong></td>
                            </tr>
                            <tr>
                                <th>Tanggal Pinjam</th>
                                <td>: {{ $peminjaman->tanggal_pinjam->format('d F Y, H:i') }} WIB</td>
                            </tr>
                            <tr>
                                <th>Tanggal Kembali (Rencana)</th>
                                <td>: {{ $peminjaman->tanggal_kembali_rencana->format('d F Y, H:i') }} WIB</td>
                            </tr>
                            @if($peminjaman->tanggal_kembali_aktual)
                            <tr>
                                <th>Tanggal Kembali (Aktual)</th>
                                <td>: <span class="text-success fw-semibold">{{ $peminjaman->tanggal_kembali_aktual->format('d F Y, H:i') }} WIB</span></td>
                            </tr>
                            @endif
                            
                            <!-- Durasi Peminjaman -->
                            <tr>
                                <th>Durasi Peminjaman</th>
                                <td>: 
                                    @php
                                        // Hitung durasi dari waktu pinjam ke waktu rencana kembali
                                        $tanggalPinjam = $peminjaman->tanggal_pinjam;
                                        $tanggalRencana = $peminjaman->tanggal_kembali_rencana;
                                        
                                        // Hitung selisih dalam menit (tanpa parameter false)
                                        $diffInMinutes = $tanggalPinjam->diffInMinutes($tanggalRencana);
                                        
                                        // Format durasi
                                        $days = floor($diffInMinutes / 1440);
                                        $remainingMinutes = $diffInMinutes % 1440;
                                        $hours = floor($remainingMinutes / 60);
                                        $minutes = $remainingMinutes % 60;
                                        
                                        $durasi = '';
                                        if ($days > 0) {
                                            $durasi .= $days . ' hari ';
                                        }
                                        if ($hours > 0) {
                                            $durasi .= $hours . ' jam ';
                                        }
                                        if ($minutes > 0) {
                                            $durasi .= $minutes . ' menit';
                                        }
                                        
                                        if (empty($durasi)) {
                                            $durasi = '0 menit';
                                        }
                                    @endphp
                                    <span class="badge bg-info text-dark px-3 py-2">
                                        <i class="bi bi-clock-history me-1"></i>{{ trim($durasi) }}
                                    </span>
                                </td>
                            </tr>

                            <!-- Keterlambatan -->
                            @php
                                $showKeterlambatan = false;
                                $badgeColor = '';
                                $badgeText = '';
                                
                                if ($peminjaman->status != 'Dikembalikan') {
                                    // Belum dikembalikan - cek apakah sudah terlambat
                                    $now = now();
                                    $isLate = $now->greaterThan($peminjaman->tanggal_kembali_rencana);
                                    
                                    if ($isLate) {
                                        // Hitung keterlambatan
                                        $lateMinutes = $peminjaman->tanggal_kembali_rencana->diffInMinutes($now);
                                        
                                        $lateDays = floor($lateMinutes / 1440);
                                        $lateRemainingMinutes = $lateMinutes % 1440;
                                        $lateHours = floor($lateRemainingMinutes / 60);
                                        $lateMinutesOnly = $lateRemainingMinutes % 60;
                                        
                                        $keterlambatan = '';
                                        if ($lateDays > 0) {
                                            $keterlambatan .= $lateDays . ' hari ';
                                        }
                                        if ($lateHours > 0) {
                                            $keterlambatan .= $lateHours . ' jam ';
                                        }
                                        if ($lateMinutesOnly > 0) {
                                            $keterlambatan .= $lateMinutesOnly . ' menit';
                                        }
                                        
                                        $showKeterlambatan = true;
                                        $badgeColor = 'bg-danger';
                                        $badgeText = 'Terlambat ' . trim($keterlambatan);
                                    }
                                } else {
                                    // Sudah dikembalikan - cek apakah dikembalikan terlambat
                                    $tanggalKembaliAktual = $peminjaman->tanggal_kembali_aktual;
                                    $isLateReturn = $tanggalKembaliAktual->greaterThan($peminjaman->tanggal_kembali_rencana);
                                    
                                    if ($isLateReturn) {
                                        // Hitung keterlambatan
                                        $lateMinutes = $peminjaman->tanggal_kembali_rencana->diffInMinutes($tanggalKembaliAktual);
                                        
                                        $lateDays = floor($lateMinutes / 1440);
                                        $lateRemainingMinutes = $lateMinutes % 1440;
                                        $lateHours = floor($lateRemainingMinutes / 60);
                                        $lateMinutesOnly = $lateRemainingMinutes % 60;
                                        
                                        $keterlambatan = '';
                                        if ($lateDays > 0) {
                                            $keterlambatan .= $lateDays . ' hari ';
                                        }
                                        if ($lateHours > 0) {
                                            $keterlambatan .= $lateHours . ' jam ';
                                        }
                                        if ($lateMinutesOnly > 0) {
                                            $keterlambatan .= $lateMinutesOnly . ' menit';
                                        }
                                        
                                        $showKeterlambatan = true;
                                        $badgeColor = 'bg-warning text-dark';
                                        $badgeText = 'Dikembalikan terlambat ' . trim($keterlambatan);
                                    }
                                }
                            @endphp
                            
                            @if($showKeterlambatan)
                            <tr>
                                <th>Keterlambatan</th>
                                <td>: 
                                    <span class="badge {{ $badgeColor }} px-3 py-2">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $badgeText }}
                                    </span>
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>

                    <div>
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="bi bi-person-circle text-primary me-2"></i>Data Peminjam
                        </h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="45%">Nama</th>
                                <td>: <strong>{{ $peminjaman->nama_peminjam }}</strong></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>: {{ $peminjaman->email_peminjam ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>No. Telepon</th>
                                <td>: {{ $peminjaman->telepon_peminjam ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="bi bi-box-seam text-primary me-2"></i>Data Barang
                        </h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="45%">Kode Barang</th>
                                <td>: <span class="badge bg-dark">{{ $peminjaman->barang->kode_barang }}</span></td>
                            </tr>
                            <tr>
                                <th>Nama Barang</th>
                                <td>: <strong>{{ $peminjaman->barang->nama_barang ?? $peminjaman->barang->nama ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>: {{ $peminjaman->barang->kategori->nama_kategori ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Lokasi</th>
                                <td>: <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $peminjaman->barang->lokasi->nama_lokasi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah Dipinjam</th>
                                <td>: <strong class="text-primary">{{ $peminjaman->jumlah_dipinjam }} Unit</strong></td>
                            </tr>
                        </table>
                    </div>

                    <div>
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="bi bi-clipboard-check text-primary me-2"></i>Kondisi Barang
                        </h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="45%">Kondisi Saat Pinjam</th>
                                <td>: <span class="badge bg-info px-3 py-2">{{ $peminjaman->kondisi_pinjam }}</span></td>
                            </tr>

                            @if($peminjaman->keterangan_kerusakan)
                            <tr>
                                <th>Detail Kerusakan Awal</th>
                                <td>: 
                                    <div class="alert alert-warning py-2 px-3 mb-0 mt-2" style="border-left: 4px solid #ffc107;">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                        <small style="white-space: pre-line;">{{ $peminjaman->keterangan_kerusakan }}</small>
                                    </div>
                                </td>
                            </tr>
                            @endif
                            
                            @if($peminjaman->kondisi_kembali)
                            <tr>
                                <th>Kondisi Saat Kembali</th>
                                <td>: 
                                    <span class="badge px-3 py-2 {{ $peminjaman->kondisi_kembali == 'Baik' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $peminjaman->kondisi_kembali }}
                                    </span>
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            @if($peminjaman->keterangan)
            <hr class="my-4">
            <div class="bg-light p-3 rounded">
                <h5 class="mb-3">
                    <i class="bi bi-chat-left-text text-primary me-2"></i>Keterangan
                </h5>
                <p class="text-muted mb-0" style="white-space: pre-line;">{{ $peminjaman->keterangan }}</p>
            </div>
            @endif

            <hr class="my-4">
            <div class="d-flex gap-2">
                @if($peminjaman->status != 'Dikembalikan')
                <a href="{{ route('peminjaman.kembalikan', $peminjaman->id) }}" class="btn btn-success px-4">
                    <i class="bi bi-arrow-return-left me-2"></i> Kembalikan Barang
                </a>
                @endif
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</x-main-layout>

<style>
.table th {
    font-weight: 600;
    color: #495057;
}

.card {
    transition: all 0.3s ease;
}

.badge {
    transition: all 0.2s ease;
}

.table tr {
    border-bottom: 1px solid #f0f0f0;
}

.table tr:last-child {
    border-bottom: none;
}
</style>





