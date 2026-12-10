{{-- Floating Draggable Bottom Sheet for Login & Register (Smartphone Only < 768px) --}}
@guest
<style>
@media (max-width: 767px) {
    .floating-auth-overlay {
        position: fixed;
        inset: 0;
        background-color: rgba(15, 23, 42, 0.58);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 70;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.32s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .floating-auth-overlay.is-open {
        opacity: 1;
        pointer-events: auto;
    }

    .floating-auth-sheet {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        max-height: 92dvh;
        background-color: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-top: 1px solid rgba(226, 232, 240, 0.85);
        border-radius: 24px 24px 0 0;
        box-shadow: 0 -14px 40px rgba(15, 23, 42, 0.28), 0 -2px 12px rgba(15, 23, 42, 0.08);
        z-index: 80;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        transform: translateY(100%);
        transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }
    .floating-auth-sheet.state-expanded {
        transform: translateY(0);
    }
    .floating-auth-sheet.state-collapsed {
        transform: translateY(56%);
    }
    .floating-auth-sheet.state-closed {
        transform: translateY(100%);
        pointer-events: none;
    }
    .floating-auth-sheet.is-dragging {
        transition: none !important;
    }

    .floating-auth-body {
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }
    .floating-auth-sheet.state-collapsed .floating-auth-body {
        overflow-y: hidden;
    }

    @if(request()->routeIs('login', 'register'))
    .auth-right-col {
        display: none !important;
    }
    @endif
}

@media (min-width: 768px) {
    .floating-auth-overlay,
    .floating-auth-sheet {
        display: none !important;
    }
}
</style>

<!-- Dark Transparent Overlay -->
<div id="floatingAuthOverlay" class="floating-auth-overlay md:hidden" aria-hidden="true"></div>

<!-- Floating White Draggable Bottom Sheet -->
<div id="floatingAuthSheet" class="floating-auth-sheet state-closed md:hidden" role="dialog" aria-modal="true" aria-label="Masuk atau Daftar SimpulTemu">
    <!-- Top Drag Handle & Close Button -->
    <div id="floatingAuthHandle" class="relative flex items-center justify-center pt-3 pb-2 px-5 cursor-grab active:cursor-grabbing select-none touch-none shrink-0 bg-transparent">
        <span class="w-11 h-1.5 rounded-full transition-colors" style="background-color: #64748B;" id="floatingAuthPill"></span>
        <button type="button" id="floatingAuthClose" class="absolute right-4 top-2.5 w-8 h-8 rounded-full bg-slate-100 hover:bg-[#FF2E3A]/10 text-slate-500 hover:text-[#FF2E3A] flex items-center justify-center transition cursor-pointer" aria-label="Tutup panel">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Scrollable Form Content -->
    <div class="floating-auth-body px-5 pb-6 pt-1">
        <!-- ================= PANE: LOGIN ================= -->
        <div id="sheetPaneLogin" class="{{ request()->routeIs('register') ? 'hidden' : '' }}">
            <div class="text-center mb-3">
                <a href="{{ route('home') }}" class="inline-block mb-1.5 focus:outline-none" aria-label="SimpulTemu Beranda">
                    <img src="{{ asset('images/logo/logo-simpultemu.png') }}" alt="SimpulTemu" class="h-7 w-auto mx-auto object-contain">
                </a>
                <h2 class="text-lg font-heading font-bold leading-tight" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">Masuk ke SimpulTemu</h2>
                <p class="mt-0.5 text-xs text-slate-500 font-sans">Buat undangan pernikahan impianmu</p>
            </div>

            <div class="mb-3">
                <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center gap-2.5 px-4 py-3 border border-slate-200 rounded-xl text-slate-700 bg-white hover:bg-slate-50 shadow-2xs transition-all duration-200 font-medium text-sm group">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span>Masuk dengan Google</span>
                </a>
            </div>

            <div class="relative my-3">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-slate-200"></div>
                </div>
                <div class="relative flex justify-center text-[10px] uppercase tracking-wider">
                    <span class="px-2.5 bg-white text-slate-400 font-medium">atau masuk dengan email</span>
                </div>
            </div>

            @if($errors->any() && request()->routeIs('login'))
                <div class="mb-3 bg-red-50 border border-red-200 text-red-600 px-3 py-2 rounded-xl text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-3">
                @csrf
                <div>
                    <label for="sheet_login_email" class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                        </span>
                        <input id="sheet_login_email" name="email" type="email" required value="{{ old('email') }}" class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#FF2E3A] focus:ring-2 focus:ring-[#FF2E3A]/20 transition-all duration-200" placeholder="nama@email.com">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="sheet_login_password" class="block text-xs font-medium text-slate-700">Password</label>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                        </span>
                        <input id="sheet_login_password" name="password" type="password" required class="w-full pl-10 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#FF2E3A] focus:ring-2 focus:ring-[#FF2E3A]/20 transition-all duration-200" placeholder="••••••••">
                        <button type="button" onclick="toggleSheetPassword('sheet_login_password', this)" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat password">
                            <svg class="w-4 h-4 eye-icon-show" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                            <svg class="w-4 h-4 eye-icon-hide hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                </div>

                <div class="pt-1">
                    <button type="submit" class="w-full py-3 px-5 rounded-xl font-semibold text-white bg-[#FF2E3A] hover:bg-[#E01E2A] active:bg-[#C71722] shadow-[0_4px_14px_rgba(255,46,58,0.25)] text-sm transition-all duration-200 flex items-center justify-center cursor-pointer">
                        Masuk
                    </button>
                </div>
            </form>

            <p class="mt-3 text-center text-xs text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" onclick="switchFloatingAuthTab('register', event)" class="font-semibold text-[#FF2E3A] hover:text-[#E01E2A] hover:underline transition-colors ml-1">Daftar sekarang</a>
            </p>

            <p class="mt-3 pt-2.5 border-t border-slate-200/70 text-center text-[10px] text-slate-400 leading-tight">
                Dengan masuk, Anda menyetujui Ketentuan &amp; Kebijakan Privasi SimpulTemu.
            </p>
        </div>

        <!-- ================= PANE: REGISTER ================= -->
        <div id="sheetPaneRegister" class="{{ request()->routeIs('register') ? '' : 'hidden' }}">
            <div class="text-center mb-2.5">
                <a href="{{ route('home') }}" class="inline-block mb-1.5 focus:outline-none" aria-label="SimpulTemu Beranda">
                    <img src="{{ asset('images/logo/logo-simpultemu.png') }}" alt="SimpulTemu" class="h-7 w-auto mx-auto object-contain">
                </a>
                <h2 class="text-lg font-heading font-bold leading-tight" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">Daftar SimpulTemu</h2>
                <p class="mt-0.5 text-xs text-slate-500 font-sans">Mulai buat undangan pernikahan digitalmu</p>
            </div>

            <div class="mb-3">
                <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center gap-2.5 px-4 py-3 border border-slate-200 rounded-xl text-slate-700 bg-white hover:bg-slate-50 shadow-2xs transition-all duration-200 font-medium text-sm group">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span>Daftar dengan Google</span>
                </a>
            </div>

            <div class="relative my-2.5">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-slate-200"></div>
                </div>
                <div class="relative flex justify-center text-[10px] uppercase tracking-wider">
                    <span class="px-2.5 bg-white text-slate-400 font-medium">atau daftar dengan email</span>
                </div>
            </div>

            @if($errors->any() && request()->routeIs('register'))
                <div class="mb-2.5 bg-red-50 border border-red-200 text-red-600 px-3 py-2 rounded-xl text-xs">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-2.5">
                @csrf
                <div>
                    <label for="sheet_reg_name" class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                        </span>
                        <input id="sheet_reg_name" name="name" type="text" required value="{{ old('name') }}" class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#FF2E3A] focus:ring-2 focus:ring-[#FF2E3A]/20 transition-all duration-200" placeholder="Nama Lengkap">
                    </div>
                </div>

                <div>
                    <label for="sheet_reg_email" class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                        </span>
                        <input id="sheet_reg_email" name="email" type="email" required value="{{ old('email') }}" class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#FF2E3A] focus:ring-2 focus:ring-[#FF2E3A]/20 transition-all duration-200" placeholder="nama@email.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-2.5">
                    <div>
                        <label for="sheet_reg_password" class="block text-xs font-medium text-slate-700 mb-1">Password</label>
                        <div class="relative">
                            <input id="sheet_reg_password" name="password" type="password" required class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#FF2E3A] focus:ring-2 focus:ring-[#FF2E3A]/20 transition-all duration-200" placeholder="Min. 8 karakter">
                            <button type="button" onclick="toggleSheetPassword('sheet_reg_password', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat password">
                                <svg class="w-4 h-4 eye-icon-show" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                <svg class="w-4 h-4 eye-icon-hide hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="sheet_reg_password_confirmation" class="block text-xs font-medium text-slate-700 mb-1">Ulangi Password</label>
                        <div class="relative">
                            <input id="sheet_reg_password_confirmation" name="password_confirmation" type="password" required class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#FF2E3A] focus:ring-2 focus:ring-[#FF2E3A]/20 transition-all duration-200" placeholder="Konfirmasi">
                            <button type="button" onclick="toggleSheetPassword('sheet_reg_password_confirmation', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat konfirmasi password">
                                <svg class="w-4 h-4 eye-icon-show" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                <svg class="w-4 h-4 eye-icon-hide hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-1">
                    <button type="submit" class="w-full py-3 px-5 rounded-xl font-semibold text-white bg-[#FF2E3A] hover:bg-[#E01E2A] active:bg-[#C71722] shadow-[0_4px_14px_rgba(255,46,58,0.25)] text-sm transition-all duration-200 flex items-center justify-center cursor-pointer">
                        Daftar
                    </button>
                </div>
            </form>

            <p class="mt-3 text-center text-xs text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" onclick="switchFloatingAuthTab('login', event)" class="font-semibold text-[#FF2E3A] hover:text-[#E01E2A] hover:underline transition-colors ml-1">Masuk sekarang</a>
            </p>

            <p class="mt-2.5 pt-2 border-t border-slate-200/70 text-center text-[10px] text-slate-400 leading-tight">
                Dengan mendaftar, Anda menyetujui Ketentuan &amp; Kebijakan Privasi SimpulTemu.
            </p>
        </div>
    </div>
</div>

<script>
function toggleSheetPassword(inputId, button) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const showIcon = button.querySelector('.eye-icon-show');
    const hideIcon = button.querySelector('.eye-icon-hide');
    if (input.type === 'password') {
        input.type = 'text';
        if (showIcon) showIcon.classList.add('hidden');
        if (hideIcon) hideIcon.classList.remove('hidden');
    } else {
        input.type = 'password';
        if (showIcon) showIcon.classList.remove('hidden');
        if (hideIcon) hideIcon.classList.add('hidden');
    }
}

