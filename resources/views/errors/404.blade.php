<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>404 - Halaman Tidak Ditemukan | SportHub</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#009B5D',
                        'primary-hover': '#007F4B',
                        'deep-navy': '#0C2340',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-[#F8FAFC] text-[#0C2340] antialiased min-h-screen flex items-center justify-center p-4 sm:p-6 font-sans">

    <main class="w-full max-w-lg">
        <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-lg overflow-hidden">
            <!-- Top Accent Bar -->
            <div class="bg-[#0C2340] px-6 py-4 flex items-center justify-between border-b-4 border-[#009B5D]">
                <span class="text-lg font-extrabold text-white tracking-tight">SportHub</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#009B5D]/20 text-[#80FAB2] border border-[#009B5D]/40">
                    Error 404
                </span>
            </div>

            <!-- Card Content -->
            <div class="px-6 py-8 sm:px-10 sm:py-10 text-center">
                <!-- Illustration Image -->
                <div class="mb-6">
                    <img
                        src="{{ asset('images/custom-404.jpg') }}"
                        alt="Ilustrasi halaman tidak ditemukan di SportHub"
                        class="w-full max-w-xs mx-auto rounded-xl shadow-md border border-[#E2E8F0] object-cover"
                    >
                </div>

                <!-- Large 404 Code -->
                <p class="text-6xl sm:text-7xl font-extrabold tracking-tight text-[#0C2340] leading-none">
                    4<span class="text-[#009B5D]">0</span>4
                </p>

                <!-- Heading -->
                <h1 class="mt-3 text-2xl sm:text-3xl font-bold text-[#0C2340] tracking-tight">
                    Halaman Tidak Ditemukan
                </h1>

                <!-- Description -->
                <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed max-w-md mx-auto">
                    Maaf, URL yang Anda tuju tidak tersedia atau sudah tidak dapat diakses di SportHub.
                </p>

                <!-- Primary Action Button -->
                <div class="mt-7">
                    <a
                        href="{{ url('/') }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-[#009B5D] hover:bg-[#007F4B] text-white font-semibold text-sm shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:ring-offset-2"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5.25 9.75V20.25a.75.75 0 00.75.75h4.5v-5.25a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75V21h4.5a.75.75 0 00.75-.75V9.75" />
                        </svg>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
