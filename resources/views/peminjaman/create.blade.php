<x-main-layout :title-page="'Tambah Peminjaman'">
    <div class="card shadow-sm">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <h5 class="mb-0 text-white fw-bold">
                <i class="bi bi-plus-circle-fill me-2"></i>Form Peminjaman Barang
            </h5>
        </div>
        <div class="card-body p-4">
            <x-notif-alert />

            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf
<!-- Section: Pilih Barang - Update untuk dropdown di create.blade.php peminjaman -->
<div class="mb-3">
    <label class="form-label fw-semibold">Barang <span class="text-danger">*</span></label>
    <select name="barang_id" id="barang_id" class="form-select form-select-lg @error('barang_id') is-invalid @enderror" required>
        <option value="">-- Pilih Barang --</option>
        @foreach($barangs as $barang)
        <option value="{{ $barang->id }}" 
                data-kode="{{ $barang->kode_barang }}"
                data-nama="{{ $barang->nama_barang ?? $barang->nama }}"
                data-kategori="{{ $barang->kategori->nama_kategori ?? '-' }}"
                data-lokasi="{{ $barang->lokasi->nama_lokasi ?? '-' }}"
                data-tersedia="{{ $barang->jumlah }}"
                data-jenis="{{ $barang->jenis_barang }}"
                data-kode-induk="{{ $barang->kode_induk ?? '' }}"
                data-sumber-dana="{{ $barang->sumber_dana }}"
                {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
            {{ $barang->kode_barang }} - {{ $barang->nama_barang ?? $barang->nama }} 
            @if($barang->jenis_barang == 'Unik' && $barang->kode_induk)
                <span class="text-muted">[{{ $barang->kode_induk }}]</span>
            @endif
            (Tersedia: {{ $barang->jumlah }})
        </option>
        @endforeach
    </select>
    @error('barang_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <small class="text-muted">
        <i class="bi bi-info-circle"></i> 
        Hanya barang yang <strong>Boleh Dipinjam</strong> dan stok tersedia yang ditampilkan
    </small>
</div>

<!-- Info Barang Card - Update untuk menampilkan jenis barang -->
<div id="info-barang" class="card border-primary d-none" style="border-left: 4px solid #667eea;">
    <div class="card-body bg-light">
        <h6 class="card-title text-primary mb-3">
            <i class="bi bi-info-circle-fill me-2"></i>Informasi Barang
        </h6>
        <div class="row">
            <div class="col-md-3">
                <p class="mb-2"><small class="text-muted">Kode Barang</small></p>
                <p class="mb-3">
                    <strong id="info-kode">-</strong>
                    <span id="info-jenis-badge"></span>
                </p>
            </div>
            <div class="col-md-3">
                <p class="mb-2"><small class="text-muted">Nama Barang</small></p>
                <p class="mb-3"><strong id="info-nama">-</strong></p>
            </div>
            <div class="col-md-3">
                <p class="mb-2"><small class="text-muted">Kategori</small></p>
                <p class="mb-3"><strong id="info-kategori">-</strong></p>
            </div>
            <div class="col-md-3">
                <p class="mb-2"><small class="text-muted">Lokasi</small></p>
                <p class="mb-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i><strong id="info-lokasi">-</strong></p>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-6">
                <p class="mb-2"><small class="text-muted">Stok Tersedia</small></p>
                <p class="mb-0"><span id="info-tersedia" class="badge bg-success">-</span></p>
            </div>
            <div class="col-md-6" id="info-kode-induk-wrapper" style="display: none;">
                <p class="mb-2"><small class="text-muted">Grup Barang</small></p>
                <p class="mb-0"><span id="info-kode-induk" class="badge bg-info">-</span></p>
            </div>
        </div>
    </div>
</div>

                <hr class="my-4">

                <!-- Section: Data Peminjam -->
                <div class="mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success text-white rounded-circle p-2 me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h6 class="mb-0 fw-bold">Data Peminjam</h6>
                    </div>

                    <div class="ps-5">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Peminjam <span class="text-danger">*</span></label>
                                <input type="text" name="nama_peminjam" 
                                       class="form-control @error('nama_peminjam') is-invalid @enderror" 
                                       value="{{ old('nama_peminjam') }}" 
                                       placeholder="Masukkan nama lengkap"
                                       required>
                                @error('nama_peminjam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email_peminjam" 
                                       class="form-control @error('email_peminjam') is-invalid @enderror" 
                                       value="{{ old('email_peminjam') }}"
                                       placeholder="contoh@email.com">
                                @error('email_peminjam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">No. Telepon</label>
                                <input type="text" name="telepon_peminjam" 
                                       class="form-control @error('telepon_peminjam') is-invalid @enderror" 
                                       value="{{ old('telepon_peminjam') }}"
                                       placeholder="08xxxxxxxxxx">
                                @error('telepon_peminjam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Section: Detail Peminjaman -->
                <div class="mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-warning text-dark rounded-circle p-2 me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <h6 class="mb-0 fw-bold">Detail Peminjaman</h6>
                    </div>

                    <div class="ps-5">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Jumlah Dipinjam <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah_dipinjam" id="jumlah_dipinjam"
                                       class="form-control @error('jumlah_dipinjam') is-invalid @enderror" 
                                       value="{{ old('jumlah_dipinjam', 1) }}" 
                                       min="1" 
                                       placeholder="1"
                                       required>
                                @error('jumlah_dipinjam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-5 mb-3">
    <label class="form-label fw-semibold">Tanggal & Waktu Pinjam <span class="text-danger">*</span></label>
    <input type="text" class="form-control bg-light" 
           value="{{ now()->format('d F Y, H:i') }} WIB" readonly>
    <small class="text-muted">
        <i class="bi bi-info-circle"></i> Otomatis tercatat saat menyimpan
    </small>
</div>

                            <div class="col-md-8 mb-3">
                        <label class="form-label fw-semibold">Tanggal & Waktu Kembali (Rencana) <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="tanggal_kembali_rencana" 
                        class="form-control @error('tanggal_kembali_rencana') is-invalid @enderror" 
                        value="{{ old('tanggal_kembali_rencana') }}" 
                        min="{{ date('Y-m-d\TH:i') }}"
                        required>
                        <small class="text-muted">
                    <i class="bi bi-info-circle"></i> Format: Tanggal dan Waktu (cth: 10 Oktober 2025, 14:00)
                    </small>
                    @error('tanggal_kembali_rencana')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
            </div>

                            <!-- Kondisi Saat Pinjam -->
<div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Kondisi Saat Pinjam <span class="text-danger">*</span></label>
    <select name="kondisi_pinjam" id="kondisi_pinjam" class="form-select @error('kondisi_pinjam') is-invalid @enderror" required onchange="toggleField()">
        <option value="Baik" {{ old('kondisi_pinjam', 'Baik') == 'Baik' ? 'selected' : '' }}>Baik</option>
        <option value="Rusak Ringan" {{ old('kondisi_pinjam') == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
    </select>
    <small class="text-muted">
        <i class="bi bi-info-circle"></i> Default: Baik. Ubah jika kondisi berbeda.
    </small>
    @error('kondisi_pinjam')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<script>
function toggleField() {
    var select = document.getElementById('kondisi_pinjam');
    var wrapper = document.getElementById('keterangan-kerusakan-wrapper');
    
    alert('Function called! Value: ' + select.value); // Test alert
    
    if (select.value === 'Rusak Ringan') {
        wrapper.style.display = 'block';
    } else {
        wrapper.style.display = 'none';
    }
}

// Run on load
window.addEventListener('load', function() {
    toggleField();
});
</script>

                            <!-- Keterangan Kerusakan (Conditional) -->
                            <div class="col-md-6 mb-3" id="keterangan-kerusakan-wrapper" style="display: none;">
                                <label class="form-label fw-semibold">
                                    Keterangan Kerusakan <span class="text-danger">*</span>
                                </label>
                                <textarea name="keterangan_kerusakan" 
                                          id="keterangan_kerusakan"
                                          class="form-control @error('keterangan_kerusakan') is-invalid @enderror" 
                                          rows="3"
                                          placeholder="Sebutkan bagian mana yang rusak dan bagaimana kondisinya&#10;Contoh: Layar ada goresan di pojok kiri atas, tombol power agak macet">{{ old('keterangan_kerusakan') }}</textarea>
                                <small class="text-muted">
                                    <i class="bi bi-exclamation-triangle text-warning"></i> Penting untuk dokumentasi dan proteksi peminjam
                                </small>
                                @error('keterangan_kerusakan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Keterangan Umum -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Keterangan Umum</label>
                                <textarea name="keterangan" 
                                          class="form-control" 
                                          rows="3" 
                                          placeholder="Tambahkan catatan umum atau keterangan lainnya (opsional)">{{ old('keterangan') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Action Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-save me-2"></i> Simpan Peminjaman
                    </button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                        <i class="bi bi-arrow-left me-2"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

   @push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded!'); // Debug
    
    // ==================== TOGGLE KETERANGAN KERUSAKAN ====================
    const kondisiSelect = document.getElementById('kondisi_pinjam');
    const keteranganWrapper = document.getElementById('keterangan-kerusakan-wrapper');
    const keteranganTextarea = document.getElementById('keterangan_kerusakan');

    console.log('Elements found:', {
        select: !!kondisiSelect,
        wrapper: !!keteranganWrapper,
        textarea: !!keteranganTextarea
    });

    if (!kondisiSelect || !keteranganWrapper || !keteranganTextarea) {
        console.error('Element tidak ditemukan!');
        return;
    }

    function toggleKeteranganKerusakan() {
        console.log('Toggle called, value:', kondisiSelect.value);
        
        if (kondisiSelect.value === 'Rusak Ringan') {
            keteranganWrapper.style.display = 'block';
            keteranganTextarea.required = true;
            
            setTimeout(() => {
                keteranganWrapper.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
        } else {
            keteranganWrapper.style.display = 'none';
            keteranganTextarea.required = false;
            keteranganTextarea.value = '';
        }
    }

    // Initial check
    toggleKeteranganKerusakan();

    // Listen untuk perubahan
    kondisiSelect.addEventListener('change', function() {
        console.log('Select changed!');
        toggleKeteranganKerusakan();
    });

    // ==================== UPDATE WAKTU REAL-TIME ====================
    function updateWaktuPinjam() {
        const now = new Date();
        const namaBulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        const tanggal = String(now.getDate()).padStart(2, '0');
        const bulan = namaBulan[now.getMonth()];
        const tahun = now.getFullYear();
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        
        const waktuString = `${tanggal} ${bulan} ${tahun}, ${jam}:${menit} WIB`;
        
        const waktuElement = document.getElementById('waktuPinjam');
        if (waktuElement) {
            waktuElement.value = waktuString;
        }
    }

    // ==================== HANDLE BARANG SELECTION ====================
    const barangSelect = document.getElementById('barang_id');
    if (barangSelect) {
        barangSelect.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const infoBox = document.getElementById('info-barang');
            
            if (this.value) {
                document.getElementById('info-kode').textContent = selected.dataset.kode;
                document.getElementById('info-nama').textContent = selected.dataset.nama;
                document.getElementById('info-kategori').textContent = selected.dataset.kategori;
                document.getElementById('info-lokasi').textContent = selected.dataset.lokasi;
                document.getElementById('info-tersedia').textContent = selected.dataset.tersedia + ' Unit';
                
                document.getElementById('jumlah_dipinjam').max = selected.dataset.tersedia;
                
                infoBox.classList.remove('d-none');
                
                setTimeout(() => {
                    infoBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }, 100);
            } else {
                infoBox.classList.add('d-none');
            }
        });

        // Check if barang already selected
        if (barangSelect.value) {
            barangSelect.dispatchEvent(new Event('change'));
        }
    }

    // ==================== INITIALIZE ====================
    updateWaktuPinjam();
    setInterval(updateWaktuPinjam, 1000);
});
</script>
@endpush

    <style>
    .form-label {
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        border-radius: 0.375rem;
        border: 1px solid #dee2e6;
        transition: all 0.2s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    .card {
        border-radius: 0.5rem;
        border: none;
    }

    hr {
        opacity: 0.1;
    }

    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
    }

    .badge {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }

    #info-barang {
        animation: slideDown 0.3s ease;
    }

    #keterangan-kerusakan-wrapper {
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>
</x-main-layout>