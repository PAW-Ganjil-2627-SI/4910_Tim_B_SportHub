@extends('layouts.app')

@section('title', 'Lapangan & Area - SportHub')

@section('content')
<div class="flex flex-col w-full pb-16">
    <!-- SECTION 1: Flat Header & Simple Metric Bar -->
    <header class="w-full bg-white border-b border-[#E2E8F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col gap-1">
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0C2340] tracking-tight">
                    Manajemen Lapangan & Area
                </h1>
                <p class="text-xs sm:text-sm text-[#475569] max-w-2xl">
                    Kelola data, jenis lantai, ukuran, dan kondisi fisik fasilitas olahraga SportHub.
                </p>
            </div>

            @php
                $totalLapangan = $lapangans->count();
                $baikCount = $lapangans->where('status_fisik', 'Baik')->count();
                $perbaikanCount = $lapangans->where('status_fisik', 'Perlu Perbaikan')->count();
                $rusakCount = $lapangans->where('status_fisik', 'Rusak')->count();
            @endphp

            <!-- Simple Metric Bar -->
            <dl class="mt-5 pt-4 border-t border-[#E2E8F0] grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-0 lg:divide-x lg:divide-[#E2E8F0]">
                <div class="lg:pr-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Total Lapangan</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-[#0C2340] font-mono tabular-nums tracking-tight">
                        {{ $totalLapangan }} Area
                    </dd>
                    <dd class="text-xs text-[#475569]">Terdaftar di venue</dd>
                </div>

                <div class="lg:px-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Kondisi Baik</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-[#007F4B] font-mono tabular-nums tracking-tight">
                        {{ $baikCount }} Area
                    </dd>
                    <dd class="text-xs text-[#475569]">Siap digunakan</dd>
                </div>

                <div class="lg:px-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Perlu Perbaikan</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-amber-800 font-mono tabular-nums tracking-tight">
                        {{ $perbaikanCount }} Area
                    </dd>
                    <dd class="text-xs text-[#475569]">Perawatan terjadwal</dd>
                </div>

                <div class="lg:pl-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Kondisi Rusak</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-red-700 font-mono tabular-nums tracking-tight">
                        {{ $rusakCount }} Area
                    </dd>
                    <dd class="text-xs text-[#475569]">Tidak aktif sementara</dd>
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
                    <label for="searchLapangan" class="sr-only">Cari nama lapangan, olahraga, atau lantai</label>
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#475569]">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">search</span>
                    </div>
                    <input type="text"
                           id="searchLapangan"
                           class="w-full h-10 pl-9 pr-3 rounded-lg bg-white text-[#1E293B] text-sm sm:text-xs placeholder:text-[#475569] border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150"
                           placeholder="Cari nama lapangan, jenis olahraga, atau lantai..."
                           autocomplete="off">
                </div>

                @if(auth()->user()?->role == 'admin')
                    <div class="flex items-center gap-2 shrink-0 self-end sm:self-auto">
                        <a href="{{ route('lapangan.create') }}"
                           class="inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2 rounded-lg bg-[#007F4B] hover:bg-[#00663C] text-white font-bold text-xs shadow-sm transition-colors duration-150">
                            <span>+ Tambah Lapangan</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Row 2: Filter Dropdown & Role Status -->
            <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-2.5">
                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative">
                        <label for="filterStatus" class="sr-only">Filter status fisik lapangan</label>
                        <select id="filterStatus"
                                class="h-9 pl-3 pr-8 rounded-lg bg-white text-xs font-semibold text-[#1E293B] border border-[#CBD5E1] appearance-none focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150">
                            <option value="">Semua Status</option>
                            <option value="Baik">Baik</option>
                            <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                        <span class="material-symbols-outlined text-base absolute right-2.5 top-2 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                    </div>
                </div>

                @if(auth()->user()?->role !== 'admin')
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
            <div class="flex items-center gap-1 bg-[#F1F5F9] p-1 rounded-lg border border-[#E2E8F0]" role="group" aria-label="Pilih tampilan daftar lapangan">
                <button type="button"
                        id="btnGrid"
                        aria-pressed="true"
                        onclick="ubahTampilan('grid')"
                        class="flex items-center gap-1.5 min-h-8 px-3 py-1.5 rounded-lg bg-white text-[#007F4B] text-xs font-bold shadow-sm transition-colors duration-150">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">grid_view</span>
                    <span>Grid Kartu</span>
                </button>
                <button type="button"
                        id="btnTable"
                        aria-pressed="false"
                        onclick="ubahTampilan('table')"
                        class="flex items-center gap-1.5 min-h-8 px-3 py-1.5 rounded-lg text-[#475569] text-xs font-semibold hover:text-[#1E293B] transition-colors duration-150">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">table_rows</span>
                    <span>Tabel Modern</span>
                </button>
            </div>

            <h2 class="text-sm font-bold text-[#0C2340]">Daftar Data Lapangan</h2>
        </div>

        <!-- SECTION 4: GRID VIEW -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="gridLapangan">
            @forelse($lapangans as $lapangan)
                @php
                    $statusBadge = match($lapangan->status_fisik) {
                        'Baik' => 'bg-emerald-50 text-[#007F4B] border-emerald-200',
                        'Perlu Perbaikan' => 'bg-amber-50 text-amber-800 border-amber-200',
                        default => 'bg-red-50 text-red-700 border-red-200',
                    };
                @endphp
                <article class="lapangan-item bg-white rounded-xl border border-[#E2E8F0] hover:border-[#009B5D]/60 transition-colors duration-150 flex flex-col justify-between overflow-hidden"
                         data-status="{{ $lapangan->status_fisik }}">
                    <div class="p-4 flex flex-col gap-2.5">
                        <div class="flex items-start justify-between gap-2 text-xs">
                            <span class="px-2 py-0.5 rounded bg-[#F1F5F9] text-[#0C2340] text-[11px] font-medium break-words">
                                {{ $lapangan->jenis_olahraga }}
                            </span>
                            <span class="shrink-0 px-2 py-0.5 rounded border text-[11px] font-bold {{ $statusBadge }}">
                                {{ $lapangan->status_fisik }}
                            </span>
                        </div>

                        <h3 class="text-sm font-bold text-[#0C2340] leading-snug break-words">
                            {{ $lapangan->nama_lapangan }}
                        </h3>

                        <dl class="pt-2 border-t border-[#F1F5F9] space-y-1 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-[#475569]">Jenis Lantai</dt>
                                <dd class="font-semibold text-[#1E293B]">{{ $lapangan->jenis_lantai }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-[#475569]">Ukuran</dt>
                                <dd class="font-mono tabular-nums font-semibold text-[#1E293B]">{{ $lapangan->ukuran }}</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Footer Actions: Seragam dengan gaya tombol di alat_olahraga -->
                    <div class="px-4 pb-4 pt-0 flex items-center gap-1.5">
                        <a href="{{ route('lapangan.show', $lapangan->id) }}"
                           aria-label="Detail {{ $lapangan->nama_lapangan }}"
                           class="flex-1 min-h-9 py-1.5 px-3 rounded-lg bg-[#F8FAFC] hover:bg-slate-100 text-[#0C2340] border border-[#E2E8F0] text-xs font-semibold text-center transition-colors duration-150 flex items-center justify-center gap-1">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">visibility</span>
                            <span>Detail</span>
                        </a>

                        @if(auth()->user()?->role == 'admin')
                            <a href="{{ route('lapangan.edit', $lapangan->id) }}"
                               aria-label="Edit {{ $lapangan->nama_lapangan }}"
                               class="min-w-9 min-h-9 p-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 transition-colors duration-150 flex items-center justify-center"
                               title="Edit Lapangan">
                                <span class="material-symbols-outlined text-base" aria-hidden="true">edit</span>
                            </a>

                            <form action="{{ route('lapangan.destroy', $lapangan->id) }}"
                                  method="POST"
                                  class="inline m-0"
                                  data-confirm="Yakin ingin menghapus lapangan &quot;{{ $lapangan->nama_lapangan }}&quot;?"
                                  onsubmit="return confirm(this.dataset.confirm);">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        aria-label="Hapus {{ $lapangan->nama_lapangan }}"
                                        class="min-w-9 min-h-9 p-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 transition-colors duration-150 flex items-center justify-center cursor-pointer"
                                        title="Hapus Lapangan">
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">delete</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full py-12 text-center bg-white rounded-xl border border-[#E2E8F0] p-6">
                    <span class="material-symbols-outlined text-4xl text-slate-500 mb-2" aria-hidden="true">stadium</span>
                    <h3 class="text-sm font-bold text-[#0C2340]">Belum Ada Data Lapangan</h3>
                    <p class="text-xs text-[#475569] mt-1">Data lapangan olahraga masih kosong.</p>
                </div>
            @endforelse
        </div>

        <!-- SECTION 5: TABLE VIEW -->
        <div class="hidden bg-white rounded-xl border border-[#E2E8F0] overflow-hidden" id="tableLapangan">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs min-w-[650px]">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#475569] font-semibold text-xs">
                            <th scope="col" class="py-3 px-4">Nama Lapangan</th>
                            <th scope="col" class="py-3 px-4">Jenis Olahraga</th>
                            <th scope="col" class="py-3 px-4">Jenis Lantai</th>
                            <th scope="col" class="py-3 px-4">Ukuran</th>
                            <th scope="col" class="py-3 px-4">Status Fisik</th>
                            <th scope="col" class="py-3 px-4 text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-xs text-[#1E293B]">
                        @forelse($lapangans as $lapangan)
                            @php
                                $statusBadge = match($lapangan->status_fisik) {
                                    'Baik' => 'bg-emerald-50 text-[#007F4B] border-emerald-200',
                                    'Perlu Perbaikan' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    default => 'bg-red-50 text-red-700 border-red-200',
                                };
                            @endphp
                            <tr class="lapangan-item hover:bg-slate-50 transition-colors duration-150" data-status="{{ $lapangan->status_fisik }}">
                                <td class="py-3 px-4 font-bold text-[#0C2340]">{{ $lapangan->nama_lapangan }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded bg-[#F1F5F9] text-[#0C2340] text-[11px] font-medium">
                                        {{ $lapangan->jenis_olahraga }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">{{ $lapangan->jenis_lantai }}</td>
                                <td class="py-3 px-4 font-mono tabular-nums">{{ $lapangan->ukuran }}</td>
                                <td class="py-3 px-4">
                                    <span class="inline-block px-2 py-0.5 rounded border text-[11px] font-bold {{ $statusBadge }}">
                                        {{ $lapangan->status_fisik }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('lapangan.show', $lapangan->id) }}"
                                           aria-label="Detail {{ $lapangan->nama_lapangan }}"
                                           class="inline-flex items-center justify-center min-w-8 min-h-8 p-1.5 rounded-md bg-slate-100 hover:bg-slate-200 text-[#0C2340] transition-colors duration-150"
                                           title="Detail Lapangan">
                                            <span class="material-symbols-outlined text-sm" aria-hidden="true">visibility</span>
                                        </a>

                                        @if(auth()->user()?->role == 'admin')
                                            <a href="{{ route('lapangan.edit', $lapangan->id) }}"
                                               aria-label="Edit {{ $lapangan->nama_lapangan }}"
                                               class="inline-flex items-center justify-center min-w-8 min-h-8 p-1.5 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 transition-colors duration-150"
                                               title="Edit Lapangan">
                                                <span class="material-symbols-outlined text-sm" aria-hidden="true">edit</span>
                                            </a>

                                            <form action="{{ route('lapangan.destroy', $lapangan->id) }}"
                                                  method="POST"
                                                  class="inline m-0"
                                                  data-confirm="Yakin ingin menghapus lapangan &quot;{{ $lapangan->nama_lapangan }}&quot;?"
                                                  onsubmit="return confirm(this.dataset.confirm);">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        aria-label="Hapus {{ $lapangan->nama_lapangan }}"
                                                        class="inline-flex items-center justify-center min-w-8 min-h-8 p-1.5 rounded-md bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 transition-colors duration-150 cursor-pointer"
                                                        title="Hapus Lapangan">
                                                    <span class="material-symbols-outlined text-sm" aria-hidden="true">delete</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 px-4 text-center text-[#475569]">Belum ada data lapangan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function ubahTampilan(tampilan) {
        const grid = document.getElementById('gridLapangan');
        const table = document.getElementById('tableLapangan');
        const btnGrid = document.getElementById('btnGrid');
        const btnTable = document.getElementById('btnTable');

        if (!grid || !table || !btnGrid || !btnTable) return;

        const activeClass = 'flex items-center gap-1.5 min-h-8 px-3 py-1.5 rounded-lg bg-white text-[#007F4B] text-xs font-bold shadow-sm transition-colors duration-150';
        const idleClass = 'flex items-center gap-1.5 min-h-8 px-3 py-1.5 rounded-lg text-[#475569] text-xs font-semibold hover:text-[#1E293B] transition-colors duration-150';

        if (tampilan === 'grid') {
            grid.classList.remove('hidden');
            table.classList.add('hidden');
            btnGrid.className = activeClass;
            btnTable.className = idleClass;
            btnGrid.setAttribute('aria-pressed', 'true');
            btnTable.setAttribute('aria-pressed', 'false');
        } else {
            grid.classList.add('hidden');
            table.classList.remove('hidden');
            btnTable.className = activeClass;
            btnGrid.className = idleClass;
            btnTable.setAttribute('aria-pressed', 'true');
            btnGrid.setAttribute('aria-pressed', 'false');
        }
    }

    function filterLapangan() {
        const searchEl = document.getElementById('searchLapangan');
        const statusEl = document.getElementById('filterStatus');
        const keyword = (searchEl ? searchEl.value : '').toLowerCase();
        const status = statusEl ? statusEl.value : '';

        document.querySelectorAll('.lapangan-item').forEach(item => {
            const cocokNama = item.innerText.toLowerCase().includes(keyword);
            const cocokStatus = status === '' || item.dataset.status === status;
            item.style.display = cocokNama && cocokStatus ? '' : 'none';
        });
    }

    document.getElementById('searchLapangan')?.addEventListener('input', filterLapangan);
    document.getElementById('filterStatus')?.addEventListener('change', filterLapangan);
</script>
@endsection
