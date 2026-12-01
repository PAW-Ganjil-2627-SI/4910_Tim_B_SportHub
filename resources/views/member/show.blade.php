@extends('layouts.app')

@section('title', 'Detail Member: ' . $member->nama)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Breadcrumb / Back button -->
    <div class="mb-5 flex items-center justify-between">
        <a href="{{ route('member.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#475569] hover:text-[#1E293B] transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Daftar Member</span>
        </a>
        <span class="text-xs text-slate-400 font-mono tabular-nums">#MBR-{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</span>
    </div>

    <!-- White Card Container (rounded-xl border #E2E8F0 shadow-sm) -->
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">

        <!-- Header Profil Member -->
        <div class="bg-gradient-to-r from-[#0C2340] to-slate-800 px-6 sm:px-8 py-8 text-white relative">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-[#009B5D] text-white font-extrabold text-2xl flex items-center justify-center shrink-0 shadow-lg shadow-emerald-500/20">
                        {{ strtoupper(substr($member->nama, 0, 2)) }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-white">{{ $member->nama }}</h1>
                        <p class="text-xs text-slate-300 font-mono tabular-nums mt-0.5">ID: #MBR-{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>

                <!-- Badge Level Member -->
                <div>
                    @if ($member->level_member === 'VIP')
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold rounded-full bg-purple-500/20 text-purple-200 border border-purple-400/30 whitespace-nowrap">
                            <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                            VIP Membership
                        </span>
                    @elseif ($member->level_member === 'Gold')
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold rounded-full bg-amber-500/20 text-amber-200 border border-amber-400/30 whitespace-nowrap">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            Gold Membership
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold rounded-full bg-sky-500/20 text-sky-200 border border-sky-400/30 whitespace-nowrap">
                            <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                            Basic Membership
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Detail Data Grid -->
        <div class="p-6 sm:p-8 space-y-6">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#475569] border-b border-[#E2E8F0] pb-2">
                Informasi Lengkap Keanggotaan
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Email -->
                <div class="bg-slate-50 p-4 rounded-xl border border-[#E2E8F0]">
                    <span class="text-[11px] font-semibold text-[#475569] uppercase tracking-wider block mb-1">
                        Alamat Email
                    </span>
                    <p class="text-sm font-bold text-[#1E293B] flex items-center gap-2 break-all">
                        <svg class="w-4 h-4 text-[#009B5D] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                        <span>{{ $member->email }}</span>
                    </p>
                </div>

                <!-- Telepon -->
                <div class="bg-slate-50 p-4 rounded-xl border border-[#E2E8F0]">
                    <span class="text-[11px] font-semibold text-[#475569] uppercase tracking-wider block mb-1">
                        Nomor Telepon / WhatsApp
                    </span>
                    <p class="text-sm font-bold text-[#1E293B] flex items-center gap-2 font-mono tabular-nums">
                        <svg class="w-4 h-4 text-[#009B5D] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>{{ $member->telepon }}</span>
                    </p>
                </div>

                <!-- Level & Hak Akses -->
                <div class="bg-slate-50 p-4 rounded-xl border border-[#E2E8F0]">
                    <span class="text-[11px] font-semibold text-[#475569] uppercase tracking-wider block mb-1">
                        Tingkatan Membership
                    </span>
                    <p class="text-sm font-bold text-[#1E293B]">
                        {{ $member->level_member }} Member
                    </p>
                    <p class="text-xs text-[#475569] mt-0.5">
                        @if ($member->level_member === 'VIP')
                            Akses prioritas booking 14 hari sebelumnya, gratis loker &amp; handuk.
                        @elseif ($member->level_member === 'Gold')
                            Diskon sewa lapangan 15% dan akses booking 7 hari sebelumnya.
                        @else
                            Akses pemesanan reguler lapangan dan rental peralatan standar.
                        @endif
                    </p>
                </div>

                <!-- Tanggal Terdaftar -->
                <div class="bg-slate-50 p-4 rounded-xl border border-[#E2E8F0]">
                    <span class="text-[11px] font-semibold text-[#475569] uppercase tracking-wider block mb-1">
                        Waktu Pendaftaran
                    </span>
                    <p class="text-sm font-bold text-[#1E293B]">
                        {{ $member->created_at ? $member->created_at->format('d M Y, H:i') . ' WIB' : '-' }}
                    </p>
                    <p class="text-xs text-[#475569] mt-0.5">
                        Terakhir diperbarui: {{ $member->updated_at ? $member->updated_at->diffForHumans() : '-' }}
                    </p>
                </div>
            </div>

            <!-- Alamat Domisili -->
            <div class="bg-slate-50 p-4 rounded-xl border border-[#E2E8F0]">
                <span class="text-[11px] font-semibold text-[#475569] uppercase tracking-wider block mb-1">
                    Alamat Domisili Terdata
                </span>
                <p class="text-sm text-[#1E293B] leading-relaxed">
                    {{ $member->alamat }}
                </p>
            </div>

            <!-- Action Buttons Footer -->
            <div class="pt-4 border-t border-[#E2E8F0] flex flex-col sm:flex-row items-center justify-between gap-3">
                <a href="{{ route('member.index') }}"
                   class="w-full sm:w-auto px-5 py-2.5 text-xs sm:text-sm font-semibold text-[#475569] bg-slate-100 hover:bg-slate-200 rounded-lg text-center transition">
                    &larr; Kembali ke Daftar
                </a>

                @if (auth()->user()?->role === 'admin')
                    <div class="w-full sm:w-auto flex items-center gap-2">
                        <a href="{{ route('member.edit', $member) }}"
                           class="flex-1 sm:flex-none px-5 py-2.5 text-xs sm:text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition text-center">
                            Edit Data Member
                        </a>

                        <form action="{{ route('member.destroy', $member) }}"
                              method="POST"
                              class="inline flex-1 sm:flex-none m-0"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus member {{ $member->nama }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full px-5 py-2.5 text-xs sm:text-sm font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                @endif
            </div>

        </div>

    </div>
</div>
@endsection
