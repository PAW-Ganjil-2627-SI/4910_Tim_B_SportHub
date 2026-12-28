@extends('layouts.app')

@section('title', 'Tambah Lapangan - SportHub')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb & Back Link -->
    <div class="flex items-center justify-between mb-5">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#475569]">
            <a href="{{ route('lapangan.index') }}" class="hover:text-[#007F4B] transition-colors duration-150">Manajemen Lapangan</a>
            <span aria-hidden="true">/</span>
            <span class="text-[#1E293B] font-semibold" aria-current="page">Tambah Lapangan</span>
        </nav>
        <a href="{{ route('lapangan.index') }}"
           class="inline-flex items-center gap-1 min-h-9 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-[#475569] hover:text-[#1E293B] border border-[#E2E8F0] text-xs font-semibold shadow-sm transition-colors duration-150">
            <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_back</span>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-[#E2E8F0] bg-[#F8FAFC] flex items-center gap-3">
            <span class="material-symbols-outlined text-2xl text-[#007F4B] shrink-0" aria-hidden="true">add_box</span>
            <div>
                <h1 class="text-lg font-bold text-[#0C2340]">Tambah Data Lapangan</h1>
                <p class="text-xs text-[#475569] mt-0.5">Lengkapi informasi lapangan olahraga untuk menambahkan area baru.</p>
            </div>
        </div>

        <div class="p-5 sm:p-6">
            <form action="{{ route('lapangan.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="nama_lapangan" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                        Nama Lapangan <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <input type="text"
                           id="nama_lapangan"
                           name="nama_lapangan"
                           value="{{ old('nama_lapangan') }}"
                           placeholder="Contoh: Lapangan Futsal Indoor A"
                           @error('nama_lapangan') aria-invalid="true" aria-describedby="nama_lapangan-error" @enderror
                           class="w-full h-10 px-3 rounded-lg bg-[#F8FAFC] border @error('nama_lapangan') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-sm text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150"
                           required>
                    @error('nama_lapangan')
                        <p id="nama_lapangan-error" class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="jenis_olahraga" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                            Jenis Olahraga <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <select id="jenis_olahraga"
                                    name="jenis_olahraga"
                                    @error('jenis_olahraga') aria-invalid="true" aria-describedby="jenis_olahraga-error" @enderror
                                    class="w-full h-10 pl-3 pr-8 rounded-lg bg-[#F8FAFC] border @error('jenis_olahraga') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-sm text-[#1E293B] appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150"
                                    required>
                                <option value="">Pilih Olahraga</option>
                                <option value="Futsal" @selected(old('jenis_olahraga') === 'Futsal')>Futsal</option>
                                <option value="Basket" @selected(old('jenis_olahraga') === 'Basket')>Basket</option>
                                <option value="Badminton" @selected(old('jenis_olahraga') === 'Badminton')>Badminton</option>
                                <option value="Voli" @selected(old('jenis_olahraga') === 'Voli')>Voli</option>
                            </select>
                            <span class="material-symbols-outlined text-base absolute right-2.5 top-2.5 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                        </div>
                        @error('jenis_olahraga')
                            <p id="jenis_olahraga-error" class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jenis_lantai" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                            Jenis Lantai <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <select id="jenis_lantai"
                                    name="jenis_lantai"
                                    @error('jenis_lantai') aria-invalid="true" aria-describedby="jenis_lantai-error" @enderror
                                    class="w-full h-10 pl-3 pr-8 rounded-lg bg-[#F8FAFC] border @error('jenis_lantai') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-sm text-[#1E293B] appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150"
                                    required>
                                <option value="">Pilih Jenis Lantai</option>
                                <option value="Vinyl" @selected(old('jenis_lantai') === 'Vinyl')>Vinyl</option>
                                <option value="Rumput Sintetis" @selected(old('jenis_lantai') === 'Rumput Sintetis')>Rumput Sintetis</option>
                                <option value="Semen" @selected(old('jenis_lantai') === 'Semen')>Semen</option>
                                <option value="Kayu" @selected(old('jenis_lantai') === 'Kayu')>Kayu</option>
                            </select>
                            <span class="material-symbols-outlined text-base absolute right-2.5 top-2.5 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                        </div>
                        @error('jenis_lantai')
                            <p id="jenis_lantai-error" class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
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
                               value="{{ old('ukuran') }}"
                               placeholder="Contoh: 20 x 40 meter"
                               @error('ukuran') aria-invalid="true" aria-describedby="ukuran-error" @enderror
                               class="w-full h-10 px-3 rounded-lg bg-[#F8FAFC] border @error('ukuran') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-sm text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150"
                               required>
                        @error('ukuran')
                            <p id="ukuran-error" class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status_fisik" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                            Status Fisik <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <select id="status_fisik"
                                    name="status_fisik"
                                    @error('status_fisik') aria-invalid="true" aria-describedby="status_fisik-error" @enderror
                                    class="w-full h-10 pl-3 pr-8 rounded-lg bg-[#F8FAFC] border @error('status_fisik') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-sm text-[#1E293B] appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150"
                                    required>
                                <option value="">Pilih Status Fisik</option>
                                <option value="Baik" @selected(old('status_fisik') === 'Baik')>Baik</option>
                                <option value="Perlu Perbaikan" @selected(old('status_fisik') === 'Perlu Perbaikan')>Perlu Perbaikan</option>
                                <option value="Rusak" @selected(old('status_fisik') === 'Rusak')>Rusak</option>
                            </select>
                            <span class="material-symbols-outlined text-base absolute right-2.5 top-2.5 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
                        </div>
                        @error('status_fisik')
                            <p id="status_fisik-error" class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-5 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
                    <a href="{{ route('lapangan.index') }}"
                       class="inline-flex items-center min-h-9 px-4 py-2 rounded-lg border border-[#E2E8F0] text-[#475569] hover:bg-slate-50 font-semibold text-xs transition-colors duration-150">
                        Batal
                    </a>
                    <button type="submit"
                            class="min-h-9 px-5 py-2 rounded-lg bg-[#007F4B] hover:bg-[#00663C] text-white font-bold text-xs shadow-sm transition-colors duration-150 flex items-center gap-1.5 cursor-pointer">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">save</span>
                        <span>Simpan Data</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
