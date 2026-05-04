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

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-text-main antialiased">
        <div class="min-h-screen flex">
            <!-- Left Side - Green Section (Hidden on Mobile) -->
            <div class="hidden md:flex md:w-1/2 bg-primary-dark relative overflow-hidden flex-col justify-between p-10 lg:p-12">
                <!-- Subtle Background Pattern Overlay -->
                <div class="absolute inset-0 opacity-[0.04]" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;1&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

                <!-- Content -->
                <div class="relative z-10">
                    <!-- Logo & Branding -->
                    <div class="flex items-center gap-3 mb-12">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-6 h-6 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 8C17 5.24 14.76 3 12 3C9.24 3 7 5.24 7 8"/>
                                <path d="M12 3C12 3 8.5 7 8.5 11C8.5 13.5 10 15.5 12 16C14 15.5 15.5 13.5 15.5 11C15.5 7 12 3 12 3Z"/>
                                <path d="M12 16V21"/>
                                <path d="M9 19H15"/>
                            </svg>
                        </div>
                        <span class="text-white font-bold text-xl tracking-tight">Bank Sampah Digital</span>
                    </div>

                    <!-- Headline -->
                    <h1 class="text-white text-3xl lg:text-4xl font-bold mb-6 leading-tight">
                        Kelola sampahmu,<br>
                        <span class="italic text-secondary">raih nilainya</span>
                    </h1>

                    <!-- Description -->
                    <p class="text-white text-opacity-70 text-sm lg:text-base mb-12 leading-relaxed max-w-md">
                        Ubah limbah menjadi berkah. Platform modern untuk ekosistem pengelolaan sampah yang transparan dan menguntungkan.
                    </p>
                </div>

                <!-- Features -->
                <div class="relative z-10 space-y-6">
                    <!-- Feature 1: Konversi Poin Instan -->
                    <div class="flex gap-4 items-start">
                        <div class="w-9 h-9 rounded-full bg-white bg-opacity-15 flex items-center justify-center flex-shrink-0 mt-0.5 backdrop-blur-sm">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2v6l3-3"/>
                                <path d="M12 8L9 5"/>
                                <circle cx="12" cy="14" r="4"/>
                                <path d="M12 18v4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold text-sm mb-1">Konversi Poin Instan</h3>
                            <p class="text-white text-opacity-60 text-xs leading-relaxed">
                                Setiap sampah yang disetor langsung dikonversi menjadi saldo digital yang dapat dicairkan.
                            </p>
                        </div>
                    </div>

                    <!-- Feature 2: Laporan Dampak Real-time -->
                    <div class="flex gap-4 items-start">
                        <div class="w-9 h-9 rounded-full bg-white bg-opacity-15 flex items-center justify-center flex-shrink-0 mt-0.5 backdrop-blur-sm">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 20V10"/>
                                <path d="M12 20V4"/>
                                <path d="M6 20v-6"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold text-sm mb-1">Laporan Dampak Real-time</h3>
                            <p class="text-white text-opacity-60 text-xs leading-relaxed">
                                Pantau kontribusi karbon dan jumlah sampah yang berhasil Anda alihkan dari TPA secara detail.
                            </p>
                        </div>
                    </div>

                    <!-- Feature 3: Layanan Penjemputan -->
                    <div class="flex gap-4 items-start">
                        <div class="w-9 h-9 rounded-full bg-white bg-opacity-15 flex items-center justify-center flex-shrink-0 mt-0.5 backdrop-blur-sm">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="1" y="3" width="15" height="13" rx="2" ry="2"/>
                                <path d="M16 8h4l3 3v5h-7V8z"/>
                                <circle cx="5.5" cy="18.5" r="2.5"/>
                                <circle cx="18.5" cy="18.5" r="2.5"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold text-sm mb-1">Layanan Penjemputan</h3>
                            <p class="text-white text-opacity-60 text-xs leading-relaxed">
                                Nikmati kemudahan penjemputan sampah langsung dari lokasi Anda dengan armada profesional.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Form Section -->
            <div class="w-full md:w-1/2 flex items-center justify-center p-6 md:p-12 bg-white">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
