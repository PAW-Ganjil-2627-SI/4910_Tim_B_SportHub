@extends('layouts.app')

@section('title', 'Tambah Instruktur Baru | SportHub')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb & Back Link -->
    <div class="flex items-center justify-between mb-5">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#475569]">
            <a href="{{ route('instruktur.index') }}" class="hover:text-[#007F4B] transition-colors duration-150">Direktori Instruktur</a>
            <span aria-hidden="true">/</span>
            <span class="text-[#1E293B] font-semibold" aria-current="page">Tambah Instruktur Baru</span>
        </nav>
        <a href="{{ route('instruktur.index') }}"
           class="inline-flex items-center gap-1 min-h-9 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-[#475569] hover:text-[#1E293B] border border-[#E2E8F0] text-xs font-semibold shadow-sm transition-colors duration-150">
            <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_back</span>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-[#E2E8F0] bg-[#F8FAFC] flex items-center gap-3">
            <span class="material-symbols-outlined text-2xl text-[#007F4B] shrink-0" aria-hidden="true">person_add</span>
            <div>
                <h1 class="text-lg font-bold text-[#0C2340]">Tambah Data Instruktur Baru</h1>
                <p class="text-xs text-[#475569] mt-0.5">Lengkapi formulir registrasi pelatih resmi SportHub.</p>
            </div>
        </div>

        <form action="{{ route('instruktur.store') }}" method="POST" class="p-5 sm:p-6 space-y-4">
            @csrf

            <div>
                <label for="nama" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                    Nama Lengkap Instruktur <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#475569]">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">badge</span>
                    </div>
                    <input type="text"
                           id="nama"
                           name="nama"
                           value="{{ old('nama') }}"
                           required
                           @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror
                           placeholder="Contoh: Coach Hendra Setiawan"
                           class="w-full h-10 pl-9 pr-3 text-sm rounded-lg bg-[#F8FAFC] border {{ $errors->has('nama') ? 'border-red-400 ring-1 ring-red-400' : 'border-[#E2E8F0]' }} text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150">
                </div>
                @error('nama')
                    <p id="nama-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label for="lisensi" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                    Nomor Sertifikasi / Lisensi <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#475569]">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">verified</span>
                    </div>
                    <input type="text"
                           id="lisensi"
                           name="lisensi"
                           value="{{ old('lisensi') }}"
                           required
                           @error('lisensi') aria-invalid="true" aria-describedby="lisensi-error" @enderror
                           placeholder="Contoh: LIS-BAD-001"
                           class="w-full h-10 pl-9 pr-3 text-sm font-mono rounded-lg bg-[#F8FAFC] border {{ $errors->has('lisensi') ? 'border-red-400 ring-1 ring-red-400' : 'border-[#E2E8F0]' }} text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150">
                </div>
                @error('lisensi')
                    <p id="lisensi-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="cabang" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                        Keahlian Cabang <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#475569]">
                            <span class="material-symbols-outlined text-base" aria-hidden="true">category</span>
                        </div>
                        <select id="cabang"
                                name="cabang"
                                required
                                @error('cabang') aria-invalid="true" aria-describedby="cabang-error" @enderror
                                class="w-full h-10 pl-9 pr-8 text-sm rounded-lg bg-[#F8FAFC] border {{ $errors->has('cabang') ? 'border-red-400 ring-1 ring-red-400' : 'border-[#E2E8F0]' }} text-[#1E293B] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150 appearance-none cursor-pointer">
                            <option value="">-- Pilih Cabang --</option>
                            @foreach (['Futsal','Badminton','Basket','Voli','Tenis','Renang'] as $c)
                                <option value="{{ $c }}" {{ old('cabang') == $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[#475569]">
                            <span class="material-symbols-outlined text-base" aria-hidden="true">expand_more</span>
                        </div>
                    </div>
                    @error('cabang')
                        <p id="cabang-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="telepon" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                        Nomor Telepon / WA <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#475569]">
                            <span class="material-symbols-outlined text-base" aria-hidden="true">call</span>
                        </div>
                        <input type="tel"
                               id="telepon"
                               name="telepon"
                               value="{{ old('telepon') }}"
                               required
                               @error('telepon') aria-invalid="true" aria-describedby="telepon-error" @enderror
                               placeholder="Contoh: 081298765432"
                               class="w-full h-10 pl-9 pr-3 text-sm font-mono rounded-lg bg-[#F8FAFC] border {{ $errors->has('telepon') ? 'border-red-400 ring-1 ring-red-400' : 'border-[#E2E8F0]' }} text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150">
                    </div>
                    @error('telepon')
                        <p id="telepon-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>
            </div>

            <div class="pt-5 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
                <a href="{{ route('instruktur.index') }}"
                   class="inline-flex items-center min-h-9 px-4 py-2 rounded-lg border border-[#E2E8F0] text-[#475569] hover:bg-slate-50 text-xs font-semibold transition-colors duration-150">
                    Batal
                </a>
                <button type="submit"
                        class="min-h-9 px-5 py-2 rounded-lg bg-[#007F4B] hover:bg-[#00663C] text-white text-xs font-bold shadow-sm transition-colors duration-150 flex items-center gap-1.5 cursor-pointer">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">save</span>
                    <span>Simpan Instruktur</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
