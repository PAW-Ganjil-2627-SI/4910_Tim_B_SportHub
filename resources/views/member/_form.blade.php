@php $member = $member ?? null; @endphp

<div class="space-y-4">
    <!-- Input Nama Lengkap -->
    <div>
        <label for="nama" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
            Nama Lengkap Pelanggan <span class="text-red-600" aria-hidden="true">*</span>
        </label>
        <input type="text"
               id="nama"
               name="nama"
               value="{{ old('nama', $member?->nama) }}"
               placeholder="Contoh: Budi Santoso"
               required
               @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror
               class="w-full h-10 px-3 text-sm bg-[#F8FAFC] border @error('nama') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror rounded-lg text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150">
        @error('nama')
            <p id="nama-error" class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <!-- Grid 2 Kolom: Email & Nomor Telepon -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="email" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                Alamat Email <span class="text-red-600" aria-hidden="true">*</span>
            </label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email', $member?->email) }}"
                   placeholder="budi@example.com"
                   required
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                   class="w-full h-10 px-3 text-sm bg-[#F8FAFC] border @error('email') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror rounded-lg text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150">
            @error('email')
                <p id="email-error" class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="telepon" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
                Nomor Telepon / WhatsApp <span class="text-red-600" aria-hidden="true">*</span>
            </label>
            <input type="tel"
                   id="telepon"
                   name="telepon"
                   value="{{ old('telepon', $member?->telepon) }}"
                   placeholder="08123456789"
                   required
                   @error('telepon') aria-invalid="true" aria-describedby="telepon-error" @enderror
                   class="w-full h-10 px-3 text-sm font-mono bg-[#F8FAFC] border @error('telepon') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror rounded-lg text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150">
            @error('telepon')
                <p id="telepon-error" class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Input Level Member -->
    <div>
        <label for="level_member" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
            Tingkatan Membership <span class="text-red-600" aria-hidden="true">*</span>
        </label>
        <div class="relative">
            <select id="level_member"
                    name="level_member"
                    required
                    @error('level_member') aria-invalid="true" aria-describedby="level_member-error" @enderror
                    class="w-full h-10 pl-3 pr-8 text-sm bg-[#F8FAFC] border @error('level_member') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror rounded-lg text-[#1E293B] appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150 cursor-pointer">
                <option value="">Pilih Tingkatan Membership...</option>
                @foreach (\App\Models\Member::LEVEL as $level)
                    <option value="{{ $level }}" @selected(old('level_member', $member?->level_member) === $level)>
                        {{ $level }} Member
                    </option>
                @endforeach
            </select>
            <span class="material-symbols-outlined text-base absolute right-2.5 top-2.5 pointer-events-none text-[#475569]" aria-hidden="true">expand_more</span>
        </div>
        @error('level_member')
            <p id="level_member-error" class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <!-- Input Alamat Domisili -->
    <div>
        <label for="alamat" class="block text-xs font-semibold text-[#1E293B] mb-1.5">
            Alamat Domisili Lengkap <span class="text-red-600" aria-hidden="true">*</span>
        </label>
        <textarea id="alamat"
                  name="alamat"
                  rows="3"
                  placeholder="Masukkan jalan, nomor rumah, kelurahan/kecamatan, dan kota domisili..."
                  required
                  @error('alamat') aria-invalid="true" aria-describedby="alamat-error" @enderror
                  class="w-full px-3 py-2.5 text-sm bg-[#F8FAFC] border @error('alamat') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror rounded-lg text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] transition-colors duration-150">{{ old('alamat', $member?->alamat) }}</textarea>
        @error('alamat')
            <p id="alamat-error" class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
        @enderror
    </div>
</div>
