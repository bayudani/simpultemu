@extends('layouts.app')

@section('title', 'Verifikasi Email - SimpulTemu')

@section('content')
<div class="min-h-[calc(100vh-140px)] flex items-center justify-center px-4 py-20 sm:py-24 bg-[#F8FAFC]">
    <div class="w-full max-w-md bg-white rounded-3xl border border-slate-200/90 shadow-lg p-6 sm:p-8 text-center space-y-5">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-[#DBF6FF] border border-[#BAEAF8] text-[#0284C7] flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>

        <div class="space-y-2">
            <h1 class="font-heading text-2xl sm:text-3xl font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                Verifikasi Email Anda
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Kami telah mengirimkan link verifikasi ke email <strong class="text-slate-800">{{ auth()->user()->email }}</strong>. Silakan buka kotak masuk (atau folder Spam) dan klik link tersebut untuk mulai membuat undangan.
            </p>
        </div>

        @if (session('status') === 'verification-link-sent')
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium">
                Link verifikasi baru telah dikirim ke alamat email Anda.
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="space-y-2.5 pt-1">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-[#FF2E3A] hover:bg-[#E01E2A] text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                    Kirim Ulang Link Verifikasi
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold text-xs sm:text-sm transition cursor-pointer">
                    Keluar &amp; Ganti Email
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
