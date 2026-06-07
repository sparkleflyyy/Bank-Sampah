<x-user-layout>
    <x-slot name="header">Profil Akun</x-slot>

    {{-- ===== FLASH MESSAGES ===== --}}
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm font-medium flex items-center gap-2">
        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
        <p class="font-semibold mb-1">Terjadi kesalahan:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Page Header --}}
    <div class="mb-6">
        <h2 class="text-xl font-bold text-text-main">Profil Akun</h2>
        <p class="text-sm text-text-muted mt-1">Kelola informasi akun dan preferensi notifikasi Anda</p>
    </div>

    {{-- Success Message --}}
    @if(session('status'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg px-4 py-3 flex items-center gap-3">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-sm text-green-700 font-medium">{{ session('status') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ===== LEFT: PROFILE CARD ===== --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-app-border p-6 text-center">
                @php
                    $initials = collect(explode(' ', $user->name))->map(fn($w) => strtoupper(mb_substr($w,0,1)))->take(2)->join('');
                @endphp
                <div class="w-20 h-20 rounded-full bg-primary flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">{{ $initials }}</div>
                <h3 class="text-base font-bold text-text-main">{{ $user->name }}</h3>
                <p class="text-sm text-text-muted mt-0.5">{{ $user->email }}</p>
                <p class="text-xs text-text-muted mt-2">Member sejak <span class="font-semibold text-text-sub">{{ $user->created_at->translatedFormat('F Y') }}</span></p>

                <div class="border-t border-app-border my-5"></div>

                <div class="grid grid-cols-2 gap-3 mb-5">
                    <div class="border border-app-border rounded-lg p-3">
                        <p class="text-lg font-bold text-primary">{{ $totalSetoran }}</p>
                        <p class="text-[10px] font-semibold text-text-muted uppercase tracking-wider">Total Setoran</p>
                    </div>
                    <div class="border border-app-border rounded-lg p-3">
                        <p class="text-lg font-bold text-primary">{{ $totalPembelian }}</p>
                        <p class="text-[10px] font-semibold text-text-muted uppercase tracking-wider">Total Pembelian</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== RIGHT: FORM CARDS ===== --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- CARD 1: Informasi Akun --}}
            <form method="POST" action="{{ route('user.profil.update') }}">
                @csrf
                @method('PATCH')
                <div class="bg-white rounded-xl border border-app-border p-6">
                    <h3 class="text-base font-bold text-text-main mb-5">Informasi Akun</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                            @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Email</label>
                            <div class="relative">
                                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                    <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </div>
                                <input type="email" value="{{ $user->email }}" readonly class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-app-border rounded-btn text-sm text-text-muted cursor-not-allowed"/>
                            </div>
                            <p class="text-[11px] text-text-muted mt-1.5">Email tidak dapat diubah</p>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Nomor HP</label>
                            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                            @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Alamat</label>
                            <textarea name="address" rows="3" class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition resize-none">{{ old('address', $user->address) }}</textarea>
                            @error('address') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Tipe Akun</label>
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-700">{{ ucfirst($user->role) }}</span>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6 pt-5 border-t border-app-border">
                        <a href="{{ route('user.profil') }}" class="px-5 py-2.5 border border-app-border text-text-sub font-semibold text-sm rounded-btn hover:bg-neutral transition">Batal</a>
                        <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition shadow-sm hover:shadow-md active:scale-[0.98]">Simpan Perubahan</button>
                    </div>
                </div>
            </form>

            {{-- CARD 2: Ganti Password --}}
            <form method="POST" action="{{ route('user.profil.password') }}" id="form-ganti-password">
                @csrf
                @method('PUT')
                <div class="bg-white rounded-xl border border-app-border p-6" x-data="{ showOld:false, showNew:false, showConfirm:false }">
                    <h3 class="text-base font-bold text-text-main mb-5">Ganti Password</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Kata Sandi Lama</label>
                            <div class="relative">
                                <input :type="showOld ? 'text' : 'password'" name="current_password" id="old-password" placeholder="••••••••" class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 pr-11 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                                <button type="button" @click="showOld = !showOld" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-text-muted hover:text-text-main transition">
                                    <svg x-show="!showOld" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showOld" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M3 3l18 18"/></svg>
                                </button>
                            </div>
                            <p id="old-password-error" class="text-xs text-red-500 mt-1" style="display:none;"></p>
                            @error('current_password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Kata Sandi Baru</label>
                            <div class="relative">
                                <input :type="showNew ? 'text' : 'password'" name="password" id="new-password" placeholder="••••••••" class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 pr-11 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                                <button type="button" @click="showNew = !showNew" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-text-muted hover:text-text-main transition">
                                    <svg x-show="!showNew" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showNew" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M3 3l18 18"/></svg>
                                </button>
                            </div>
                            <p class="text-[11px] text-text-muted mt-1.5">Kata sandi baru minimal harus 8 karakter, mengandung huruf kapital, angka, dan spesial karakter.</p>
                            <p id="new-password-error" class="text-xs text-red-500 mt-1" style="display:none;"></p>
                            @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-text-muted tracking-wider uppercase mb-2">Konfirmasi Kata Sandi Baru</label>
                            <div class="relative">
                                <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" id="confirm-password" placeholder="••••••••" class="w-full bg-neutral border border-app-border rounded-btn px-4 py-2.5 pr-11 text-sm text-text-main focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
                                <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-text-muted hover:text-text-main transition">
                                    <svg x-show="!showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M3 3l18 18"/></svg>
                                </button>
                            </div>
                            <p id="confirm-password-error" class="text-xs text-red-500 mt-1" style="display:none;"></p>
                        </div>
                    </div>
                    <div class="flex justify-end mt-6 pt-5 border-t border-app-border">
                        <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-btn transition shadow-sm hover:shadow-md active:scale-[0.98]">Perbarui Password</button>
                    </div>
                </div>
            </form>

            {{-- CARD 3: Preferensi Notifikasi --}}
            <div class="bg-white rounded-xl border border-app-border p-6" x-data="{ notifSetoran: true, notifPembelian: true, notifPromo: false }">
                <h3 class="text-base font-bold text-text-main mb-1">Preferensi Notifikasi Email</h3>
                <p class="text-xs text-text-muted mb-5">Pilih aktivitas yang ingin Anda terima notifikasi emailnya</p>
                <div class="divide-y divide-app-border">
                    <div class="flex items-center justify-between py-4">
                        <div><p class="text-sm font-semibold text-text-main">Notifikasi Setoran Sampah</p><p class="text-xs text-text-muted mt-0.5">Email dikirim setiap transaksi setoran berhasil dicatat</p></div>
                        <button @click="notifSetoran = !notifSetoran" :class="notifSetoran ? 'bg-primary' : 'bg-gray-300'" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors flex-shrink-0 ml-4">
                            <span :class="notifSetoran ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform shadow-sm"></span>
                        </button>
                    </div>
                    <div class="flex items-center justify-between py-4">
                        <div><p class="text-sm font-semibold text-text-main">Notifikasi Pembelian</p><p class="text-xs text-text-muted mt-0.5">Email dikirim saat status pembelian Anda berubah</p></div>
                        <button @click="notifPembelian = !notifPembelian" :class="notifPembelian ? 'bg-primary' : 'bg-gray-300'" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors flex-shrink-0 ml-4">
                            <span :class="notifPembelian ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform shadow-sm"></span>
                        </button>
                    </div>
                    <div class="flex items-center justify-between py-4">
                        <div><p class="text-sm font-semibold text-text-main">Notifikasi Promo & Info</p><p class="text-xs text-text-muted mt-0.5">Email berisi informasi terbaru dari Bank Sampah Digital</p></div>
                        <button @click="notifPromo = !notifPromo" :class="notifPromo ? 'bg-primary' : 'bg-gray-300'" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors flex-shrink-0 ml-4">
                            <span :class="notifPromo ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform shadow-sm"></span>
                        </button>
                    </div>
                </div>
            </div>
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

            // Validasi kata sandi lama (minimal 8)
            if (oldPassword.length < 8) {
                e.preventDefault();
                oldErr.textContent = 'Kata sandi lama terlalu pendek! Minimal 8 karakter.';
                oldErr.style.display = 'block';
                document.getElementById('old-password').focus();
                return false;
            }

            // Validasi kata sandi baru (minimal 8)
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
                newErr.textContent = 'Kata sandi baru harus memiliki spesial karakter, huruf kapital, dan nomor.';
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
</x-user-layout>
