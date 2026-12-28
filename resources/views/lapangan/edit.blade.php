@extends('layouts.app')

@section('title', 'Edit Lapangan - SportHub')

@section('content')
@php $isAdmin = auth()->user()?->role == 'admin'; @endphp
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb & Back Link -->
    <div class="flex items-center justify-between mb-5">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#475569]">
            <a href="{{ route('lapangan.index') }}" class="hover:text-[#007F4B] transition-colors duration-150">Manajemen Lapangan</a>
            <span aria-hidden="true">/</span>
            <span class="text-[#1E293B] font-semibold" aria-current="page">{{ $isAdmin ? 'Edit Data Lapangan' : 'Detail Lapangan' }}</span>
        </nav>
        <a href="{{ route('lapangan.index') }}"
           class="inline-flex items-center gap-1 min-h-9 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-[#475569] hover:text-[#1E293B] border border-[#E2E8F0] text-xs font-semibold shadow-sm transition-colors duration-150">
            <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_back</span>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-[#E2E8F0] bg-[#F8FAFC] flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-2xl text-amber-700 shrink-0" aria-hidden="true">stadium</span>
                <div>
                    <h1 class="text-lg font-bold text-[#0C2340]">{{ $isAdmin ? 'Edit Data Lapangan' : 'Detail Data Lapangan' }}</h1>
                    <p class="text-xs text-[#475569] mt-0.5">
                        Informasi lapangan: <strong class="text-[#1E293B]">{{ $lapangan->nama_lapangan }}</strong>
                    </p>
                </div>
            </div>
        </div>

        <div class="p-5 sm:p-6">
            <form action="{{ route('lapangan.update', $lapangan->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_lapangan" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                        Nama Lapangan <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <input type="text"
                           id="nama_lapangan"
                           name="nama_lapangan"
                           value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}"
                           @disabled(!$isAdmin)
                           class="w-full h-10 px-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-sm text-[#1E293B] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150 disabled:opacity-80"
                           required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="jenis_olahraga" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                            Jenis Olahraga <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <select id="jenis_olahraga"
                                    name="jenis_olahraga"
                                    @disabled(!$isAdmin)
                                    class="w-full h-10 pl-3 pr-8 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-sm text-[#1E293B] appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150 disabled:opacity-80"
                                    required>
                                @foreach(['Futsal', 'Basket', 'Badminton', 'Voli'] as $olahraga)
                                    <option value="{{ $olahraga }}" @selected(old('jenis_olahraga', $lapangan->jenis_olahraga) == $olahraga)>{{ $olahraga }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined text-base absolute right-2.5 top-2.5 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                        </div>
                    </div>

                    <div>
                        <label for="jenis_lantai" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                            Jenis Lantai <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <select id="jenis_lantai"
                                    name="jenis_lantai"
                                    @disabled(!$isAdmin)
                                    class="w-full h-10 pl-3 pr-8 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-sm text-[#1E293B] appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150 disabled:opacity-80"
                                    required>
                                @foreach(['Vinyl', 'Rumput Sintetis', 'Semen', 'Kayu'] as $lantai)
                                    <option value="{{ $lantai }}" @selected(old('jenis_lantai', $lapangan->jenis_lantai) == $lantai)>{{ $lantai }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined text-base absolute right-2.5 top-2.5 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="ukuran" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                            Ukuran <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <input type="text"
                               id="ukuran"
                               name="ukuran"
                               value="{{ old('ukuran', $lapangan->ukuran) }}"
                               @disabled(!$isAdmin)
                               class="w-full h-10 px-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-sm text-[#1E293B] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150 disabled:opacity-80"
                               required>
                    </div>

                    <div>
                        <label for="status_fisik" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                            Status Fisik <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <select id="status_fisik"
                                    name="status_fisik"
                                    @disabled(!$isAdmin)
                                    class="w-full h-10 pl-3 pr-8 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-sm text-[#1E293B] appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150 disabled:opacity-80"
                                    required>
                                @foreach(['Baik', 'Perlu Perbaikan', 'Rusak'] as $status)
                                    <option value="{{ $status }}" @selected(old('status_fisik', $lapangan->status_fisik) == $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined text-base absolute right-2.5 top-2.5 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                        </div>
                    </div>
                </div>

                <div class="pt-5 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
                    <a href="{{ route('lapangan.index') }}"
                       class="inline-flex items-center min-h-9 px-4 py-2 rounded-lg border border-[#E2E8F0] text-[#475569] hover:bg-slate-50 font-semibold text-xs transition-colors duration-150">
                        {{ $isAdmin ? 'Batal' : 'Kembali' }}
                    </a>
                    @if($isAdmin)
                        <button type="submit"
                                class="min-h-9 px-5 py-2 rounded-lg bg-[#007F4B] hover:bg-[#00663C] text-white font-bold text-xs shadow-sm transition-colors duration-150 flex items-center gap-1.5 cursor-pointer">
                            <span class="material-symbols-outlined text-base" aria-hidden="true">save</span>
                            <span>Simpan Perubahan</span>
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
