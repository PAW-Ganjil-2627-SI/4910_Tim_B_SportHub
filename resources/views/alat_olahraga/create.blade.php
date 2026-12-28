@extends('layouts.app')

@section('title', 'Tambah Alat Olahraga | SportHub')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb & Back Link -->
    <div class="flex items-center justify-between mb-5">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#475569]">
            <a href="{{ route('alat-olahraga.index') }}" class="hover:text-[#009B5D] transition-colors duration-150">Rental Alat Olahraga</a>
            <span aria-hidden="true">/</span>
            <span class="text-[#1E293B] font-semibold" aria-current="page">Tambah Alat Baru</span>
        </nav>
        <a href="{{ route('alat-olahraga.index') }}"
           class="inline-flex items-center gap-1 min-h-9 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-[#475569] hover:text-[#1E293B] border border-[#E2E8F0] text-xs font-semibold shadow-sm transition-colors duration-150">
            <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_back</span>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Main Card Container (rounded-xl border border-[#E2E8F0] bg-white) -->
    <div class="bg-white rounded-xl shadow-sm border border-[#E2E8F0] overflow-hidden">
        <!-- Header -->
        <div class="p-5 sm:p-6 border-b border-[#E2E8F0] bg-[#F8FAFC] flex items-center gap-3">
            <span class="material-symbols-outlined text-2xl text-[#009B5D] shrink-0" aria-hidden="true">add_box</span>
            <div>
                <h1 class="text-lg font-bold text-[#1E293B]">Tambah Data Alat Olahraga</h1>
                <p class="text-xs text-[#475569] mt-0.5">
                    Lengkapi formulir untuk memasukkan item inventaris baru ke katalog.
                </p>
            </div>
        </div>

        <!-- Form Body -->
        <div class="p-5 sm:p-6">
            <form action="{{ route('alat-olahraga.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Nama Alat -->
                <div>
                    <label for="nama_alat" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                        Nama Alat Olahraga <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <input type="text"
                           name="nama_alat"
                           id="nama_alat"
                           @error('nama_alat') aria-invalid="true" aria-describedby="nama_alat-error" @enderror
                           class="w-full h-10 px-3 rounded-lg bg-[#F8FAFC] border @error('nama_alat') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-sm text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150"
                           placeholder="Contoh: Raket Badminton Yonex Nanoray"
                           value="{{ old('nama_alat') }}"
                           required>
                    @error('nama_alat')
                        <p id="nama_alat-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Kategori -->
                    <div>
                        <label for="kategori" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                            Kategori Peralatan <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <input type="text"
                               name="kategori"
                               id="kategori"
                               list="kategori-list"
                               @error('kategori') aria-invalid="true" aria-describedby="kategori-error" @enderror
                               class="w-full h-10 px-3 rounded-lg bg-[#F8FAFC] border @error('kategori') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-sm text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150"
                               placeholder="Pilih atau ketik kategori..."
                               value="{{ old('kategori') }}"
                               required>
                        <datalist id="kategori-list">
                            <option value="Bulu Tangkis">
                            <option value="Sepak Bola & Futsal">
                            <option value="Bola Basket">
                            <option value="Tenis Lapangan">
                            <option value="Fitness & Gym">
                            <option value="Renang">
                        </datalist>
                        @error('kategori')
                            <p id="kategori-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                                <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Kondisi -->
                    <div>
                        <label for="kondisi" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                            Kondisi Fisik Alat <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <select name="kondisi"
                                    id="kondisi"
                                    @error('kondisi') aria-invalid="true" aria-describedby="kondisi-error" @enderror
                                    class="w-full h-10 pl-3 pr-8 rounded-lg bg-[#F8FAFC] border @error('kondisi') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-sm text-[#1E293B] appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150"
                                    required>
                                <option value="" disabled {{ old('kondisi') ? '' : 'selected' }}>Pilih Kondisi Alat</option>
                                <option value="Baru" {{ old('kondisi') == 'Baru' ? 'selected' : '' }}>Baru</option>
                                <option value="Sangat Baik" {{ old('kondisi') == 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
                                <option value="Baik" {{ old('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Cukup" {{ old('kondisi') == 'Cukup' ? 'selected' : '' }}>Cukup</option>
                                <option value="Perlu Perbaikan" {{ old('kondisi') == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                            </select>
                            <span class="material-symbols-outlined text-base absolute right-2.5 top-2.5 pointer-events-none text-slate-400" aria-hidden="true">expand_more</span>
                        </div>
                        @error('kondisi')
                            <p id="kondisi-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                                <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Tarif Sewa -->
                    <div>
                        <label for="tarif_sewa" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                            Tarif Sewa (Per Hari) <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs text-slate-500 font-bold">
                                Rp
                            </span>
                            <input type="number"
                                   name="tarif_sewa"
                                   id="tarif_sewa"
                                   min="0"
                                   step="500"
                                   @error('tarif_sewa') aria-invalid="true" aria-describedby="tarif_sewa-error" @enderror
                                   class="w-full h-10 pl-9 pr-14 rounded-lg bg-[#F8FAFC] border @error('tarif_sewa') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-sm text-[#1E293B] font-mono tabular-nums placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150"
                                   placeholder="25000"
                                   value="{{ old('tarif_sewa') }}"
                                   required>
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-xs text-[#475569]">
                                / hari
                            </span>
                        </div>
                        @error('tarif_sewa')
                            <p id="tarif_sewa-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                                <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Jumlah Stok -->
                    <div>
                        <label for="stok" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                            Jumlah Stok Unit <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <input type="number"
                                   name="stok"
                                   id="stok"
                                   min="0"
                                   @error('stok') aria-invalid="true" aria-describedby="stok-error" @enderror
                                   class="w-full h-10 px-3 pr-14 rounded-lg bg-[#F8FAFC] border @error('stok') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-sm text-[#1E293B] font-mono tabular-nums placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150"
                                   placeholder="10"
                                   value="{{ old('stok') }}"
                                   required>
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-xs text-[#475569]">
                                Unit
                            </span>
                        </div>
                        @error('stok')
                            <p id="stok-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                                <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Foto Produk (Upload Gambar) -->
                <div>
                    <label for="gambar" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                        Foto Alat Olahraga <span class="text-[#475569] font-normal">(Opsional)</span>
                    </label>
                    <input type="file"
                           name="gambar"
                           id="gambar"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           @error('gambar') aria-invalid="true" aria-describedby="gambar-error" @enderror
                           class="w-full text-xs text-[#1E293B] file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#007F4B] hover:file:bg-emerald-100 border border-[#E2E8F0] rounded-lg bg-[#F8FAFC] focus:outline-none focus:ring-2 focus:ring-[#009B5D] cursor-pointer transition-colors duration-150">
                    <p class="text-[11px] text-[#475569] mt-1">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.</p>
                    @error('gambar')
                        <p id="gambar-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Action Buttons: Emerald Green #009B5D -->
                <div class="pt-5 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
                    <a href="{{ route('alat-olahraga.index') }}"
                       class="inline-flex items-center min-h-9 px-4 py-2 rounded-lg border border-[#E2E8F0] text-[#475569] hover:bg-slate-50 font-semibold text-xs transition-colors duration-150">
                        Batal
                    </a>
                    <button type="submit"
                            class="min-h-9 px-5 py-2 rounded-lg bg-[#007F4B] hover:bg-[#00663C] text-white font-bold text-xs shadow-sm transition-colors duration-150 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">save</span>
                        <span>Simpan Data Alat</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
