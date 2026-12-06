@extends('layouts.app')

@section('title', 'Katalog 20 Tema Undangan Pernikahan Digital Gratis & Premium - SimpulTemu')
@section('description', 'Jelajahi 20 pilihan desain dan template undangan pernikahan digital elegan, adat, minimalis, hingga modern. Coba demo live gratis dan sesuaikan undangan online pernikahanmu.')
@section('keywords', 'tema undangan pernikahan digital, template undangan pernikahan, desain undangan nikah online, contoh undangan pernikahan digital, tema undangan gratis, tema undangan mewah, simpultemu')

@push('styles')
<style>
/* Animations for Themes Vector Ornaments */
@keyframes gentle-sway {
    0%, 100% { transform: rotate(-3deg); }
    50% { transform: rotate(3deg); }
}
.animate-gentle-sway {
    animation: gentle-sway 3.5s ease-in-out infinite;
}

@keyframes floating-leaf {
    0% { transform: translateY(-4px) rotate(-2deg); opacity: 0.8; }
    50% { transform: translateY(5px) rotate(3deg); opacity: 1; }
    100% { transform: translateY(-4px) rotate(-2deg); opacity: 0.8; }
}
.animate-floating-leaf {
    animation: floating-leaf 4s ease-in-out infinite;
}

@keyframes shimmer-gold {
    0% { filter: drop-shadow(0 0 1px rgba(234,179,8,0.3)); opacity: 0.75; }
    50% { filter: drop-shadow(0 0 6px rgba(250,204,21,0.95)); opacity: 1; }
    100% { filter: drop-shadow(0 0 1px rgba(234,179,8,0.3)); opacity: 0.75; }
}
.animate-shimmer-gold {
    animation: shimmer-gold 2.5s ease-in-out infinite;
}

@keyframes float-slow {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}
.animate-float-slow {
    animation: float-slow 3s ease-in-out infinite;
}

/* Responsive Phone Mockup Scaler for 4-Column Grid */
.catalog-phone-mockup {
    transform-origin: top center;
    transition: transform 0.3s ease;
    transform: scale(0.68);
    margin-bottom: -115px;
}
@media (min-width: 640px) {
    .catalog-phone-mockup {
        transform: scale(0.78);
        margin-bottom: -78px;
    }
}
@media (min-width: 768px) {
    .catalog-phone-mockup {
        transform: scale(0.72);
        margin-bottom: -100px;
    }
}
@media (min-width: 1024px) {
    .catalog-phone-mockup {
        transform: scale(0.82);
        margin-bottom: -65px;
    }
}
@media (min-width: 1280px) {
    .catalog-phone-mockup {
        transform: scale(0.88);
        margin-bottom: -43px;
    }
}

