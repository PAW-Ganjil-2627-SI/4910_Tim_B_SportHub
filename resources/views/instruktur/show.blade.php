@extends('layouts.app')

@section('title', 'Detail Profil: ' . $instruktur->nama . ' | SportHub')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-[#475569]">
        <a href="{{ route('instruktur.index') }}" class="hover:text-[#009B5D] transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            <span>Direktori Instruktur</span>
        </a>
        <span>/</span>
        <span class="text-[#1E293B] font-semibold">Detail Profil Pelatih</span>
    </nav>

    @php
        $statusText = ($instruktur->id % 3 == 0) ? 'Sesi Aktif' : (($instruktur->id % 5 == 0) ? 'Cuti / Off' : 'Tersedia');
        $statusClass = ($statusText === 'Tersedia')
            ? 'bg-emerald-50 text-[#007F4B] border-emerald-200'
            : (($statusText === 'Sesi Aktif') ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-slate-100 text-[#475569] border-slate-200');

        $sportColor = match($instruktur->cabang) {
            'Futsal' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'Badminton' => 'bg-sky-100 text-sky-800 border-sky-300',
            'Basket' => 'bg-amber-100 text-amber-800 border-amber-300',
            'Voli' => 'bg-purple-100 text-purple-800 border-purple-300',
            'Tenis' => 'bg-lime-100 text-lime-800 border-lime-300',
            'Renang' => 'bg-cyan-100 text-cyan-800 border-cyan-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
    @endphp

    <!-- Card Putih Profil (rounded-xl border border-[#E2E8F0] shadow-sm) -->
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        
        <!-- Header Banner Profil (Deep Navy) -->
        <div class="bg-[#0C2340] p-6 sm:p-8 text-white relative">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-xl bg-[#009B5D] text-white font-extrabold text-2xl flex items-center justify-center shadow-md uppercase">
                        {{ strtoupper(substr($instruktur->nama, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">{{ $instruktur->nama }}</h1>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusClass }}">
                                {{ $statusText }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-300 mt-1 flex items-center gap-2">
                            <span>Sertifikasi Lisensi:</span>
                            <code class="font-mono text-xs font-semibold px-2 py-0.5 rounded bg-white/10 text-emerald-300 border border-white/20">
                                {{ $instruktur->lisensi }}
                            </code>
                        </p>
                    </div>
                </div>

                <div class="sm:text-right">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400 block">Keahlian Cabang</span>
                    <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-bold border {{ $sportColor }}">
                        {{ $instruktur->cabang }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Detail Data Grid -->
        <div class="p-6 sm:p-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <!-- Item 1: Nama Lengkap -->
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#009B5D] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-lg">badge</span>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">
                            Nama Lengkap Instruktur
                        </span>
                        <p class="text-sm font-extrabold text-[#1E293B] mt-0.5">
                            {{ $instruktur->nama }}
                        </p>
                    </div>
                </div>

                <!-- Item 2: Nomor Lisensi -->
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#009B5D] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-lg">verified</span>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">
                            Nomor Sertifikasi / Lisensi
                        </span>
                        <p class="text-sm font-mono font-bold text-[#0C2340] mt-0.5">
                            {{ $instruktur->lisensi }}
                        </p>
                    </div>
                </div>

                <!-- Item 3: Cabang Olahraga -->
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#009B5D] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-lg">category</span>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">
                            Keahlian Cabang Olahraga
                        </span>
                        <p class="text-sm font-bold text-[#1E293B] mt-0.5 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#009B5D]"></span>
                            <span>{{ $instruktur->cabang }}</span>
                        </p>
                    </div>
                </div>

                <!-- Item 4: Kontak Telepon -->
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#009B5D] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-lg">call</span>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">
                            Kontak Telepon / WhatsApp
                        </span>
                        <p class="text-sm font-mono font-bold text-[#1E293B] mt-0.5">
                            {{ $instruktur->telepon }}
                        </p>
                    </div>
                </div>

                <!-- Item 5: Status Kesiapan -->
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#009B5D] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-lg">event_available</span>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">
                            Status Kesiapan Sesi
                        </span>
                        <p class="text-sm font-semibold text-[#1E293B] mt-0.5">
                            {{ $statusText === 'Tersedia' ? 'Tersedia untuk Booking Sesi Privat / Grup' : ($statusText === 'Sesi Aktif' ? 'Sedang Memimpin Sesi Latihan di Venue' : 'Sedang Mengambil Libur / Cuti Kerja') }}
                        </p>
                    </div>
                </div>

                <!-- Item 6: Waktu Terdaftar -->
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#009B5D] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-lg">calendar_today</span>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#475569] block">
                            Terdaftar di SportHub
                        </span>
                        <p class="text-sm font-medium text-[#1E293B] mt-0.5">
                            {{ $instruktur->created_at ? $instruktur->created_at->format('d M Y, H:i') : '-' }} WIB
                        </p>
                    </div>
                </div>

            </div>

            <!-- Footer Action Buttons -->
            <div class="pt-6 border-t border-[#E2E8F0] flex flex-col sm:flex-row items-center justify-between gap-3">
                <a href="{{ route('instruktur.index') }}"
                   class="w-full sm:w-auto px-4 py-2 rounded-lg border border-[#E2E8F0] text-[#475569] hover:bg-slate-50 text-xs font-semibold transition text-center flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-base">arrow_back</span>
                    <span>Kembali ke Direktori</span>
                </a>

                <!-- Admin Action Buttons (Edit & Hapus) -->
                @if (auth()->check() && (auth()->user()->role === 'admin' || (method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin())))
                    <div class="w-full sm:w-auto flex items-center gap-2 justify-end">
                        <a href="{{ route('instruktur.edit', $instruktur) }}"
                           class="flex-1 sm:flex-none px-4 py-2 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold transition border border-amber-200 flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-base">edit</span>
                            <span>Edit Instruktur</span>
                        </a>

                        <form action="{{ route('instruktur.destroy', $instruktur) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data instruktur {{ $instruktur->nama }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition border border-red-200 flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-base">delete</span>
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
