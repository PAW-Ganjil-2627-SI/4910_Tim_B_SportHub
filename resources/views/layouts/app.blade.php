<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SportHub') | Sistem Manajemen Venue &amp; Rental Olahraga</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Material Symbols Outlined -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#009B5D",
                        "primary-hover": "#007F4B",
                        "deep-navy": "#0C2340",
                        "banner-start": "#65C14A",
                        "banner-end": "#39A845",
                        "ice-blue": "#E6F2F8",
                        "border-slate": "#E2E8F0",
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "md": "0.375rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        };
    </script>

    <style>
        :root {
            --sporthub-primary: #009B5D;
            --sporthub-primary-hover: #007F4B;
            --sporthub-navy: #0C2340;
            --sporthub-mint: #80FAB2;
        }
        html {
            scroll-padding-top: 8.5rem;
            accent-color: var(--sporthub-primary);
            caret-color: var(--sporthub-primary);
        }
        @media (min-width: 1024px) {
            html {
                scroll-padding-top: 4.5rem;
            }
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        ::selection {
            background-color: #D1FAE5;
            color: var(--sporthub-navy);
        }
        :focus-visible {
            outline: 2px solid var(--sporthub-primary);
            outline-offset: 2px;
        }
        main[tabindex="-1"]:focus:not(:focus-visible) {
            outline: none;
        }
        .surface-dark :focus-visible {
            outline-color: var(--sporthub-mint);
        }
        .bg-\[\#009B5D\]:focus-visible {
            outline-color: var(--sporthub-navy);
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            line-height: 1;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#1E293B] antialiased min-h-screen flex flex-col font-sans">

    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:px-4 focus:py-2 focus:rounded-lg focus:bg-[#0C2340] focus:text-white focus:text-xs focus:font-bold focus:shadow-md">
        Langsung ke konten utama
    </a>

    @php
        $isAdmin = auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->isAdmin());
        $isAlatActive = (request()->is('alat-olahraga*') || request()->is('/'))
            && !request()->is('lapangan*')
            && !request()->is('member*')
            && !request()->is('instruktur*');

        $navItems = [
            [
                'url' => url('/lapangan'),
                'label' => 'Lapangan & Area',
                'footer_label' => 'Lapangan & Area (Individu A)',
                'icon' => 'stadium',
                'active' => request()->is('lapangan*'),
            ],
            [
                'url' => url('/alat-olahraga'),
                'label' => 'Rental Alat Olahraga',
                'footer_label' => 'Rental Alat Olahraga (Individu B)',
                'icon' => 'sports_tennis',
                'active' => $isAlatActive,
            ],
            [
                'url' => url('/member'),
                'label' => 'Pelanggan & Member',
                'footer_label' => 'Pelanggan & Member (Individu C)',
                'icon' => 'badge',
                'active' => request()->is('member*'),
            ],
            [
                'url' => url('/instruktur'),
                'label' => 'Instruktur & Coach',
                'footer_label' => 'Instruktur & Coach (Individu D)',
                'icon' => 'sports',
                'active' => request()->is('instruktur*'),
            ],
        ];
    @endphp

    <!-- 1. TOP UTILITY BAR (Deep Navy #0C2340) -->
    <div class="surface-dark w-full bg-[#0C2340] text-white py-1 px-4 sm:px-6 lg:px-8 border-b border-[#1c355e]" role="region" aria-label="Informasi operasional venue">
        <div class="max-w-7xl mx-auto flex items-center justify-end text-xs gap-4 text-slate-300">
            <div class="flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm text-[#80fab2]" aria-hidden="true">schedule</span>
                <span>Jam Operasional: 06:00 - 23:00 WIB</span>
            </div>
            <div class="hidden sm:flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm text-[#80fab2]" aria-hidden="true">call</span>
                <a href="tel:+6281198765432" class="hover:text-white transition-colors duration-150 inline-flex items-center min-h-6">+62 811-9876-5432</a>
            </div>
        </div>
    </div>

    <!-- 2. STICKY WHITE NAVBAR (#FFFFFF, border-b #E2E8F0) -->
    <header class="sticky top-0 z-40 w-full bg-white border-b border-[#E2E8F0] shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-4">
                <!-- Clean Brand Logo pointing to url('/') -->
                <a href="{{ url('/') }}" class="flex items-center py-1 shrink-0 rounded-md">
                    <span class="text-xl font-extrabold text-[#0C2340] tracking-tight hover:text-[#009B5D] transition-colors duration-150">SportHub</span>
                </a>

                <!-- Center: 4 Navigation Tabs (rounded-lg, NO rounded-full) -->
                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 bg-[#F1F5F9] p-1 rounded-lg border border-[#E2E8F0]">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['url'] }}"
                           @if ($item['active']) aria-current="page" @endif
                           class="px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors duration-150 {{ $item['active'] ? 'bg-[#009B5D] text-white font-bold shadow-sm' : 'text-[#475569] hover:bg-white hover:text-[#0C2340]' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <!-- Right Controls: Role Badge, User Info, & Logout Form -->
                <div class="flex items-center gap-3 shrink-0">
                    @auth
                        <!-- Role Badge (rounded-md, no decorative dots) -->
                        @if ($isAdmin)
                            <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-md bg-emerald-50 text-[#007F4B] text-xs font-bold border border-emerald-200">
                                Admin Fasilitas
                            </span>
                        @else
                            <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-[#475569] text-xs font-semibold border border-[#E2E8F0]">
                                Member
                            </span>
                        @endif

                        <!-- User Avatar & Details -->
                        <div class="flex items-center gap-2 pl-1">
                            <div class="w-8 h-8 rounded-lg bg-[#0C2340] text-white flex items-center justify-center font-bold text-xs shadow-sm" aria-hidden="true">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name ?: 'U', 0, 1)) }}
                            </div>
                            <div class="hidden xl:flex flex-col text-left">
                                <span class="text-xs font-bold text-[#1E293B] leading-tight">{{ auth()->user()->name }}</span>
                                <span class="text-[11px] text-[#475569]">{{ $isAdmin ? 'Pengelola Venue' : 'Pengguna' }}</span>
                            </div>
                        </div>

                        <!-- Logout Form (POST /logout dengan @csrf) -->
                        <form action="{{ route('logout') }}" method="POST" class="inline m-0">
                            @csrf
                            {{-- unslop-anything-ignore icon-tile --}}
                            <button type="submit" class="inline-flex items-center justify-center gap-1.5 min-w-11 min-h-11 sm:min-w-9 sm:min-h-9 px-3 py-1.5 rounded-lg bg-white hover:bg-red-50 text-[#475569] hover:text-red-600 border border-[#E2E8F0] hover:border-red-200 transition-colors duration-150 text-xs font-semibold shadow-sm" aria-label="Keluar dari sistem" title="Keluar dari sistem">
                                <span class="material-symbols-outlined text-base" aria-hidden="true">logout</span>
                                <span class="hidden sm:inline">Keluar</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-1.5 min-h-11 sm:min-h-9 px-4 py-2 rounded-lg bg-[#009B5D] hover:bg-[#007F4B] text-white font-bold text-xs shadow-sm transition-colors duration-150">
                            <span class="material-symbols-outlined text-base" aria-hidden="true">login</span>
                            <span>Masuk</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Mobile Responsive Navigation Strip (rounded-lg) -->
            <nav aria-label="Navigasi utama mobile" class="lg:hidden pb-2 pt-1.5 px-1 -mx-1 border-t border-[#F1F5F9] flex items-center justify-between gap-1 overflow-x-auto text-xs">
                @foreach ($navItems as $item)
                    <a href="{{ $item['url'] }}"
                       @if ($item['active']) aria-current="page" @endif
                       class="inline-flex items-center min-h-11 px-3 py-2 rounded-lg whitespace-nowrap transition-colors duration-150 {{ $item['active'] ? 'bg-[#009B5D] text-white font-bold' : 'text-[#475569] hover:bg-slate-100' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <!-- 3. MAIN CONTENT CONTAINER -->
    <main id="main-content" tabindex="-1" class="w-full flex-1">
        <!-- Flash Message Notification -->
        @if (session('success'))
            <div class="flash-alert-wrapper max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-center justify-between gap-3 shadow-sm text-[#007F4B]" role="status">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-xl text-[#009B5D]" aria-hidden="true">check_circle</span>
                        <div class="text-sm font-semibold">
                            <strong>Berhasil:</strong> {{ session('success') }}
                        </div>
                    </div>
                    {{-- unslop-anything-ignore icon-tile --}}
                    <button type="button" class="inline-flex items-center justify-center min-w-11 min-h-11 sm:min-w-8 sm:min-h-8 p-1.5 rounded-lg text-emerald-700 hover:bg-emerald-100 hover:text-emerald-900 transition-colors duration-150 shrink-0" onclick="this.closest('.flash-alert-wrapper')?.remove(); document.getElementById('main-content')?.focus({ preventScroll: true });" aria-label="Tutup notifikasi berhasil">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">close</span>
                    </button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="flash-alert-wrapper max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex items-center justify-between gap-3 shadow-sm text-red-700" role="alert">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-xl text-red-600" aria-hidden="true">error</span>
                        <div class="text-sm font-semibold">
                            <strong>Terjadi Kesalahan:</strong> {{ session('error') }}
                        </div>
                    </div>
                    {{-- unslop-anything-ignore icon-tile --}}
                    <button type="button" class="inline-flex items-center justify-center min-w-11 min-h-11 sm:min-w-8 sm:min-h-8 p-1.5 rounded-lg text-red-700 hover:bg-red-100 hover:text-red-900 transition-colors duration-150 shrink-0" onclick="this.closest('.flash-alert-wrapper')?.remove(); document.getElementById('main-content')?.focus({ preventScroll: true });" aria-label="Tutup notifikasi kesalahan">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">close</span>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- 4. DEEP NAVY FOOTER (#0C2340) -->
    <footer class="surface-dark w-full bg-[#0C2340] text-white mt-auto border-t border-[#1c355e]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                <!-- Col 1: Brand Info -->
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-[#009B5D] flex items-center justify-center text-white shadow-sm" aria-hidden="true">
                            <span class="material-symbols-outlined text-xl">stadium</span>
                        </div>
                        <span class="text-lg font-extrabold text-white tracking-tight">SportHub</span>
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Platform manajemen fasilitas, persewaan lapangan, dan inventaris peralatan olahraga terintegrasi.
                    </p>
                </div>

                <!-- Col 2: Navigasi Modul Tim -->
                <nav aria-label="Navigasi modul footer" class="flex flex-col gap-1">
                    <h2 class="text-xs font-semibold text-white mb-1">Navigasi Modul Tim</h2>
                    @foreach ($navItems as $item)
                        <a href="{{ $item['url'] }}"
                           @if ($item['active']) aria-current="page" @endif
                           class="text-xs min-h-6 py-1 transition-colors duration-150 flex items-center gap-1.5 {{ $item['active'] ? 'text-[#80fab2] font-semibold' : 'text-slate-300 hover:text-white' }}">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['footer_label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <!-- Col 3: Fasilitas Venue -->
                <div class="flex flex-col gap-2">
                    <h2 class="text-xs font-semibold text-white mb-1">Fasilitas Venue</h2>
                    <span class="text-xs text-slate-300">Indoor Futsal (Vinyl &amp; Interlock)</span>
                    <span class="text-xs text-slate-300">Badminton Hall (6 Karpet BWF)</span>
                    <span class="text-xs text-slate-300">Lapangan Tenis (Outdoor Hardcourt)</span>
                    <span class="text-xs text-slate-300">Olympic Pool &amp; Water Center</span>
                </div>

                <!-- Col 4: Dukungan & Bantuan -->
                <div class="flex flex-col gap-2">
                    <h2 class="text-xs font-semibold text-white mb-1">Dukungan Operasional</h2>
                    <span class="text-xs text-slate-300">Hotline Resepsionis:</span>
                    <a href="tel:+6281198765432" class="text-sm font-bold text-[#80fab2] hover:text-white font-mono tabular-nums inline-flex items-center min-h-6 transition-colors duration-150">+62 811-9876-5432</a>
                    <span class="text-xs text-slate-300 mt-1">Layanan Meja Bantuan 06:00 - 23:00 WIB</span>
                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div class="pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3 text-slate-300 text-xs">
                <p>&copy; 2026 SportHub Venue Management System. Hak Cipta Dilindungi.</p>
                <span class="text-xs text-slate-300">Praktikum Modul 4 WAD 2026</span>
            </div>
        </div>
    </footer>

</body>
</html>
