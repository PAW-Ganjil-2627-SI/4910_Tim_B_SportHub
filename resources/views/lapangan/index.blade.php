@extends('layouts.app')
@section('title', 'Lapangan & Area - SportHub')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col gap-6">
    <div class="bg-gradient-to-r from-[#65C14A] to-[#39A845] text-white p-6 sm:p-7 rounded-xl shadow-sm">
        <h1 class="text-2xl font-extrabold tracking-tight mb-2">Manajemen Lapangan & Area</h1>
        <p class="text-white/90 text-sm">Kelola data dan kondisi fasilitas olahraga SportHub.</p>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-5">
            <div class="bg-white text-[#1E293B] p-4 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs text-[#64748B] font-semibold mb-1.5">Total Lapangan</p>
                <h2 class="text-2xl font-extrabold font-mono tabular-nums">{{ $lapangans->count() }}</h2>
            </div>
            <div class="bg-white text-[#1E293B] p-4 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs text-[#64748B] font-semibold mb-1.5">Kondisi Baik</p>
                <h2 class="text-2xl font-extrabold font-mono tabular-nums text-[#009B5D]">{{ $lapangans->where('status_fisik','Baik')->count() }}</h2>
            </div>
            <div class="bg-white text-[#1E293B] p-4 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs text-[#64748B] font-semibold mb-1.5">Perlu Perbaikan</p>
                <h2 class="text-2xl font-extrabold font-mono tabular-nums text-amber-600">{{ $lapangans->where('status_fisik','Perlu Perbaikan')->count() }}</h2>
            </div>
            <div class="bg-white text-[#1E293B] p-4 rounded-xl border border-[#E2E8F0] shadow-sm">
                <p class="text-xs text-[#64748B] font-semibold mb-1.5">Kondisi Rusak</p>
                <h2 class="text-2xl font-extrabold font-mono tabular-nums text-red-600">{{ $lapangans->where('status_fisik','Rusak')->count() }}</h2>
            </div>
        </div>
    </div>

    <div class="bg-[#E6F2F8] border border-[#E2E8F0] rounded-xl p-4 sm:p-5 flex flex-wrap items-center gap-3 shadow-sm">
        <input type="text" id="searchLapangan" class="flex-1 min-w-[180px] px-4 py-2.5 border border-[#CBD5E1] rounded-lg bg-white text-xs text-[#1E293B] focus:outline-none focus:ring-2 focus:ring-[#009B5D]" placeholder="Cari nama lapangan...">
        <select id="filterStatus" class="px-4 py-2.5 border border-[#CBD5E1] rounded-lg bg-white text-xs font-semibold text-[#1E293B] focus:outline-none focus:ring-2 focus:ring-[#009B5D]">
            <option value="">Semua Status</option>
            <option>Baik</option>
            <option>Perlu Perbaikan</option>
            <option>Rusak</option>
        </select>
        @if(auth()->user()?->role == 'admin')
            <a href="{{ route('lapangan.create') }}" class="px-4 py-2.5 rounded-lg bg-[#009B5D] hover:bg-[#007F4B] text-white text-xs font-bold shadow-sm transition-colors duration-150">+ Tambah Lapangan</a>
        @endif
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="text-base font-extrabold text-[#1E293B]">Daftar Data Lapangan</h2>
            <div class="flex items-center gap-2">
                <button type="button" class="px-4 py-2 rounded-lg text-xs font-bold bg-[#009B5D] text-white transition-colors duration-150" id="btnGrid" onclick="ubahTampilan('grid')">Grid Kartu</button>
                <button type="button" class="px-4 py-2 rounded-lg text-xs font-bold bg-[#E2E8F0] text-[#334155] transition-colors duration-150" id="btnTable" onclick="ubahTampilan('table')">Tabel Modern</button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="gridLapangan">
            @forelse($lapangans as $lapangan)
                <div class="lapangan-item border border-[#E2E8F0] rounded-xl p-4 bg-white shadow-sm flex flex-col justify-between gap-3" data-status="{{ $lapangan->status_fisik }}">
                    <div class="flex flex-col gap-1.5">
                        <h3 class="text-sm font-bold text-[#1E293B] mb-1">{{ $lapangan->nama_lapangan }}</h3>
                        <p class="text-xs text-[#475569]">Olahraga: <span class="font-semibold text-[#1E293B]">{{ $lapangan->jenis_olahraga }}</span></p>
                        <p class="text-xs text-[#475569]">Jenis Lantai: <span class="font-semibold text-[#1E293B]">{{ $lapangan->jenis_lantai }}</span></p>
                        <p class="text-xs text-[#475569]">Ukuran: <span class="font-semibold text-[#1E293B]">{{ $lapangan->ukuran }}</span></p>
                        <p class="text-xs text-[#475569] mt-1">
                            Status:
                            <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-bold {{ $lapangan->status_fisik == 'Baik' ? 'bg-emerald-100 text-emerald-700' : ($lapangan->status_fisik == 'Perlu Perbaikan' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                {{ $lapangan->status_fisik }}
                            </span>
                        </p>
                    </div>
                    @if(auth()->user()?->role == 'admin')
                        <div class="flex items-center gap-3 pt-2 border-t border-[#F1F5F9]">
                            <a href="{{ route('lapangan.edit',$lapangan->id) }}" class="text-xs text-[#009B5D] hover:text-[#007F4B] font-bold">Edit</a>
                            <form action="{{ route('lapangan.destroy',$lapangan->id) }}" method="POST" class="inline m-0" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-2.5 py-1 rounded-md text-xs font-semibold cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-xs text-[#475569]">Belum ada data lapangan.</p>
            @endforelse
        </div>

        <div class="overflow-x-auto hidden" id="tableLapangan">
            <table class="w-full text-left border-collapse min-w-[650px]">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#475569] text-xs font-bold">
                        <th class="p-3">Nama Lapangan</th>
                        <th class="p-3">Jenis Olahraga</th>
                        <th class="p-3">Jenis Lantai</th>
                        <th class="p-3">Ukuran</th>
                        <th class="p-3">Status Fisik</th>
                        @if(auth()->user()?->role == 'admin')
                        <th class="p-3">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-xs text-[#1E293B]">
                    @forelse($lapangans as $lapangan)
                        <tr class="lapangan-item hover:bg-slate-50" data-status="{{ $lapangan->status_fisik }}">
                            <td class="p-3 font-semibold">{{ $lapangan->nama_lapangan }}</td>
                            <td class="p-3">{{ $lapangan->jenis_olahraga }}</td>
                            <td class="p-3">{{ $lapangan->jenis_lantai }}</td>
                            <td class="p-3">{{ $lapangan->ukuran }}</td>
                            <td class="p-3">
                                <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-bold {{ $lapangan->status_fisik == 'Baik' ? 'bg-emerald-100 text-emerald-700' : ($lapangan->status_fisik == 'Perlu Perbaikan' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $lapangan->status_fisik }}
                                </span>
                            </td>
                            @if(auth()->user()?->role == 'admin')
                                <td class="p-3">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('lapangan.edit',$lapangan->id) }}" class="text-[#009B5D] hover:text-[#007F4B] font-bold">Edit</a>
                                        <form action="{{ route('lapangan.destroy',$lapangan->id) }}" method="POST" class="inline m-0" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-2.5 py-1 rounded-md text-xs font-semibold cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()?->role == 'admin' ? 6 : 5 }}" class="p-4 text-center text-[#475569]">Belum ada data lapangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    function ubahTampilan(tampilan) {
        const grid = document.getElementById('gridLapangan');
        const table = document.getElementById('tableLapangan');
        const btnGrid = document.getElementById('btnGrid');
        const btnTable = document.getElementById('btnTable');

        if (tampilan === 'grid') {
            grid.classList.remove('hidden');
            table.classList.add('hidden');
            btnGrid.className = 'px-4 py-2 rounded-lg text-xs font-bold bg-[#009B5D] text-white transition-colors duration-150';
            btnTable.className = 'px-4 py-2 rounded-lg text-xs font-bold bg-[#E2E8F0] text-[#334155] transition-colors duration-150';
        } else {
            grid.classList.add('hidden');
            table.classList.remove('hidden');
            btnTable.className = 'px-4 py-2 rounded-lg text-xs font-bold bg-[#009B5D] text-white transition-colors duration-150';
            btnGrid.className = 'px-4 py-2 rounded-lg text-xs font-bold bg-[#E2E8F0] text-[#334155] transition-colors duration-150';
        }
    }
    function filterLapangan() {
        let keyword = document.getElementById('searchLapangan').value.toLowerCase();
        let status = document.getElementById('filterStatus').value;
        document.querySelectorAll('.lapangan-item').forEach(item => {
            let cocokNama = item.innerText.toLowerCase().includes(keyword);
            let cocokStatus = status == '' || item.dataset.status == status;
            item.style.display = cocokNama && cocokStatus ? '' : 'none';
        });
    }
    document.getElementById('searchLapangan').addEventListener('input', filterLapangan);
    document.getElementById('filterStatus').addEventListener('change', filterLapangan);
</script>
@endsection
