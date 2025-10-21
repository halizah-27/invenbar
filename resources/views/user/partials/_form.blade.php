@csrf
<div class="mb-3">
    <x-form-input label="Nama Lengkap" name="name" :value="$user->name" />
</div>

<div class="mb-3">
    <label for="email" class="form-label fw-semibold">Email</label>
    <input type="email" 
           class="form-control @error('email') is-invalid @enderror" 
           id="email" 
           name="email" 
           value="{{ old('email', $user->email) }}"
           placeholder="contoh@email.com"
           required>
    
    <!-- Notifikasi Warning untuk .com -->
    <div id="email-warning" class="d-none mt-2">
        <div class="alert alert-warning d-flex align-items-center py-2 px-3 mb-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.2rem;"></i>
            <div>
                <small>
                    <strong>Sertakan '@' dalam alamat email.</strong> 
                    '<span id="email-value"></span>' kehilangan '@'.
                </small>
            </div>
        </div>
    </div>
    
    <!-- Notifikasi Error untuk missing .com -->
    <div id="email-com-warning" class="d-none mt-2">
        <div class="alert alert-danger d-flex align-items-center py-2 px-3 mb-0" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2" style="font-size: 1.2rem;"></i>
            <div>
                <small>
                    <strong>Email harus berakhiran .com</strong>
                </small>
            </div>
        </div>
    </div>
    
    @error('email')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="role" class="form-label fw-semibold">
        <i class="bi bi-shield-check me-2"></i>Role
    </label>
    <select class="form-select @error('role') is-invalid @enderror" 
            id="role" 
            name="role" 
            required>
        <option value="" disabled {{ old('role', $user->getRoleNames()->first() ?? '') == '' ? 'selected' : '' }}>
            Pilih Role User
        </option>
        <option value="admin" {{ old('role', $user->getRoleNames()->first() ?? '') == 'admin' ? 'selected' : '' }}>
            Admin - Akses Penuh
        </option>
        <option value="petugas" {{ old('role', $user->getRoleNames()->first() ?? '') == 'petugas' ? 'selected' : '' }}>
            Petugas - Akses Terbatas
        </option>
    </select>
    <div class="form-text">
        <small>
            <i class="bi bi-info-circle me-1"></i>
            <strong>Admin:</strong> Memiliki akses penuh. 
            <strong>Petugas:</strong> Hanya dapat mengelola data barang dan lokasi.
        </small>
    </div>
    @error('role')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <x-form-input label="Password" name="password" type="password" />
    @if(isset($update))
        <div class="form-text">
            <small class="text-muted">
                <i class="bi bi-exclamation-circle me-1"></i>
                Kosongkan jika tidak ingin mengubah password
            </small>
        </div>
    @endif
</div>

<div class="mb-3">
    <x-form-input label="Konfirmasi Password" name="password_confirmation" type="password" />
</div>

<div class="mt-4">
    <x-primary-button>
        {{ isset($update) ? __('Update') : __('Simpan') }}
    </x-primary-button>

    <x-tombol-kembali :href="route('user.index')" />
</div>

<style>
.form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
}

.form-select option {
    padding: 10px;
}

.alert-warning {
    background-color: #fff3cd;
    border-color: #ffc107;
    color: #856404;
}

.alert-danger {
    background-color: #f8d7da;
    border-color: #dc3545;
    color: #721c24;
}

.form-control.is-invalid-custom {
    border-color: #dc3545;
}

.form-control:focus.is-invalid-custom {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const emailInput = document.getElementById('email');
    const emailWarning = document.getElementById('email-warning');
    const emailComWarning = document.getElementById('email-com-warning');
    const emailValue = document.getElementById('email-value');
    
    if (emailInput) {
        emailInput.addEventListener('input', function() {
            const email = this.value.trim();
            
            // Reset semua warning
            emailWarning.classList.add('d-none');
            emailComWarning.classList.add('d-none');
            emailInput.classList.remove('is-invalid-custom');
            
            // Cek jika email tidak kosong
            if (email.length > 0) {
                // Cek apakah ada @ symbol
                if (!email.includes('@')) {
                    emailWarning.classList.remove('d-none');
                    emailValue.textContent = email;
                    emailInput.classList.add('is-invalid-custom');
                }
                // Cek apakah berakhiran .com
                else if (email.includes('@') && !email.endsWith('.com')) {
                    emailComWarning.classList.remove('d-none');
                    emailInput.classList.add('is-invalid-custom');
                }
            }
        });
        
        // Validasi saat blur (kehilangan focus)
        emailInput.addEventListener('blur', function() {
            const email = this.value.trim();
            
            if (email.length > 0) {
                if (!email.includes('@')) {
                    emailWarning.classList.remove('d-none');
                    emailValue.textContent = email;
                    emailInput.classList.add('is-invalid-custom');
                } else if (!email.endsWith('.com')) {
                    emailComWarning.classList.remove('d-none');
                    emailInput.classList.add('is-invalid-custom');
                }
            }
        });
    }
});
</script>