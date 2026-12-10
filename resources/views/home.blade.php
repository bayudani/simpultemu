@extends('layouts.app')

@section('title', 'SimpulTemu - Buat Undangan Pernikahan Digital Online Gratis & Modern')
@section('description', 'Buat undangan pernikahan digital online gratis dan praktis di SimpulTemu. Dilengkapi 20 pilihan tema modern, nama tamu personal, RSVP, musik latar, galeri foto, peta Google Maps, dan amplop digital.')
@section('keywords', 'undangan pernikahan digital, undangan pernikahan online, buat undangan pernikahan gratis, website undangan nikah, template undangan pernikahan modern, undangan digital whatsapp, undangan rsvp online, amplop digital, simpultemu')

@section('content')
    <style>
        @media (min-width: 1024px) {
            #beranda-stage {
                height: calc(100vh + 320px);
            }
            #beranda {
                position: sticky;
                top: 0;
                min-height: 100vh;
                height: auto;
                padding-top: 5rem;
                padding-bottom: 8.5rem;
            }
            #tema-pilihan-stage {
                height: calc(100vh + 900px);
            }
            #tema-pilihan {
                position: sticky;
                top: 0;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
        }

        /* Navy Glassmorphism Card (Section Fitur) */
        .feature-navy-glass-card {
            background-color: rgba(15, 28, 54, 0.12);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(191, 239, 255, 0.42);
            box-shadow: 0 10px 28px rgba(7, 14, 30, 0.22);
            transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
        }
        .feature-navy-glass-card:hover {
            border-color: rgba(255, 64, 85, 0.65);
            box-shadow: 0 14px 32px rgba(7, 14, 30, 0.42), 0 0 18px rgba(255, 64, 85, 0.22);
        }
        .feature-navy-glass-icon {
            background-color: #FFFFFF;
            color: #FF4055;
            border: 1px solid rgba(255, 255, 255, 0.9);
        }
        .feature-navy-glass-icon svg {
            color: #FF4055 !important;
        }
        .hero-main-heading {
            font-size: clamp(29px, 8vw, 36px) !important;
            line-height: 1.06 !important;
            letter-spacing: -0.025em !important;
        }
        @media (min-width: 640px) {
            .hero-main-heading {
                font-size: 42px !important;
            }
        }
        @media (min-width: 768px) {
            .hero-main-heading {
                font-size: 42px !important;
            }
        }
        @media (min-width: 1024px) {
            .hero-main-heading {
                font-size: 46px !important;
            }
        }
        @media (min-width: 1280px) {
            .hero-main-heading {
                font-size: 56px !important;
            }
        }
        @media (min-width: 1536px) {
            .hero-main-heading {
                font-size: 64px !important;
            }
        }
        .hero-wave-svg {
            height: 150px !important;
        }
        @media (min-width: 640px) {
            .hero-wave-svg {
                height: 195px !important;
            }
        }
        @media (min-width: 768px) {
            .hero-wave-svg {
                height: 240px !important;
            }
        }
        @media (min-width: 1024px) {
            .hero-wave-svg {
                height: 280px !important;
            }
        }
        @media (min-width: 1280px) {
            .hero-wave-svg {
                height: 325px !important;
            }
        }
        @media (min-width: 1536px) {
            .hero-wave-svg {
                height: 365px !important;
            }
        }
        @keyframes heroFeatureMarquee {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }
        .hero-marquee-viewport {
            width: 100%;
            overflow: hidden;
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 10%, #000 90%, transparent 100%);
            mask-image: linear-gradient(to right, transparent 0%, #000 10%, #000 90%, transparent 100%);
        }
        .hero-marquee-track {
            display: flex;
            align-items: center;
            width: max-content;
            animation: heroFeatureMarquee 26s linear infinite;
            will-change: transform;
        }
        .hero-marquee-viewport:hover .hero-marquee-track {
            animation-play-state: paused;
        }
        .hero-marquee-group {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding-right: 1.5rem;
            white-space: nowrap;
        }
        @media (min-width: 640px) {
            .hero-marquee-group {
                gap: 2.25rem;
                padding-right: 2.25rem;
            }
        }
        @media (max-width: 767px) {
            #hero-parallax-bg {
                background-size: cover !important;
                background-position: 38% center !important;
            }
        }
        @media (max-width: 1023px) {
            #featured-themes-marquee {
                -webkit-overflow-scrolling: touch;
                overscroll-behavior-x: contain;
                scroll-snap-type: x proximity;
                touch-action: pan-x pan-y;
                scrollbar-width: none;
                -ms-overflow-style: none;
            }
            #featured-themes-marquee::-webkit-scrollbar {
                display: none;
            }
            #featured-themes-track {
                padding-left: calc(50% - 98px) !important;
                padding-right: calc(50% - 98px) !important;
            }
            .featured-theme-card {
                scroll-snap-align: center;
            }
        }
    </style>

    <!-- Hero Scroll Stage (Banner Sticky Sementara Teks & HP Naik Memudar Sebelum Masuk Section Tema) -->
    <div id="beranda-stage" class="relative w-full">
        <!-- Hero Section - Landscape Couple & Smartphone Mockup -->
        <section
            id="beranda"
            class="relative overflow-hidden pt-24 pb-14 sm:pt-28 sm:pb-20 md:pt-28 md:pb-24 lg:pt-20 lg:pb-28 xl:pt-20 xl:pb-32 min-h-[480px] sm:min-h-[540px] lg:min-h-screen flex items-center w-full"
            style="background-color: #0F172A;"
        >
        <!-- Foto Latar Banner (Full Pengantin Terlihat Jelas di Atas Navy + Parallax Scroll) -->
        <div
            id="hero-parallax-bg"
            class="absolute inset-x-0 z-0 pointer-events-none select-none will-change-transform"
            style="top: -4%; height: 106%; background-image: url('{{ asset('images/hero-banner-v2.jpg') }}?v=20261204_02'); background-size: cover; background-position: center 80%; opacity: 0.36;"
            aria-hidden="true"
        ></div>

        <!-- Soft Readability Vignette (nuansa navy digelapkan sedikit agar teks putih kontras) -->
        <div
            class="absolute inset-0 z-0 pointer-events-none"
            style="background: linear-gradient(90deg, rgba(15, 23, 42, 0.72) 0%, rgba(15, 23, 42, 0.44) 52%, rgba(15, 23, 42, 0.30) 100%);"
            aria-hidden="true"
        ></div>

        <div class="relative z-20 w-full max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="px-3.5 sm:px-5">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 xl:gap-8 items-center">
                <!-- Left Column: Slogan, Typewriter, Description, CTAs (Naik & Memudar Saat Scroll) -->
                <div id="hero-parallax-text" class="lg:col-span-7 text-center lg:text-left space-y-3 sm:space-y-3.5 z-10 lg:pr-2 xl:pr-4" style="will-change: transform, opacity;">
                    <!-- Main Heading: Solusi Undangan Digital Modern & Praktis Untuk Hari Pernikahanmu (3 Baris) -->
                    <h1 class="hero-main-heading reveal-init reveal-up delay-250 text-white font-heading font-bold text-[32px] sm:text-[40px] md:text-[50px] lg:text-[52px] xl:text-[58px] 2xl:text-[64px]" style="font-family: 'Outfit', var(--font-heading); line-height: 1.06; letter-spacing: -0.025em;">
                        <span class="block">Undangan Digital</span>
                        <span class="block text-[#FF2E3A]">Modern &amp; Praktis</span>
                        <span class="block">Untuk Hari Bahagiamu</span>
                    </h1>

                    <p class="reveal-init reveal-up delay-400 font-sans text-slate-300 text-xs sm:text-sm lg:text-base font-normal leading-relaxed max-w-lg mx-auto lg:mx-0">
                        Hadirkan undangan pernikahan digital yang menarik dan praktis, dengan tampilan yang berkesan serta mudah dibagikan kepada keluarga, teman, dan orang-orang terdekat.  
                    </p>

                    <div class="reveal-init reveal-up delay-550 flex flex-row gap-2.5 sm:gap-4 justify-center lg:justify-start pt-1 sm:pt-2">
                        <a
                            href="{{ route('themes.index') }}"
                            class="group flex-1 sm:flex-initial px-4 sm:px-7 py-2.5 sm:py-3.5 rounded-xl text-white text-xs sm:text-base lg:text-base font-semibold bg-[#FF2E3A] hover:bg-[#E01E2A] shadow-[0_4px_14px_rgba(255,46,58,0.35)] hover:shadow-[0_6px_20px_rgba(255,46,58,0.45)] transition-all duration-300 flex items-center justify-center gap-1.5 sm:gap-2 cursor-pointer text-center"
                        >
                            <span class="sm:hidden">Lihat Tema</span>
                            <span class="hidden sm:inline">Lihat Koleksi Tema</span>
                            <svg class="w-3.5 h-3.5 sm:w-5 sm:h-5 group-hover:translate-x-1 transition-transform shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        @auth
                            <a
                                href="{{ route('dashboard') }}"
                                class="flex-1 sm:flex-initial px-4 sm:px-7 py-2.5 sm:py-3.5 rounded-xl text-xs sm:text-base lg:text-base font-semibold border-2 border-white/30 text-white hover:bg-white/10 hover:border-white transition-all duration-300 flex items-center justify-center cursor-pointer text-center whitespace-nowrap"
                            >
                                <span class="sm:hidden">Dashboard</span>
                                <span class="hidden sm:inline">Ke Dashboard Saya</span>
                            </a>
                        @else
                            <a
                                href="{{ route('register') }}"
                                class="flex-1 sm:flex-initial px-4 sm:px-7 py-2.5 sm:py-3.5 rounded-xl text-xs sm:text-base lg:text-base font-semibold border-2 border-white/30 text-white hover:bg-white/10 hover:border-white transition-all duration-300 flex items-center justify-center cursor-pointer text-center whitespace-nowrap"
                            >
                                <span class="sm:hidden">Buat Gratis</span>
                                <span class="hidden sm:inline">Buat Undangan Gratis</span>
                            </a>
                        @endauth
                    </div>

                    <!-- Trust badges (Auto Scroll Marquee Ke Kiri & Fade Out) -->
                    <div class="reveal-init reveal-up delay-700 pt-2 sm:pt-3 hero-marquee-viewport text-xs sm:text-sm text-slate-300">
                        <div class="hero-marquee-track">
                            @for($m = 0; $m < 2; $m++)
                            <div class="hero-marquee-group" @if($m === 1) aria-hidden="true" @endif>
                                <span class="inline-flex items-center gap-2 font-medium shrink-0">
                                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" />
                                    </svg>
                                    <span>20 Pilihan Tema</span>
                                </span>
                                <span class="inline-flex items-center gap-2 font-medium shrink-0">
                                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 9 10.5-3m0 6.553v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 1 1-.99-3.467l2.31-.66a2.25 2.25 0 0 0 1.632-2.163Zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 0 1-.99-3.467l2.31-.66A2.25 2.25 0 0 0 9 15.553Z" />
                                    </svg>
                                    <span>RSVP &amp; Lagu</span>
                                </span>
                                <span class="inline-flex items-center gap-2 font-medium shrink-0">
                                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                                    </svg>
                                    <span>Amplop Digital</span>
                                </span>
                                <span class="inline-flex items-center gap-2 font-medium shrink-0">
                                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    <span>Navigasi Maps</span>
                                </span>
                                <span class="inline-flex items-center gap-2 font-medium shrink-0">
                                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    <span>Countdown</span>
                                </span>
                                <span class="inline-flex items-center gap-2 font-medium shrink-0">
                                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                    </svg>
                                    <span>Gallery Foto</span>
                                </span>
                                <span class="inline-flex items-center gap-2 font-medium shrink-0">
                                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" />
                                    </svg>
                                    <span>Share</span>
                                </span>
                            </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <!-- Right Column: 3D Dual-Phone Mockup (Naik & Memudar Saat Scroll) -->
                <style>
                    @media (max-width: 639px) {
                        .hero-phone-container {
                            max-width: 245px !important;
                        }
                        .hero-phone-img {
                            max-height: 270px !important;
                        }
                    }
                    @media (min-width: 1024px) {
                        #hero-parallax-phones {
                            margin-top: -32px !important;
                            padding-top: 0 !important;
                        }
                    }
                </style>
                <div id="hero-parallax-phones" class="lg:col-span-5 relative w-full flex items-center justify-center lg:justify-center z-20 mt-4 sm:mt-6 lg:mt-0 pt-1 sm:pt-4" style="will-change: transform, opacity;">
                    <div class="hero-phone-container reveal-init reveal-scale delay-200 relative w-full max-w-xs sm:max-w-sm lg:max-w-[390px] xl:max-w-[430px] group">
                        <!-- Soft Ambient Radial Glow Behind Phones (dikurangi agar tidak ada bayangan putih berlebih) -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-[#FF2E3A]/10 via-[#DBF6FF]/5 to-transparent rounded-full blur-3xl -z-10 transform scale-95 pointer-events-none opacity-40"></div>

                        <!-- Floating 3D Phones Graphic -->
                        <div class="relative animate-float transition-all duration-700 ease-out group-hover:scale-[1.03] group-hover:-translate-y-2">
                            <img
                                src="{{ asset('images/hero-3d-phones.png') }}?v=20261128_01"
                                alt="Model 3D Undangan Digital SimpulTemu"
                                class="hero-phone-img w-full h-auto mx-auto object-contain drop-shadow-[0_20px_35px_rgba(0,0,0,0.6)] select-none"
                                style="max-height: clamp(260px, 44vh, 420px);"
                                loading="eager"
                            />

                            <!-- Interactive Live Demo Floating Button -->
                            <div class="absolute -bottom-2 sm:-bottom-2.5 right-0 sm:-right-2 md:-right-4 z-30 pointer-events-auto">
                                <a
                                    href="{{ route('themes.demo', ['theme' => 1]) }}"
                                    class="inline-flex items-center gap-1.5 sm:gap-2 px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl bg-[#FF2E3A] hover:bg-[#E01E2A] text-white text-xs sm:text-sm font-bold shadow-[0_8px_20px_rgba(255,46,58,0.45)] hover:shadow-[0_12px_28px_rgba(255,46,58,0.6)] transition-all duration-300 transform hover:scale-105 active:scale-95 cursor-pointer whitespace-nowrap"
                                >
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                    <span>Lihat Demo Live</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>

        <!-- Multi-Layer Sweeping Wave Divider (Persis Referensi: Melengkung Naik ke Kanan Membingkai HP) -->
        <div class="absolute bottom-0 left-0 right-0 w-full overflow-hidden leading-none z-10 pointer-events-none">
            <svg class="hero-wave-svg relative block w-full h-[120px] sm:h-[160px] md:h-[200px] lg:h-[240px] xl:h-[280px] 2xl:h-[320px]" viewBox="0 0 1440 300" preserveAspectRatio="none">
                <!-- Layer 1: Pita Atas (Soft Translucent Ice-Blue) yang naik tinggi di belakang HP hingga 42/300 -->
                <path d="M0,245 C360,260 540,210 720,150 C900,90 1180,45 1440,42 L1440,300 L0,300 Z" fill="#DBF6FF" opacity="0.30"></path>
                <!-- Layer 2: Pita Tengah (Luminous Pastel Ice-Blue) membingkai di antara pita atas dan putih dasar -->
                <path d="M0,248 C380,262 580,225 760,175 C940,125 1220,108 1440,115 L1440,300 L0,300 Z" fill="#DBF6FF" opacity="0.60"></path>
                <!-- Layer 3: Gelombang Solid Mint/Biru Muda Lembut (Menyatu dengan #tema-pilihan) -->
                <path d="M0,235 C280,268 560,235 850,185 C1140,135 1300,175 1440,215 L1440,300 L0,300 Z" fill="#F2FBFF"></path>
            </svg>
        </div>
        </section>
    </div>

    <!-- Featured Themes Scroll Stage (Pin di Tengah Layar & Geser Horizontal 5 Kartu ke Kanan Saat Scroll) -->
    <div id="tema-pilihan-stage" class="relative w-full" style="background-color: #F2FBFF;">
    <section id="tema-pilihan" class="relative pt-14 sm:pt-16 lg:pt-16 pb-8 sm:pb-10 lg:pb-8 border-b border-slate-200 overflow-hidden w-full" style="background-color: #F2FBFF;">
        <div
            class="absolute inset-x-0 top-0 h-14 z-0 pointer-events-none"
            style="background: linear-gradient(to bottom, #F2FBFF 0%, rgba(242, 251, 255, 0) 100%);"
            aria-hidden="true"
        ></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-3 sm:mb-4 space-y-1.5 sm:space-y-2">
                <span class="reveal-init reveal-down delay-100 inline-block px-4 py-1.5 rounded-full text-xs font-semibold tracking-wider uppercase bg-[#DBF6FF] text-[#0284C7] border border-[#BAEAF8]">
                    Koleksi Desain Pernikahan
                </span>
                <h2 class="reveal-init reveal-up delay-250 font-heading text-3xl sm:text-4xl xl:text-5xl font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                    Koleksi Tema <span class="text-[#FF2E3A]">Pilihan</span>
                </h2>
                <p class="reveal-init reveal-up delay-400 text-sm sm:text-base lg:text-lg text-slate-600 max-w-2xl mx-auto font-normal">
                    Dibuat dengan desain menarik, pilihan warna yang serasi, dan tampilan yang nyaman dilihat untuk momen spesial Anda.
                </p>
            </div>

            <!-- Horizontal Scroll Track (Kartu Tema Coverflow - Tengah Lebih Besar & Halus Saat Scroll) -->
            <div class="relative -mx-2 sm:mx-0">
                <!-- Soft Left & Right Fade Edges (Di luar area scroll agar tidak ikut bergeser ke tengah layar) -->
                <div class="hidden sm:block absolute inset-y-0 left-0 w-10 sm:w-16 z-30 pointer-events-none" style="background: linear-gradient(to right, #F2FBFF, transparent);"></div>
                <div class="hidden sm:block absolute inset-y-0 right-0 w-10 sm:w-16 z-30 pointer-events-none" style="background: linear-gradient(to left, #F2FBFF, transparent);"></div>

                <div id="featured-themes-marquee" class="relative overflow-x-auto lg:overflow-hidden py-3 sm:py-4">
                    <div id="featured-themes-track" class="flex items-center will-change-transform px-2 lg:px-0" style="gap: 0.85rem; width: max-content;">
                    @foreach($themes->take(10) as $theme)
                        @php
                            $isPremium = !empty($theme['is_premium']) || ($theme['tier'] ?? '') === 'premium';
                            $priceFormatted = ($theme['price'] ?? 0) > 0 ? 'Rp ' . number_format($theme['price'], 0, ',', '.') : 'Gratis';
                        @endphp
                        <div class="featured-theme-card relative bg-white rounded-xl sm:rounded-2xl overflow-hidden shadow-xs hover:shadow-xl border border-slate-200 transition-shadow duration-300 flex flex-col justify-between group shrink-0" style="width: clamp(185px, 17vw, 225px); transform-origin: center center; will-change: transform, opacity;">
                            <!-- Top Section with Phone Mockup -->
                            <div class="p-1.5 sm:p-2 bg-gradient-to-b from-[#F7F4EE] to-[#EBE4D8] flex flex-col items-center justify-center relative overflow-hidden">
                                <!-- Pill badges inside card matching Katalog Tema -->
                                <div class="w-full flex items-center justify-between mb-0.5 z-10">
                                    <span class="px-1.5 py-0.5 rounded-full text-[8px] font-semibold uppercase tracking-wider bg-white/90 backdrop-blur-md text-stone-700 border border-stone-200 shadow-2xs">
                                        {{ $isPremium ? 'Premium' : 'Basic' }}
                                    </span>
                                    <span class="px-1.5 py-0.5 rounded-full text-[8px] font-semibold uppercase tracking-wider shadow-2xs {{ $isPremium ? 'bg-amber-500 text-stone-950 font-bold' : 'bg-emerald-600 text-white' }}">
                                        {{ $priceFormatted }}
                                    </span>
                                </div>

                                <!-- Smartphone Mockup View inside card -->
                                <div style="transform: scale(0.78); transform-origin: center; margin-top: -1.45rem; margin-bottom: -1.45rem;">
                                    {!! $theme['mockup_html'] !!}
                                </div>
                            </div>

                            <!-- Details & Actions -->
                            <div class="p-2 sm:p-2.5 flex-1 flex flex-col justify-between space-y-1.5 bg-white">
                                <div>
                                    <div class="flex items-center justify-between gap-1">
                                        <h3 class="font-heading font-serif text-xs sm:text-[13px] font-bold text-stone-900 group-hover:text-[#FF2E3A] transition-colors truncate">
                                            {{ $theme['name'] }}
                                        </h3>
                                        @if(!empty($theme['layout']))
                                            <span class="text-[7.5px] sm:text-[8.5px] uppercase font-mono px-1.5 py-0.5 rounded bg-stone-100 text-stone-500 shrink-0">
                                                {{ $theme['layout'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-[10px] sm:text-xs text-slate-600 line-clamp-2 mt-1 leading-relaxed">
                                        {{ $theme['description'] }}
                                    </p>
                                </div>

                                <div class="pt-2 sm:pt-2.5 border-t border-slate-100 flex items-center justify-between gap-1">
                                    <span class="text-xs sm:text-sm lg:text-base font-bold text-[#FF2E3A]">
                                        {{ $priceFormatted }}
                                    </span>
                                    <a
                                        href="{{ route('themes.show', $theme['id']) }}"
                                        class="text-[9.5px] sm:text-xs font-semibold px-2 sm:px-3 py-1 sm:py-1.5 rounded-lg text-[#FF2E3A] bg-[#DBF6FF] hover:bg-[#FF2E3A] hover:text-white border border-[#BAEAF8] transition-all duration-300 cursor-pointer whitespace-nowrap"
                                    >
                                        <span class="sm:hidden">Detail &rarr;</span>
                                        <span class="hidden sm:inline">Lihat Detail &rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                </div>
            </div>

            <div class="mt-4 sm:mt-5 text-center">
                <a
                    href="{{ route('themes.index') }}"
                    class="reveal-init reveal-scale delay-200 inline-block px-8 py-3 rounded-full text-sm sm:text-base text-white font-semibold bg-[#FF2E3A] hover:bg-[#E01E2A] shadow-[0_4px_14px_rgba(255,46,58,0.25)] hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300 cursor-pointer"
                >
                    Jelajahi Semua 20 Tema
                </a>
            </div>
        </div>
    </section>
    </div>

    <!-- Features Section (Parallax Background + Navy Transparency Overlay) -->
    <section id="fitur" class="relative py-10 sm:py-14 border-b border-slate-800 overflow-hidden" style="background-color: #0F172A;">
        <!-- Parallax Background Photo Layer (bergerak lebih santai saat scroll) -->
        <div
            id="fitur-parallax-bg"
            class="absolute inset-x-0 z-0 pointer-events-none select-none will-change-transform"
            style="top: -35%; height: 170%; background-image: url('{{ asset('images/arch-blue-v2.jpg') }}?v=20261204_01'); background-size: cover; background-position: center center; opacity: 0.36;"
            aria-hidden="true"
        ></div>

        <!-- Navy Transparency Overlay (selaras dengan banner beranda) -->
        <div
            class="absolute inset-0 z-0 pointer-events-none"
            style="background: linear-gradient(180deg, rgba(15, 23, 42, 0.68) 0%, rgba(15, 23, 42, 0.44) 50%, rgba(15, 23, 42, 0.70) 100%);"
            aria-hidden="true"
        ></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6 sm:mb-10 space-y-2 sm:space-y-3">
                <span class="reveal-init reveal-down delay-100 inline-block px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-xs font-semibold tracking-wider uppercase backdrop-blur-md" style="background-color: rgba(219, 246, 255, 0.14); color: #DBF6FF; border: 1px solid rgba(219, 246, 255, 0.3);">
                    Fitur Terlengkap
                </span>
                <h2 class="reveal-init reveal-up delay-250 font-heading text-2xl sm:text-4xl md:text-5xl font-bold text-white" style="font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                    Semua Kebutuhan Acara dalam <span class="text-[#FF2E3A]">Satu Tautan</span>
                </h2>
                <p class="reveal-init reveal-up delay-400 text-xs sm:text-lg text-slate-300 max-w-2xl mx-auto font-normal">
                   Beragam fitur praktis hadir untuk memudahkan pengelolaan undangan sekaligus memberikan pengalaman menarik, interaktif, dan personal bagi para tamu.
                </p>
            </div>

            @php
                $featuresList = [
                    [
                        'title' => 'Unlimited Share',
                        'svg' => '<svg class="w-7 h-7 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m22 2-7 20-4-9-9-4Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 2 11 13"/></svg>'
                    ],
                    [
                        'title' => 'Custom Nama Tamu',
                        'svg' => '<svg class="w-7 h-7 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 0 0-3-3.87"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'
                    ],
                    [
                        'title' => 'RSVP',
                        'svg' => '<svg class="w-7 h-7 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>'
                    ],
                    [
                        'title' => 'Gallery Foto',
                        'svg' => '<svg class="w-7 h-7 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>'
                    ],
                    [
                        'title' => 'Countdown',
                        'svg' => '<svg class="w-7 h-7 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'
                    ],
                    [
                        'title' => 'Amplop Digital',
                        'svg' => '<svg class="w-7 h-7 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>'
                    ],
                    [
                        'title' => 'Ucapan & Doa',
                        'svg' => '<svg class="w-7 h-7 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>'
                    ],
                    [
                        'title' => 'Navigasi Maps',
                        'svg' => '<svg class="w-7 h-7 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>'
                    ],
                ];
            @endphp

            <div class="grid grid-cols-2 gap-2.5 sm:gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach($featuresList as $fIdx => $feat)
                    @php
                        $colIdx = $fIdx % 4;
                        $rowIdx = floor($fIdx / 4);
                        $featDelay = 'delay-' . (100 + $colIdx * 150 + $rowIdx * 100);
                        $revealDirections = [
                            'reveal-left', 'reveal-down', 'reveal-down', 'reveal-right',
                            'reveal-left', 'reveal-up', 'reveal-up', 'reveal-right',
                        ];
                        $revealDir = $revealDirections[$fIdx] ?? 'reveal-up';
                    @endphp
                    <div class="reveal-init {{ $revealDir }} {{ $featDelay }} feature-navy-glass-card p-3 sm:p-6 rounded-xl sm:rounded-2xl text-center hover:-translate-y-1 flex flex-col items-center justify-center">
                        <div class="feature-navy-glass-icon inline-flex items-center justify-center w-10 h-10 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl mb-2 sm:mb-4 shrink-0 [&>svg]:w-5 [&>svg]:h-5 sm:[&>svg]:w-7 sm:[&>svg]:h-7">
                            {!! $feat['svg'] !!}
                        </div>
                        <h3 class="font-heading font-bold text-xs sm:text-base line-clamp-2" style="color: #F1F6FC;">
                            {{ $feat['title'] }}
                        </h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section id="tentang" class="relative py-12 sm:py-24 border-b border-slate-200 overflow-hidden" style="background-color: #F2FBFF;">

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 sm:mb-16 space-y-2 sm:space-y-3">
                <span class="reveal-init reveal-down delay-100 inline-block px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-xs font-semibold tracking-wider uppercase bg-[#DBF6FF] text-[#0284C7] border border-[#BAEAF8]">
                    Keunggulan SimpulTemu
                </span>
                <h2 class="reveal-init reveal-up delay-250 font-heading text-2xl sm:text-4xl md:text-5xl font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                    Mengapa <span class="text-[#FF2E3A]">Memilih</span> Kami?
                </h2>
            </div>

            @php
                $benefitsList = [
                    [
                        'title' => 'Harga Terjangkau',
                        'description' => 'Dengan harga terjangkau, kamu akan mendapatkan undangan digital premium desain yang menarik',
                        'svg' => '<svg class="w-8 h-8 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><line x1="12" x2="12" y1="2" y2="22"/><path stroke-linecap="round" stroke-linejoin="round" d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
                        'class' => 'reveal-left delay-150',
                    ],
                    [
                        'title' => 'Bebas Revisi',
                        'description' => 'Revisi data undangan tanpa batasan dan tanpa biaya tambahan kapan saja',
                        'svg' => '<svg class="w-8 h-8 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 3v5h-5"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H3v5"/></svg>',
                        'class' => 'reveal-up delay-350',
                    ],
                    [
                        'title' => 'Pengerjaan Cepat',
                        'description' => 'Buat undangan dalam hitungan menit secara mandiri tanpa koding',
                        'svg' => '<svg class="w-8 h-8 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
                        'class' => 'reveal-right delay-550 col-span-2 md:col-span-1',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-2 md:grid-cols-3 gap-2.5 sm:gap-8">
                @foreach($benefitsList as $bIdx => $b)
                    <div class="reveal-init {{ $b['class'] }} bg-white p-3.5 sm:p-8 rounded-xl sm:rounded-3xl text-center border border-slate-200 shadow-xs hover:shadow-lg transform hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-start">
                        <div class="inline-flex items-center justify-center w-10 h-10 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl bg-[#DBF6FF] text-[#FF2E3A] mb-2.5 sm:mb-6 border border-[#BAEAF8] shrink-0 [&>svg]:w-5 [&>svg]:h-5 sm:[&>svg]:w-8 sm:[&>svg]:h-8">
                            {!! $b['svg'] !!}
                        </div>
                        <h3 class="font-heading text-xs sm:text-xl font-bold mb-1 sm:mb-3 text-slate-900">
                            {{ $b['title'] }}
                        </h3>
                        <p class="text-slate-600 font-normal leading-relaxed text-[11px] sm:text-base">
                            {{ $b['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-14 sm:py-24 overflow-hidden" style="background-color: #F2FBFF;">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 sm:space-y-7">
            <span class="reveal-init reveal-down delay-100 inline-block px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-xs font-semibold tracking-wider uppercase bg-[#DBF6FF] text-[#0284C7] border border-[#BAEAF8]">
                Wujudkan Hari Istimewa
            </span>
            <h2 class="reveal-init reveal-up delay-250 font-heading text-2xl sm:text-4xl md:text-5xl font-bold leading-tight" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                Siap Membagikan Kebahagiaan Anda dengan <span class="text-[#FF2E3A]">Undangan Sempurna?</span>
            </h2>
            <p class="reveal-init reveal-up delay-400 text-xs sm:text-lg text-slate-600 font-normal max-w-2xl mx-auto">
                Mulai sekarang juga. Pilih tema favorit Anda secara gratis, atau upgrade ke tema Premium kapan saja.
            </p>
            <div class="reveal-init reveal-scale delay-550 pt-2">
                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-block px-8 py-3.5 sm:px-12 sm:py-5 rounded-full text-white font-semibold text-sm sm:text-lg bg-[#FF2E3A] hover:bg-[#E01E2A] shadow-[0_4px_14px_rgba(255,46,58,0.25)] hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 cursor-pointer"
                    >
                        Kelola Undangan di Dashboard
                    </a>
                @else
                    <a
                        href="{{ route('register') }}"
                        class="inline-block px-8 py-3.5 sm:px-12 sm:py-5 rounded-full text-white font-semibold text-sm sm:text-lg bg-[#FF2E3A] hover:bg-[#E01E2A] shadow-[0_4px_14px_rgba(255,46,58,0.25)] hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 cursor-pointer"
                    >
                        Buat Undangan Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const stage = document.getElementById('tema-pilihan-stage');
    const section = document.getElementById('tema-pilihan');
    const marquee = document.getElementById('featured-themes-marquee');
    const track = document.getElementById('featured-themes-track');
    if (!stage || !section || !marquee || !track) {
        return;
    }

    const cards = Array.from(track.querySelectorAll('.featured-theme-card'));
    let cachedCardCenters = [];
    let cachedMarqueeWidth = 0;
    let cachedTrackWidth = 0;
    let cachedStageRange = 0;

    const measureLayout = function() {
        cachedMarqueeWidth = marquee.clientWidth;
        cachedTrackWidth = track.scrollWidth;
        cachedStageRange = stage.offsetHeight - section.offsetHeight;
        cachedCardCenters = cards.map(function(card) {
            return card.offsetLeft + (card.offsetWidth / 2);
        });
    };

    const updateCardScales = function(currentTrackX) {
        if (cachedMarqueeWidth <= 0) return;

        const isMobile = window.innerWidth < 1024;
        const viewportCenter = isMobile
            ? (marquee.scrollLeft + (cachedMarqueeWidth / 2))
            : ((cachedMarqueeWidth / 2) - currentTrackX);
        const maxDist = Math.max(220, cachedMarqueeWidth * 0.52);

        for (let i = 0; i < cards.length; i++) {
            const cardCenter = cachedCardCenters[i] || 0;
            const norm = Math.min(1, Math.abs(cardCenter - viewportCenter) / maxDist);
            // Smooth cosine curve: tengah paling besar (1.07), samping mengecil bertahap hingga (0.78)
            const weight = (Math.cos(norm * Math.PI) + 1) / 2;
            const scale = 0.78 + (0.29 * weight);
            const opacity = 0.72 + (0.28 * weight);
            const zIndex = Math.round(1 + weight * 20);

            const card = cards[i];
            card.style.transform = `translate3d(0, 0, 0) scale(${scale.toFixed(4)})`;
            card.style.opacity = opacity.toFixed(3);
            card.style.zIndex = String(zIndex);
        }
    };

    let ticking = false;
    const updateHorizontalSlide = function() {
        if (window.innerWidth < 1024 || cachedStageRange <= 40 || cards.length === 0) {
            track.style.transform = 'translate3d(0, 0, 0)';
            ticking = false;
            return;
        }

        const stageRect = stage.getBoundingClientRect();
        const scrolledInside = -stageRect.top;
        const progress = Math.min(1, Math.max(0, scrolledInside / cachedStageRange));

        // Mulai dari kartu terakhir di tengah, lalu saat scroll turun bergeser hingga kartu pertama berada di tengah
        const firstCenter = cachedCardCenters[0] || 0;
        const lastCenter = cachedCardCenters[cards.length - 1] || firstCenter;
        const startX = (cachedMarqueeWidth / 2) - lastCenter;
        const endX = (cachedMarqueeWidth / 2) - firstCenter;
        const currentX = startX + ((endX - startX) * progress);

        track.style.transform = `translate3d(${currentX.toFixed(2)}px, 0, 0)`;
        updateCardScales(currentX);
        ticking = false;
    };

    window.addEventListener('scroll', function() {
        if (window.innerWidth < 1024) return;
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(updateHorizontalSlide);
        }
    }, { passive: true });

    let mobileTicking = false;
    marquee.addEventListener('scroll', function() {
        if (!mobileTicking) {
            mobileTicking = true;
            requestAnimationFrame(function() {
                updateCardScales(0);
                mobileTicking = false;
            });
        }
    }, { passive: true });

    window.addEventListener('resize', function() {
        measureLayout();
        updateHorizontalSlide();
        if (window.innerWidth < 1024) {
            updateCardScales(0);
        }
    }, { passive: true });

    measureLayout();
    updateHorizontalSlide();
    if (window.innerWidth < 1024 && cards.length > 0) {
        const middleIndex = Math.floor(cards.length / 2);
        const targetCenter = cachedCardCenters[middleIndex] || 0;
        marquee.scrollLeft = Math.max(0, targetCenter - (cachedMarqueeWidth / 2));
        updateCardScales(0);
    }
});

// Efek Parallax halus pada latar belakang section Fitur
document.addEventListener('DOMContentLoaded', function() {
    const fiturSection = document.getElementById('fitur');
    const fiturBg = document.getElementById('fitur-parallax-bg');
    if (!fiturSection || !fiturBg) {
        return;
    }

    let parallaxTicking = false;
    const updateParallax = function() {
        const rect = fiturSection.getBoundingClientRect();
        const viewportH = window.innerHeight || 800;
        if (rect.bottom >= 0 && rect.top <= viewportH) {
            const centerOffset = (viewportH * 0.5) - (rect.top + rect.height * 0.5);
            const translateY = Math.max(-180, Math.min(180, centerOffset * 0.55));
            fiturBg.style.transform = `translate3d(0, ${translateY}px, 0)`;
        }
        parallaxTicking = false;
    };

    window.addEventListener('scroll', function() {
        if (!parallaxTicking) {
            parallaxTicking = true;
            requestAnimationFrame(updateParallax);
        }
    }, { passive: true });

    window.addEventListener('resize', updateParallax, { passive: true });
    updateParallax();
});

// Efek Sticky Hero Parallax & Fade (Teks + HP naik & memudar dulu sebelum masuk section Tema)
document.addEventListener('DOMContentLoaded', function() {
    const heroStage = document.getElementById('beranda-stage');
    const heroSection = document.getElementById('beranda');
    const heroBg = document.getElementById('hero-parallax-bg');
    const heroText = document.getElementById('hero-parallax-text');
    const heroPhones = document.getElementById('hero-parallax-phones');
    if (!heroStage || !heroSection || !heroBg || !heroText) {
        return;
    }

    let heroTicking = false;
    const updateHeroParallax = function() {
        const scrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
        const stageRange = heroStage.offsetHeight - heroSection.offsetHeight;

        if (stageRange > 40) {
            const progress = Math.min(1, Math.max(0, scrollY / stageRange));
            const bgShiftY = progress * 24;
            const textShiftY = -(progress * 65);
            const phonesShiftY = -(progress * 55);
            const contentOpacity = Math.max(0, 1 - (progress * 1.45));

            heroBg.style.transform = `translate3d(0, ${bgShiftY}px, 0)`;

            heroText.style.transform = `translate3d(0, ${textShiftY}px, 0)`;
            heroText.style.opacity = contentOpacity.toFixed(3);
            heroText.style.pointerEvents = contentOpacity <= 0.05 ? 'none' : '';

            if (heroPhones) {
                heroPhones.style.transform = `translate3d(0, ${phonesShiftY}px, 0)`;
                heroPhones.style.opacity = contentOpacity.toFixed(3);
                heroPhones.style.pointerEvents = contentOpacity <= 0.05 ? 'none' : '';
            }
        } else {
            const heroHeight = heroSection.offsetHeight || 600;
            const progress = Math.min(1, scrollY / (heroHeight * 0.65));
            const bgShiftY = Math.min(heroHeight * 0.14, scrollY * 0.24);
            const textShiftY = -(progress * 70);
            const contentOpacity = Math.max(0, 1 - (progress * 1.15));

            heroBg.style.transform = `translate3d(0, ${bgShiftY}px, 0)`;
            heroText.style.transform = `translate3d(0, ${textShiftY}px, 0)`;
            heroText.style.opacity = contentOpacity.toFixed(3);
            heroText.style.pointerEvents = contentOpacity <= 0.05 ? 'none' : '';

            if (heroPhones) {
                heroPhones.style.transform = `translate3d(0, ${textShiftY * 0.8}px, 0)`;
                heroPhones.style.opacity = contentOpacity.toFixed(3);
                heroPhones.style.pointerEvents = contentOpacity <= 0.05 ? 'none' : '';
            }
        }

        heroTicking = false;
    };

    window.addEventListener('scroll', function() {
        if (!heroTicking) {
            heroTicking = true;
            requestAnimationFrame(updateHeroParallax);
        }
    }, { passive: true });

    window.addEventListener('resize', updateHeroParallax, { passive: true });
    updateHeroParallax();
});
</script>
@endpush

