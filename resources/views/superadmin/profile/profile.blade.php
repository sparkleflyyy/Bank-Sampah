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

            <form method="POST" action="{{ route('superadmin.profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">Password Saat Ini</label>
                    <input type="password" name="current_password" placeholder="Masukkan password lama" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    @error('current_password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">Password Baru</label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-text-main mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru" class="w-full px-3 py-2.5 border border-app-border rounded-btn text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"/>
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
</x-superadmin-layout>
