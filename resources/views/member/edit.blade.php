@extends('layouts.app')

@section('title', 'Edit Data Member')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb & Back Link -->
    <div class="flex items-center justify-between mb-5">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#475569]">
            <a href="{{ route('member.index') }}" class="hover:text-[#007F4B] transition-colors duration-150">Pelanggan &amp; Member</a>
            <span aria-hidden="true">/</span>
            <span class="text-[#1E293B] font-semibold" aria-current="page">Edit Data Member</span>
        </nav>
        <a href="{{ route('member.index') }}"
           class="inline-flex items-center gap-1 min-h-9 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-[#475569] hover:text-[#1E293B] border border-[#E2E8F0] text-xs font-semibold shadow-sm transition-colors duration-150">
            <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_back</span>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-[#E2E8F0] bg-[#F8FAFC] flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-2xl text-amber-700 shrink-0" aria-hidden="true">edit</span>
                <div>
                    <h1 class="text-lg font-bold text-[#0C2340]">Edit Data Member</h1>
                    <p class="text-xs text-[#475569] mt-0.5">Perbarui profil dan tingkatan membership untuk <strong class="text-[#1E293B]">{{ $member->nama }}</strong>.</p>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-md bg-[#F1F5F9] text-[#475569] font-mono tabular-nums text-xs font-semibold border border-[#E2E8F0]">
                #MBR-{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}
            </span>
        </div>

        <div class="p-5 sm:p-6">
            <form action="{{ route('member.update', $member) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                @include('member._form', ['member' => $member])

                <div class="pt-5 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
                    <a href="{{ route('member.index') }}"
                       class="inline-flex items-center min-h-9 px-4 py-2 rounded-lg border border-[#E2E8F0] text-[#475569] hover:bg-slate-50 font-semibold text-xs transition-colors duration-150">
                        Batal
                    </a>
                    <button type="submit"
                            class="min-h-9 px-5 py-2 rounded-lg bg-[#007F4B] hover:bg-[#00663C] text-white font-bold text-xs shadow-sm transition-colors duration-150 flex items-center gap-1.5 cursor-pointer">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">save</span>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
