@extends('layouts.app')

@section('title', 'Masuk ke Sistem | SportHub')

@section('content')
<div class="w-full bg-[#E6F2F8] py-10 sm:py-14 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="max-w-md w-full">
        <!-- Main Login Card -->
        <div class="bg-white rounded-xl shadow-sm border border-[#E2E8F0] overflow-hidden">
            <!-- Card Header -->
            <div class="bg-[#0C2340] text-white p-6 text-center">
                <div class="w-12 h-12 rounded-lg bg-[#009B5D] flex items-center justify-center text-white mx-auto mb-3 shadow-sm" aria-hidden="true">
                    <span class="material-symbols-outlined text-2xl">stadium</span>
                </div>
                <h1 class="text-xl font-extrabold text-white tracking-tight">SportHub</h1>
            </div>

            <!-- Card Body -->
            <div class="p-6 sm:p-8">
                <div class="mb-5 text-center">
                    <h2 class="text-lg font-bold text-[#1E293B]">Portal Operasional Venue &amp; Rental</h2>
                    <p class="text-sm sm:text-xs text-[#475569] mt-1">
                        Masuk untuk mengelola lapangan, peralatan olahraga, anggota, dan jadwal instruktur.
                    </p>
                </div>

                <!-- Global Non-Field Error Alert -->
                @if ($errors->any() && !$errors->hasAny(['email', 'password']))
                    <div class="mb-5 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-semibold flex items-start gap-2" role="alert">
                        <span class="material-symbols-outlined text-base shrink-0 text-red-700" aria-hidden="true">error</span>
                        <div class="flex-1">
                            {{ $errors->first() }}
                        </div>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#1E293B] mb-1.5">
                            Alamat Email <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#475569]">
                                <span class="material-symbols-outlined text-base" aria-hidden="true">mail</span>
                            </div>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   autocomplete="email"
                                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                   class="w-full h-11 pl-9 pr-3 rounded-lg bg-[#F8FAFC] border @error('email') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-base sm:text-sm text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition-colors duration-150"
                                   placeholder="pengelola@venue.id"
                                   value="{{ old('email') }}"
                                   required>
                        </div>
                        @error('email')
                            <p id="email-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium" role="alert">
                                <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-[#1E293B] mb-1.5">
                            Kata Sandi <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#475569]">
                                <span class="material-symbols-outlined text-base" aria-hidden="true">lock</span>
                            </div>
                            <input type="password"
                                   name="password"
                                   id="password"
                                   autocomplete="current-password"
                                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                   class="w-full h-11 pl-9 pr-12 rounded-lg bg-[#F8FAFC] border @error('password') border-red-400 ring-1 ring-red-400 @else border-[#E2E8F0] @enderror text-base sm:text-sm text-[#1E293B] placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#009B5D] focus:border-transparent transition-colors duration-150"
                                   placeholder="••••••••"
                                   required>
                            <button type="button"
                                    id="togglePasswordBtn"
                                    onclick="togglePasswordVisibility()"
                                    aria-label="Tampilkan kata sandi"
                                    aria-pressed="false"
                                    aria-controls="password"
                                    class="absolute inset-y-0 right-0 min-w-11 px-3 flex items-center justify-center text-[#475569] hover:text-[#1E293B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#009B5D] transition-colors duration-150 rounded-r-lg"
                                    title="Tampilkan kata sandi">
                                <span class="material-symbols-outlined text-base" id="passwordIcon" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="text-xs text-red-600 mt-1 flex items-center gap-1 font-medium" role="alert">
                                <span class="material-symbols-outlined text-sm" aria-hidden="true">cancel</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="pt-1">
                        <label for="remember" class="inline-flex items-center gap-2.5 min-h-11 py-1 cursor-pointer">
                            <input type="checkbox"
                                   name="remember"
                                   id="remember"
                                   {{ old('remember') ? 'checked' : '' }}
                                   class="w-4 h-4 rounded border-slate-300 text-[#009B5D] accent-[#009B5D] focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-[#009B5D]">
                            <span class="text-sm sm:text-xs text-[#475569] font-medium select-none">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full h-11 mt-2 rounded-lg bg-[#009B5D] hover:bg-[#007F4B] text-white font-bold text-sm shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-[#0C2340] transition-colors duration-150 flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">login</span>
                        <span>Masuk ke Dasbor Venue</span>
                    </button>
                </form>

                <!-- Demo Accounts Information -->
                <div class="mt-6 pt-5 border-t border-[#E2E8F0]">
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <span class="material-symbols-outlined text-base text-[#009B5D]" aria-hidden="true">key</span>
                        <h3 class="text-sm sm:text-xs font-bold text-[#0C2340]">Akun Demo Pengujian</h3>
                    </div>
                    <p id="demoFillStatus" class="sr-only" aria-live="polite"></p>
                    <div class="divide-y divide-[#E2E8F0] text-xs text-[#1E293B] font-mono">
                        <div class="flex items-center justify-between py-2.5 gap-2">
                            <div>
                                <div class="font-bold text-[#007F4B]">admin@gmail.com</div>
                                <div class="text-xs text-[#475569]">Sandi: admin123 <span class="font-sans">(Pengelola Venue)</span></div>
                            </div>
                            <button type="button"
                                    onclick="fillCredentials('admin@gmail.com', 'admin123')"
                                    aria-label="Isi kredensial pengelola venue"
                                    class="min-h-11 sm:min-h-9 px-3.5 py-1.5 rounded-md bg-emerald-50 hover:bg-emerald-100 text-[#007F4B] font-sans font-bold text-xs border border-emerald-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#009B5D] transition-colors duration-150 shrink-0">
                                Pakai
                            </button>
                        </div>
                        <div class="flex items-center justify-between pt-2.5 gap-2">
                            <div>
                                <div class="font-bold text-[#0C2340]">user@gmail.com</div>
                                <div class="text-xs text-[#475569]">Sandi: user123 <span class="font-sans">(Penyewa / Member)</span></div>
                            </div>
                            <button type="button"
                                    onclick="fillCredentials('user@gmail.com', 'user123')"
                                    aria-label="Isi kredensial penyewa"
                                    class="min-h-11 sm:min-h-9 px-3.5 py-1.5 rounded-md bg-slate-100 hover:bg-slate-200 text-[#475569] font-sans font-bold text-xs border border-[#E2E8F0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#009B5D] transition-colors duration-150 shrink-0">
                                Pakai
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('password');
        const icon = document.getElementById('passwordIcon');
        const btn = document.getElementById('togglePasswordBtn');
        if (!input || !icon || !btn) {
            return;
        }
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
            btn.setAttribute('aria-pressed', 'true');
            btn.setAttribute('aria-label', 'Sembunyikan kata sandi');
            btn.setAttribute('title', 'Sembunyikan kata sandi');
        } else {
            input.type = 'password';
            icon.textContent = 'visibility';
            btn.setAttribute('aria-pressed', 'false');
            btn.setAttribute('aria-label', 'Tampilkan kata sandi');
            btn.setAttribute('title', 'Tampilkan kata sandi');
        }
    }

    function fillCredentials(email, password) {
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const status = document.getElementById('demoFillStatus');
        if (emailInput) {
            emailInput.value = email;
            emailInput.dispatchEvent(new Event('input', { bubbles: true }));
        }
        if (passwordInput) {
            passwordInput.value = password;
            passwordInput.dispatchEvent(new Event('input', { bubbles: true }));
        }
        if (status) {
            status.textContent = 'Kredensial demo ' + email + ' telah diisikan ke formulir.';
        }
    }
</script>
@endsection
