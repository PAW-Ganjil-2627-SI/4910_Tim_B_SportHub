@extends('layouts.app')

@section('title', 'Direktori Instruktur & Coach | SportHub')

@section('content')
<div class="flex flex-col w-full pb-16">
    @php
        $totalInstruktur = $instrukturs->count();
        $totalCabang = $instrukturs->pluck('cabang')->filter()->unique()->count();
        $totalLisensi = $instrukturs->pluck('lisensi')->filter()->unique()->count();
        $isAdmin = auth()->check() && (auth()->user()->role === 'admin' || (method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin()));

        $extractInitial = function (?string $nama): string {
            $trimmed = trim((string) $nama);
            $withoutCoach = trim((string) preg_replace('/^coach\s+/i', '', $trimmed));
            $source = $withoutCoach !== '' ? $withoutCoach : ($trimmed !== '' ? $trimmed : 'I');
            return mb_strtoupper(mb_substr($source, 0, 1));
        };
    @endphp

    <!-- SECTION 1: Flat Header & Simple Metric Bar -->
    <header class="w-full bg-white border-b border-[#E2E8F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col gap-1">
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0C2340] tracking-tight">
                    Direktori Instruktur &amp; Coach
                </h1>
                <p class="text-xs sm:text-sm text-[#475569] max-w-2xl">
                    Manajemen pelatih berlisensi resmi, spesialisasi cabang olahraga, dan kontak operasional venue SportHub.
                </p>
            </div>

            <!-- Simple Metric Bar -->
            <dl class="mt-5 pt-4 border-t border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-0 sm:divide-x sm:divide-[#E2E8F0]">
                <div class="sm:pr-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Total Instruktur</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-[#0C2340] font-mono tabular-nums tracking-tight">
                        {{ $totalInstruktur }} Pelatih
                    </dd>
                    <dd class="text-xs text-[#475569]">Tersertifikasi resmi</dd>
                </div>

                <div class="sm:px-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Cabang Olahraga</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-[#007F4B] font-mono tabular-nums tracking-tight">
                        {{ $totalCabang }} Cabang
                    </dd>
                    <dd class="text-xs text-[#475569]">Spesialisasi aktif di venue</dd>
                </div>

                <div class="sm:pl-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Lisensi Terdaftar</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-[#0C2340] font-mono tabular-nums tracking-tight">
                        {{ $totalLisensi }} Lisensi
                    </dd>
                    <dd class="text-xs text-[#475569]">Tercatat di sistem</dd>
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
                    <label for="searchInput" class="sr-only">Cari nama pelatih, lisensi, atau cabang olahraga</label>
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#475569]">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">search</span>
                    </div>
                    <input type="text"
                           id="searchInput"
                           placeholder="Cari nama pelatih, lisensi, atau cabang..."
                           autocomplete="off"
                           class="w-full h-10 pl-9 pr-3 rounded-lg bg-white text-[#1E293B] text-sm sm:text-xs placeholder:text-[#475569] border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150">
                </div>

                @if ($isAdmin)
                    <div class="flex items-center gap-2 shrink-0 self-end sm:self-auto">
                        <a href="{{ route('instruktur.create') }}"
                           class="inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2 rounded-lg bg-[#007F4B] hover:bg-[#00663C] text-white font-bold text-xs shadow-sm transition-colors duration-150 whitespace-nowrap">
                            <span>+ Tambah Data Instruktur</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Row 2: Filter Dropdown & Role Status -->
            <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-2.5">
                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative">
                        <label for="cabangFilter" class="sr-only">Filter berdasarkan cabang olahraga</label>
                        <select id="cabangFilter"
                                class="h-9 pl-3 pr-8 rounded-lg bg-white text-xs font-semibold text-[#1E293B] border border-[#CBD5E1] appearance-none focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150">
                            <option value="">Semua Cabang</option>
                            <option value="Futsal">Futsal</option>
                            <option value="Badminton">Badminton</option>
                            <option value="Basket">Basket</option>
                            <option value="Voli">Voli</option>
                            <option value="Tenis">Tenis</option>
                            <option value="Renang">Renang</option>
                        </select>
                        <span class="material-symbols-outlined text-base absolute right-2.5 top-2 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                    </div>
                </div>

                @if (!$isAdmin)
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
            <div class="flex items-center gap-1 bg-[#F1F5F9] p-1 rounded-lg border border-[#E2E8F0]" role="group" aria-label="Pilih tampilan daftar instruktur">
                <button type="button"
                        id="btnViewGrid"
                        aria-pressed="true"
                        class="flex items-center gap-1.5 min-h-8 px-3 py-1.5 rounded-lg bg-white text-[#007F4B] text-xs font-bold shadow-sm transition-colors duration-150">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">grid_view</span>
                    <span>Grid Kartu</span>
                </button>
                <button type="button"
                        id="btnViewTable"
                        aria-pressed="false"
                        class="flex items-center gap-1.5 min-h-8 px-3 py-1.5 rounded-lg text-[#475569] text-xs font-semibold hover:text-[#1E293B] transition-colors duration-150">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">table_rows</span>
                    <span>Tabel Modern</span>
                </button>
            </div>

            <div class="flex items-center gap-2.5 self-end sm:self-auto">
                <h2 class="text-sm font-bold text-[#0C2340]">Daftar Pelatih Terdaftar</h2>
                <span id="filteredCountBadge" aria-live="polite" class="text-xs font-bold px-2.5 py-0.5 rounded-md bg-white text-[#007F4B] border border-emerald-200 font-mono tabular-nums">
                    {{ $totalInstruktur }} Pelatih
                </span>
            </div>
        </div>

        <!-- VIEW 1: GRID KARTU -->
        <div id="gridContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @forelse ($instrukturs as $instruktur)
                @php
                    $initial = $extractInitial($instruktur->nama);
                    $sportColor = match($instruktur->cabang) {
                        'Futsal' => 'bg-emerald-50 text-[#007F4B] border-emerald-200',
                        'Badminton' => 'bg-sky-50 text-sky-800 border-sky-200',
                        'Basket' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'Voli' => 'bg-purple-50 text-purple-800 border-purple-200',
                        'Tenis' => 'bg-lime-50 text-lime-800 border-lime-200',
                        'Renang' => 'bg-cyan-50 text-cyan-800 border-cyan-200',
                        default => 'bg-slate-100 text-[#0C2340] border-slate-200',
                    };
                @endphp

                <article class="instruktur-card bg-white rounded-xl border border-[#E2E8F0] hover:border-[#009B5D]/60 transition-colors duration-150 flex flex-col justify-between overflow-hidden"
                         data-nama="{{ strtolower($instruktur->nama) }}"
                         data-lisensi="{{ strtolower($instruktur->lisensi) }}"
                         data-cabang="{{ strtolower($instruktur->cabang) }}">
                    <div class="p-4 flex flex-col gap-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="w-10 h-10 rounded-lg bg-[#0C2340] text-white font-bold text-sm flex items-center justify-center shrink-0" aria-hidden="true">
                                {{ $initial }}
                            </div>
                            <span class="shrink-0 px-2 py-0.5 rounded text-[11px] font-bold border {{ $sportColor }}">
                                {{ $instruktur->cabang }}
                            </span>
                        </div>

                        <div>
                            <h3 class="text-sm font-bold text-[#0C2340] leading-snug break-words">
                                {{ $instruktur->nama }}
                            </h3>
                            <div class="mt-1.5 flex items-center gap-1.5 text-xs text-[#475569]">
                                <span>Lisensi:</span>
                                <code class="font-mono text-xs font-semibold px-1.5 py-0.5 rounded bg-[#F1F5F9] text-[#0C2340] border border-[#E2E8F0]">
                                    {{ $instruktur->lisensi }}
                                </code>
                            </div>
                        </div>

                        <div class="pt-2.5 border-t border-[#F1F5F9] flex items-center justify-between gap-2 text-xs text-[#475569]">
                            <span>Telepon / WA</span>
                            <span class="font-mono tabular-nums font-semibold text-[#0C2340] inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm text-[#007F4B]" aria-hidden="true">call</span>
                                <span>{{ $instruktur->telepon }}</span>
                            </span>
                        </div>
                    </div>

                    <!-- Card Action Buttons -->
                    <div class="px-4 pb-4 pt-0 flex items-center gap-1.5">
                        <a href="{{ route('instruktur.show', $instruktur) }}"
                           aria-label="Detail {{ $instruktur->nama }}"
                           class="flex-1 min-h-9 py-1.5 px-3 rounded-lg bg-[#F8FAFC] hover:bg-slate-100 text-[#0C2340] border border-[#E2E8F0] text-xs font-semibold text-center transition-colors duration-150 flex items-center justify-center gap-1">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">visibility</span>
                            <span>Detail</span>
                        </a>

                        @if ($isAdmin)
                            <a href="{{ route('instruktur.edit', $instruktur) }}"
                               aria-label="Edit {{ $instruktur->nama }}"
                               class="min-w-9 min-h-9 p-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 transition-colors duration-150 flex items-center justify-center"
                               title="Edit Data">
                                <span class="material-symbols-outlined text-base" aria-hidden="true">edit</span>
                            </a>

                            <form action="{{ route('instruktur.destroy', $instruktur) }}"
                                  method="POST"
                                  class="inline m-0"
                                  data-confirm="Hapus data instruktur &quot;{{ $instruktur->nama }}&quot;?"
                                  onsubmit="return confirm(this.dataset.confirm);">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        aria-label="Hapus {{ $instruktur->nama }}"
                                        class="min-w-9 min-h-9 p-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 transition-colors duration-150 flex items-center justify-center cursor-pointer"
                                        title="Hapus Data">
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">delete</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full py-12 text-center bg-white rounded-xl border border-[#E2E8F0] p-6">
                    <span class="material-symbols-outlined text-4xl text-slate-500 mb-2" aria-hidden="true">sports</span>
                    <h3 class="text-sm font-bold text-[#0C2340]">Belum Ada Data Instruktur</h3>
                    <p class="text-xs text-[#475569] mt-1">Data direktori pelatih masih kosong.</p>
                    @if ($isAdmin)
                        <a href="{{ route('instruktur.create') }}"
                           class="mt-3 inline-flex items-center gap-1 min-h-9 px-3.5 py-2 rounded-lg bg-[#007F4B] hover:bg-[#00663C] text-white text-xs font-bold transition-colors duration-150">
                            <span>+ Tambah Instruktur Pertama</span>
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- VIEW 2: TABEL MODERN -->
        <div id="tableContainer" class="hidden bg-white rounded-xl border border-[#E2E8F0] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#475569] font-semibold text-xs">
                            <th scope="col" class="py-3 px-4 text-center w-12">#</th>
                            <th scope="col" class="py-3 px-4">Nama Pelatih</th>
                            <th scope="col" class="py-3 px-4">Nomor Lisensi</th>
                            <th scope="col" class="py-3 px-4">Spesialisasi Cabang</th>
                            <th scope="col" class="py-3 px-4">Kontak Telepon</th>
                            <th scope="col" class="py-3 px-4 text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-xs text-[#1E293B]">
                        @forelse ($instrukturs as $instruktur)
                            @php
                                $initial = $extractInitial($instruktur->nama);
                                $sportColor = match($instruktur->cabang) {
                                    'Futsal' => 'bg-emerald-50 text-[#007F4B] border-emerald-200',
                                    'Badminton' => 'bg-sky-50 text-sky-800 border-sky-200',
                                    'Basket' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'Voli' => 'bg-purple-50 text-purple-800 border-purple-200',
                                    'Tenis' => 'bg-lime-50 text-lime-800 border-lime-200',
                                    'Renang' => 'bg-cyan-50 text-cyan-800 border-cyan-200',
                                    default => 'bg-slate-100 text-[#0C2340] border-slate-200',
                                };
                            @endphp
                            <tr class="instruktur-row hover:bg-slate-50 transition-colors duration-150"
                                data-nama="{{ strtolower($instruktur->nama) }}"
                                data-lisensi="{{ strtolower($instruktur->lisensi) }}"
                                data-cabang="{{ strtolower($instruktur->cabang) }}">
                                <td class="py-3 px-4 text-center text-[#475569] font-mono tabular-nums">{{ $loop->iteration }}</td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-lg bg-[#0C2340] text-white flex items-center justify-center font-bold text-xs shrink-0" aria-hidden="true">
                                            {{ $initial }}
                                        </div>
                                        <span class="font-bold text-[#0C2340]">{{ $instruktur->nama }}</span>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <code class="font-mono text-xs font-semibold px-2 py-0.5 rounded bg-[#F1F5F9] text-[#0C2340] border border-[#E2E8F0]">
                                        {{ $instruktur->lisensi }}
                                    </code>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded text-[11px] font-bold border {{ $sportColor }}">
                                        {{ $instruktur->cabang }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-mono tabular-nums font-medium text-[#1E293B]">
                                    {{ $instruktur->telepon }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('instruktur.show', $instruktur) }}"
                                           aria-label="Detail {{ $instruktur->nama }}"
                                           class="inline-flex items-center justify-center min-w-8 min-h-8 p-1.5 rounded-md bg-slate-100 hover:bg-slate-200 text-[#0C2340] transition-colors duration-150"
                                           title="Detail">
                                            <span class="material-symbols-outlined text-sm" aria-hidden="true">visibility</span>
                                        </a>

                                        @if ($isAdmin)
                                            <a href="{{ route('instruktur.edit', $instruktur) }}"
                                               aria-label="Edit {{ $instruktur->nama }}"
                                               class="inline-flex items-center justify-center min-w-8 min-h-8 p-1.5 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 transition-colors duration-150"
                                               title="Edit">
                                                <span class="material-symbols-outlined text-sm" aria-hidden="true">edit</span>
                                            </a>

                                            <form action="{{ route('instruktur.destroy', $instruktur) }}"
                                                  method="POST"
                                                  class="inline m-0"
                                                  data-confirm="Hapus instruktur &quot;{{ $instruktur->nama }}&quot;?"
                                                  onsubmit="return confirm(this.dataset.confirm);">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        aria-label="Hapus {{ $instruktur->nama }}"
                                                        class="inline-flex items-center justify-center min-w-8 min-h-8 p-1.5 rounded-md bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 transition-colors duration-150 cursor-pointer"
                                                        title="Hapus">
                                                    <span class="material-symbols-outlined text-sm" aria-hidden="true">delete</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 px-4 text-center text-[#475569]">Belum ada data instruktur.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Empty Search Results Alert -->
        <div id="noResultsState" class="hidden bg-white rounded-xl border border-[#E2E8F0] p-8 text-center" role="status">
            <span class="material-symbols-outlined text-3xl text-slate-500 mb-2" aria-hidden="true">search_off</span>
            <p class="text-sm font-bold text-[#0C2340]">Pencarian Tidak Ditemukan</p>
            <p class="text-xs text-[#475569] mt-1">Coba gunakan kata kunci nama atau lisensi lain.</p>
        </div>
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

        const activeBtnClass = 'flex items-center gap-1.5 min-h-8 px-3 py-1.5 rounded-lg bg-white text-[#007F4B] text-xs font-bold shadow-sm transition-colors duration-150';
        const idleBtnClass = 'flex items-center gap-1.5 min-h-8 px-3 py-1.5 rounded-lg text-[#475569] text-xs font-semibold hover:text-[#1E293B] transition-colors duration-150';

        if (btnGrid && btnTable && gridContainer && tableContainer) {
            btnGrid.addEventListener('click', function() {
                gridContainer.classList.remove('hidden');
                tableContainer.classList.add('hidden');
                btnGrid.className = activeBtnClass;
                btnTable.className = idleBtnClass;
                btnGrid.setAttribute('aria-pressed', 'true');
                btnTable.setAttribute('aria-pressed', 'false');
            });

            btnTable.addEventListener('click', function() {
                tableContainer.classList.remove('hidden');
                gridContainer.classList.add('hidden');
                btnTable.className = activeBtnClass;
                btnGrid.className = idleBtnClass;
                btnTable.setAttribute('aria-pressed', 'true');
                btnGrid.setAttribute('aria-pressed', 'false');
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

            let rowIndex = 1;
            rows.forEach(row => {
                const nama = row.getAttribute('data-nama') || '';
                const lisensi = row.getAttribute('data-lisensi') || '';
                const cabang = row.getAttribute('data-cabang') || '';

                const matchesQuery = !query || nama.includes(query) || lisensi.includes(query) || cabang.includes(query);
                const matchesCabang = !selectedCabang || cabang === selectedCabang;

                if (matchesQuery && matchesCabang) {
                    row.style.display = '';
                    const firstCell = row.querySelector('td:first-child');
                    if (firstCell) firstCell.textContent = rowIndex++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (countBadge) {
                countBadge.textContent = visibleCount + ' Pelatih';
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
