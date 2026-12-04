@extends('layouts.app')

@section('title', 'Tentang SimpulTemu - Platform Undangan Pernikahan Digital Modern')
@section('description', 'Mengenal SimpulTemu, platform pembuatan undangan pernikahan digital online yang membantu calon pengantin membuat dan membagikan undangan elegan secara praktis.')
@section('keywords', 'tentang simpultemu, platform undangan pernikahan digital, website undangan pernikahan indonesia, undangan online praktis, simpultemu')

@section('content')
<div class="relative pt-24 sm:pt-32 pb-16 sm:pb-20 overflow-hidden" style="background-color: #F2FBFF;">
    <!-- Latar Jaring Kotak-Kotak Biru Muda -->
    <div
        class="absolute inset-0 z-0 pointer-events-none select-none"
        style="background-image: linear-gradient(to right, rgba(56, 189, 248, 0.16) 1px, transparent 1px), linear-gradient(to bottom, rgba(56, 189, 248, 0.16) 1px, transparent 1px); background-size: 40px 40px;"
        aria-hidden="true"
    ></div>

    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">
        <!-- Hero Header dengan Logo SimpulTemu -->
        <div class="text-center space-y-4">
            <div class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white border border-[#BAEAF8] shadow-[0_8px_24px_rgba(2,132,199,0.08)]">
                <img src="{{ asset('images/logo/logo-simpultemu.png') }}" alt="Logo SimpulTemu" class="h-10 sm:h-12 w-auto object-contain">
            </div>

            <div>
                <span class="inline-block px-3.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#DBF6FF] text-[#0284C7] border border-[#BAEAF8]">
                    Bersama dalam Setiap Momen
                </span>
            </div>

            <h1 class="font-heading text-3xl sm:text-5xl font-bold tracking-tight" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                Tentang <span class="text-[#FF2E3A]">SimpulTemu</span>
            </h1>

            <p class="font-sans text-slate-600 text-sm sm:text-lg leading-relaxed max-w-2xl mx-auto">
                Platform undangan pernikahan digital yang dirancang untuk membantu pasangan menciptakan undangan elegan, personal, dan mudah dibagikan dalam satu tautan.
            </p>
        </div>

        <!-- Cerita & Misi Kami (2 Kolom) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-[0_4px_24px_rgba(15,23,42,0.04)] space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-[#DBF6FF] text-[#0284C7] border border-[#BAEAF8] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <h2 class="font-heading text-xl sm:text-2xl font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                    Cerita Kami
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Kami percaya bahwa setiap pernikahan adalah momen istimewa yang layak dirayakan dengan cara yang berkesan. Melalui SimpulTemu, kami menghadirkan cara membuat dan menyebarkan undangan yang lebih mudah, efisien, dan menyenangkan.
                </p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-[0_4px_24px_rgba(15,23,42,0.04)] space-y-3">
                <div class="w-11 h-11 rounded-2xl bg-[#FFF0F1] text-[#FF2E3A] border border-rose-200 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h2 class="font-heading text-xl sm:text-2xl font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                    Misi Kami
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Memberikan solusi undangan digital yang tidak hanya cantik secara visual, tetapi juga praktis, responsif di semua perangkat, dan terasa personal untuk setiap pasangan yang akan menikah.
                </p>
            </div>
        </div>

        <!-- Mengapa SimpulTemu? -->
        <div class="space-y-5">
            <div class="text-center space-y-1.5">
                <h2 class="font-heading text-2xl sm:text-3xl font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                    Mengapa <span class="text-[#FF2E3A]">SimpulTemu</span>?
                </h2>
                <p class="text-xs sm:text-sm text-slate-600">Keunggulan yang kami hadirkan untuk hari bahagia Anda</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-xs hover:shadow-md hover:border-[#BAEAF8] transition-all space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-[#DBF6FF] text-[#0284C7] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                    </div>
                    <h3 class="font-heading text-base sm:text-lg font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading);">Desain Profesional</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">20 pilihan tema Basic &amp; Premium dirancang dengan perhatian pada detail, tipografi, dan estetika.</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-xs hover:shadow-md hover:border-[#BAEAF8] transition-all space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-[#FFF0F1] text-[#FF2E3A] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-heading text-base sm:text-lg font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading);">Personal untuk Setiap Tamu</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Sistem tautan personal memastikan setiap nama tamu tampil khusus saat mereka membuka undangan.</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-xs hover:shadow-md hover:border-[#BAEAF8] transition-all space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-[#DBF6FF] text-[#0284C7] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                    </div>
                    <h3 class="font-heading text-base sm:text-lg font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading);">Mudah Digunakan</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Wizard 6 langkah yang intuitif membuat siapa saja bisa membuat undangan tanpa keahlian koding.</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-xs hover:shadow-md hover:border-[#BAEAF8] transition-all space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <h3 class="font-heading text-base sm:text-lg font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading);">Ramah Lingkungan</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Undangan digital mengurangi penggunaan kertas cetak dan lebih praktis dibagikan ke seluruh kerabat.</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-xs hover:shadow-md hover:border-[#BAEAF8] transition-all space-y-2.5 sm:col-span-2 lg:col-span-2">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-heading text-base sm:text-lg font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading);">Hemat Biaya &amp; Transparan</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Gratis untuk undangan pertama dengan fitur lengkap (RSVP, peta lokasi, galeri, amplop digital), atau upgrade ke Premium sekali bayar tanpa biaya langganan bulanan.</p>
                </div>
            </div>
        </div>

        <!-- Hubungi Kami Card -->
        <div class="bg-white rounded-3xl border border-[#BAEAF8] p-6 sm:p-8 shadow-[0_6px_28px_rgba(2,132,199,0.06)] space-y-6">
            <div class="text-center space-y-1.5">
                <h2 class="font-heading text-2xl sm:text-3xl font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                    Hubungi Kami
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 max-w-lg mx-auto">
                    Ada pertanyaan, kerjasama, atau masukan untuk SimpulTemu? Tim kami selalu senang mendengar dari Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="mailto:simpultemu2026@gmail.com" class="flex items-center gap-4 p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 hover:border-[#FF2E3A] hover:shadow-md transition-all group">
                    <div class="w-12 h-12 rounded-xl bg-[#DBF6FF] text-[#FF2E3A] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[11px] uppercase font-semibold text-slate-400 tracking-wider">Email Resmi</span>
                        <p class="text-sm font-semibold text-slate-900 group-hover:text-[#FF2E3A] transition-colors truncate">simpultemu2026@gmail.com</p>
                    </div>
                </a>

                <a href="https://instagram.com/simpultemu.my.id" target="_blank" rel="noopener noreferrer" class="flex items-center gap-4 p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 hover:border-[#FF2E3A] hover:shadow-md transition-all group">
                    <div class="w-12 h-12 rounded-xl bg-[#FFE4E6] text-[#FF2E3A] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[11px] uppercase font-semibold text-slate-400 tracking-wider">Instagram</span>
                        <p class="text-sm font-semibold text-slate-900 group-hover:text-[#FF2E3A] transition-colors truncate">simpultemu.my.id</p>
                    </div>
                </a>

                <a href="https://wa.me/6285113272182" target="_blank" rel="noopener noreferrer" class="flex items-center gap-4 p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 hover:border-[#25D366] hover:shadow-md transition-all group">
                    <div class="w-12 h-12 rounded-xl bg-[#DCFCE7] text-[#25D366] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[11px] uppercase font-semibold text-slate-400 tracking-wider">WhatsApp</span>
                        <p class="text-sm font-semibold text-slate-900 group-hover:text-[#25D366] transition-colors truncate">+6285113272182</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
