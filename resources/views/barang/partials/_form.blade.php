@csrf

<!-- Row 1: Nama Barang & Jenis Barang -->
<div class="row mb-3">
    <div class="col-md-6">
        <x-form-input label="Nama Barang" name="nama_barang" :value="$barang->nama_barang" 
            placeholder="Contoh: Komputer, Proyektor, Spidol" />
    </div>

    <div class="col-md-6">
        @php
            $jenisBarangOptions = [
                ['jenis' => 'Massal', 'label' => 'Massal (Spidol, Kertas)'],
                ['jenis' => 'Unik', 'label' => 'Unik (Komputer, Laptop)']
            ];
        @endphp
        <x-form-select label="Jenis Barang" name="jenis_barang" 
            :value="$barang->jenis_barang ?? 'Massal'" 
            :option-data="$jenisBarangOptions"
            option-label="label" 
            option-value="jenis" 
            id="jenis_barang" />
        <small class="text-muted">
            <i class="bi bi-info-circle"></i> Unik = Kode individual | Massal = Kode umum
        </small>
    </div>
</div>

<!-- Row 2: Kode Barang / Kode Induk & Kategori -->
<div class="row mb-3">
    @if(isset($update))
        <!-- Mode Edit: Tampilkan Kode Barang (readonly) -->
        <div class="col-md-6">
            <x-form-input label="Kode Barang" name="kode_barang" :value="$barang->kode_barang" readonly />
            <small class="text-muted">Kode tidak dapat diubah</small>
        </div>
    @else
        <!-- Mode Create: Kode Induk (conditional) -->
        <div class="col-md-6" id="kode-induk-wrapper" style="display: {{ old('jenis_barang', $barang->jenis_barang ?? 'Massal') == 'Unik' ? 'block' : 'none' }};">
            <label class="form-label">
                Kode Induk <span class="text-danger">*</span>
                <i class="bi bi-question-circle" title="Contoh: YT untuk komputer"></i>
            </label>
            <input type="text" 
                name="kode_induk" 
                id="kode_induk"
                class="form-control text-uppercase @error('kode_induk') is-invalid @enderror" 
                value="{{ old('kode_induk', $barang->kode_induk) }}" 
                placeholder="YT, PRO, LAP"
                maxlength="10"
                style="letter-spacing: 2px; font-weight: bold;">
            @error('kode_induk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">
                <i class="bi bi-lightbulb"></i> Otomatis: YT001, YT002, dst.
            </small>
        </div>
    @endif

    <div class="col-md-6">
        <x-form-select label="Kategori" name="kategori_id" :value="$barang->kategori_id"
            :option-data="$kategori" option-label="nama_kategori" option-value="id" />
    </div>
</div>

<!-- Row 3: Lokasi & Jumlah -->
<div class="row mb-3">
    <div class="col-md-6">
        <x-form-select label="Lokasi" name="lokasi_id" :value="$barang->lokasi_id"
            :option-data="$lokasi" option-label="nama_lokasi" option-value="id" />
    </div>

    <div class="col-md-6">
        @if(isset($update) && $barang->jenis_barang == 'Unik')
            <!-- Mode Edit Barang Unik: Jumlah readonly -->
            <x-form-input label="Jumlah" name="jumlah" :value="$barang->jumlah" type="number" readonly />
            <small class="text-muted">Jumlah barang unik tidak dapat diubah</small>
        @else
            <x-form-input label="Jumlah" name="jumlah" :value="$barang->jumlah ?? 1" type="number" min="1" />
            @if(!isset($update))
                <small class="text-muted" id="jumlah-hint">
                    <i class="bi bi-info-circle"></i> <span id="jumlah-text">Untuk barang massal</span>
                </small>
            @endif
        @endif
    </div>
</div>

<!-- Row 4: Satuan & Kondisi -->
<div class="row mb-3">
    <div class="col-md-6">
        <x-form-input label="Satuan" name="satuan" :value="$barang->satuan" 
            placeholder="Unit, Pcs, Box, dll" />
    </div>

    <div class="col-md-6">
        @php
            $kondisi = [
               ['kondisi' => 'Baik'],
               ['kondisi' => 'Rusak Ringan'],
               ['kondisi' => 'Rusak Berat']
            ];
        @endphp

        <x-form-select label="Kondisi" name="kondisi" :value="$barang->kondisi ?? 'Baik'" :option-data="$kondisi"
            option-label="kondisi" option-value="kondisi" id="kondisi" />
        <small class="text-muted">
            <i class="bi bi-info-circle"></i> Default: Baik. Ubah jika kondisi berbeda.
        </small>
    </div>
</div>

<!-- Row 4.5: Keterangan Kerusakan (Conditional) -->
<div class="row mb-3" id="keterangan-kerusakan-wrapper" style="display: {{ old('kondisi', $barang->kondisi ?? 'Baik') != 'Baik' ? 'block' : 'none' }};">
    <div class="col-md-12">
        <label class="form-label fw-semibold">
            Keterangan Kerusakan <span class="text-danger">*</span>
        </label>
        <textarea name="keterangan_kerusakan" 
                  id="keterangan_kerusakan"
                  class="form-control @error('keterangan_kerusakan') is-invalid @enderror" 
                  rows="3"
                  placeholder="Sebutkan bagian mana yang rusak dan bagaimana kondisinya&#10;Contoh: Layar ada goresan di pojok kiri atas, tombol power agak macet">{{ old('keterangan_kerusakan', $barang->keterangan_kerusakan ?? '') }}</textarea>
        <small class="text-muted">
            <i class="bi bi-exclamation-triangle text-warning"></i> Penting untuk dokumentasi barang yang rusak
        </small>
        @error('keterangan_kerusakan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- Row 5: Tanggal Pengadaan & Gambar -->
<div class="row mb-3">
    <div class="col-md-6">
        @php
            $tanggal = $barang->tanggal_pengadaan
                ? date('Y-m-d', strtotime($barang->tanggal_pengadaan))
                : date('Y-m-d');
        @endphp

        <x-form-input label="Tanggal Pengadaan" name="tanggal_pengadaan" type="date" :value="$tanggal" />
    </div>

    <div class="col-md-6">
        <x-form-input label="Gambar Barang" name="gambar" type="file" accept="image/*" />
        @if(isset($update) && $barang->gambar)
            <small class="text-muted">
                <i class="bi bi-image"></i> 
                <a href="{{ asset('gambar-barang/' . $barang->gambar) }}" target="_blank">Lihat gambar</a>
            </small>
        @endif
        <small class="text-muted d-block">Max: 2MB (JPG, PNG, GIF)</small>
    </div>
</div>

<!-- Row 6: Sumber Dana & Status Peminjaman -->
<div class="row mb-3">
    <div class="col-md-6">
        @php
            $sumberDanaOptions = [
                ['sumber' => 'Pemerintah'],
                ['sumber' => 'Swadaya'],
                ['sumber' => 'Donatur']
            ];
        @endphp
        <x-form-select label="Sumber Dana" name="sumber_dana" 
            :value="$barang->sumber_dana ?? 'Pemerintah'" 
            :option-data="$sumberDanaOptions"
            option-label="sumber" 
            option-value="sumber" />
        <small class="text-muted">
            <i class="bi bi-cash-stack"></i> Sumber dana pengadaan
        </small>
    </div>

    <div class="col-md-6">
        @php
            $statusPinjamOptions = [
                ['value' => '1', 'label' => '✓ Bisa Dipinjam'],
                ['value' => '0', 'label' => '✗ Tidak Bisa Dipinjam']
            ];
        @endphp
        <x-form-select label="Status Peminjaman" name="boleh_dipinjam" 
            :value="$barang->boleh_dipinjam ?? '1'" 
            :option-data="$statusPinjamOptions"
            option-label="label" 
            option-value="value" 
            id="boleh_dipinjam" />
        <small class="text-muted">
            <i class="bi bi-shield-check"></i> Kontrol ketersediaan untuk dipinjam
        </small>
    </div>
</div>

<!-- Tombol Aksi -->
<div class="mt-4">
    <x-primary-button>
        {{ isset($update) ? __('Update') : __('Simpan') }}
    </x-primary-button>

    <x-tombol-kembali :href="route('barang.index')" />
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const jenisSelect = document.getElementById('jenis_barang');
    const kodeIndukWrapper = document.getElementById('kode-induk-wrapper');
    const kodeIndukInput = document.getElementById('kode_induk');
    const jumlahHint = document.getElementById('jumlah-hint');
    const jumlahText = document.getElementById('jumlah-text');
    
    // Elements untuk kondisi
    const kondisiSelect = document.getElementById('kondisi');
    const keteranganWrapper = document.getElementById('keterangan-kerusakan-wrapper');
    const keteranganTextarea = document.getElementById('keterangan_kerusakan');
    const bolehDipinjamSelect = document.getElementById('boleh_dipinjam');
    
    function toggleKodeInduk() {
        if (!jenisSelect || !kodeIndukWrapper) return;
        
        const isUnik = jenisSelect.value === 'Unik';
        
        // Toggle kode induk field
        kodeIndukWrapper.style.display = isUnik ? 'block' : 'none';
        if (kodeIndukInput) {
            kodeIndukInput.required = isUnik;
        }
        
        // Update hint text untuk jumlah
        if (jumlahText) {
            if (isUnik) {
                jumlahText.innerHTML = '<strong>Setiap unit dapat kode unik</strong> (YT001, YT002, dst.)';
                if (jumlahHint) jumlahHint.className = 'text-primary';
            } else {
                jumlahText.innerHTML = 'Untuk barang massal';
                if (jumlahHint) jumlahHint.className = 'text-muted';
            }
        }
    }
    
    function toggleKeteranganKerusakan() {
        if (!kondisiSelect || !keteranganWrapper) return;
        
        const kondisi = kondisiSelect.value;
        const isRusak = kondisi !== 'Baik';
        
        // Toggle keterangan kerusakan field
        keteranganWrapper.style.display = isRusak ? 'block' : 'none';
        if (keteranganTextarea) {
            keteranganTextarea.required = isRusak;
        }
        
        // Auto set boleh_dipinjam to false jika Rusak Berat
        if (bolehDipinjamSelect) {
            if (kondisi === 'Rusak Berat') {
                bolehDipinjamSelect.value = '0';
                bolehDipinjamSelect.disabled = true;
            } else {
                bolehDipinjamSelect.disabled = false;
            }
        }
        
        // Scroll to field jika muncul
        if (isRusak) {
            setTimeout(() => {
                keteranganWrapper.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
        }
    }
    
    // Initial check
    toggleKodeInduk();
    toggleKeteranganKerusakan();
    
    // Listen to changes
    if (jenisSelect) {
        jenisSelect.addEventListener('change', toggleKodeInduk);
    }
    
    if (kondisiSelect) {
        kondisiSelect.addEventListener('change', toggleKeteranganKerusakan);
    }
    
    // Auto uppercase untuk kode induk
    if (kodeIndukInput) {
        kodeIndukInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }
});
</script>
@endpush

<style>
#kode_induk {
    font-family: 'Courier New', monospace;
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