@extends('layouts.app')

@section('title', 'Edit Data Member')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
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

        <!-- Header Konsisten -->
        <div class="bg-gradient-to-r from-[#0C2340] to-slate-800 px-6 py-6 text-white">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shrink-0 shadow-md">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-white">Edit Data Member</h1>
                    <p class="text-xs text-slate-300 mt-0.5">Perbarui profil dan tingkatan membership untuk <strong>{{ $member->nama }}</strong></p>
                </div>
            </div>
        </div>

        <!-- Form Body -->
        <div class="p-6 sm:p-8">
            <form action="{{ route('member.update', $member) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                @include('member._form', ['member' => $member])

                <!-- Buttons Area -->
                <div class="pt-4 border-t border-[#E2E8F0] flex flex-col sm:flex-row items-center justify-end gap-3">
                    <a href="{{ route('member.index') }}"
                       class="w-full sm:w-auto px-5 py-2.5 text-xs sm:text-sm font-semibold text-[#475569] bg-slate-100 hover:bg-slate-200 rounded-lg text-center transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 text-xs sm:text-sm font-bold text-white bg-[#009B5D] hover:bg-[#007F4B] rounded-lg shadow-sm hover:shadow transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
