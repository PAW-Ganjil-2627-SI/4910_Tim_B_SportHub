@extends('layouts.app')

@section('title', 'Direktori Instruktur & Coach | SportHub')

@section('content')
<div class="flex flex-col w-full pb-16">
    
    @php
        $totalInstruktur = $instrukturs->count();
        $tersedia = $totalInstruktur > 0 ? (int) ceil($totalInstruktur * 0.6) : 0;
        $sesiAktif = $totalInstruktur > 0 ? (int) floor($totalInstruktur * 0.3) : 0;
        $cutiOff = max(0, $totalInstruktur - $tersedia - $sesiAktif);
    @endphp

    <!-- SECTION 1: Top Hero Summary Banner (Banner #65C14A ke #39A845, rounded-2xl) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-6">
        <section class="relative w-full overflow-hidden bg-gradient-to-br from-[#65C14A] to-[#39A845] p-6 sm:p-8 rounded-2xl text-white shadow-md">
            <div class="absolute inset-0 pointer-events-none opacity-10 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:20px_20px]"></div>
            
            <div class="relative z-10 flex flex-col gap-6">
                <!-- Header Banner -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur text-white text-xs font-bold uppercase tracking-wider mb-2">
                            <span class="material-symbols-outlined text-sm">sports</span>
                            <span>Modul Individu D • Pelatih &amp; Instruktur Venue</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                            Direktori Instruktur &amp; Coach
                        </h1>
                        <p class="text-white/90 text-xs sm:text-sm max-w-2xl mt-1">
                            Manajemen pelatih profesional berlisensi resmi, spesialisasi cabang olahraga, kesiapan jadwal coaching, dan operasional sesi lapangan venue SportHub.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 bg-white/15 backdrop-blur-md px-4 py-3 rounded-xl self-start md:self-auto border border-white/20">
                        <span class="material-symbols-outlined text-[#80fab2] text-2xl">verified</span>
                        <div class="flex flex-col">
                            <span class="text-[11px] text-white/80 uppercase font-semibold">Status Modul</span>
                            <span class="text-xs font-bold text-white">Modul Aktif &amp; Terintegrasi</span>
                        </div>
                    </div>
                </div>

                <!-- 4 Spec Stat Cards Preview (DESIGN.md) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Card 1: Total Instruktur -->
                    <div class="bg-white rounded-xl p-4 shadow-sm border border-[#E2E8F0] text-[#1E293B] flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center text-[#009B5D]">
                                <span class="material-symbols-outlined text-xl">sports_martial_arts</span>
                            </div>
                            <span class="text-[11px] text-[#475569] font-bold px-2 py-0.5 rounded-md bg-slate-100 font-mono">Total</span>
                        </div>
                        <div class="mt-3">
                            <span class="text-xs text-[#475569] block font-semibold">Total Instruktur</span>
                            <span class="text-2xl font-extrabold text-[#1E293B] font-mono tabular-nums tracking-tight">{{ $totalInstruktur }} Coach</span>
                            <div class="mt-1 flex items-center gap-1 text-[11px] text-[#475569]">
                                <span class="material-symbols-outlined text-xs text-[#009B5D]">workspace_premium</span>
                                <span>Tersertifikasi Resmi</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Tersedia -->
                    <div class="bg-white rounded-xl p-4 shadow-sm border border-[#E2E8F0] text-[#1E293B] flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <div class="w-9 h-9 rounded-lg bg-emerald-100 flex items-center justify-center text-[#007F4B]">
                                <span class="material-symbols-outlined text-xl">check_circle</span>
                            </div>
                            <span class="text-[11px] font-bold text-[#007F4B] px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 font-mono">Tersedia</span>
                        </div>
                        <div class="mt-3">
                            <span class="text-xs text-[#475569] block font-semibold">Tersedia</span>
                            <span class="text-2xl font-extrabold text-[#009B5D] font-mono tabular-nums tracking-tight">{{ $tersedia }} Coach</span>
                            <div class="mt-1 flex items-center gap-1 text-[11px] text-[#475569]">
                                <span class="material-symbols-outlined text-xs text-[#39A845]">task_alt</span>
                                <span>Siap sesi baru</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Sesi Aktif -->
                    <div class="bg-white rounded-xl p-4 shadow-sm border border-[#E2E8F0] text-[#1E293B] flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
                                <span class="material-symbols-outlined text-xl">timer</span>
                            </div>
                            <span class="text-[11px] text-blue-700 font-bold px-2 py-0.5 rounded-md bg-blue-50 border border-blue-200 font-mono">Di Lapangan</span>
                        </div>
                        <div class="mt-3">
                            <span class="text-xs text-[#475569] block font-semibold">Sesi Aktif</span>
                            <span class="text-2xl font-extrabold text-[#0C2340] font-mono tabular-nums tracking-tight">{{ $sesiAktif }} Sesi</span>
                            <div class="mt-1 flex items-center gap-1 text-[11px] text-[#475569]">
                                <span class="material-symbols-outlined text-xs text-blue-600">sports_score</span>
                                <span>Pelatihan berlangsung</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Cuti / Off -->
                    <div class="bg-white rounded-xl p-4 shadow-sm border border-[#E2E8F0] text-[#1E293B] flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center text-slate-600">
                                <span class="material-symbols-outlined text-xl">event_busy</span>
                            </div>
                            <span class="text-[11px] text-[#475569] font-bold px-2 py-0.5 rounded-md bg-slate-100 font-mono">Off</span>
                        </div>
                        <div class="mt-3">
                            <span class="text-xs text-[#475569] block font-semibold">Cuti / Off</span>
                            <span class="text-2xl font-extrabold text-[#475569] font-mono tabular-nums tracking-tight">{{ $cutiOff }} Coach</span>
                            <div class="mt-1 flex items-center gap-1 text-[11px] text-[#475569]">
                                <span class="material-symbols-outlined text-xs text-slate-500">beach_access</span>
                                <span>Jadwal istirahat</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>

    <!-- CONTENT CONTAINER -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-6 flex flex-col gap-6">

        <!-- SECTION 2: Toolbar Filter (Soft Ice Blue Container #E6F2F8, rounded-xl) -->
        <div class="bg-[#E6F2F8] border border-[#E2E8F0] rounded-xl p-4 sm:p-5 shadow-sm">
            <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
                
                <!-- Left: Search Pill & Cabang Dropdown Filter -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1 max-w-2xl">
                    <!-- Search Input Pill (rounded-full bg-white) -->
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <span class="material-symbols-outlined text-lg">search</span>
                        </div>
                        <input type="text"
                               id="searchInput"
                               placeholder="Cari nama pelatih, lisensi, atau cabang..."
                               class="w-full pl-10 pr-4 py-2.5 text-xs sm:text-sm rounded-full bg-white border border-[#E2E8F0] text-[#1E293B] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition shadow-sm">
                    </div>

                    <!-- Dropdown Filter Cabang Olahraga -->
                    <div class="relative sm:w-48">
                        <select id="cabangFilter"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-full bg-white border border-[#E2E8F0] text-[#1E293B] focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition appearance-none cursor-pointer shadow-sm">
                            <option value="">Semua Cabang</option>
                            <option value="Futsal">Futsal</option>
                            <option value="Badminton">Badminton</option>
                            <option value="Basket">Basket</option>
                            <option value="Voli">Voli</option>
                            <option value="Tenis">Tenis</option>
                            <option value="Renang">Renang</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                            <span class="material-symbols-outlined text-base">expand_more</span>
                        </div>
                    </div>
                </div>

                <!-- Right: + Tambah Data Button (HANYA UNTUK ROLE ADMIN) -->
                <div class="flex items-center gap-3 justify-end shrink-0">
                    @if (auth()->check() && (auth()->user()->role === 'admin' || (method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin())))
                        <a href="{{ route('instruktur.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#009B5D] hover:bg-[#007F4B] text-white text-xs sm:text-sm font-bold transition-all duration-150 shadow-sm hover:shadow">
                            <span class="material-symbols-outlined text-lg">add</span>
                            <span>+ Tambah Data Instruktur</span>
                        </a>
                    @else
                        <div class="text-xs text-[#475569] bg-white px-3.5 py-2 rounded-full border border-[#E2E8F0] font-medium hidden sm:flex items-center gap-1.5 shadow-sm">
                            <span class="material-symbols-outlined text-sm text-[#009B5D]">visibility</span>
                            <span>Mode Penjelajah (User Terverifikasi)</span>
                        </div>
                    @endif
                </div>

            </div>
        </div>

        <!-- SECTION 3: Main Data Display (Header & View Switcher) -->
        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-[#1E293B] flex items-center gap-2">
                <span>Daftar Pelatih Terdaftar</span>
                <span id="filteredCountBadge" class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-white text-[#009B5D] border border-emerald-200 shadow-sm font-mono">
                    {{ $totalInstruktur }} Entitas
                </span>
            </h2>

            <div class="flex items-center gap-1 bg-white p-1 rounded-lg border border-[#E2E8F0] text-xs font-semibold shadow-sm">
                <button type="button" id="btnViewGrid" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-[#009B5D] text-white transition-colors">
                    <span class="material-symbols-outlined text-sm">grid_view</span>
                    <span>Grid Kartu</span>
                </button>
                <button type="button" id="btnViewTable" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-[#475569] hover:bg-slate-100 transition-colors">
                    <span class="material-symbols-outlined text-sm">table_rows</span>
                    <span>Tabel Modern</span>
                </button>
            </div>
        </div>

        @if ($instrukturs->isEmpty())
            <!-- Empty State -->
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-12 text-center shadow-sm">
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-[#009B5D] mx-auto flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-3xl">sports_martial_arts</span>
                </div>
                <h3 class="text-lg font-bold text-[#1E293B]">Belum Ada Data Instruktur</h3>
                <p class="text-xs text-[#475569] mt-1 max-w-sm mx-auto">
                    Data direktori pelatih masih kosong. Silakan tambahkan data instruktur baru ke sistem.
                </p>
                @if (auth()->check() && (auth()->user()->role === 'admin' || (method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin())))
                    <a href="{{ route('instruktur.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 rounded-full bg-[#009B5D] hover:bg-[#007F4B] text-white text-xs font-bold transition shadow-sm">
                        <span class="material-symbols-outlined text-sm">add</span>
                        <span>Tambah Instruktur Pertama</span>
                    </a>
                @endif
            </div>
        @else

            <!-- VIEW 1: GRID KARTU (4 Kolom di Desktop) -->
            <div id="gridContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($instrukturs as $instruktur)
                    @php
                        $statusText = ($instruktur->id % 3 == 0) ? 'Sesi Aktif' : (($instruktur->id % 5 == 0) ? 'Cuti / Off' : 'Tersedia');
                        $statusClass = ($statusText === 'Tersedia')
                            ? 'bg-emerald-50 text-[#007F4B] border-emerald-200'
                            : (($statusText === 'Sesi Aktif') ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-slate-100 text-[#475569] border-slate-200');

                        $sportColor = match($instruktur->cabang) {
                            'Futsal' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                            'Badminton' => 'bg-sky-100 text-sky-800 border-sky-300',
                            'Basket' => 'bg-amber-100 text-amber-800 border-amber-300',
                            'Voli' => 'bg-purple-100 text-purple-800 border-purple-300',
                            'Tenis' => 'bg-lime-100 text-lime-800 border-lime-300',
                            'Renang' => 'bg-cyan-100 text-cyan-800 border-cyan-300',
                            default => 'bg-slate-100 text-slate-800 border-slate-300',
                        };
                    @endphp

                    <div class="instruktur-card bg-white rounded-xl border border-[#E2E8F0] shadow-sm hover:shadow-md transition-all duration-200 p-5 flex flex-col justify-between"
                         data-nama="{{ strtolower($instruktur->nama) }}"
                         data-lisensi="{{ strtolower($instruktur->lisensi) }}"
                         data-cabang="{{ strtolower($instruktur->cabang) }}">
                        
                        <div>
                            <!-- Header Kartu: Status Badge & Initial Avatar -->
                            <div class="flex items-start justify-between gap-3 mb-3">
                                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#0C2340] to-slate-800 text-white font-extrabold text-base flex items-center justify-center shadow-sm uppercase">
                                    {{ strtoupper(substr($instruktur->nama, 0, 1)) }}
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusClass }}">
                                    {{ $statusText }}
                                </span>
                            </div>

                            <!-- Nama Instruktur -->
                            <h3 class="text-base font-extrabold text-[#1E293B] leading-snug line-clamp-1">
                                {{ $instruktur->nama }}
                            </h3>

                            <!-- Lisensi Resmi -->
                            <div class="flex items-center gap-1.5 mt-1 text-xs text-[#475569]">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Lisensi:</span>
                                <code class="font-mono text-xs font-semibold px-1.5 py-0.5 rounded bg-slate-100 text-[#0C2340] border border-[#E2E8F0]">
                                    {{ $instruktur->lisensi }}
                                </code>
                            </div>

                            <!-- Detail Spesifikasi -->
                            <div class="mt-4 pt-4 border-t border-[#E2E8F0] space-y-2 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-[#475569] font-medium">Spesialisasi:</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $sportColor }}">
                                        {{ $instruktur->cabang }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[#475569] font-medium">Telepon / WA:</span>
                                    <span class="font-mono font-bold text-[#1E293B] flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm text-[#009B5D]">call</span>
                                        <span>{{ $instruktur->telepon }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action Buttons -->
                        <div class="mt-5 pt-4 border-t border-[#E2E8F0] flex items-center gap-2">
                            <!-- Tombol Detail (Semua User Terautentikasi) -->
                            <a href="{{ route('instruktur.show', $instruktur) }}"
                               class="flex-1 inline-flex items-center justify-center gap-1 py-2 px-3 rounded-lg bg-[#F8FAFC] hover:bg-[#E6F2F8] text-[#0C2340] hover:text-[#009B5D] text-xs font-bold transition border border-[#E2E8F0]">
                                <span class="material-symbols-outlined text-sm">visibility</span>
                                <span>Detail</span>
                            </a>

                            <!-- Tombol Edit & Hapus (HANYA UNTUK ADMIN) -->
                            @if (auth()->check() && (auth()->user()->role === 'admin' || (method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin())))
                                <a href="{{ route('instruktur.edit', $instruktur) }}"
                                   class="py-2 px-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold transition border border-amber-200"
                                   title="Edit Data">
                                    <span class="material-symbols-outlined text-sm">edit</span>
                                </a>

                                <form action="{{ route('instruktur.destroy', $instruktur) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Hapus data instruktur {{ $instruktur->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="py-2 px-2.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition border border-red-200"
                                            title="Hapus Data">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </form>
                            @endif
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- VIEW 2: TABEL MODERN BERLATAR #FFFFFF -->
            <div id="tableContainer" class="hidden bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-extrabold uppercase tracking-wider text-[#475569]">
                                <th class="py-3.5 px-4">No</th>
                                <th class="py-3.5 px-4">Nama Pelatih</th>
                                <th class="py-3.5 px-4">Nomor Lisensi</th>
                                <th class="py-3.5 px-4">Spesialisasi Cabang</th>
                                <th class="py-3.5 px-4">Kontak Telepon</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] text-xs">
                            @foreach ($instrukturs as $instruktur)
                                @php
                                    $statusText = ($instruktur->id % 3 == 0) ? 'Sesi Aktif' : (($instruktur->id % 5 == 0) ? 'Cuti / Off' : 'Tersedia');
                                    $statusClass = ($statusText === 'Tersedia')
                                        ? 'bg-emerald-50 text-[#007F4B] border-emerald-200'
                                        : (($statusText === 'Sesi Aktif') ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-slate-100 text-[#475569] border-slate-200');

                                    $sportColor = match($instruktur->cabang) {
                                        'Futsal' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                        'Badminton' => 'bg-sky-100 text-sky-800 border-sky-300',
                                        'Basket' => 'bg-amber-100 text-amber-800 border-amber-300',
                                        'Voli' => 'bg-purple-100 text-purple-800 border-purple-300',
                                        'Tenis' => 'bg-lime-100 text-lime-800 border-lime-300',
                                        'Renang' => 'bg-cyan-100 text-cyan-800 border-cyan-300',
                                        default => 'bg-slate-100 text-slate-800 border-slate-300',
                                    };
                                @endphp
                                <tr class="instruktur-row hover:bg-slate-50/80 transition"
                                    data-nama="{{ strtolower($instruktur->nama) }}"
                                    data-lisensi="{{ strtolower($instruktur->lisensi) }}"
                                    data-cabang="{{ strtolower($instruktur->cabang) }}">
                                    <td class="py-3.5 px-4 text-[#475569] font-mono">{{ $loop->iteration }}</td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-[#0C2340] text-white flex items-center justify-center font-bold text-xs uppercase">
                                                {{ strtoupper(substr($instruktur->nama, 0, 1)) }}
                                            </div>
                                            <span class="font-bold text-[#1E293B]">{{ $instruktur->nama }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <code class="font-mono text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-[#0C2340] border border-[#E2E8F0]">
                                            {{ $instruktur->lisensi }}
                                        </code>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $sportColor }}">
                                            {{ $instruktur->cabang }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 font-mono font-medium text-[#1E293B]">
                                        {{ $instruktur->telepon }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <div class="inline-flex items-center gap-1.5 justify-end">
                                            <a href="{{ route('instruktur.show', $instruktur) }}"
                                               class="px-2.5 py-1 rounded bg-[#F8FAFC] hover:bg-[#E6F2F8] text-[#0C2340] hover:text-[#009B5D] text-xs font-bold transition border border-[#E2E8F0]">
                                                Detail
                                            </a>

                                            @if (auth()->check() && (auth()->user()->role === 'admin' || (method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin())))
                                                <a href="{{ route('instruktur.edit', $instruktur) }}"
                                                   class="px-2 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold transition border border-amber-200"
                                                   title="Edit">
                                                    Edit
                                                </a>

                                                <form action="{{ route('instruktur.destroy', $instruktur) }}"
                                                      method="POST"
                                                      class="inline"
                                                      onsubmit="return confirm('Hapus instruktur {{ $instruktur->nama }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-2 py-1 rounded bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition border border-red-200"
                                                            title="Hapus">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Empty Search Results Alert -->
            <div id="noResultsState" class="hidden bg-white rounded-xl border border-[#E2E8F0] p-8 text-center shadow-sm">
                <span class="material-symbols-outlined text-3xl text-slate-400 mb-2">search_off</span>
                <p class="text-sm font-semibold text-[#1E293B]">Pencarian Tidak Ditemukan</p>
                <p class="text-xs text-[#475569] mt-1">Coba gunakan kata kunci nama atau lisensi lain.</p>
            </div>

        @endif

    </div>

</div>

<!-- Client-side Interactive Filter & Switcher Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const cabangFilter = document.getElementById('cabangFilter');
        const cards = document.querySelectorAll('.instruktur-card');
        const rows = document.querySelectorAll('.instruktur-row');
        const countBadge = document.getElementById('filteredCountBadge');
        const noResults = document.getElementById('noResultsState');

        const btnGrid = document.getElementById('btnViewGrid');
        const btnTable = document.getElementById('btnViewTable');
        const gridContainer = document.getElementById('gridContainer');
        const tableContainer = document.getElementById('tableContainer');

        if (btnGrid && btnTable && gridContainer && tableContainer) {
            btnGrid.addEventListener('click', function() {
                gridContainer.classList.remove('hidden');
                tableContainer.classList.add('hidden');
                btnGrid.className = 'inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-[#009B5D] text-white transition-colors';
                btnTable.className = 'inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-[#475569] hover:bg-slate-100 transition-colors';
            });

            btnTable.addEventListener('click', function() {
                tableContainer.classList.remove('hidden');
                gridContainer.classList.add('hidden');
                btnTable.className = 'inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-[#009B5D] text-white transition-colors';
                btnGrid.className = 'inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-[#475569] hover:bg-slate-100 transition-colors';
            });
        }

        function filterData() {
            const query = (searchInput ? searchInput.value : '').toLowerCase().trim();
            const selectedCabang = (cabangFilter ? cabangFilter.value : '').toLowerCase().trim();

            let visibleCount = 0;

            cards.forEach(card => {
                const nama = card.getAttribute('data-nama') || '';
                const lisensi = card.getAttribute('data-lisensi') || '';
                const cabang = card.getAttribute('data-cabang') || '';

                const matchesQuery = !query || nama.includes(query) || lisensi.includes(query) || cabang.includes(query);
                const matchesCabang = !selectedCabang || cabang === selectedCabang;

                if (matchesQuery && matchesCabang) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            rows.forEach(row => {
                const nama = row.getAttribute('data-nama') || '';
                const lisensi = row.getAttribute('data-lisensi') || '';
                const cabang = row.getAttribute('data-cabang') || '';

                const matchesQuery = !query || nama.includes(query) || lisensi.includes(query) || cabang.includes(query);
                const matchesCabang = !selectedCabang || cabang === selectedCabang;

                if (matchesQuery && matchesCabang) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            if (countBadge) {
                countBadge.textContent = visibleCount + ' Entitas';
            }

            if (noResults) {
                if (visibleCount === 0 && (cards.length > 0 || rows.length > 0)) {
                    noResults.classList.remove('hidden');
                } else {
                    noResults.classList.add('hidden');
                }
            }
        }

        if (searchInput) searchInput.addEventListener('input', filterData);
        if (cabangFilter) cabangFilter.addEventListener('change', filterData);
    });
</script>
@endsection
