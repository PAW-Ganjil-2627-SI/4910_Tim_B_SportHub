@extends('layouts.app')

@section('title', 'Manajemen Pelanggan & Member')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-6 space-y-6">

    <!-- 1. Hero Summary Banner (Gradasi #65C14A ke #39A845, rounded-2xl) -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#65C14A] to-[#39A845] p-6 sm:p-8 text-white shadow-md">
        <div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none">
            <svg class="w-72 h-72 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>
            </svg>
        </div>

        <div class="relative z-10 flex flex-col gap-6">
            <div>
                <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-sm text-xs font-semibold rounded-full uppercase tracking-wider text-white mb-2">
                    MODUL INDIVIDU C
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                    Manajemen Pelanggan &amp; Member
                </h1>
                <p class="text-xs sm:text-sm text-emerald-50 mt-1 max-w-2xl leading-relaxed">
                    Kelola data keanggotaan venue, tingkatan membership, dan status pelanggan aktif secara terpusat untuk layanan terbaik SportHub.
                </p>
            </div>

            <!-- 4 Kartu Statistik Putih -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Kartu 1: Total Member (Hijau) -->
                <div class="bg-white rounded-xl p-4 sm:p-5 shadow-sm border border-slate-100 flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <p class="text-[11px] sm:text-xs font-semibold text-[#475569] uppercase tracking-wider">
                            Total Member
                        </p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-[#1E293B] mt-1 font-mono tabular-nums">
                            {{ $stats['total'] }}
                        </p>
                        <span class="text-[11px] text-emerald-600 font-medium">Terdaftar di sistem</span>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-emerald-50 text-[#009B5D] flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- Kartu 2: Member VIP (Ungu) -->
                <div class="bg-white rounded-xl p-4 sm:p-5 shadow-sm border border-slate-100 flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <p class="text-[11px] sm:text-xs font-semibold text-[#475569] uppercase tracking-wider">
                            Member VIP
                        </p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-purple-700 mt-1 font-mono tabular-nums">
                            {{ $stats['vip'] }}
                        </p>
                        <span class="text-[11px] text-purple-600 font-medium">Prioritas Tertinggi</span>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                </div>

                <!-- Kartu 3: Member Gold (Kuning) -->
                <div class="bg-white rounded-xl p-4 sm:p-5 shadow-sm border border-slate-100 flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <p class="text-[11px] sm:text-xs font-semibold text-[#475569] uppercase tracking-wider">
                            Member Gold
                        </p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-amber-600 mt-1 font-mono tabular-nums">
                            {{ $stats['gold'] }}
                        </p>
                        <span class="text-[11px] text-amber-600 font-medium">Akses Reguler Plus</span>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- Kartu 4: Member Basic (Biru) -->
                <div class="bg-white rounded-xl p-4 sm:p-5 shadow-sm border border-slate-100 flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <p class="text-[11px] sm:text-xs font-semibold text-[#475569] uppercase tracking-wider">
                            Member Basic
                        </p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-sky-600 mt-1 font-mono tabular-nums">
                            {{ $stats['basic'] }}
                        </p>
                        <span class="text-[11px] text-sky-600 font-medium">Keanggotaan Standar</span>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Panel Filter & Search berlatar Soft Ice Blue (#E6F2F8, rounded-xl) -->
    <div class="bg-[#E6F2F8] border border-sky-100 rounded-xl p-4 sm:p-5 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
        <form action="{{ route('member.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
            <!-- Search Pill Input -->
            <div class="relative w-full sm:w-72">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari nama, email, telepon..."
                       class="w-full pl-10 pr-4 py-2 text-xs sm:text-sm bg-white border border-[#E2E8F0] rounded-full text-[#1E293B] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent shadow-sm transition">
            </div>

            <!-- Filter Level Dropdown Pill (lebar cukup agar 'Semua Level Member' tidak terpotong) -->
            <div class="w-full sm:w-56">
                <select name="level"
                        onchange="this.form.submit()"
                        class="w-full px-4 py-2 text-xs sm:text-sm bg-white border border-[#E2E8F0] rounded-full text-[#1E293B] focus:outline-none focus:ring-2 focus:ring-[#009B5D] shadow-sm transition cursor-pointer">
                    <option value="">Semua Level Member</option>
                    @foreach (\App\Models\Member::LEVEL as $lvl)
                        <option value="{{ $lvl }}" @selected($level === $lvl)>Level {{ $lvl }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="px-4 py-2 text-xs sm:text-sm font-semibold text-white bg-[#0C2340] hover:bg-slate-800 rounded-full shadow-sm transition whitespace-nowrap">
                    Cari
                </button>
                @if ($search !== '' || $level !== '')
                    <a href="{{ route('member.index') }}"
                       class="px-4 py-2 text-xs sm:text-sm font-semibold text-[#475569] bg-white hover:bg-slate-50 border border-[#E2E8F0] rounded-full shadow-sm transition whitespace-nowrap">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Tombol Tambah Data Emerald Green (#009B5D) (HANYA UNTUK ROLE ADMIN) -->
        @if (auth()->user()?->role === 'admin')
            <div class="shrink-0 flex items-center">
                <a href="{{ route('member.create') }}"
                   class="w-full lg:w-auto inline-flex items-center justify-center gap-2 bg-[#009B5D] hover:bg-[#007F4B] text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-full shadow-sm hover:shadow transition duration-150 whitespace-nowrap">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span>Tambah Data Member</span>
                </a>
            </div>
        @endif
    </div>

    <!-- 3. Tabel Modern Berlatar Pure White (#FFFFFF, rounded-xl border #E2E8F0) -->
    <div class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-sm sm:text-base font-bold text-[#1E293B]">Daftar Pelanggan Terdaftar</h2>
                <p class="text-xs text-[#475569]">Total {{ $members->total() }} data ditampilkan</p>
            </div>
            <div class="text-xs text-slate-400">
                Data diperbarui realtime
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-[#475569] border-b border-[#E2E8F0]">
                    <tr>
                        <th class="py-3 px-4 sm:px-6 whitespace-nowrap">Member ID &amp; Pelanggan</th>
                        <th class="py-3 px-4 sm:px-6 whitespace-nowrap">Kontak</th>
                        <th class="py-3 px-4 sm:px-6 whitespace-nowrap">Level Member</th>
                        <th class="py-3 px-4 sm:px-6 whitespace-nowrap">Alamat Domisili</th>
                        <th class="py-3 px-4 sm:px-6 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[#1E293B]">
                    @forelse ($members as $member)
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Nama Pelanggan & Avatar -->
                            <td class="py-4 px-4 sm:px-6 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-slate-100 text-[#0C2340] font-bold text-xs flex items-center justify-center shrink-0 border border-slate-200">
                                        {{ strtoupper(substr($member->nama, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-[#1E293B] whitespace-nowrap">{{ $member->nama }}</p>
                                        <span class="text-[11px] text-[#475569] font-mono tabular-nums">#MBR-{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Kontak (Email & Telepon) -->
                            <td class="py-4 px-4 sm:px-6 whitespace-nowrap">
                                <div class="space-y-0.5">
                                    <p class="text-xs text-[#1E293B] flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        <span>{{ $member->email }}</span>
                                    </p>
                                    <p class="text-xs text-[#475569] flex items-center gap-1.5 font-mono tabular-nums">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        <span>{{ $member->telepon }}</span>
                                    </p>
                                </div>
                            </td>

                            <!-- Level Member (Badge Berwarna) -->
                            <td class="py-4 px-4 sm:px-6 whitespace-nowrap">
                                @if ($member->level_member === 'VIP')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-bold rounded-full bg-purple-100 text-purple-800 border border-purple-200 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                        VIP Member
                                    </span>
                                @elseif ($member->level_member === 'Gold')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-800 border border-amber-200 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Gold Member
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-bold rounded-full bg-sky-100 text-sky-800 border border-sky-200 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                        Basic Member
                                    </span>
                                @endif
                            </td>

                            <!-- Alamat Domisili -->
                            <td class="py-4 px-4 sm:px-6 max-w-xs">
                                <p class="text-xs text-[#475569] truncate" title="{{ $member->alamat }}">
                                    {{ $member->alamat }}
                                </p>
                            </td>

                            <!-- Tombol Aksi -->
                            <td class="py-4 px-4 sm:px-6 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <!-- Tombol Detail (Semua User Terautentikasi) -->
                                    <a href="{{ route('member.show', $member) }}"
                                       title="Lihat Detail Member"
                                       class="px-2.5 py-1.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition">
                                        Detail
                                    </a>

                                    @if (auth()->user()?->role === 'admin')
                                        <!-- Tombol Edit & Hapus (KHUSUS ADMIN) -->
                                        <a href="{{ route('member.edit', $member) }}"
                                           title="Edit Data Member"
                                           class="px-2.5 py-1.5 text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('member.destroy', $member) }}"
                                              method="POST"
                                              class="inline m-0"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data member {{ $member->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus Member"
                                                    class="px-2.5 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-[#475569]">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                </div>
                                @if ($search !== '' || $level !== '')
                                    <p class="text-sm font-semibold text-[#1E293B]">Tidak ada data member yang cocok</p>
                                    <p class="text-xs text-slate-400 mt-1">Silakan sesuaikan kata kunci pencarian atau filter level Anda.</p>
                                    <a href="{{ route('member.index') }}"
                                       class="mt-3 inline-flex items-center px-4 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-[#1E293B] transition">
                                        Reset Filter
                                    </a>
                                @else
                                    <p class="text-sm font-semibold text-[#1E293B]">Belum ada data member</p>
                                    <p class="text-xs text-slate-400 mt-1">Data pelanggan yang ditambahkan akan muncul di tabel ini.</p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($members->hasPages())
            <div class="px-6 py-4 border-t border-[#E2E8F0] bg-slate-50/60">
                {{ $members->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
