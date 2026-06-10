<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Bank Sampah Digital') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

        <!-- Leaflet.js Map -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-text-main antialiased bg-neutral">
        <div class="min-h-screen flex">

            <!-- ===== SIDEBAR ===== -->
            <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-60 bg-white border-r border-app-border flex flex-col transition-transform duration-300 lg:translate-x-0 -translate-x-full">
                <!-- Logo -->
                <div class="px-6 py-6">
                    <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2">
                        <span class="text-primary font-bold text-lg tracking-tight">Bank Sampah Digital</span>
                    </a>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-3 py-2 space-y-1">
                    @php
                        $currentRoute = request()->route()->getName();
                        $menuItems = [
                            ['route' => 'user.dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
                            ['route' => 'user.setoran', 'label' => 'Setoran Saya', 'icon' => 'refresh'],
                            ['route' => 'user.pembelian', 'label' => 'Pembelian Saya', 'icon' => 'shopping-bag'],
                            ['route' => 'user.marketplace', 'label' => 'Marketplace', 'icon' => 'store'],
                            ['route' => 'user.profil', 'label' => 'Profil Akun', 'icon' => 'user'],
                        ];
                    @endphp

                    @foreach ($menuItems as $item)
                        @php
                            $isActive = $currentRoute === $item['route'];
                        @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition duration-150
                                {{ $isActive
                                    ? 'bg-tertiary text-primary'
                                    : 'text-text-sub hover:bg-neutral hover:text-text-main' }}"
                        >
                            {{-- Icons --}}
                            @if ($item['icon'] === 'grid')
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <rect x="3" y="3" width="7" height="7" rx="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <rect x="14" y="3" width="7" height="7" rx="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <rect x="3" y="14" width="7" height="7" rx="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <rect x="14" y="14" width="7" height="7" rx="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            @elseif ($item['icon'] === 'refresh')
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                            @elseif ($item['icon'] === 'shopping-bag')
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            @elseif ($item['icon'] === 'store')
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h18l-2 13H5L3 3zm0 0l-1-1m20 1l1-1M9 22h6M9 22a2 2 0 01-2-2h10a2 2 0 01-2 2M9 22h6"/>
                                </svg>
                            @elseif ($item['icon'] === 'user')
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            @endif
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <!-- Logout -->
                <div class="px-3 py-4 border-t border-app-border">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-text-sub hover:bg-red-50 hover:text-red-600 transition duration-150 w-full">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- ===== MAIN CONTENT AREA ===== -->
            <div class="flex-1 lg:ml-60">
                <!-- Top Header -->
                <header class="sticky top-0 z-20 bg-white border-b border-app-border">
                    <div class="flex items-center justify-between px-6 py-4">
                        <!-- Mobile menu button -->
                        <button
                            onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')"
                            class="lg:hidden p-2 rounded-lg hover:bg-neutral transition"
                        >
                            <svg class="w-5 h-5 text-text-main" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        <!-- Page Title -->
                        <h1 class="text-lg font-semibold text-text-main">
                            {{ $header ?? 'Dashboard' }}
                        </h1>

                        <!-- Right Side: Notification + User -->
                        <div class="flex items-center gap-4">
                            <!-- Notification Bell -->
                            <button class="relative p-2 rounded-lg hover:bg-neutral transition">
                                <svg class="w-5 h-5 text-text-sub" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <!-- Notification dot -->
                                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                            </button>

                            <!-- Divider -->
                            <div class="hidden sm:block w-px h-8 bg-app-border"></div>

                            <!-- User Info -->
                            <div class="hidden sm:flex items-center gap-3">
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-text-main leading-tight">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-text-muted">Member {{ ucfirst(Auth::user()->role) }}</p>
                                </div>
                                @php
                                    $initials = collect(explode(' ', Auth::user()->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                                @endphp
                                <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white text-sm font-bold">
                                    {{ $initials }}
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="p-6">
                    {{ $slot }}
                </main>
            </div>

        </div>

        <!-- Mobile sidebar overlay -->
        <div
            id="sidebar-overlay"
            class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden lg:hidden"
            onclick="document.getElementById('sidebar').classList.add('-translate-x-full'); this.classList.add('hidden')"
        ></div>

        <script>
            // Toggle mobile sidebar overlay
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const observer = new MutationObserver(() => {
                if (sidebar.classList.contains('-translate-x-full')) {
                    overlay.classList.add('hidden');
                } else {
                    overlay.classList.remove('hidden');
                }
            });
            observer.observe(sidebar, { attributes: true, attributeFilter: ['class'] });
        </script>
    </body>
</html>
