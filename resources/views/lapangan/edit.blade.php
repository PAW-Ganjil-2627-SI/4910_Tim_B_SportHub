@extends('layouts.app')
@section('title', 'Edit Lapangan - SportHub')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-[#1E293B] mb-2">Edit Data Lapangan</h1>
        <p class="text-sm text-[#475569]">Perbarui informasi lapangan olahraga yang sudah terdaftar.</p>
    </div>
    <div class="bg-white p-5 sm:p-7 border border-[#E2E8F0] rounded-xl shadow-sm">
        <form action="{{ route('lapangan.update', $lapangan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-5">
                <label class="block mb-2 text-[#1E293B] text-xs font-bold">Nama Lapangan</label>
                <input type="text" name="nama_lapangan" value="{{ $lapangan->nama_lapangan }}" class="w-full px-3.5 py-3 border border-[#E2E8F0] rounded-lg bg-white text-[#1E293B] text-xs focus:outline-none focus:border-[#009B5D] focus:ring-2 focus:ring-[#009B5D]/20" required>
            </div>
            <div class="mb-5">
                <label class="block mb-2 text-[#1E293B] text-xs font-bold">Jenis Olahraga</label>
                <select name="jenis_olahraga" class="w-full px-3.5 py-3 border border-[#E2E8F0] rounded-lg bg-white text-[#1E293B] text-xs focus:outline-none focus:border-[#009B5D] focus:ring-2 focus:ring-[#009B5D]/20" required>
                    <option value="Futsal" {{ $lapangan->jenis_olahraga == 'Futsal' ? 'selected' : '' }}>Futsal</option>
                    <option value="Basket" {{ $lapangan->jenis_olahraga == 'Basket' ? 'selected' : '' }}>Basket</option>
                    <option value="Badminton" {{ $lapangan->jenis_olahraga == 'Badminton' ? 'selected' : '' }}>Badminton</option>
                    <option value="Voli" {{ $lapangan->jenis_olahraga == 'Voli' ? 'selected' : '' }}>Voli</option>
                </select>
            </div>
            <div class="mb-5">
                <label class="block mb-2 text-[#1E293B] text-xs font-bold">Jenis Lantai</label>
                <select name="jenis_lantai" class="w-full px-3.5 py-3 border border-[#E2E8F0] rounded-lg bg-white text-[#1E293B] text-xs focus:outline-none focus:border-[#009B5D] focus:ring-2 focus:ring-[#009B5D]/20" required>
                    <option value="Vinyl" {{ $lapangan->jenis_lantai == 'Vinyl' ? 'selected' : '' }}>Vinyl</option>
                    <option value="Rumput Sintetis" {{ $lapangan->jenis_lantai == 'Rumput Sintetis' ? 'selected' : '' }}>Rumput Sintetis</option>
                    <option value="Semen" {{ $lapangan->jenis_lantai == 'Semen' ? 'selected' : '' }}>Semen</option>
                    <option value="Kayu" {{ $lapangan->jenis_lantai == 'Kayu' ? 'selected' : '' }}>Kayu</option>
                </select>
            </div>
            <div class="mb-5">
                <label class="block mb-2 text-[#1E293B] text-xs font-bold">Ukuran</label>
                <input type="text" name="ukuran" value="{{ $lapangan->ukuran }}" class="w-full px-3.5 py-3 border border-[#E2E8F0] rounded-lg bg-white text-[#1E293B] text-xs focus:outline-none focus:border-[#009B5D] focus:ring-2 focus:ring-[#009B5D]/20" required>
            </div>
            <div class="mb-5">
                <label class="block mb-2 text-[#1E293B] text-xs font-bold">Status Fisik</label>
                <select name="status_fisik" class="w-full px-3.5 py-3 border border-[#E2E8F0] rounded-lg bg-white text-[#1E293B] text-xs focus:outline-none focus:border-[#009B5D] focus:ring-2 focus:ring-[#009B5D]/20" required>
                    <option value="Baik" {{ $lapangan->status_fisik == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Perlu Perbaikan" {{ $lapangan->status_fisik == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                    <option value="Rusak" {{ $lapangan->status_fisik == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 mt-7 pt-5 border-t border-[#E2E8F0]">
                <button type="submit" class="bg-[#009B5D] hover:bg-[#007F4B] text-white px-5 py-3 rounded-lg font-bold text-xs cursor-pointer text-center transition-colors duration-150">Simpan Perubahan</button>
                <a href="{{ route('lapangan.index') }}" class="bg-[#E6F2F8] hover:bg-slate-200 text-[#0C2340] px-5 py-3 rounded-lg font-bold text-xs text-center transition-colors duration-150">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
