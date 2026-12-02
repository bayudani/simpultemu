@extends('layouts.dashboard')

@section('title', 'Tema Undangan')

@section('content')
<div class="space-y-6">
    <!-- Header & Filter -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#DBF6FF] text-[#0284C7] border border-[#BAEAF8] mb-1.5">
                Koleksi Desain Eksklusif
            </span>
            <h1 class="font-heading text-xl sm:text-2xl font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                20 Tema Undangan Pernikahan
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                Pilih desain favorit Anda: 10 tema Basic (gratis untuk undangan pertama) dan 10 tema Premium (Rp59.000/undangan).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button" onclick="filterDashThemes('all')" id="dash-filter-all" class="dash-theme-tab px-4 py-2 rounded-xl text-xs font-bold bg-[#FF2E3A] text-white shadow-xs transition cursor-pointer">
                Semua ({{ $themes->count() }})
            </button>
            <button type="button" onclick="filterDashThemes('basic')" id="dash-filter-basic" class="dash-theme-tab px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition cursor-pointer">
                Basic ({{ $themes->where('is_premium', false)->count() }})
            </button>
            <button type="button" onclick="filterDashThemes('premium')" id="dash-filter-premium" class="dash-theme-tab px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition cursor-pointer">
                Premium ({{ $themes->where('is_premium', true)->count() }})
            </button>
        </div>
    </div>

    <!-- 20 Themes Grid -->
    <style>
        .dash-theme-mockup-wrap {
            transform: scale(0.56);
            transform-origin: center;
            margin-top: -3.2rem;
            margin-bottom: -3.2rem;
        }
        @media (min-width: 640px) {
            .dash-theme-mockup-wrap {
                transform: scale(0.84);
                margin-top: -1rem;
                margin-bottom: -1rem;
            }
        }
    </style>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
        @foreach($themes as $theme)
            @php
                $isPremium = !empty($theme['is_premium']) || ($theme['tier'] ?? '') === 'premium';
                $priceFormatted = ($theme['price'] ?? 0) > 0 ? 'Rp ' . number_format($theme['price'], 0, ',', '.') : 'Gratis';
            @endphp
            <div class="dash-theme-card bg-white rounded-xl sm:rounded-2xl overflow-hidden shadow-xs hover:shadow-lg border border-slate-200 transition-all duration-300 flex flex-col justify-between group" data-tier="{{ $isPremium ? 'premium' : 'basic' }}">
                <!-- Top Section with Phone Mockup -->
                <div class="p-1.5 sm:p-3 bg-gradient-to-b from-[#F7F4EE] to-[#EBE4D8] flex flex-col items-center justify-center relative overflow-hidden">
                    <div class="w-full flex items-center justify-between mb-1 sm:mb-1.5 z-10">
                        <span class="px-1.5 sm:px-2 py-0.5 rounded-full text-[8px] sm:text-[9px] font-semibold uppercase tracking-wider bg-white/90 text-stone-700 border border-stone-200">
                            {{ $isPremium ? 'Premium' : 'Basic' }}
                        </span>
                        <span class="px-1.5 sm:px-2 py-0.5 rounded-full text-[8px] sm:text-[9px] font-semibold uppercase tracking-wider {{ $isPremium ? 'bg-amber-500 text-stone-950 font-bold' : 'bg-emerald-600 text-white' }}">
                            {{ $priceFormatted }}
                        </span>
                    </div>

                    <div class="dash-theme-mockup-wrap">
                        {!! $theme['mockup_html'] !!}
                    </div>
                </div>

                <!-- Details & Actions -->
                <div class="p-2.5 sm:p-4 flex-1 flex flex-col justify-between space-y-2 sm:space-y-2.5 bg-white">
                    <div>
                        <div class="flex items-center justify-between gap-1">
                            <h3 class="font-heading font-serif text-xs sm:text-sm font-bold text-slate-900 group-hover:text-[#FF2E3A] transition-colors truncate" title="{{ $theme['name'] }}">
                                {{ $theme['name'] }}
                            </h3>
                            @if(!empty($theme['layout']))
                                <span class="hidden sm:inline-block text-[8px] uppercase font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 shrink-0">
                                    {{ $theme['layout'] }}
                                </span>
                            @endif
                        </div>
                        <p class="text-[10.5px] sm:text-xs text-slate-600 line-clamp-2 mt-0.5 sm:mt-1 leading-snug sm:leading-relaxed">
                            {{ $theme['description'] }}
                        </p>
                    </div>

                    <div class="pt-2 sm:pt-2.5 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                        <a href="{{ route('themes.demo', $theme['id']) }}" target="_blank" rel="noopener noreferrer" class="py-1.5 px-2 rounded-lg text-[11px] sm:text-xs font-semibold text-center bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                            Lihat Demo
                        </a>
                        @if($canStartNew)
                            <a href="{{ route('dashboard.invitations.create', ['theme_id' => $theme['id']]) }}" class="py-1.5 px-2 rounded-lg text-[11px] sm:text-xs font-bold text-center bg-[#FF2E3A] hover:bg-[#E01E2A] text-white transition">
                                Pakai Tema
                            </a>
                        @else
                            <button type="button" onclick="openNewInvitationModal(null, 'Kuota undangan gratis pertama sudah digunakan. Beli slot undangan baru untuk memakai tema ini.')" class="py-1.5 px-2 rounded-lg text-[11px] sm:text-xs font-bold text-center bg-[#FF2E3A] hover:bg-[#E01E2A] text-white transition cursor-pointer">
                                Pakai Tema
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
function filterDashThemes(tier) {
    const cards = document.querySelectorAll('.dash-theme-card');
    const tabs = document.querySelectorAll('.dash-theme-tab');

    tabs.forEach(function(tab) {
        tab.classList.remove('bg-[#FF2E3A]', 'text-white', 'font-bold');
        tab.classList.add('bg-slate-100', 'text-slate-700', 'font-semibold');
    });

    const activeBtn = document.getElementById('dash-filter-' + tier);
    if (activeBtn) {
        activeBtn.classList.remove('bg-slate-100', 'text-slate-700', 'font-semibold');
        activeBtn.classList.add('bg-[#FF2E3A]', 'text-white', 'font-bold');
    }

    cards.forEach(function(card) {
        const cardTier = card.getAttribute('data-tier');
        if (tier === 'all' || cardTier === tier) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}
window.filterDashThemes = filterDashThemes;
</script>
@endpush
