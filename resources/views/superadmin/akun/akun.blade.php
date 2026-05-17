<x-superadmin-layout>
    <x-slot name="header">Kelola Akun Pengguna</x-slot>

    <div x-data="{ activeTab: 'semua', selectedUser: 1 }">

    {{-- SEARCH BAR --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <div class="relative">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" placeholder="Cari nama atau email..." class="pl-9 pr-4 py-2 bg-white border border-app-border rounded-btn text-sm w-64 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"/>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: Table --}}
        <div class="lg:col-span-2">
            {{-- TABS --}}
            <div class="flex items-center gap-1 mb-4 border-b border-app-border">
                <button @click="activeTab = 'semua'" :class="activeTab === 'semua' ? 'border-primary text-primary font-semibold' : 'border-transparent text-text-muted hover:text-text-main'" class="px-4 py-2.5 text-sm border-b-2 transition">Semua</button>
                <button @click="activeTab = 'user'" :class="activeTab === 'user' ? 'border-primary text-primary font-semibold' : 'border-transparent text-text-muted hover:text-text-main'" class="px-4 py-2.5 text-sm border-b-2 transition">User</button>
                <button @click="activeTab = 'admin'" :class="activeTab === 'admin' ? 'border-primary text-primary font-semibold' : 'border-transparent text-text-muted hover:text-text-main'" class="px-4 py-2.5 text-sm border-b-2 transition">Admin Cabang</button>
            </div>

            {{-- TABLE --}}
            <div class="bg-white rounded-xl border border-app-border">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-app-border">
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Nama & Email</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Peran</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Cabang</th>
                                <th class="text-left px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Bergabung</th>
                                <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Status</th>
                                <th class="text-center px-5 py-3 text-[11px] font-semibold text-text-muted tracking-wider uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-app-border">
                            @php
                                $users = [
                                    ['id'=>1,'init'=>'RA','name'=>'Rizky Ananda','email'=>'rizky.a@email.com','role'=>'User','color'=>'bg-blue-500','badge'=>'bg-blue-100 text-blue-700','cabang'=>'Jakarta Pusat','join'=>'12 Jan 2024','status'=>'Aktif','phone'=>'+62 812-9876-5432','addr'=>'Jl. Sudirman No. 45, Jakarta','setoran'=>28,'kg'=>'0.8K','login'=>'Hari ini, 10:15 WIB','ip'=>'192.168.1.5'],
                                    ['id'=>2,'init'=>'SM','name'=>'Siti Maemunah','email'=>'siti.admin@bsd.id','role'=>'Admin Cabang','color'=>'bg-primary','badge'=>'bg-tertiary text-primary','cabang'=>'Bandung Barat','join'=>'05 Feb 2024','status'=>'Aktif','phone'=>'+62 812-3456-7890','addr'=>'Jl. Setiabudi No. 12, Bandung','setoran'=>42,'kg'=>'1.2K','login'=>'Hari ini, 14:20 WIB','ip'=>'192.168.1.1'],
                                    ['id'=>3,'init'=>'BP','name'=>'Budi Pratama','email'=>'budi.p@outlook.com','role'=>'User','color'=>'bg-amber-500','badge'=>'bg-blue-100 text-blue-700','cabang'=>'Surabaya Timur','join'=>'20 Jan 2024','status'=>'Nonaktif','phone'=>'+62 813-7654-3210','addr'=>'Jl. Raya Darmo No. 8, Surabaya','setoran'=>15,'kg'=>'0.4K','login'=>'3 hari lalu','ip'=>'10.0.0.12'],
                                ];
                            @endphp
                            @foreach($users as $u)
                            <tr @click="selectedUser = {{ $u['id'] }}" :class="selectedUser === {{ $u['id'] }} ? 'bg-tertiary' : 'hover:bg-neutral'" class="cursor-pointer transition">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full {{ $u['color'] }} flex items-center justify-center text-white text-xs font-bold flex-shrink-0">{{ $u['init'] }}</div>
                                        <div>
                                            <p class="font-semibold text-text-main text-xs">{{ $u['name'] }}</p>
                                            <p class="text-[10px] text-text-muted">{{ $u['email'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $u['badge'] }}">{{ strtoupper($u['role']) }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-text-sub">{{ $u['cabang'] }}</td>
                                <td class="px-5 py-3.5 text-xs text-text-sub">{{ $u['join'] }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    @if($u['status'] === 'Aktif')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-green-600"><span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Aktif</span>
                                    @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-text-muted"><span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <button class="p-1.5 rounded-lg hover:bg-neutral transition text-text-muted hover:text-text-main">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"/></svg>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{-- PAGINATION --}}
                <div class="flex items-center justify-between px-5 py-3 border-t border-app-border">
                    <p class="text-xs text-text-muted">Menampilkan 3 dari 124 pengguna</p>
                    <div class="flex items-center gap-1">
                        <button class="px-3 py-1.5 text-xs text-text-muted hover:bg-neutral rounded-lg transition">Sebelumnya</button>
                        <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold bg-primary text-white">1</button>
                        <button class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold text-text-sub hover:bg-neutral transition">2</button>
                        <button class="px-3 py-1.5 text-xs text-text-muted hover:bg-neutral rounded-lg transition">Berikutnya</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Detail Panel --}}
        <div class="lg:col-span-1">
            <div x-data="{ editMode: false }" class="bg-white rounded-xl border border-app-border p-5 sticky top-20">
                {{-- Header --}}
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-sm font-bold text-text-main">Detail Pengguna</h3>
                    <button @click="editMode = !editMode" :class="editMode ? 'bg-primary text-white' : 'hover:bg-neutral text-text-muted hover:text-primary'" class="p-1.5 rounded-lg transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                    </button>
                </div>

                {{-- Profile (User 1: Rizky) --}}
                <div x-show="selectedUser === 1" class="text-center">
                    <div class="w-20 h-20 rounded-full bg-blue-500 flex items-center justify-center text-white text-2xl font-bold mx-auto mb-3">RA</div>
                    <p class="font-bold text-text-main">Rizky Ananda</p>
                    <p class="text-xs text-text-muted mt-0.5">User • Jakarta Pusat</p>
                </div>
                {{-- Profile (User 2: Siti) --}}
                <div x-show="selectedUser === 2" class="text-center">
                    <div class="w-20 h-20 rounded-full bg-primary flex items-center justify-center text-white text-2xl font-bold mx-auto mb-3">SM</div>
                    <p class="font-bold text-text-main">Siti Maemunah</p>
                    <p class="text-xs text-text-muted mt-0.5">Admin Cabang • Bandung Barat</p>
                </div>
                {{-- Profile (User 3: Budi) --}}
                <div x-show="selectedUser === 3" class="text-center">
                    <div class="w-20 h-20 rounded-full bg-amber-500 flex items-center justify-center text-white text-2xl font-bold mx-auto mb-3">BP</div>
                    <p class="font-bold text-text-main">Budi Pratama</p>
                    <p class="text-xs text-text-muted mt-0.5">User • Surabaya Timur</p>
                </div>

                {{-- Cabang Assignment (edit mode only) --}}
                <div x-show="editMode" x-transition class="mt-4 p-3 bg-tertiary rounded-lg border border-primary/20">
                    <label class="block text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-1.5">Cabang Terdaftar</label>
                    <select class="w-full px-3 py-2 border border-app-border rounded-btn text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">— Belum Punya Cabang —</option>
                        <option>Bandung Central</option>
                        <option>Jakarta Kemang</option>
                        <option>Surabaya Timur</option>
                        <option>Semarang Barat</option>
                    </select>
                    <button class="w-full mt-2 px-3 py-2 bg-primary hover:bg-primary-dark text-white text-xs font-semibold rounded-btn transition">Simpan Perubahan</button>
                </div>

                {{-- Informasi Kontak --}}
                <div class="mt-5 pt-5 border-t border-app-border">
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-3">Informasi Kontak</p>
                    <div class="space-y-2.5">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-text-muted flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            <span x-show="selectedUser===1" class="text-xs text-text-main">rizky.a@email.com</span>
                            <span x-show="selectedUser===2" class="text-xs text-text-main">siti.admin@bsd.id</span>
                            <span x-show="selectedUser===3" class="text-xs text-text-main">budi.p@outlook.com</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-text-muted flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                            <span x-show="selectedUser===1" class="text-xs text-text-main">+62 812-9876-5432</span>
                            <span x-show="selectedUser===2" class="text-xs text-text-main">+62 812-3456-7890</span>
                            <span x-show="selectedUser===3" class="text-xs text-text-main">+62 813-7654-3210</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-text-muted flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            <span x-show="selectedUser===1" class="text-xs text-text-main">Jl. Sudirman No. 45, Jakarta</span>
                            <span x-show="selectedUser===2" class="text-xs text-text-main">Jl. Setiabudi No. 12, Bandung</span>
                            <span x-show="selectedUser===3" class="text-xs text-text-main">Jl. Raya Darmo No. 8, Surabaya</span>
                        </div>
                    </div>
                </div>

                {{-- Statistik Aktivitas --}}
                <div class="mt-5 bg-primary-dark rounded-xl p-4 text-white">
                    <p class="text-[10px] font-semibold text-white/60 tracking-wider uppercase mb-3">Statistik Aktivitas</p>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <p x-show="selectedUser===1" class="text-2xl font-bold">28</p>
                            <p x-show="selectedUser===2" class="text-2xl font-bold">42</p>
                            <p x-show="selectedUser===3" class="text-2xl font-bold">15</p>
                            <p class="text-[10px] text-white/60 uppercase">Setoran Berhasil</p>
                        </div>
                        <div>
                            <p x-show="selectedUser===1" class="text-2xl font-bold">0.8K</p>
                            <p x-show="selectedUser===2" class="text-2xl font-bold">1.2K</p>
                            <p x-show="selectedUser===3" class="text-2xl font-bold">0.4K</p>
                            <p class="text-[10px] text-white/60 uppercase">Kg Sampah</p>
                        </div>
                    </div>
                </div>

                {{-- Login Terakhir --}}
                <div class="mt-4">
                    <p class="text-[10px] font-semibold text-text-muted tracking-wider uppercase mb-2">Login Terakhir</p>
                    <div class="flex items-center justify-between">
                        <span x-show="selectedUser===1" class="text-xs text-text-main">Hari ini, 10:15 WIB</span>
                        <span x-show="selectedUser===2" class="text-xs text-text-main">Hari ini, 14:20 WIB</span>
                        <span x-show="selectedUser===3" class="text-xs text-text-main">3 hari lalu</span>
                        <span x-show="selectedUser===1" class="text-[11px] font-semibold text-primary">192.168.1.5</span>
                        <span x-show="selectedUser===2" class="text-[11px] font-semibold text-primary">192.168.1.1</span>
                        <span x-show="selectedUser===3" class="text-[11px] font-semibold text-primary">10.0.0.12</span>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-5 pt-4 border-t border-app-border space-y-2">
                    <button class="w-full px-4 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold rounded-btn transition" x-show="selectedUser !== 3">Bekukan Akun</button>
                    <button class="w-full px-4 py-2.5 bg-green-50 hover:bg-green-100 text-green-600 text-sm font-semibold rounded-btn transition" x-show="selectedUser === 3">Aktifkan Akun</button>
                </div>
            </div>
        </div>

    </div>

    </div>
</x-superadmin-layout>
