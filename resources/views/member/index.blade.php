@extends('layouts.app')

@section('title', 'Manajemen Pelanggan & Member')

@section('content')
<div class="flex flex-col w-full pb-16">
    <!-- SECTION 1: Flat Header & Simple Metric Bar -->
    <header class="w-full bg-white border-b border-[#E2E8F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col gap-1">
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0C2340] tracking-tight">
                    Manajemen Pelanggan &amp; Member
                </h1>
                <p class="text-xs sm:text-sm text-[#475569] max-w-2xl">
                    Kelola data keanggotaan venue, tingkatan membership, dan kontak pelanggan aktif SportHub.
                </p>
            </div>

            <!-- Simple Metric Bar -->
            <dl class="mt-5 pt-4 border-t border-[#E2E8F0] grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-0 lg:divide-x lg:divide-[#E2E8F0]">
                <div class="lg:pr-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Total Member</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-[#0C2340] font-mono tabular-nums tracking-tight">
                        {{ $stats['total'] }}
                    </dd>
                    <dd class="text-xs text-[#475569]">Terdaftar di sistem</dd>
                </div>

                <div class="lg:px-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Member VIP</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-purple-800 font-mono tabular-nums tracking-tight">
                        {{ $stats['vip'] }}
                    </dd>
                    <dd class="text-xs text-[#475569]">Prioritas tertinggi</dd>
                </div>

                <div class="lg:px-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Member Gold</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-amber-800 font-mono tabular-nums tracking-tight">
                        {{ $stats['gold'] }}
                    </dd>
                    <dd class="text-xs text-[#475569]">Akses reguler plus</dd>
                </div>

                <div class="lg:pl-6 flex flex-col gap-0.5">
                    <dt class="text-xs font-semibold text-[#475569]">Member Basic</dt>
                    <dd class="text-xl sm:text-2xl font-extrabold text-sky-800 font-mono tabular-nums tracking-tight">
                        {{ $stats['basic'] }}
                    </dd>
                    <dd class="text-xs text-[#475569]">Keanggotaan standar</dd>
                </div>
            </dl>
        </div>
    </header>

    <!-- CONTENT CONTAINER -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-5 flex flex-col gap-5">

        <!-- SECTION 2: Compact Search & Filter Bar -->
        <div class="flex flex-col gap-3 pb-4 border-b border-[#E2E8F0]">
            <form action="{{ route('member.index') }}" method="GET" class="flex flex-col gap-3">
                <!-- Row 1: Search & Admin CTA Button -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 flex-1 max-w-2xl">
                        <div class="relative flex-1">
                            <label for="memberSearchInput" class="sr-only">Cari nama, email, atau telepon member</label>
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#475569]">
                                <span class="material-symbols-outlined text-lg" aria-hidden="true">search</span>
                            </div>
                            <input type="text"
                                   id="memberSearchInput"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="Cari nama, email, atau telepon..."
                                   class="w-full h-10 pl-9 pr-3 rounded-lg bg-white text-[#1E293B] text-sm sm:text-xs placeholder:text-[#475569] border border-[#CBD5E1] focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150">
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit"
                                    class="min-h-10 px-4 py-2 text-xs font-bold text-white bg-[#0C2340] hover:bg-slate-800 rounded-lg shadow-sm transition-colors duration-150 whitespace-nowrap cursor-pointer">
                                Cari
                            </button>
                            @if ($search !== '' || $level !== '')
                                <a href="{{ route('member.index') }}"
                                   class="inline-flex items-center min-h-10 px-3.5 py-2 text-xs font-semibold text-[#475569] bg-white hover:bg-slate-50 border border-[#CBD5E1] rounded-lg transition-colors duration-150 whitespace-nowrap">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>

                    @if (auth()->user()?->role === 'admin')
                        <div class="flex items-center gap-2 shrink-0 self-end sm:self-auto">
                            <a href="{{ route('member.create') }}"
                               class="inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2 rounded-lg bg-[#007F4B] hover:bg-[#00663C] text-white font-bold text-xs shadow-sm transition-colors duration-150 whitespace-nowrap">
                                <span>+ Tambah Data Member</span>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Row 2: Filter Level & Role Status -->
                <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-2.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="relative">
                            <label for="memberLevelFilter" class="sr-only">Filter berdasarkan tingkatan member</label>
                            <select id="memberLevelFilter"
                                    name="level"
                                    onchange="this.form.submit()"
                                    class="h-9 pl-3 pr-8 rounded-lg bg-white text-xs font-semibold text-[#1E293B] border border-[#CBD5E1] appearance-none focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150">
                                <option value="">Semua Level Member</option>
                                @foreach (\App\Models\Member::LEVEL as $lvl)
                                    <option value="{{ $lvl }}" @selected($level === $lvl)>Level {{ $lvl }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined text-base absolute right-2.5 top-2 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                        </div>
                    </div>

                    @if (auth()->user()?->role !== 'admin')
                        <div class="flex items-center gap-2 shrink-0 self-end md:self-auto">
                            <span class="text-xs font-medium text-[#475569] bg-slate-100 px-2.5 py-1 rounded-md border border-[#E2E8F0]">
                                Mode Penyewa (Akses Katalog)
                            </span>
                        </div>
                    @endif
                </div>
            </form>
        </div>

        <!-- SECTION 3: Daftar Member Table -->
        <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-[#0C2340]">Daftar Pelanggan Terdaftar</h2>
                <p class="text-xs text-[#475569] font-mono tabular-nums">Total {{ $members->total() }} member</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#475569] font-semibold text-xs">
                            <th scope="col" class="py-3 px-4 sm:px-5 whitespace-nowrap">Member ID &amp; Pelanggan</th>
                            <th scope="col" class="py-3 px-4 sm:px-5 whitespace-nowrap">Kontak</th>
                            <th scope="col" class="py-3 px-4 sm:px-5 whitespace-nowrap">Level Member</th>
                            <th scope="col" class="py-3 px-4 sm:px-5 whitespace-nowrap">Alamat Domisili</th>
                            <th scope="col" class="py-3 px-4 sm:px-5 text-center whitespace-nowrap w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-[#1E293B]">
                        @forelse ($members as $member)
                            <tr class="hover:bg-slate-50 transition-colors duration-150">
                                <!-- Nama Pelanggan & Avatar -->
                                <td class="py-3.5 px-4 sm:px-5 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-[#F1F5F9] text-[#0C2340] font-bold text-xs flex items-center justify-center shrink-0 border border-[#E2E8F0]" aria-hidden="true">
                                            {{ mb_strtoupper(mb_substr($member->nama ?: 'M', 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-[#0C2340]">{{ $member->nama }}</div>
                                            <span class="text-[11px] text-[#475569] font-mono tabular-nums">#MBR-{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Kontak -->
                                <td class="py-3.5 px-4 sm:px-5 whitespace-nowrap">
                                    <div class="space-y-0.5">
                                        <div class="text-xs text-[#1E293B] font-medium">{{ $member->email }}</div>
                                        <div class="text-[11px] text-[#475569] font-mono tabular-nums">{{ $member->telepon }}</div>
                                    </div>
                                </td>

                                <!-- Level Member Badge (WCAG AA >= 4.5:1) -->
                                <td class="py-3.5 px-4 sm:px-5 whitespace-nowrap">
                                    @if ($member->level_member === 'VIP')
                                        <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-bold rounded bg-purple-50 text-purple-800 border border-purple-200 whitespace-nowrap">
                                            VIP Member
                                        </span>
                                    @elseif ($member->level_member === 'Gold')
                                        <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-bold rounded bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap">
                                            Gold Member
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-bold rounded bg-sky-50 text-sky-800 border border-sky-200 whitespace-nowrap">
                                            Basic Member
                                        </span>
                                    @endif
                                </td>

                                <!-- Alamat Domisili -->
                                <td class="py-3.5 px-4 sm:px-5 max-w-xs">
                                    <p class="text-xs text-[#475569] break-words">
                                        {{ $member->alamat }}
                                    </p>
                                </td>

                                <!-- Tombol Aksi (>= 4.5:1 kontras) -->
                                <td class="py-3.5 px-4 sm:px-5 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <a href="{{ route('member.show', $member) }}"
                                           aria-label="Detail {{ $member->nama }}"
                                           title="Lihat Detail Member"
                                           class="inline-flex items-center justify-center min-h-8 px-2.5 py-1.5 text-xs font-semibold text-[#0C2340] bg-[#F8FAFC] hover:bg-slate-100 border border-[#CBD5E1] rounded-lg transition-colors duration-150">
                                            Detail
                                        </a>

                                        @if (auth()->user()?->role === 'admin')
                                            <a href="{{ route('member.edit', $member) }}"
                                               aria-label="Edit {{ $member->nama }}"
                                               title="Edit Data Member"
                                               class="inline-flex items-center justify-center min-h-8 px-2.5 py-1.5 text-xs font-semibold text-amber-900 bg-amber-50 hover:bg-amber-100 border border-amber-300 rounded-lg transition-colors duration-150">
                                                Edit
                                            </a>

                                            <form action="{{ route('member.destroy', $member) }}"
                                                  method="POST"
                                                  class="inline m-0"
                                                  data-confirm="Apakah Anda yakin ingin menghapus data member &quot;{{ $member->nama }}&quot;?"
                                                  onsubmit="return confirm(this.dataset.confirm);">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        aria-label="Hapus {{ $member->nama }}"
                                                        title="Hapus Member"
                                                        class="inline-flex items-center justify-center min-h-8 px-2.5 py-1.5 text-xs font-semibold text-red-800 bg-red-50 hover:bg-red-100 border border-red-300 rounded-lg transition-colors duration-150 cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 px-4 text-center text-[#475569]">
                                    <span class="material-symbols-outlined text-3xl text-slate-500 mb-2 block" aria-hidden="true">group_off</span>
                                    @if ($search !== '' || $level !== '')
                                        <p class="text-sm font-bold text-[#0C2340]">Tidak ada data member yang cocok</p>
                                        <p class="text-xs text-[#475569] mt-1">Silakan sesuaikan kata kunci pencarian atau filter level Anda.</p>
                                        <a href="{{ route('member.index') }}"
                                           class="mt-3 inline-flex items-center min-h-9 px-4 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-[#0C2340] border border-[#CBD5E1] transition-colors duration-150">
                                            Reset Filter
                                        </a>
                                    @else
                                        <p class="text-sm font-bold text-[#0C2340]">Belum ada data member</p>
                                        <p class="text-xs text-[#475569] mt-1">Data pelanggan yang ditambahkan akan muncul di tabel ini.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($members->hasPages())
                <div class="px-5 py-3.5 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                    {{ $members->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
