@php $member = $member ?? null; @endphp

<div class="space-y-5">
    <!-- Input Nama Lengkap -->
    <div>
        <label for="nama" class="block text-xs font-bold text-[#1E293B] mb-1.5 uppercase tracking-wider">
            Nama Lengkap Pelanggan <span class="text-rose-500">*</span>
        </label>
        <input type="text"
               id="nama"
               name="nama"
               value="{{ old('nama', $member?->nama) }}"
               placeholder="Contoh: Budi Santoso"
               required
               class="w-full px-3.5 py-2.5 text-sm bg-white border @error('nama') border-rose-400 bg-rose-50/30 @else border-[#E2E8F0] @enderror rounded-lg text-[#1E293B] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition">
        @error('nama')
            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <!-- Grid 2 Kolom: Email & Nomor Telepon -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Input Email -->
        <div>
            <label for="email" class="block text-xs font-bold text-[#1E293B] mb-1.5 uppercase tracking-wider">
                Alamat Email <span class="text-rose-500">*</span>
            </label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email', $member?->email) }}"
                   placeholder="budi@example.com"
                   required
                   class="w-full px-3.5 py-2.5 text-sm bg-white border @error('email') border-rose-400 bg-rose-50/30 @else border-[#E2E8F0] @enderror rounded-lg text-[#1E293B] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition">
            @error('email')
                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Input Nomor Telepon -->
        <div>
            <label for="telepon" class="block text-xs font-bold text-[#1E293B] mb-1.5 uppercase tracking-wider">
                Nomor Telepon / WhatsApp <span class="text-rose-500">*</span>
            </label>
            <input type="tel"
                   id="telepon"
                   name="telepon"
                   value="{{ old('telepon', $member?->telepon) }}"
                   placeholder="08123456789"
                   required
                   class="w-full px-3.5 py-2.5 text-sm bg-white border @error('telepon') border-rose-400 bg-rose-50/30 @else border-[#E2E8F0] @enderror rounded-lg text-[#1E293B] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition">
            @error('telepon')
                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Input Level Member -->
    <div>
        <label for="level_member" class="block text-xs font-bold text-[#1E293B] mb-1.5 uppercase tracking-wider">
            Tingkatan Membership <span class="text-rose-500">*</span>
        </label>
        <select id="level_member"
                name="level_member"
                required
                class="w-full px-3.5 py-2.5 text-sm bg-white border @error('level_member') border-rose-400 bg-rose-50/30 @else border-[#E2E8F0] @enderror rounded-lg text-[#1E293B] focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition cursor-pointer">
            <option value="">Pilih Tingkatan Membership...</option>
            @foreach (\App\Models\Member::LEVEL as $level)
                <option value="{{ $level }}" @selected(old('level_member', $member?->level_member) === $level)>
                    {{ $level }} Member
                </option>
            @endforeach
        </select>
        @error('level_member')
            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <!-- Input Alamat Domisili -->
    <div>
        <label for="alamat" class="block text-xs font-bold text-[#1E293B] mb-1.5 uppercase tracking-wider">
            Alamat Domisili Lengkap <span class="text-rose-500">*</span>
        </label>
        <textarea id="alamat"
                  name="alamat"
                  rows="3"
                  placeholder="Masukkan jalan, nomor rumah, kelurahan/kecamatan, dan kota domisili..."
                  required
                  class="w-full px-3.5 py-2.5 text-sm bg-white border @error('alamat') border-rose-400 bg-rose-50/30 @else border-[#E2E8F0] @enderror rounded-lg text-[#1E293B] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition">{{ old('alamat', $member?->alamat) }}</textarea>
        @error('alamat')
            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
        @enderror
    </div>
</div>