function switchFloatingAuthTab(tab, event) {
    if (event) event.preventDefault();
    const loginPane = document.getElementById('sheetPaneLogin');
    const regPane = document.getElementById('sheetPaneRegister');
    if (!loginPane || !regPane) return;

    if (tab === 'register') {
        loginPane.classList.add('hidden');
        regPane.classList.remove('hidden');
    } else {
        regPane.classList.add('hidden');
        loginPane.classList.remove('hidden');
    }
}

(function () {
    const MOBILE_MAX_WIDTH = 767;
    const sheet = document.getElementById('floatingAuthSheet');
    const overlay = document.getElementById('floatingAuthOverlay');
    const handle = document.getElementById('floatingAuthHandle');
    const closeBtn = document.getElementById('floatingAuthClose');
    const pill = document.getElementById('floatingAuthPill');

    if (!sheet || !overlay || !handle) return;

    let currentState = 'closed'; // 'expanded' | 'collapsed' | 'closed'
    let isDragging = false;
    let dragMoved = false;
    let startY = 0;
    let deltaY = 0;
    let baseY = 0;

    function isMobile() {
        return window.innerWidth <= MOBILE_MAX_WIDTH;
    }

    function getCollapsedY() {
        return Math.round(sheet.offsetHeight * 0.56);
    }

    function setSheetState(state) {
        if (!isMobile()) {
            sheet.style.transform = '';
            sheet.classList.remove('state-expanded', 'state-collapsed', 'state-closed', 'is-dragging');
            overlay.classList.remove('is-open');
            return;
        }

        currentState = state;
        sheet.style.transform = '';
        sheet.classList.remove('state-expanded', 'state-collapsed', 'state-closed', 'is-dragging');

        if (state === 'expanded') {
            sheet.classList.add('state-expanded');
            overlay.classList.add('is-open');
        } else if (state === 'collapsed') {
            sheet.classList.add('state-collapsed');
            overlay.classList.add('is-open');
        } else {
            sheet.classList.add('state-closed');
            overlay.classList.remove('is-open');
        }
    }

    window.openFloatingAuthSheet = function (tab) {
        if (!isMobile()) return false;
        if (tab) switchFloatingAuthTab(tab);

        // Close mobile navbar drawer if open
        const mobileMenu = document.querySelector('.mobile-menu');
        const hamburgerIcon = document.querySelector('.hamburger-icon');
        const closeIcon = document.querySelector('.close-icon');
        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
            mobileMenu.classList.remove('is-open');
            mobileMenu.classList.add('hidden');
            if (hamburgerIcon) hamburgerIcon.classList.remove('hidden');
            if (closeIcon) closeIcon.classList.add('hidden');
        }

        requestAnimationFrame(function () {
            setSheetState('expanded');
        });
        return true;
    };

    // Intercept Login & Register clicks on smartphone (< 768px)
    document.addEventListener('click', function (e) {
        if (!isMobile()) return;
        const link = e.target.closest('a[href]');
        if (!link) return;
        // Do not intercept Google OAuth or links inside the sheet itself
        if (link.closest('#floatingAuthSheet')) return;

        try {
            const url = new URL(link.href, window.location.origin);
            if (url.origin !== window.location.origin) return;
            if (url.pathname === '/login') {
                e.preventDefault();
                window.openFloatingAuthSheet('login');
            } else if (url.pathname === '/register') {
                e.preventDefault();
                window.openFloatingAuthSheet('register');
            }
        } catch (_) {}
    });

    // Drag interactions (touch + mouse)
    function beginDrag(y) {
        if (!isMobile()) return;
        isDragging = true;
        dragMoved = false;
        startY = y;
        deltaY = 0;
        baseY = currentState === 'collapsed' ? getCollapsedY() : 0;
        sheet.classList.add('is-dragging');
    }

    function moveDrag(y) {
        if (!isDragging || !isMobile()) return;
        const diff = y - startY;
        if (Math.abs(diff) > 4) dragMoved = true;
        deltaY = diff;
        const maxTranslate = sheet.offsetHeight;
        const nextY = Math.max(0, Math.min(maxTranslate, baseY + deltaY));
        sheet.style.transform = 'translateY(' + nextY + 'px)';
    }

    function finishDrag() {
        if (!isDragging || !isMobile()) return;
        isDragging = false;
        sheet.classList.remove('is-dragging');

        if (!dragMoved) {
            setSheetState(currentState === 'expanded' ? 'collapsed' : 'expanded');
            return;
        }

        const finalY = baseY + deltaY;
        const collapsedY = getCollapsedY();
        const closeThreshold = Math.round(sheet.offsetHeight * 0.78);

        if (finalY > closeThreshold) {
            setSheetState('closed');
        } else if (finalY > collapsedY * 0.55) {
            setSheetState('collapsed');
        } else {
            setSheetState('expanded');
        }
    }

    handle.addEventListener('touchstart', function (e) {
        if (e.target.closest('#floatingAuthClose')) return;
        if (e.touches.length === 1) beginDrag(e.touches[0].clientY);
    }, { passive: true });

    window.addEventListener('touchmove', function (e) {
        if (isDragging && e.touches.length === 1) moveDrag(e.touches[0].clientY);
    }, { passive: true });

    window.addEventListener('touchend', finishDrag);

    handle.addEventListener('mousedown', function (e) {
        if (e.target.closest('#floatingAuthClose')) return;
        beginDrag(e.clientY);
    });

    window.addEventListener('mousemove', function (e) {
        if (isDragging) moveDrag(e.clientY);
    });

    window.addEventListener('mouseup', finishDrag);

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            setSheetState('closed');
        });
    }

    overlay.addEventListener('click', function () {
        setSheetState('closed');
    });

    // Auto-open if user lands directly on /login or /register on smartphone
    @if(request()->routeIs('login', 'register'))
    document.addEventListener('DOMContentLoaded', function () {
        if (isMobile()) {
            window.openFloatingAuthSheet('{{ request()->routeIs('register') ? 'register' : 'login' }}');
        }
    });
    @endif
})();
</script>
@endguest
