@extends('layouts.app')

@section('title', 'Tambah Instruktur Baru | SportHub')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-[#475569] mb-4">
        <a href="{{ route('instruktur.index') }}" class="hover:text-[#009B5D] transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            <span>Direktori Instruktur</span>
        </a>
        <span>/</span>
        <span class="text-[#1E293B] font-semibold">Tambah Instruktur Baru</span>
    </nav>

    <!-- Form Card (rounded-xl border border-[#E2E8F0] shadow-sm bg-white overflow-hidden) -->
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        
        <!-- Header Konsisten -->
        <div class="bg-[#F8FAFC] px-6 py-5 border-b border-[#E2E8F0] flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-[#009B5D] text-white flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-2xl">person_add</span>
                </div>
                <div>
                    <h1 class="text-base font-bold text-[#1E293B]">Tambah Data Instruktur Baru</h1>
                    <p class="text-xs text-[#475569] mt-0.5">Lengkapi formulir registrasi pelatih resmi SportHub</p>
                </div>
            </div>
            <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-md bg-emerald-50 text-[#007F4B] border border-emerald-200">
                Admin Fasilitas
            </span>
        </div>

        <!-- Form Body -->
        <form action="{{ route('instruktur.store') }}" method="POST" class="p-6 sm:p-8 space-y-5">
            @csrf

            <!-- Nama Lengkap Instruktur -->
            <div>
                <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-[#1E293B] mb-1.5">
                    Nama Lengkap Instruktur <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <span class="material-symbols-outlined text-base">badge</span>
                    </div>
                    <input type="text"
                           id="nama"
                           name="nama"
                           value="{{ old('nama') }}"
                           required
                           placeholder="Contoh: Coach Hendra Setiawan"
                           class="w-full h-10 pl-9 pr-3 text-sm rounded-lg border {{ $errors->has('nama') ? 'border-red-400 bg-red-50/20' : 'border-[#E2E8F0]' }} text-[#1E293B] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition-colors">
                </div>
                @error('nama')
                    <p class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                        <span class="material-symbols-outlined text-sm">cancel</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <!-- Nomor Sertifikasi / Lisensi -->
            <div>
                <label for="lisensi" class="block text-xs font-bold uppercase tracking-wider text-[#1E293B] mb-1.5">
                    Nomor Sertifikasi / Lisensi <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <span class="material-symbols-outlined text-base">verified</span>
                    </div>
                    <input type="text"
                           id="lisensi"
                           name="lisensi"
                           value="{{ old('lisensi') }}"
                           required
                           placeholder="Contoh: LIS-BAD-001"
                           class="w-full h-10 pl-9 pr-3 text-sm rounded-lg border {{ $errors->has('lisensi') ? 'border-red-400 bg-red-50/20' : 'border-[#E2E8F0]' }} text-[#1E293B] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition-colors font-mono">
                </div>
                @error('lisensi')
                    <p class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                        <span class="material-symbols-outlined text-sm">cancel</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <!-- Grid 2 Kolom: Cabang Olahraga & Nomor Telepon -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                
                <!-- Keahlian Cabang Olahraga -->
                <div>
                    <label for="cabang" class="block text-xs font-bold uppercase tracking-wider text-[#1E293B] mb-1.5">
                        Keahlian Cabang <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <span class="material-symbols-outlined text-base">category</span>
                        </div>
                        <select id="cabang"
                                name="cabang"
                                required
                                class="w-full h-10 pl-9 pr-8 text-sm rounded-lg border {{ $errors->has('cabang') ? 'border-red-400 bg-red-50/20' : 'border-[#E2E8F0]' }} text-[#1E293B] focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition appearance-none cursor-pointer">
                            <option value="">-- Pilih Cabang --</option>
                            @foreach (['Futsal','Badminton','Basket','Voli','Tenis','Renang'] as $c)
                                <option value="{{ $c }}" {{ old('cabang') == $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                            <span class="material-symbols-outlined text-base">expand_more</span>
                        </div>
                    </div>
                    @error('cabang')
                        <p class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                            <span class="material-symbols-outlined text-sm">cancel</span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Nomor Telepon / WA -->
                <div>
                    <label for="telepon" class="block text-xs font-bold uppercase tracking-wider text-[#1E293B] mb-1.5">
                        Nomor Telepon / WA <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <span class="material-symbols-outlined text-base">call</span>
                        </div>
                        <input type="tel"
                               id="telepon"
                               name="telepon"
                               value="{{ old('telepon') }}"
                               required
                               placeholder="Contoh: 081298765432"
                               class="w-full h-10 pl-9 pr-3 text-sm rounded-lg border {{ $errors->has('telepon') ? 'border-red-400 bg-red-50/20' : 'border-[#E2E8F0]' }} text-[#1E293B] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition-colors font-mono">
                    </div>
                    @error('telepon')
                        <p class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                            <span class="material-symbols-outlined text-sm">cancel</span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

            </div>

            <!-- Footer Action Buttons -->
            <div class="pt-6 border-t border-[#E2E8F0] flex items-center justify-end gap-3">
                <a href="{{ route('instruktur.index') }}"
                   class="px-4 py-2 rounded-lg border border-[#E2E8F0] text-[#475569] hover:bg-slate-50 text-xs font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-[#009B5D] hover:bg-[#007F4B] text-white text-xs font-bold transition shadow-sm hover:shadow flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-base">save</span>
                    <span>Simpan Instruktur</span>
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
