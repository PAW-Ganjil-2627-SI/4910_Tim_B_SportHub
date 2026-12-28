@extends('layouts.app')

@section('title', 'Inventaris & Rental Peralatan Olahraga | SportHub')

@section('content')
<div class="flex flex-col w-full pb-16">
    <!-- SECTION 1: Flat Header & Simple Metric Bar -->
    <header class="w-full bg-white border-b border-[#E2E8F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col gap-1">
                <span class="sr-only">Daftar Alat Olahraga</span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0C2340] tracking-tight">
                    Inventaris &amp; Rental Peralatan Olahraga
                </h1>
                <p class="text-xs sm:text-sm text-[#475569] max-w-2xl">
                    Kelola ketersediaan raket, bola, pelindung, dan perlengkapan olahraga untuk penyewa dan operasional venue.
                </p>
            </div>

            <!-- Dynamic Stats Calculation -->
            @php
                $totalItem = $alatOlahraga->count();
                $totalUnit = $alatOlahraga->sum('stok');
                $totalKategori = $alatOlahraga->pluck('kategori')->filter()->unique()->count();

                // Unit tersedia (kondisi baik & stok > 0)
                $tersediaUnit = $alatOlahraga->filter(function($item) {
                    $k = strtolower($item->kondisi);
                    return !str_contains($k, 'rusak') && !str_contains($k, 'perbaikan') && $item->stok > 0;
                })->sum('stok');

                $persenTersedia = $totalUnit > 0 ? round(($tersediaUnit / $totalUnit) * 100, 1) : 0;

                // Item yang stoknya kosong atau memerlukan perbaikan
                $perluPerhatianItem = $alatOlahraga->filter(function($item) {
                    $k = strtolower($item->kondisi);
                    return str_contains($k, 'rusak') || str_contains($k, 'perbaikan') || $item->stok <= 0;
                })->count();
            @endphp

            <!-- Simple Metric Bar -->
            <dl class="mt-5 pt-4 border-t border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-0 sm:divide-x sm:divide-[#E2E8F0]">
                <div class="sm:pr-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Total Item Inventaris</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-[#0C2340] font-mono tabular-nums tracking-tight">
                        {{ number_format($totalUnit) }} Unit
                    </dd>
                    <dd class="text-xs text-[#475569]">{{ $totalKategori }} kategori, {{ $totalItem }} model</dd>
                </div>

                <div class="sm:px-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569] flex items-center gap-2">
                        <span>Tersedia di Rak</span>
                        <span class="text-[11px] font-bold text-[#007F4B] px-1.5 py-0.5 rounded bg-emerald-50 border border-emerald-200 font-mono tabular-nums">{{ $persenTersedia }}%</span>
                    </dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-[#007F4B] font-mono tabular-nums tracking-tight">
                        {{ number_format($tersediaUnit) }} Unit
                    </dd>
                    <dd class="text-xs text-[#475569]">Siap digunakan di lapangan</dd>
                </div>

                <div class="sm:pl-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Perlu Perhatian</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-[#0C2340] font-mono tabular-nums tracking-tight">
                        {{ number_format($perluPerhatianItem) }} Model
                    </dd>
                    <dd class="text-xs text-[#475569]">Stok habis atau perlu servis</dd>
                </div>
            </dl>
        </div>
    </header>

    <!-- CONTENT CONTAINER -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-5 flex flex-col gap-5">

        <!-- SECTION 2: Compact Search & Filter Bar -->
        <div class="flex flex-col gap-3 pb-4 border-b border-[#E2E8F0]">
            <!-- Row 1: Search & Admin CTA Button -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <div class="relative flex-1 max-w-xl">
                    <label for="equipmentSearchInput" class="sr-only">Cari nama alat, SKU, kategori, atau kondisi</label>
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#475569]">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">search</span>
                    </div>
                    <input type="text"
                           id="equipmentSearchInput"
                           class="w-full h-10 pl-9 pr-10 rounded-lg bg-white text-[#1E293B] text-sm sm:text-xs placeholder:text-[#475569] border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150"
                           placeholder="Cari nama alat, SKU, kategori, atau kondisi..."
                           autocomplete="off">
                    <button type="button"
                            id="clearSearchBtn"
                            aria-label="Hapus kata kunci pencarian"
                            class="absolute inset-y-0 right-0 px-2.5 flex items-center justify-center text-[#475569] hover:text-[#1E293B] hidden"
                            title="Hapus pencarian">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">cancel</span>
                    </button>
                </div>

                <!-- Tombol Tambah: HANYA dirender jika role === 'admin' -->
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <div class="flex items-center gap-2 shrink-0 self-end sm:self-auto">
                        <a href="{{ route('alat-olahraga.create') }}"
                           class="inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2 rounded-lg bg-[#007F4B] hover:bg-[#00663C] text-white font-bold text-xs shadow-sm transition-colors duration-150">
                            <span>+ Tambah Alat</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Row 2: Filter Dropdowns & Role Status -->
            <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-2.5">
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Filter Kategori -->
                    <div class="relative">
                        <label for="categoryFilter" class="sr-only">Filter berdasarkan kategori</label>
                        <select id="categoryFilter"
                                class="h-9 pl-3 pr-8 rounded-lg bg-white text-xs font-semibold text-[#1E293B] border border-[#CBD5E1] appearance-none focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150">
                            <option value="">Semua Kategori</option>
                            @foreach ($alatOlahraga->pluck('kategori')->filter()->unique() as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined text-base absolute right-2.5 top-2 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                    </div>

                    <!-- Filter Kondisi -->
                    <div class="relative">
                        <label for="conditionFilter" class="sr-only">Filter berdasarkan kondisi</label>
                        <select id="conditionFilter"
                                class="h-9 pl-3 pr-8 rounded-lg bg-white text-xs font-semibold text-[#1E293B] border border-[#CBD5E1] appearance-none focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150">
                            <option value="">Semua Kondisi</option>
                            <option value="Baru">Baru</option>
                            <option value="Sangat Baik">Sangat Baik</option>
                            <option value="Baik">Baik</option>
                            <option value="Cukup">Cukup</option>
                            <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                        </select>
                        <span class="material-symbols-outlined text-base absolute right-2.5 top-2 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                    </div>

                    <!-- Reset Button -->
                    {{-- unslop-anything-ignore icon-tile --}}
                    <button type="button" id="resetFilterBtn" class="h-9 px-3 rounded-lg bg-white hover:bg-slate-50 text-xs font-semibold text-[#475569] border border-[#CBD5E1] transition-colors duration-150 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">restart_alt</span>
                        <span>Reset</span>
                    </button>
                </div>

                @if(!auth()->check() || auth()->user()->role !== 'admin')
                    <div class="flex items-center gap-2 shrink-0 self-end md:self-auto">
                        <span class="text-xs font-medium text-[#475569] bg-slate-100 px-2.5 py-1 rounded-md border border-[#E2E8F0]">
                            Mode Penyewa (Akses Katalog)
                        </span>
                    </div>
                @endif
            </div>
        </div>

        <!-- SECTION 3: Switcher & Header Controls -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <!-- View Switcher -->
            <div class="flex items-center gap-1 bg-[#F1F5F9] p-1 rounded-lg border border-[#E2E8F0]" role="group" aria-label="Pilih tampilan daftar alat">
                <button type="button"
                        id="viewGridBtn"
                        aria-pressed="true"
                        class="flex items-center gap-1.5 min-h-8 px-3 py-1.5 rounded-lg bg-white text-[#007F4B] text-xs font-bold shadow-sm transition-colors duration-150">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">grid_view</span>
                    <span>Tampilan Kartu</span>
                </button>
                <button type="button"
                        id="viewTableBtn"
                        aria-pressed="false"
                        class="flex items-center gap-1.5 min-h-8 px-3 py-1.5 rounded-lg text-[#475569] text-xs font-semibold hover:text-[#1E293B] transition-colors duration-150">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">table_rows</span>
                    <span>Tampilan Tabel</span>
                </button>
            </div>

            <!-- Sorting & Counter -->
            <div class="flex items-center gap-3 self-end sm:self-auto">
                <span class="sr-only md:not-sr-only md:text-xs md:text-[#475569]" aria-live="polite">
                    Menampilkan <strong id="displayedCount" class="text-[#1E293B] font-mono tabular-nums">{{ $alatOlahraga->count() }}</strong> alat
                </span>
                <div class="relative">
                    <label for="sortSelect" class="sr-only">Urutkan daftar alat</label>
                    <select id="sortSelect"
                            class="h-8 pl-2.5 pr-7 rounded-lg bg-white text-xs font-semibold text-[#1E293B] border border-[#CBD5E1] appearance-none focus:outline-none focus-visible:ring-2 focus-visible:ring-[#009B5D] cursor-pointer">
                        <option value="name_asc">Nama (A - Z)</option>
                        <option value="name_desc">Nama (Z - A)</option>
                        <option value="stock_desc">Stok Terbanyak</option>
                        <option value="price_asc">Tarif Termurah</option>
                        <option value="price_desc">Tarif Termahal</option>
                    </select>
                    <span class="material-symbols-outlined text-sm absolute right-2 top-2 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                </div>
            </div>
        </div>

        <!-- SECTION 4: GRID VIEW (Default Active) -->
        <h2 class="sr-only">Katalog Alat Olahraga</h2>
        <div id="gridContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @forelse ($alatOlahraga as $item)
                @php
                    $kLower = strtolower($item->kondisi);
                    $needsService = str_contains($kLower, 'rusak') || str_contains($kLower, 'perbaikan');
                    $isAvailable = $item->stok > 3 && !$needsService;
                    $isLowStock = $item->stok > 0 && $item->stok <= 3 && !$needsService;

                    $imgUrl = null;
                    if ($item->gambar) {
                        $imgUrl = str_starts_with($item->gambar, 'images/') 
                            ? asset($item->gambar) 
                            : asset('storage/' . $item->gambar);
                    }
                @endphp

                <article class="equipment-card bg-white rounded-xl border border-[#E2E8F0] hover:border-[#009B5D]/60 transition-colors duration-150 flex flex-col justify-between overflow-hidden"
                         data-name="{{ strtolower($item->nama_alat) }}"
                         data-sku="spt-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}"
                         data-category="{{ $item->kategori }}"
                         data-condition="{{ $item->kondisi }}"
                         data-price="{{ $item->tarif_sewa }}"
                         data-stock="{{ $item->stok }}">

                    <div class="flex flex-col flex-1">
                        <!-- Product Image Header (fallback SKU di bawah img; onerror menghapus img rusak tanpa bertumpuk) -->
                        <div class="relative h-40 w-full bg-[#F1F5F9] border-b border-[#E2E8F0] overflow-hidden flex items-center justify-center">
                            <div class="w-full h-full flex flex-col items-center justify-center px-3 text-center text-[#475569]">
                                <span class="font-mono tabular-nums text-xs font-bold text-[#0C2340]">SPT-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-[11px] text-[#475569] font-medium mt-0.5 break-words">{{ $item->kategori }}</span>
                            </div>
                            @if ($imgUrl)
                                <img src="{{ $imgUrl }}"
                                     alt="{{ $item->nama_alat }}"
                                     width="400"
                                     height="160"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.remove()"
                                     class="absolute inset-0 h-full w-full object-cover bg-[#F1F5F9]">
                            @endif
                        </div>

                        <!-- Card Content -->
                        <div class="p-4 flex flex-col flex-1 gap-2">
                            <div class="flex items-start justify-between gap-2 text-xs">
                                <div class="flex flex-wrap items-center gap-1.5 min-w-0">
                                    <span class="font-mono tabular-nums text-[11px] font-semibold text-[#475569]">SPT-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</span>
                                    <span class="px-2 py-0.5 rounded bg-[#F1F5F9] text-[#0C2340] text-[11px] font-medium break-words">
                                        {{ $item->kategori }}
                                    </span>
                                </div>

                                @if ($isAvailable)
                                    <span class="shrink-0 px-2 py-0.5 rounded bg-emerald-50 text-[#007F4B] text-[11px] font-bold border border-emerald-200">
                                        Tersedia
                                    </span>
                                @elseif ($isLowStock)
                                    <span class="shrink-0 px-2 py-0.5 rounded bg-amber-50 text-amber-800 text-[11px] font-bold border border-amber-200">
                                        Stok Menipis
                                    </span>
                                @else
                                    <span class="shrink-0 px-2 py-0.5 rounded bg-red-50 text-red-700 text-[11px] font-bold border border-red-200">
                                        {{ $needsService ? 'Perlu Servis' : 'Habis' }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-sm font-bold text-[#0C2340] leading-snug break-words">
                                {{ $item->nama_alat }}
                            </h3>

                            <div class="mt-auto pt-2 flex flex-col gap-2">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-base font-bold text-[#007F4B] font-mono tabular-nums">
                                        Rp {{ number_format($item->tarif_sewa, 0, ',', '.') }}
                                    </span>
                                    <span class="text-xs text-[#475569]">/ hari</span>
                                </div>

                                <div class="pt-2 border-t border-[#F1F5F9] flex items-center justify-between gap-2 flex-wrap text-xs text-[#475569]">
                                    <span>Stok: <strong class="text-[#0C2340] font-mono tabular-nums">{{ $item->stok }}</strong> Unit</span>
                                    <span class="text-[11px] font-medium">{{ $item->kondisi }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Actions: Role-based rendering -->
                    <div class="px-4 pb-4 pt-0 flex items-center gap-1.5">
                        <!-- Tombol Detail (Untuk semua role) -->
                        <a href="{{ route('alat-olahraga.show', $item->id) }}"
                           aria-label="Detail {{ $item->nama_alat }}"
                           class="flex-1 min-h-9 py-1.5 px-3 rounded-lg bg-[#F8FAFC] hover:bg-slate-100 text-[#0C2340] border border-[#E2E8F0] text-xs font-semibold text-center transition-colors duration-150 flex items-center justify-center gap-1">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">visibility</span>
                            <span>Detail</span>
                        </a>

                        @if (auth()->check() && auth()->user()->role === 'admin')
                            <!-- Tombol Edit (Hanya Admin) -->
                            <a href="{{ route('alat-olahraga.edit', $item->id) }}"
                               aria-label="Edit {{ $item->nama_alat }}"
                               class="min-w-9 min-h-9 p-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 transition-colors duration-150 flex items-center justify-center"
                               title="Edit Alat">
                                <span class="material-symbols-outlined text-base" aria-hidden="true">edit</span>
                            </a>

                            <!-- Tombol Hapus (Hanya Admin) -->
                            <form action="{{ route('alat-olahraga.destroy', $item->id) }}"
                                  method="POST"
                                  class="inline m-0"
                                  data-confirm="Hapus alat olahraga &quot;{{ $item->nama_alat }}&quot;?"
                                  onsubmit="return confirm(this.dataset.confirm);">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        aria-label="Hapus {{ $item->nama_alat }}"
                                        class="min-w-9 min-h-9 p-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 transition-colors duration-150 flex items-center justify-center"
                                        title="Hapus Alat">
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">delete</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full py-12 text-center bg-white rounded-xl border border-[#E2E8F0] p-6">
                    <span class="material-symbols-outlined text-4xl text-slate-500 mb-2" aria-hidden="true">inventory_2</span>
                    <h3 class="text-sm font-bold text-[#0C2340]">Belum Ada Data Alat Olahraga</h3>
                    <p class="text-xs text-[#475569] mt-1">Data peralatan inventaris masih kosong.</p>
                    @if (auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('alat-olahraga.create') }}"
                           class="mt-3 inline-flex items-center gap-1 min-h-9 px-3.5 py-2 rounded-lg bg-[#007F4B] hover:bg-[#00663C] text-white text-xs font-bold transition-colors duration-150">
                            <span>+ Tambah Alat Sekarang</span>
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- SECTION 5: TABLE VIEW (Toggled via Switcher) -->
        <div id="tableContainer" class="hidden bg-white rounded-xl shadow-sm border border-[#E2E8F0] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#475569] font-semibold text-xs">
                            <th scope="col" class="py-3 px-4 text-center w-12">#</th>
                            <th scope="col" class="py-3 px-4">Nama Alat &amp; SKU</th>
                            <th scope="col" class="py-3 px-4">Kategori</th>
                            <th scope="col" class="py-3 px-4">Kondisi</th>
                            <th scope="col" class="py-3 px-4">Tarif Sewa</th>
                            <th scope="col" class="py-3 px-4 text-center">Stok</th>
                            <th scope="col" class="py-3 px-4 text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-[#1E293B]">
                        @forelse ($alatOlahraga as $index => $item)
                            <tr class="table-row-item hover:bg-slate-50 transition-colors duration-150"
                                data-name="{{ strtolower($item->nama_alat) }}"
                                data-sku="spt-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}"
                                data-category="{{ $item->kategori }}"
                                data-condition="{{ $item->kondisi }}"
                                data-price="{{ $item->tarif_sewa }}"
                                data-stock="{{ $item->stok }}">

                                <td class="py-3 px-4 text-center text-[#475569] font-mono tabular-nums">
                                    {{ $index + 1 }}
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-[#1E293B]">{{ $item->nama_alat }}</div>
                                    <span class="text-[11px] text-[#475569] font-mono tabular-nums">SKU: SPT-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-md bg-[#F1F5F9] text-[#1E293B] text-[11px]">
                                        {{ $item->kategori }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#475569]">
                                        {{ $item->kondisi }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-mono tabular-nums">
                                    <span class="font-bold text-[#007F4B]">
                                        Rp {{ number_format($item->tarif_sewa, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[11px] text-[#475569]">/ hari</span>
                                </td>
                                <td class="py-3 px-4 text-center font-mono tabular-nums font-semibold">
                                    {{ $item->stok }} Unit
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('alat-olahraga.show', $item->id) }}"
                                           aria-label="Detail {{ $item->nama_alat }}"
                                           class="inline-flex items-center justify-center min-w-8 min-h-8 p-1.5 rounded-md bg-slate-100 hover:bg-slate-200 text-[#475569] transition-colors duration-150"
                                           title="Detail Alat">
                                            <span class="material-symbols-outlined text-sm" aria-hidden="true">visibility</span>
                                        </a>

                                        @if (auth()->check() && auth()->user()->role === 'admin')
                                            <a href="{{ route('alat-olahraga.edit', $item->id) }}"
                                               aria-label="Edit {{ $item->nama_alat }}"
                                               class="inline-flex items-center justify-center min-w-8 min-h-8 p-1.5 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-700 transition-colors duration-150 border border-amber-200"
                                               title="Edit Alat">
                                                <span class="material-symbols-outlined text-sm" aria-hidden="true">edit</span>
                                            </a>

                                            <form action="{{ route('alat-olahraga.destroy', $item->id) }}"
                                                  method="POST"
                                                  class="inline m-0"
                                                  data-confirm="Hapus alat olahraga &quot;{{ $item->nama_alat }}&quot;?"
                                                  onsubmit="return confirm(this.dataset.confirm);">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        aria-label="Hapus {{ $item->nama_alat }}"
                                                        class="inline-flex items-center justify-center min-w-8 min-h-8 p-1.5 rounded-md bg-red-50 hover:bg-red-100 text-red-700 transition-colors duration-150 border border-red-200"
                                                        title="Hapus Alat">
                                                    <span class="material-symbols-outlined text-sm" aria-hidden="true">delete</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-[#475569]">
                                    Belum ada data alat olahraga.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- No Results Fallback -->
        <div id="noSearchResults" class="hidden bg-white rounded-xl border border-[#E2E8F0] p-8 text-center shadow-sm" role="status">
            <span class="material-symbols-outlined text-3xl text-slate-400 mb-1" aria-hidden="true">search_off</span>
            <h3 class="text-sm font-bold text-[#1E293B]">Tidak Menemukan Hasil</h3>
            <p class="text-xs text-[#475569] mt-0.5">Silakan gunakan kata kunci lain atau bersihkan filter.</p>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const gridBtn = document.getElementById('viewGridBtn');
        const tableBtn = document.getElementById('viewTableBtn');
        const gridContainer = document.getElementById('gridContainer');
        const tableContainer = document.getElementById('tableContainer');

        const searchInput = document.getElementById('equipmentSearchInput');
        const clearBtn = document.getElementById('clearSearchBtn');
        const categoryFilter = document.getElementById('categoryFilter');
        const conditionFilter = document.getElementById('conditionFilter');
        const resetFilterBtn = document.getElementById('resetFilterBtn');
        const sortSelect = document.getElementById('sortSelect');
        const displayedCount = document.getElementById('displayedCount');
        const noSearchResults = document.getElementById('noSearchResults');

        // View toggle
        gridBtn.addEventListener('click', function() {
            gridContainer.classList.remove('hidden');
            tableContainer.classList.add('hidden');
            gridBtn.setAttribute('aria-pressed', 'true');
            tableBtn.setAttribute('aria-pressed', 'false');
            gridBtn.classList.add('bg-white', 'text-[#007F4B]', 'font-bold', 'shadow-sm');
            gridBtn.classList.remove('text-[#475569]', 'font-semibold');
            tableBtn.classList.remove('bg-white', 'text-[#007F4B]', 'font-bold', 'shadow-sm');
            tableBtn.classList.add('text-[#475569]', 'font-semibold');
        });

        tableBtn.addEventListener('click', function() {
            tableContainer.classList.remove('hidden');
            gridContainer.classList.add('hidden');
            tableBtn.setAttribute('aria-pressed', 'true');
            gridBtn.setAttribute('aria-pressed', 'false');
            tableBtn.classList.add('bg-white', 'text-[#007F4B]', 'font-bold', 'shadow-sm');
            tableBtn.classList.remove('text-[#475569]', 'font-semibold');
            gridBtn.classList.remove('bg-white', 'text-[#007F4B]', 'font-bold', 'shadow-sm');
            gridBtn.classList.add('text-[#475569]', 'font-semibold');
        });

        // Search & Filter
        function filterItems() {
            const query = (searchInput.value || '').trim().toLowerCase();
            const selectedCategory = categoryFilter.value.trim().toLowerCase();
            const selectedCondition = conditionFilter.value.trim().toLowerCase();

            if (query.length > 0) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }

            const cards = document.querySelectorAll('.equipment-card');
            const rows = document.querySelectorAll('.table-row-item');
            let visibleCount = 0;

            function checkMatch(el) {
                const name = el.getAttribute('data-name') || '';
                const sku = el.getAttribute('data-sku') || '';
                const cat = (el.getAttribute('data-category') || '').toLowerCase();
                const cond = (el.getAttribute('data-condition') || '').toLowerCase();

                const matchesQuery = query === '' || name.includes(query) || sku.includes(query) || cat.includes(query) || cond.includes(query);
                const matchesCat = selectedCategory === '' || cat === selectedCategory;
                const matchesCond = selectedCondition === '' || cond === selectedCondition;

                return matchesQuery && matchesCat && matchesCond;
            }

            cards.forEach(card => {
                if (checkMatch(card)) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            let visibleRowIndex = 1;
            rows.forEach(row => {
                if (checkMatch(row)) {
                    row.style.display = '';
                    const indexCell = row.querySelector('td:first-child');
                    if (indexCell) {
                        indexCell.textContent = visibleRowIndex++;
                    }
                } else {
                    row.style.display = 'none';
                }
            });

            displayedCount.textContent = visibleCount;
            if (visibleCount === 0 && (cards.length > 0 || rows.length > 0)) {
                noSearchResults.classList.remove('hidden');
            } else {
                noSearchResults.classList.add('hidden');
            }
        }

        searchInput.addEventListener('input', filterItems);
        categoryFilter.addEventListener('change', filterItems);
        conditionFilter.addEventListener('change', filterItems);

        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            filterItems();
            searchInput.focus();
        });

        resetFilterBtn.addEventListener('click', function() {
            searchInput.value = '';
            categoryFilter.value = '';
            conditionFilter.value = '';
            sortSelect.value = 'name_asc';
            filterItems();
            sortItems();
        });

        // Sorting
        function sortItems() {
            const sortBy = sortSelect.value;
            const cardArray = Array.from(document.querySelectorAll('.equipment-card'));
            const rowArray = Array.from(document.querySelectorAll('.table-row-item'));

            function compare(a, b) {
                if (sortBy === 'name_asc') {
                    return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
                } else if (sortBy === 'name_desc') {
                    return b.getAttribute('data-name').localeCompare(a.getAttribute('data-name'));
                } else if (sortBy === 'stock_desc') {
                    return parseInt(b.getAttribute('data-stock')) - parseInt(a.getAttribute('data-stock'));
                } else if (sortBy === 'price_asc') {
                    return parseInt(a.getAttribute('data-price')) - parseInt(b.getAttribute('data-price'));
                } else if (sortBy === 'price_desc') {
                    return parseInt(b.getAttribute('data-price')) - parseInt(a.getAttribute('data-price'));
                }
                return 0;
            }

            cardArray.sort(compare).forEach(card => gridContainer.appendChild(card));
            const tbody = document.querySelector('#tableContainer tbody');
            if (tbody) {
                rowArray.sort(compare).forEach(row => tbody.appendChild(row));
                filterItems();
            }
        }

        sortSelect.addEventListener('change', sortItems);
    });
</script>
@endsection
