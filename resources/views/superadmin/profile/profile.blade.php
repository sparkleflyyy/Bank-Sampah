<x-superadmin-layout>
    <x-slot name="header">Profile</x-slot>

    <div class="max-w-2xl space-y-6">

        {{-- Informasi Profil --}}
        <div class="bg-white rounded-xl border border-app-border p-6">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 rounded-full bg-primary flex items-center justify-center text-white text-xl font-bold flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'SA', 0, 2)) }}
                </div>
                <div>
                    <h2 class="text-lg font-bold text-text-main">{{ Auth::user()->name ?? 'Super Admin' }}</h2>
                    <p class="text-xs text-text-muted">Super Admin • Bank Sampah Digital</p>
                </div>
            </div>

            <h3 class="text-sm font-bold text-text-main mb-4">Informasi Profil</h3>
            <p class="text-xs text-text-muted mb-4">Perbarui nama dan alamat email akun Anda.</p>

            <form method="POST" action="{{ route('superadmin.profile.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ Auth::user()->name ?? '' }}" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ Auth::user()->email ?? '' }}" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">No. Telepon</label>
                    <input type="text" name="phone" value="{{ Auth::user()->phone ?? '' }}" placeholder="+62 812-xxxx-xxxx" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition">Simpan Perubahan</button>
                    @if(session('status') === 'profile-updated')
                    <span class="text-xs text-green-600 font-semibold">✓ Profil berhasil diperbarui</span>
                    @endif
                </div>
            </form>
        </div>

        {{-- Ganti Password --}}
        <div class="bg-white rounded-xl border border-app-border p-6">
            <h3 class="text-sm font-bold text-text-main mb-1">Ganti Password</h3>
            <p class="text-xs text-text-muted mb-4">Pastikan akun Anda menggunakan password yang kuat dan unik.</p>

            <form method="POST" action="{{ route('superadmin.profile.password') }}" id="form-ganti-password" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">Password Saat Ini</label>
                    <input type="password" name="current_password" id="old-password" placeholder="Masukkan password lama" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    <p id="old-password-error" class="text-xs text-red-500 mt-1" style="display:none;"></p>
                    @error('current_password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">Password Baru</label>
                    <input type="password" name="password" id="new-password" placeholder="Minimal 8 karakter" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    <p class="text-[11px] text-text-muted mt-1.5">password harus memiliki spesial karakter, huruf kapital dan nomor</p>
                    <p id="new-password-error" class="text-xs text-red-500 mt-1" style="display:none;"></p>
                    @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" id="confirm-password" placeholder="Ulangi password baru" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    <p id="confirm-password-error" class="text-xs text-red-500 mt-1" style="display:none;"></p>
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold rounded-btn transition">Ubah Password</button>
                    @if(session('status') === 'password-updated')
                    <span class="text-xs text-green-600 font-semibold">✓ Password berhasil diubah</span>
                    @endif
                </div>
            </form>
        </div>

    </div>

    <script>
        document.getElementById('form-ganti-password').addEventListener('submit', function(e) {
            const oldPassword = document.getElementById('old-password').value;
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;

            const oldErr = document.getElementById('old-password-error');
            const newErr = document.getElementById('new-password-error');
            const confirmErr = document.getElementById('confirm-password-error');

            // Reset semua error
            [oldErr, newErr, confirmErr].forEach(el => { el.style.display = 'none'; el.textContent = ''; });

            // Validasi kata sandi lama (hanya panjang minimal 8)
            if (oldPassword.length < 8) {
                e.preventDefault();
                oldErr.textContent = 'Kata sandi lama terlalu pendek! Minimal 8 karakter.';
                oldErr.style.display = 'block';
                document.getElementById('old-password').focus();
                return false;
            }

            // Validasi kata sandi baru
            if (newPassword.length < 8) {
                e.preventDefault();
                newErr.textContent = 'Kata sandi baru terlalu pendek! Minimal 8 karakter.';
                newErr.style.display = 'block';
                document.getElementById('new-password').focus();
                return false;
            }

            const hasCapital = /[A-Z]/.test(newPassword);
            const hasNumber = /[0-9]/.test(newPassword);
            const hasSpecial = /[\W_]/.test(newPassword);

            if (!hasCapital || !hasNumber || !hasSpecial) {
                e.preventDefault();
                newErr.textContent = 'Kata sandi harus memiliki spesial karakter, huruf kapital dan nomor.';
                newErr.style.display = 'block';
                document.getElementById('new-password').focus();
                return false;
            }

            // Validasi konfirmasi kata sandi
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                confirmErr.textContent = 'Konfirmasi kata sandi tidak cocok! Pastikan kedua kata sandi sama.';
                confirmErr.style.display = 'block';
                document.getElementById('confirm-password').focus();
                return false;
            }
        });
    </script>
</x-superadmin-layout>
