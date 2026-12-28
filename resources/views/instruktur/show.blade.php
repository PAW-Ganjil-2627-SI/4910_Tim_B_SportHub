@extends('layouts.app')

@section('title', 'Detail Profil: ' . $instruktur->nama . ' | SportHub')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb & Back Link -->
    <div class="flex items-center justify-between mb-5">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#475569]">
            <a href="{{ route('instruktur.index') }}" class="hover:text-[#007F4B] transition-colors duration-150">Direktori Instruktur</a>
            <span aria-hidden="true">/</span>
            <span class="text-[#1E293B] font-semibold" aria-current="page">Detail Profil Pelatih</span>
        </nav>
        <a href="{{ route('instruktur.index') }}"
           class="inline-flex items-center gap-1 min-h-9 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-[#475569] hover:text-[#1E293B] border border-[#E2E8F0] text-xs font-semibold shadow-sm transition-colors duration-150">
            <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Direktori</span>
        </a>
    </div>

    @php
        $isAdmin = auth()->check() && (auth()->user()->role === 'admin' || (method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin()));
        $trimmed = trim((string) $instruktur->nama);
        $withoutCoach = trim((string) preg_replace('/^coach\s+/i', '', $trimmed));
        $initial = mb_strtoupper(mb_substr($withoutCoach !== '' ? $withoutCoach : ($trimmed !== '' ? $trimmed : 'I'), 0, 1));

        $sportColor = match($instruktur->cabang) {
            'Futsal' => 'bg-emerald-500/20 text-[#80fab2] border-emerald-400/30',
            'Badminton' => 'bg-sky-500/20 text-sky-200 border-sky-400/30',
            'Basket' => 'bg-amber-500/20 text-amber-200 border-amber-400/30',
            'Voli' => 'bg-purple-500/20 text-purple-200 border-purple-400/30',
            'Tenis' => 'bg-lime-500/20 text-lime-200 border-lime-400/30',
            'Renang' => 'bg-cyan-500/20 text-cyan-200 border-cyan-400/30',
            default => 'bg-white/10 text-slate-200 border-white/20',
        };
    @endphp

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <!-- Header Profil (Deep Navy) -->
        <div class="surface-dark bg-[#0C2340] p-5 sm:p-6 text-white">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-lg bg-[#007F4B] text-white font-extrabold text-lg flex items-center justify-center shrink-0 border border-white/20" aria-hidden="true">
                        {{ $initial }}
                    </div>
                    <div>
                        <p class="text-xs text-slate-300 flex items-center gap-2">
                            <span>Lisensi:</span>
                            <code class="font-mono text-xs font-semibold px-2 py-0.5 rounded bg-white/10 text-[#80fab2] border border-white/20">
                                {{ $instruktur->lisensi }}
                            </code>
                        </p>
                        <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight mt-0.5">{{ $instruktur->nama }}</h1>
                    </div>
                </div>

                <div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold border {{ $sportColor }}">
                        {{ $instruktur->cabang }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Detail Data Grid -->
        <div class="p-5 sm:p-6 space-y-5">
            <h2 class="text-sm font-bold text-[#0C2340] border-b border-[#E2E8F0] pb-2">
                Informasi Profil &amp; Kontak Pelatih
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-xs font-semibold text-[#475569] block mb-1">Nama Lengkap Instruktur</span>
                    <p class="text-sm font-bold text-[#0C2340]">{{ $instruktur->nama }}</p>
                </div>

                <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-xs font-semibold text-[#475569] block mb-1">Nomor Sertifikasi / Lisensi</span>
                    <p class="text-sm font-mono font-bold text-[#0C2340]">{{ $instruktur->lisensi }}</p>
                </div>

                <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-xs font-semibold text-[#475569] block mb-1">Keahlian Cabang Olahraga</span>
                    <p class="text-sm font-bold text-[#0C2340]">{{ $instruktur->cabang }}</p>
                </div>

                <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-xs font-semibold text-[#475569] block mb-1">Kontak Telepon / WhatsApp</span>
                    <p class="text-sm font-mono tabular-nums font-bold text-[#0C2340]">{{ $instruktur->telepon }}</p>
                </div>

                <div class="sm:col-span-2 p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-xs font-semibold text-[#475569] block mb-1">Terdaftar di SportHub</span>
                    <p class="text-sm font-mono tabular-nums font-semibold text-[#0C2340]">
                        {{ $instruktur->created_at ? $instruktur->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' : '-' }}
                    </p>
                </div>
            </div>

            <!-- Footer Action Buttons -->
            <div class="pt-4 border-t border-[#E2E8F0] flex flex-col sm:flex-row items-center justify-between gap-3">
                <a href="{{ route('instruktur.index') }}"
                   class="inline-flex items-center gap-1 min-h-9 px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[#475569] hover:bg-slate-50 font-semibold text-xs transition-colors duration-150 w-full sm:w-auto justify-center">
                    <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Direktori</span>
                </a>

                @if ($isAdmin)
                    <div class="w-full sm:w-auto flex items-center gap-2 justify-end">
                        <a href="{{ route('instruktur.edit', $instruktur) }}"
                           class="inline-flex items-center gap-1 min-h-9 px-3.5 py-2 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 font-semibold text-xs transition-colors duration-150 border border-amber-200">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">edit</span>
                            <span>Edit Instruktur</span>
                        </a>

                        <form action="{{ route('instruktur.destroy', $instruktur) }}"
                              method="POST"
                              class="inline m-0"
                              data-confirm="Apakah Anda yakin ingin menghapus data instruktur &quot;{{ $instruktur->nama }}&quot;?"
                              onsubmit="return confirm(this.dataset.confirm);">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1 min-h-9 px-3.5 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-xs transition-colors duration-150 border border-red-200 cursor-pointer">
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
