@extends('layouts.app')

@section('title', 'Detail Member: ' . $member->nama)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb & Back Link -->
    <div class="flex items-center justify-between mb-5">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#475569]">
            <a href="{{ route('member.index') }}" class="hover:text-[#007F4B] transition-colors duration-150">Pelanggan &amp; Member</a>
            <span aria-hidden="true">/</span>
            <span class="text-[#1E293B] font-semibold" aria-current="page">Detail Keanggotaan</span>
        </nav>
        <a href="{{ route('member.index') }}"
           class="inline-flex items-center gap-1 min-h-9 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-[#475569] hover:text-[#1E293B] border border-[#E2E8F0] text-xs font-semibold shadow-sm transition-colors duration-150">
            <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <!-- Header Profil Member -->
        <div class="surface-dark bg-[#0C2340] p-5 sm:p-6 text-white">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-lg bg-[#007F4B] text-white font-extrabold text-base flex items-center justify-center shrink-0 border border-white/20" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr($member->nama ?: 'M', 0, 2)) }}
                    </div>
                    <div>
                        <p class="text-xs text-[#80fab2] font-mono tabular-nums font-semibold">
                            ID: #MBR-{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}
                        </p>
                        <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight mt-0.5">{{ $member->nama }}</h1>
                    </div>
                </div>

                <div>
                    @if ($member->level_member === 'VIP')
                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-md bg-purple-500/20 text-purple-200 border border-purple-400/30 whitespace-nowrap">
                            VIP Membership
                        </span>
                    @elseif ($member->level_member === 'Gold')
                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-md bg-amber-500/20 text-amber-200 border border-amber-400/30 whitespace-nowrap">
                            Gold Membership
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-md bg-sky-500/20 text-sky-200 border border-sky-400/30 whitespace-nowrap">
                            Basic Membership
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Detail Data Grid -->
        <div class="p-5 sm:p-6 space-y-5">
            <h2 class="text-sm font-bold text-[#0C2340] border-b border-[#E2E8F0] pb-2">
                Informasi Lengkap Keanggotaan
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="bg-[#F8FAFC] p-3.5 rounded-lg border border-[#E2E8F0]">
                    <span class="text-xs font-semibold text-[#475569] block mb-1">Alamat Email</span>
                    <p class="text-sm font-bold text-[#0C2340] break-all">{{ $member->email }}</p>
                </div>

                <div class="bg-[#F8FAFC] p-3.5 rounded-lg border border-[#E2E8F0]">
                    <span class="text-xs font-semibold text-[#475569] block mb-1">Nomor Telepon / WhatsApp</span>
                    <p class="text-sm font-bold text-[#0C2340] font-mono tabular-nums">{{ $member->telepon }}</p>
                </div>

                <div class="bg-[#F8FAFC] p-3.5 rounded-lg border border-[#E2E8F0]">
                    <span class="text-xs font-semibold text-[#475569] block mb-1">Tingkatan Membership</span>
                    <p class="text-sm font-bold text-[#0C2340]">{{ $member->level_member }} Member</p>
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

                <div class="bg-[#F8FAFC] p-3.5 rounded-lg border border-[#E2E8F0]">
                    <span class="text-xs font-semibold text-[#475569] block mb-1">Waktu Pendaftaran</span>
                    <p class="text-sm font-bold text-[#0C2340] font-mono tabular-nums">
                        {{ $member->created_at ? $member->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' : '-' }}
                    </p>
                    <p class="text-xs text-[#475569] mt-0.5">
                        Diperbarui: {{ $member->updated_at ? $member->updated_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' : '-' }}
                    </p>
                </div>
            </div>

            <div class="bg-[#F8FAFC] p-3.5 rounded-lg border border-[#E2E8F0]">
                <span class="text-xs font-semibold text-[#475569] block mb-1">Alamat Domisili Terdata</span>
                <p class="text-sm text-[#1E293B] leading-relaxed">{{ $member->alamat }}</p>
            </div>

            <div class="pt-4 border-t border-[#E2E8F0] flex flex-col sm:flex-row items-center justify-between gap-3">
                <a href="{{ route('member.index') }}"
                   class="inline-flex items-center gap-1 min-h-9 px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[#475569] hover:bg-slate-50 font-semibold text-xs transition-colors duration-150 w-full sm:w-auto justify-center">
                    <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar</span>
                </a>

                @if (auth()->user()?->role === 'admin')
                    <div class="w-full sm:w-auto flex items-center gap-2 justify-end">
                        <a href="{{ route('member.edit', $member) }}"
                           class="inline-flex items-center gap-1 min-h-9 px-3.5 py-2 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-900 font-semibold text-xs transition-colors duration-150 border border-amber-300">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">edit</span>
                            <span>Edit Data Member</span>
                        </a>

                        <form action="{{ route('member.destroy', $member) }}"
                              method="POST"
                              class="inline m-0"
                              data-confirm="Apakah Anda yakin ingin menghapus member &quot;{{ $member->nama }}&quot;?"
                              onsubmit="return confirm(this.dataset.confirm);">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1 min-h-9 px-3.5 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-800 font-semibold text-xs transition-colors duration-150 border border-red-300 cursor-pointer">
                                <span class="material-symbols-outlined text-sm" aria-hidden="true">delete</span>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