/* Floating Draggable Bottom Sheet for Theme Catalog (Smartphone Only < 768px) */
@media (max-width: 767px) {
    .theme-sheet-overlay {
        position: fixed;
        inset: 0;
        background-color: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 35;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.32s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .theme-sheet-overlay.is-open {
        opacity: 1;
        pointer-events: auto;
    }

    .theme-catalog-sheet {
        position: fixed !important;
        left: 0;
        right: 0;
        bottom: 0;
        height: 86dvh;
        max-height: 86dvh;
        background-color: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-top: 1px solid rgba(226, 232, 240, 0.85);
        border-radius: 24px 24px 0 0;
        box-shadow: 0 -14px 40px rgba(15, 23, 42, 0.28), 0 -2px 12px rgba(15, 23, 42, 0.08);
        z-index: 40;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        padding: 0 !important;
        transform: translateY(58%);
        transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }
    .theme-catalog-sheet.state-expanded {
        transform: translateY(0);
    }
    .theme-catalog-sheet.state-collapsed {
        transform: translateY(58%);
    }
    .theme-catalog-sheet.state-closed {
        transform: translateY(100%);
        pointer-events: none;
    }
    .theme-catalog-sheet.is-dragging {
        transition: none !important;
    }

    .theme-sheet-scroll-body {
        flex: 1 1 auto;
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
        padding: 0.5rem 1rem 2rem;
    }
    .theme-catalog-sheet.state-collapsed .theme-sheet-scroll-body {
        overflow-y: hidden;
    }

    .theme-hero-mobile-pad {
        min-height: 100dvh !important;
        justify-content: flex-start !important;
        padding-top: 5.5rem !important;
        padding-bottom: 42dvh !important;
    }
}

@media (min-width: 768px) {
    .theme-sheet-overlay,
    .theme-sheet-handle,
    .theme-sheet-reopen-bar {
        display: none !important;
    }
}
</style>
@endpush

@section('content')
<div class="relative min-h-screen overflow-hidden" style="background-color: #F2FBFF;">
    <!-- Top Hero Banner (Straight Bottom Edge with 2-Tier Gradient Bands) -->
    <section class="theme-hero-mobile-pad relative z-10 pt-24 sm:pt-28 md:pt-32 pb-20 sm:pb-24 md:pb-28 min-h-[420px] sm:min-h-[460px] md:min-h-[500px] flex flex-col justify-center text-center overflow-hidden">
        <!-- Dark Navy Background with Couple Photo & Navy Atmosphere -->
        <div class="absolute inset-0 pointer-events-none -z-10" style="background-color: #0F172A;">
            <div class="absolute inset-0 bg-cover" style="background-image: url('{{ asset('images/themes-banner-v2.jpg') }}?v=20261204_01'); background-position: center 75%; opacity: 0.36;"></div>
            <!-- Enhanced Dark Navy Atmosphere Overlay (selaras dengan banner beranda) -->
            <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(15, 23, 42, 0.68) 0%, rgba(15, 23, 42, 0.44) 50%, rgba(15, 23, 42, 0.68) 100%);"></div>
        </div>

        <!-- 2-Tier Straight Gradient Divider -->
        <div class="absolute bottom-0 left-0 right-0 w-full z-10 pointer-events-none flex flex-col">
            <div class="w-full h-3 sm:h-4" style="background-color: rgba(219, 246, 255, 0.30);"></div>
            <div class="w-full h-3 sm:h-4" style="background-color: rgba(219, 246, 255, 0.65);"></div>
        </div>

        <!-- Banner Content -->
        <style>
            @keyframes catalogBadgeDrop {
                0% { opacity: 0; transform: translateY(-16px) scale(0.9); }
                100% { opacity: 1; transform: translateY(0) scale(1); }
            }
            @keyframes catalogTitleRise {
                0% { opacity: 0; transform: translateY(22px) scale(0.96); filter: blur(4px); }
                100% { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
            }
            @keyframes catalogFadeUp {
                0% { opacity: 0; transform: translateY(16px); }
                100% { opacity: 1; transform: translateY(0); }
            }
            @keyframes catalogBtnPop {
                0% { opacity: 0; transform: translateY(14px) scale(0.86); }
                100% { opacity: 1; transform: translateY(0) scale(1); }
            }
            .catalog-anim-badge { opacity: 0; animation: catalogBadgeDrop 0.45s cubic-bezier(0.34, 1.56, 0.64, 1) 0.05s forwards; }
            .catalog-anim-title { opacity: 0; animation: catalogTitleRise 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.16s forwards; }
            .catalog-anim-desc  { opacity: 0; animation: catalogFadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.28s forwards; }
            .catalog-anim-btn-1 { opacity: 0; animation: catalogBtnPop 0.42s cubic-bezier(0.34, 1.56, 0.64, 1) 0.38s forwards; }
            .catalog-anim-btn-2 { opacity: 0; animation: catalogBtnPop 0.42s cubic-bezier(0.34, 1.56, 0.64, 1) 0.46s forwards; }
            .catalog-anim-btn-3 { opacity: 0; animation: catalogBtnPop 0.42s cubic-bezier(0.34, 1.56, 0.64, 1) 0.54s forwards; }
        </style>
        <div class="relative z-20 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 sm:space-y-5">
            <!-- Badge Pill -->
            <div class="catalog-anim-badge">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-xl text-xs font-semibold tracking-widest uppercase text-slate-100 backdrop-blur-md" style="background-color: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.24);">
                    <svg class="w-3.5 h-3.5 text-[#FF2E3A] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                    </svg>
                    <span>WEDDING INVITATION COLLECTION</span>
                </span>
            </div>

            <!-- Title -->
            <h1 class="catalog-anim-title font-heading text-3xl sm:text-5xl lg:text-6xl font-bold text-white tracking-tight drop-shadow-md" style="font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                Katalog Tema <span class="text-[#FF2E3A]">Pernikahan</span>
            </h1>

            <!-- Subtitle Description -->
            <p class="catalog-anim-desc font-sans text-slate-300 text-sm sm:text-base lg:text-lg font-normal leading-relaxed max-w-2xl mx-auto">
                Tersedia 20 desain undangan eksklusif: 10 tema Basic gratis dan 10 tema Premium bernuansa mewah dengan audio real-time, sampul pembuka interaktif, dan tata letak elegan.
            </p>

            <!-- Filter Tabs -->
            <div class="flex flex-wrap justify-center items-center gap-2.5 sm:gap-3.5 pt-2 sm:pt-3">
                <button type="button" onclick="filterCategory('all')" id="btn-all" class="catalog-anim-btn-1 theme-filter-btn px-5 sm:px-6 py-2 sm:py-2.5 rounded-full font-semibold text-xs sm:text-sm transition-all duration-300 bg-[#FF2E3A] text-white shadow-lg shadow-[#FF2E3A]/25 cursor-pointer">
                    Semua Tema ({{ $themes->count() }})
                </button>
                <button type="button" onclick="filterCategory('basic')" id="btn-basic" class="catalog-anim-btn-2 theme-filter-btn px-5 sm:px-6 py-2 sm:py-2.5 rounded-full font-medium text-xs sm:text-sm transition-all duration-300 bg-white/10 hover:bg-white/20 text-white border border-white/20 backdrop-blur-md shadow-xs cursor-pointer">
                    Basic Gratis ({{ $themes->where('tier', 'basic')->count() }})
                </button>
                <button type="button" onclick="filterCategory('premium')" id="btn-premium" class="catalog-anim-btn-3 theme-filter-btn px-5 sm:px-6 py-2 sm:py-2.5 rounded-full font-medium text-xs sm:text-sm transition-all duration-300 bg-white/10 hover:bg-white/20 text-white border border-white/20 backdrop-blur-md shadow-xs cursor-pointer">
                    Premium Rp59.000 ({{ $themes->where('tier', 'premium')->count() }})
                </button>
            </div>
        </div>
    </section>

    <!-- Dark Transparent Overlay for Expanded Theme Sheet (Smartphone Only) -->
    <div id="themeSheetOverlay" class="theme-sheet-overlay md:hidden" aria-hidden="true"></div>

    <!-- Reopen Floating Pill when Sheet is Closed (Smartphone Only) -->
    <div id="themeSheetReopenBar" class="theme-sheet-reopen-bar hidden md:hidden fixed bottom-4 left-4 right-4 z-40 flex justify-center pointer-events-none">
        <button type="button" id="themeSheetReopenBtn" class="pointer-events-auto px-5 py-3 rounded-full bg-[#FF2E3A] hover:bg-[#E01E2A] text-white text-xs font-bold shadow-[0_10px_28px_rgba(255,46,58,0.4)] flex items-center gap-2 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
            </svg>
            <span>Lihat Katalog Tema (20)</span>
        </button>
    </div>

    <!-- Soft Top Gradient & Blur Fade Over Square Grid (Desktop) -->
    <div class="hidden md:block relative z-10 w-full h-16 -mb-16 pointer-events-none" style="background: linear-gradient(180deg, rgba(219, 246, 255, 0.88) 0%, rgba(242, 251, 255, 0.58) 45%, rgba(242, 251, 255, 0) 100%); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px);" aria-hidden="true"></div>

    <!-- Theme Cards Section (Static on Desktop, Floating Draggable Bottom Sheet on Smartphone) -->
    <div id="themeCatalogSheet" class="theme-catalog-sheet relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 pb-14 sm:pb-20">
        <!-- Drag Handle & Header (Smartphone Only) -->
        <div id="themeSheetHandle" class="theme-sheet-handle md:hidden shrink-0 px-4 pt-3 pb-2.5 border-b border-slate-100 cursor-grab active:cursor-grabbing select-none touch-none">
            <div class="relative flex items-center justify-center mb-1.5">
                <span class="w-11 h-1.5 rounded-full" style="background-color: #64748B;"></span>
                <button type="button" id="themeSheetClose" class="absolute right-0 -top-0.5 w-7 h-7 rounded-full bg-slate-100 hover:bg-[#FF2E3A]/10 text-slate-500 hover:text-[#FF2E3A] flex items-center justify-center transition cursor-pointer" aria-label="Tutup daftar tema">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="flex items-center justify-between text-xs">
                <span class="font-heading font-bold text-slate-900">Koleksi 20 Tema Undangan</span>
            </div>
        </div>

        <div class="theme-sheet-scroll-body">

        <!-- ================= 10 TEMA BASIC (GRATIS) ================= -->
        <div id="section-basic" class="mb-20">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 pb-4 border-b border-[#E7E0D6] gap-2">
                <div>
                    <h2 class="font-heading text-2xl sm:text-3xl font-bold flex items-center gap-3" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                        <span>Tema Basic</span>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200 font-sans">
                            Gratis Undangan Pertama
                        </span>
                    </h2>
                    <p class="text-sm text-stone-500 font-light mt-1">Gratis untuk 1 undangan pertama per akun; undangan berikutnya Rp10.000/undangan</p>
                </div>
                <span class="text-xs sm:text-sm font-medium text-stone-500 font-mono">{{ $themes->where('tier', 'basic')->count() }} Desain Tersedia</span>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-3.5 lg:gap-4 xl:gap-5">
                @foreach($themes->where('tier', 'basic') as $theme)
                @php
                    $config = is_array($theme->theme_config) ? $theme->theme_config : (json_decode($theme->theme_config, true) ?? []);
                    $primaryColor = $config['primary_color'] ?? ($config['colors']['primary'] ?? '#800000');
                    $layout = $config['layout'] ?? 'vertical_stack';
                @endphp
                <div class="theme-card basic bg-white rounded-xl sm:rounded-2xl shadow-xs hover:shadow-xl transition-all duration-300 border border-[#E7E0D6] overflow-hidden flex flex-col justify-between group hover:-translate-y-1">
                    
                    <!-- Top Section with 9:16 Smartphone Mockup -->
                    <div class="p-2 sm:p-2.5 md:p-2.5 lg:p-3 bg-gradient-to-b from-[#F7F4EE] to-[#EBE4D8] flex flex-col items-center justify-center relative overflow-hidden">
                        <!-- Pill badges inside card -->
                        <div class="w-full flex items-center justify-between mb-1.5 sm:mb-2 z-10">
                            <span class="px-1.5 sm:px-2 py-0.5 rounded-full text-[8px] sm:text-[9.5px] font-semibold uppercase tracking-wider bg-white/90 backdrop-blur-md text-stone-700 border border-stone-200 shadow-2xs">
                                Basic
                            </span>
                            <span class="px-1.5 sm:px-2 py-0.5 rounded-full text-[8px] sm:text-[9.5px] font-semibold uppercase tracking-wider bg-emerald-600 text-white shadow-2xs">
                                Gratis
                            </span>
                        </div>

                        <!-- 9:16 Vertical Smartphone Mockup with Bespoke Motif & Corak -->
                        @include('partials.theme-phone-mockup', ['theme' => $theme, 'size' => 'catalog'])
                    </div>

                    <!-- Details & Actions -->
                    <div class="p-2.5 sm:p-3 md:p-3 lg:p-3.5 flex-1 flex flex-col justify-between space-y-2 sm:space-y-2.5 bg-white">
                        <div>
                            <div class="flex items-center justify-between gap-1">
                                <h3 class="font-serif text-xs sm:text-sm lg:text-[15px] font-bold text-stone-900 group-hover:text-[#FF2E3A] transition-colors truncate">
                                    {{ $theme->name }}
                                </h3>
                                <span class="text-[7.5px] sm:text-[8.5px] uppercase font-mono px-1.5 py-0.5 rounded bg-stone-100 text-stone-500 shrink-0">
                                    {{ str_replace('_', ' ', $layout) }}
                                </span>
                            </div>
                            <p class="text-stone-600 text-[10px] sm:text-[11px] mt-1 sm:mt-1.5 line-clamp-2 leading-relaxed font-light min-h-[1.85rem] sm:min-h-[2.1rem]">
                                {{ $theme->description }}
                            </p>
                        </div>

                        <div class="pt-2 sm:pt-2.5 border-t border-slate-100 space-y-2 sm:space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[8.5px] sm:text-[9.5px] text-stone-500 uppercase tracking-wider font-semibold">Investasi</span>
                                <span class="font-serif text-xs sm:text-sm lg:text-[15px] font-extrabold text-emerald-700">Gratis</span>
                            </div>
                            <div class="grid grid-cols-2 gap-1 sm:gap-1.5">
                                <button
                                    type="button"
                                    onclick="openThemeDemoModal({{ $theme->id }}, {{ json_encode($theme->name) }}, {{ json_encode($theme->tier) }}, {{ json_encode($theme->preset_music_label) }})"
                                    class="text-center py-1.5 px-1 sm:px-1.5 rounded-lg border border-slate-200 hover:border-[#FF2E3A] text-slate-800 hover:text-[#FF2E3A] hover:bg-[#DBF6FF]/30 text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-semibold transition-all duration-300 flex items-center justify-center gap-1 cursor-pointer"
                                >
                                    <svg class="w-3 h-3 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Demo</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Lihat Demo</span>
                                </button>
                                
                                @auth
                                <a
                                    href="{{ route('dashboard.invitations.create', ['theme_id' => $theme->id]) }}"
                                    class="text-center py-1.5 px-1 sm:px-1.5 rounded-lg bg-[#FF2E3A] hover:bg-[#E01E2A] text-white text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-semibold transition-all duration-300 shadow-[0_4px_14px_rgba(255,46,58,0.25)] flex items-center justify-center gap-1 cursor-pointer"
                                >
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Pilih</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Pilih Tema</span>
                                </a>
                                @else
                                <a
                                    href="{{ route('login') }}?redirect={{ urlencode(route('dashboard.invitations.create', ['theme_id' => $theme->id])) }}"
                                    class="text-center py-1.5 px-1 sm:px-1.5 rounded-lg bg-[#FF2E3A] hover:bg-[#E01E2A] text-white text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-semibold transition-all duration-300 shadow-[0_4px_14px_rgba(255,46,58,0.25)] flex items-center justify-center gap-1 cursor-pointer"
                                >
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Pilih</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Pilih Tema</span>
                                </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- ================= 10 TEMA PREMIUM (RP 59.000) ================= -->
        <div id="section-premium">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 pb-4 border-b border-slate-200 gap-2">
                <div>
                    <h2 class="font-heading text-2xl sm:text-3xl font-bold flex items-center gap-3" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                        <span>Tema Premium</span>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-[#DBF6FF] text-[#0284C7] border border-[#BAEAF8] font-sans">
                            Rp 59.000
                        </span>
                    </h2>
                    <p class="text-sm text-slate-500 font-light mt-1">Kemewahan editorial, animasi halus, musik latar romantis, dan tata letak eksklusif</p>
                </div>
                <span class="text-xs sm:text-sm font-medium text-slate-500 font-mono">{{ $themes->where('tier', 'premium')->count() }} Desain Tersedia</span>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-3.5 lg:gap-4 xl:gap-5">
                @foreach($themes->where('tier', 'premium') as $theme)
                @php
                    $config = is_array($theme->theme_config) ? $theme->theme_config : (json_decode($theme->theme_config, true) ?? []);
                    $primaryColor = $config['primary_color'] ?? ($config['colors']['primary'] ?? '#7C3AED');
                    $layout = $config['layout'] ?? 'luxury_layered';
                @endphp
                <div class="theme-card premium bg-white rounded-xl sm:rounded-2xl shadow-xs hover:shadow-xl transition-all duration-300 border border-slate-200 hover:border-[#FF2E3A]/40 overflow-hidden flex flex-col justify-between group hover:-translate-y-1 relative">
                    
                    <!-- Top Section with 9:16 Smartphone Mockup -->
                    <div class="p-2 sm:p-2.5 md:p-2.5 lg:p-3 bg-gradient-to-b from-slate-50 to-slate-100/70 flex flex-col items-center justify-center relative overflow-hidden">
                        <!-- Pill badges inside card -->
                        <div class="w-full flex items-center justify-between mb-1.5 sm:mb-2 z-10">
                            <span class="px-1.5 sm:px-2 py-0.5 rounded-full text-[8px] sm:text-[9.5px] font-semibold uppercase tracking-wider bg-[#FF2E3A] text-white shadow-xs">
                                Premium
                            </span>
                            <span class="px-1.5 sm:px-2 py-0.5 rounded-full text-[8px] sm:text-[9.5px] font-semibold uppercase tracking-wider bg-[#DBF6FF] text-[#0284C7] border border-[#BAEAF8] shadow-2xs">
                                Rp 59k
                            </span>
                        </div>

                        <!-- 9:16 Vertical Smartphone Mockup with Ultra-Luxurious Motif & Corak -->
                        @include('partials.theme-phone-mockup', ['theme' => $theme, 'size' => 'catalog'])
                    </div>

                    <!-- Details & Actions -->
                    <div class="p-2.5 sm:p-3 md:p-3 lg:p-3.5 flex-1 flex flex-col justify-between space-y-2 sm:space-y-2.5 bg-white">
                        <div>
                            <div class="flex items-center justify-between gap-1">
                                <h3 class="font-serif text-xs sm:text-sm lg:text-[15px] font-bold text-slate-900 group-hover:text-[#FF2E3A] transition-colors truncate">
                                    {{ $theme->name }}
                                </h3>
                                <span class="text-[7.5px] sm:text-[8.5px] uppercase font-mono px-1.5 py-0.5 rounded bg-[#DBF6FF]/60 text-[#0284C7] border border-[#BAEAF8] shrink-0 font-semibold">
                                    {{ str_replace('_', ' ', $layout) }}
                                </span>
                            </div>
                            <p class="text-slate-600 text-[10px] sm:text-[11px] mt-1 sm:mt-1.5 line-clamp-2 leading-relaxed font-light min-h-[1.85rem] sm:min-h-[2.1rem]">
                                {{ $theme->description }}
                            </p>
                        </div>

                        <div class="pt-2 sm:pt-2.5 border-t border-slate-100 space-y-2 sm:space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[8.5px] sm:text-[9.5px] text-slate-500 uppercase tracking-wider font-semibold">Investasi</span>
                                <span class="font-serif text-xs sm:text-sm lg:text-[15px] font-extrabold text-[#FF2E3A]">Rp 59.000</span>
                            </div>
                            <div class="grid grid-cols-2 gap-1 sm:gap-1.5">
                                <button
                                    type="button"
                                    onclick="openThemeDemoModal({{ $theme->id }}, {{ json_encode($theme->name) }}, {{ json_encode($theme->tier) }}, {{ json_encode($theme->preset_music_label) }})"
                                    class="text-center py-1.5 px-1 sm:px-1.5 rounded-lg border border-slate-200 hover:border-[#FF2E3A] text-slate-800 hover:text-[#FF2E3A] hover:bg-[#DBF6FF]/30 text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-semibold transition-all duration-300 flex items-center justify-center gap-1 cursor-pointer"
                                >
                                    <svg class="w-3 h-3 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Demo</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Lihat Demo</span>
                                </button>
                                
                                @auth
                                <a
                                    href="{{ route('dashboard.invitations.create', ['theme_id' => $theme->id]) }}"
                                    class="text-center py-1.5 px-1 sm:px-1.5 rounded-lg bg-[#FF2E3A] hover:bg-[#E01E2A] text-white text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-semibold transition-all duration-300 shadow-[0_4px_14px_rgba(255,46,58,0.25)] flex items-center justify-center gap-1 cursor-pointer"
                                >
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Pilih</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Pilih Tema</span>
                                </a>
                                @else
                                <a
                                    href="{{ route('login') }}?redirect={{ urlencode(route('dashboard.invitations.create', ['theme_id' => $theme->id])) }}"
                                    class="text-center py-1.5 px-1 sm:px-1.5 rounded-lg bg-[#FF2E3A] hover:bg-[#E01E2A] text-white text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-semibold transition-all duration-300 shadow-[0_4px_14px_rgba(255,46,58,0.25)] flex items-center justify-center gap-1 cursor-pointer"
                                >
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Pilih</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Pilih Tema</span>
                                </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        </div>
    </div>
</div>

@include('partials.theme-demo-modal')
@endsection

@push('scripts')
<script src="{{ asset('js/dynamicThemeEngine.js') }}"></script>
<script>
function filterCategory(category) {
    const secBasic = document.getElementById('section-basic');
    const secPremium = document.getElementById('section-premium');
    const btnAll = document.getElementById('btn-all');
    const btnBasic = document.getElementById('btn-basic');
    const btnPremium = document.getElementById('btn-premium');

    const activeClasses = ['bg-[#FF2E3A]', 'text-white', 'shadow-lg', 'shadow-[#FF2E3A]/25', 'font-semibold'];
    const inactiveClasses = ['bg-white/10', 'text-white', 'border', 'border-white/20', 'hover:bg-white/20', 'backdrop-blur-md', 'shadow-xs', 'font-medium'];

    [btnAll, btnBasic, btnPremium].forEach(btn => {
        btn.classList.remove(...activeClasses);
        btn.classList.add(...inactiveClasses);
    });

    if (category === 'basic') {
        secBasic.style.display = 'block';
        secPremium.style.display = 'none';
        btnBasic.classList.remove(...inactiveClasses);
        btnBasic.classList.add(...activeClasses);
    } else if (category === 'premium') {
        secBasic.style.display = 'none';
        secPremium.style.display = 'block';
        btnPremium.classList.remove(...inactiveClasses);
        btnPremium.classList.add(...activeClasses);
    } else {
        secBasic.style.display = 'block';
        secPremium.style.display = 'block';
        btnAll.classList.remove(...inactiveClasses);
        btnAll.classList.add(...activeClasses);
    }

    // Ensure bottom sheet is visible/expanded when filter button is tapped on smartphone
    if (window.innerWidth < 768 && typeof window.setThemeSheetState === 'function') {
        const sheetEl = document.getElementById('themeCatalogSheet');
        if (sheetEl && sheetEl.classList.contains('state-closed')) {
            window.setThemeSheetState('collapsed');
        }
        const bodyEl = sheetEl ? sheetEl.querySelector('.theme-sheet-scroll-body') : null;
        if (bodyEl) bodyEl.scrollTop = 0;
    }
}

// Floating Draggable Bottom Sheet Controller for Theme Catalog (Smartphone Only)
(function () {
    const MOBILE_MAX_WIDTH = 767;
    const sheet = document.getElementById('themeCatalogSheet');
    const overlay = document.getElementById('themeSheetOverlay');
    const handle = document.getElementById('themeSheetHandle');
    const closeBtn = document.getElementById('themeSheetClose');
    const reopenBar = document.getElementById('themeSheetReopenBar');
    const reopenBtn = document.getElementById('themeSheetReopenBtn');

    if (!sheet || !overlay || !handle) return;

    let currentState = 'collapsed'; // 'expanded' | 'collapsed' | 'closed'
    let isDragging = false;
    let dragMoved = false;
    let startY = 0;
    let deltaY = 0;
    let baseY = 0;

    function isMobile() {
        return window.innerWidth <= MOBILE_MAX_WIDTH;
    }

    function getCollapsedY() {
        return Math.round(sheet.offsetHeight * 0.58);
    }

    function setThemeSheetState(state) {
        if (!isMobile()) {
            sheet.style.transform = '';
            sheet.classList.remove('state-expanded', 'state-collapsed', 'state-closed', 'is-dragging');
            overlay.classList.remove('is-open');
            if (reopenBar) reopenBar.classList.add('hidden');
            return;
        }

        currentState = state;
        sheet.style.transform = '';
        sheet.classList.remove('state-expanded', 'state-collapsed', 'state-closed', 'is-dragging');

        if (state === 'expanded') {
            sheet.classList.add('state-expanded');
            overlay.classList.add('is-open');
            if (reopenBar) reopenBar.classList.add('hidden');
        } else if (state === 'collapsed') {
            sheet.classList.add('state-collapsed');
            overlay.classList.remove('is-open');
            if (reopenBar) reopenBar.classList.add('hidden');
        } else {
            sheet.classList.add('state-closed');
            overlay.classList.remove('is-open');
            if (reopenBar) reopenBar.classList.remove('hidden');
        }
    }

    window.setThemeSheetState = setThemeSheetState;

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
            setThemeSheetState(currentState === 'expanded' ? 'collapsed' : 'expanded');
            return;
        }

        const finalY = baseY + deltaY;
        const collapsedY = getCollapsedY();
        const closeThreshold = Math.round(sheet.offsetHeight * 0.80);

        if (finalY > closeThreshold) {
            setThemeSheetState('closed');
        } else if (finalY > collapsedY * 0.55) {
            setThemeSheetState('collapsed');
        } else {
            setThemeSheetState('expanded');
        }
    }

    handle.addEventListener('touchstart', function (e) {
        if (e.target.closest('#themeSheetClose')) return;
        if (e.touches.length === 1) beginDrag(e.touches[0].clientY);
    }, { passive: true });

    window.addEventListener('touchmove', function (e) {
        if (isDragging && e.touches.length === 1) moveDrag(e.touches[0].clientY);
    }, { passive: true });

    window.addEventListener('touchend', finishDrag);

    handle.addEventListener('mousedown', function (e) {
        if (e.target.closest('#themeSheetClose')) return;
        beginDrag(e.clientY);
    });

    window.addEventListener('mousemove', function (e) {
        if (isDragging) moveDrag(e.clientY);
    });

    window.addEventListener('mouseup', finishDrag);

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            setThemeSheetState('closed');
        });
    }

    overlay.addEventListener('click', function () {
        setThemeSheetState('collapsed');
    });

    if (reopenBtn) {
        reopenBtn.addEventListener('click', function () {
            setThemeSheetState('expanded');
        });
    }

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            setThemeSheetState('collapsed');
        } else if (
            !sheet.classList.contains('state-expanded') &&
            !sheet.classList.contains('state-collapsed') &&
            !sheet.classList.contains('state-closed')
        ) {
            setThemeSheetState('collapsed');
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        if (isMobile()) {
            setThemeSheetState('collapsed');
        }
    });
})();

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeThemeDemoModal();
    }
});
</script>
@endpush
