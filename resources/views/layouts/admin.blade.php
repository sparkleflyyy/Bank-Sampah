<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Bank Sampah Digital') }} — Admin</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet"/>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-text-main antialiased bg-neutral">
        <div class="min-h-screen flex">
            <!-- SIDEBAR -->
            <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-60 bg-white border-r border-app-border flex flex-col transition-transform duration-300 lg:translate-x-0 -translate-x-full">
                <div class="px-6 py-5">
                    <a href="{{ route('admin.dashboard') }}" class="block">
                        <span class="text-primary font-bold text-lg tracking-tight block">Bank Sampah Digital</span>
                        <span class="text-[10px] font-semibold text-text-muted tracking-widest uppercase">Admin Cabang</span>
                    </a>
                </div>
                <nav class="flex-1 px-3 py-2 space-y-1">
                    @php
                        $cur = request()->route()->getName();
                        $menu = [
                            ['route'=>'admin.dashboard','label'=>'Dashboard','icon'=>'grid'],
                            ['route'=>'admin.setoran','label'=>'Setoran Sampah','icon'=>'refresh'],
                            ['route'=>'admin.stok','label'=>'Manajemen Stok','icon'=>'cube'],
                            ['route'=>'admin.penjualan','label'=>'Transaksi Penjualan','icon'=>'cart'],
                            ['route'=>'admin.marketplace','label'=>'Marketplace','icon'=>'store'],
                            ['route'=>'admin.laporan','label'=>'Laporan','icon'=>'doc'],
                            ['route'=>'admin.profil','label'=>'Profil Akun','icon'=>'user'],
                        ];
                    @endphp
                    @foreach($menu as $m)
                        @php $active = $cur === $m['route']; @endphp
                        <a href="{{ route($m['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $active ? 'bg-tertiary text-primary' : 'text-text-sub hover:bg-neutral hover:text-text-main' }}">
                            @if($m['icon']==='grid')
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                            @elseif($m['icon']==='refresh')
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            @elseif($m['icon']==='cube')
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            @elseif($m['icon']==='cart')
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                            @elseif($m['icon']==='store')
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h18l-2 13H5L3 3zm0 0l-1-1m20 1l1-1M9 22h6M9 22a2 2 0 01-2-2h10a2 2 0 01-2 2M9 22h6"/></svg>
                            @elseif($m['icon']==='clock')
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @elseif($m['icon']==='doc')
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
                            @elseif($m['icon']==='user')
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            @endif
                            <span>{{ $m['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
                <div class="px-3 py-4 border-t border-app-border">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-text-sub hover:bg-red-50 hover:text-red-600 transition w-full">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- MAIN -->
            <div class="flex-1 lg:ml-60">
                <header class="sticky top-0 z-20 bg-white border-b border-app-border">
                    <div class="flex items-center justify-between px-6 py-4">
                        <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="lg:hidden p-2 rounded-lg hover:bg-neutral transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div>
                            <h1 class="text-lg font-semibold text-text-main">{{ $header ?? 'Dashboard' }}</h1>
                            <p class="text-xs text-text-muted">Dashboard Overview</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <button class="relative p-2 rounded-lg hover:bg-neutral transition">
                                <svg class="w-5 h-5 text-text-sub" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                            </button>
                            <div class="hidden sm:block w-px h-8 bg-app-border"></div>
                            <a href="{{ route('admin.profil') }}" class="hidden sm:flex items-center gap-3 hover:opacity-80 transition">
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-text-main leading-tight">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-text-muted">Admin Cabang</p>
                                </div>
                                @php $headerInitials = collect(explode(' ', auth()->user()->name))->map(fn($w) => strtoupper(mb_substr($w,0,1)))->take(2)->join(''); @endphp
                                <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white text-sm font-bold">{{ $headerInitials }}</div>
                            </a>
                        </div>
                    </div>
                </header>
                <main class="p-6">{{ $slot }}</main>
            </div>
        </div>
    </body>
</html>
