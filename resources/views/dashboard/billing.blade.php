@extends('layouts.dashboard')

@section('title', 'Paket & Pembayaran')

@section('content')
<div class="space-y-6">
    <!-- Status Kuota & Akun -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1.5">
            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#DBF6FF] text-[#0284C7] border border-[#BAEAF8]">
                Status Akun &amp; Kuota
            </span>
            <h1 class="font-heading text-xl sm:text-2xl font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
                Paket &amp; Riwayat Pembayaran
            </h1>
            <div class="pt-1 flex flex-wrap items-center gap-2 text-xs">
                @if($user->hasLifetimePremium())
                    <span class="px-3 py-1 rounded-lg font-bold bg-amber-100 text-amber-900 border border-amber-300">
                        Akun VIP: Undangan Premium Tanpa Batas
                    </span>
                @elseif($user->availablePaidSlotsCount() > 0)
                    <span class="px-3 py-1 rounded-lg font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                        Kredit Slot Tersedia:
                        {{ $user->basic_invitation_credits > 0 ? $user->basic_invitation_credits . ' Slot Basic' : '' }}
                        {{ $user->basic_invitation_credits > 0 && $user->premium_invitation_credits > 0 ? ' + ' : '' }}
                        {{ $user->premium_invitation_credits > 0 ? $user->premium_invitation_credits . ' Slot Premium' : '' }}
                    </span>
                @elseif($user->canUseFreeQuota())
                    <span class="px-3 py-1 rounded-lg font-bold bg-sky-50 text-sky-900 border border-sky-200">
                        Kuota Gratis Pertama Tersedia (1 Undangan Basic)
                    </span>
                @else
                    <span class="px-3 py-1 rounded-lg font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                        Kuota gratis pertama sudah terpakai &bull; Undangan berikutnya Rp10.000/undangan
                    </span>
                @endif
            </div>
        </div>

        <div class="shrink-0">
            @if($user->canStartNewInvitation())
                <a href="{{ route('dashboard.invitations.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white bg-[#FF2E3A] hover:bg-[#E01E2A] shadow-xs transition">
                    + Buat Undangan Baru
                </a>
            @else
                <button type="button" onclick="openNewInvitationModal()" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white bg-[#FF2E3A] hover:bg-[#E01E2A] shadow-xs transition cursor-pointer">
                    + Beli Slot Undangan Baru (Rp10.000)
                </button>
            @endif
        </div>
    </div>

    <!-- Ringkasan Harga Paket -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
        <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 p-3 sm:p-4 shadow-xs space-y-1 sm:space-y-1.5">
            <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-[#0284C7] block leading-tight">Undangan Pertama &amp; Slot Basic</span>
            <h3 class="font-heading text-sm sm:text-base font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.02em;">Basic</h3>
            <p class="font-serif text-base sm:text-xl font-extrabold text-[#FF2E3A]">Gratis <span class="text-[10px] sm:text-xs font-sans font-semibold text-slate-500 block sm:inline">/ ke-2 Rp10.000</span></p>
            <p class="text-[10.5px] sm:text-[11px] text-slate-600 leading-snug sm:leading-relaxed">5 nama tamu, 5 pilihan lagu, 10 tema Basic. Tidak ada gratis ulang jika undangan pertama dihapus.</p>
        </div>
        <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 p-3 sm:p-4 shadow-xs space-y-1 sm:space-y-1.5">
            <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-slate-500 block leading-tight">Per Undangan Basic</span>
            <h3 class="font-heading text-sm sm:text-base font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.02em;">Add-On Basic 1</h3>
            <p class="font-serif text-base sm:text-xl font-extrabold text-[#FF2E3A]">Rp17.000</p>
            <p class="text-[10.5px] sm:text-[11px] text-slate-600 leading-snug sm:leading-relaxed">Tambahan 7 nama tamu (total 12) dan tambahan 5 lagu (total 10). Berlaku untuk 1 undangan.</p>
        </div>
        <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 p-3 sm:p-4 shadow-xs space-y-1 sm:space-y-1.5">
            <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-slate-500 block leading-tight">Per Undangan Basic</span>
            <h3 class="font-heading text-sm sm:text-base font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.02em;">Add-On Basic 2</h3>
            <p class="font-serif text-base sm:text-xl font-extrabold text-[#FF2E3A]">Rp25.000</p>
            <p class="text-[10.5px] sm:text-[11px] text-slate-600 leading-snug sm:leading-relaxed">Tambahan 12 nama tamu (total 17) dan akses lengkap 20 pilihan lagu. Berlaku untuk 1 undangan.</p>
        </div>
        <div class="bg-gradient-to-br from-[#FF2E3A] to-[#D61824] text-white rounded-xl sm:rounded-2xl p-3 sm:p-4 shadow-md space-y-1 sm:space-y-1.5">
            <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-white/80 block leading-tight">Full Akses Per Undangan</span>
            <h3 class="font-heading text-sm sm:text-base font-bold text-white" style="font-family: 'Outfit', var(--font-heading); letter-spacing: -0.02em;">Premium</h3>
            <p class="font-serif text-base sm:text-xl font-extrabold text-white">Rp59.000</p>
            <p class="text-[10.5px] sm:text-[11px] text-white/90 leading-snug sm:leading-relaxed">Tamu &amp; lagu tak terbatas + upload MP3, pilih 1 dari 10 tema Premium eksklusif, dan seluruh fitur Premium.</p>
        </div>
    </div>

    <!-- Status Paket & Pembayaran Tiap Undangan -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50/60">
            <h2 class="font-heading text-base sm:text-lg font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">Status Paket per Undangan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Paket Add-On dan Premium berlaku terpisah untuk masing-masing undangan.</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($invitations as $inv)
                @php
                    $pkgTier = $inv->getPackageTier();
                    $payKey = $inv->getPaymentStatusKey();
                @endphp
                <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-heading font-bold text-sm text-slate-900">{{ $inv->groom_nickname }} &amp; {{ $inv->bride_nickname }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $inv->isPublished() ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $inv->isPublished() ? 'Published' : 'Draft' }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2 py-0.5 rounded-md font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                Paket: {{ $inv->getPackageShortName() }}
                            </span>
                            <span class="px-2 py-0.5 rounded-md font-semibold {{ $payKey === 'paid' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($payKey === 'unpaid' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-sky-50 text-sky-700 border border-sky-200') }}">
                                Pembayaran: {{ $inv->getPaymentStatusLabel() }}@if($payKey === 'paid' && $inv->paid_amount > 0) (Rp{{ number_format($inv->paid_amount, 0, ',', '.') }})@endif
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('dashboard.invitations.edit', $inv) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                            Editor
                        </a>
                        @if($payKey === 'unpaid')
                            <button type="button" onclick="openNewInvitationModal({{ $inv->id }}, 'Selesaikan pembayaran Rp10.000 (Basic) atau Rp59.000 (Premium) untuk mengaktifkan undangan ini.')" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-[#FF2E3A] hover:bg-[#E01E2A] text-white transition cursor-pointer">
                                Bayar Sekarang
                            </button>
                        @elseif($pkgTier !== 'premium')
                            <button type="button" onclick="openUpgradeModal({{ $inv->id }}, 'Upgrade atau tambah paket Add-On khusus untuk undangan ini.')" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-rose-50 hover:bg-[#FF2E3A] text-[#FF2E3A] hover:text-white border border-rose-200 transition cursor-pointer">
                                Upgrade / Add-On
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">
                    Anda belum memiliki undangan.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Riwayat Transaksi -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50/60">
            <h2 class="font-heading text-base sm:text-lg font-bold text-slate-900">Riwayat Transaksi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Catatan seluruh pembayaran Midtrans pada akun Anda.</p>
        </div>

        @if($transactions->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="py-3 px-4">Order ID</th>
                            <th class="py-3 px-4">Paket</th>
                            <th class="py-3 px-4">Undangan</th>
                            <th class="py-3 px-4">Nominal</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($transactions as $tx)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3 px-4 font-mono text-xs text-slate-700 whitespace-nowrap">{{ $tx->merchant_order_id }}</td>
                                <td class="py-3 px-4 font-semibold text-slate-800 whitespace-nowrap">
                                    {{ match($tx->package_tier) {
                                        'basic_slot' => 'Slot Undangan Basic',
                                        'premium_slot' => 'Slot Undangan Premium',
                                        'basic_addon_1' => 'Add-On Basic 1',
                                        'basic_addon_2' => 'Add-On Basic 2',
                                        default => 'Paket Premium',
                                    } }}
                                </td>
                                <td class="py-3 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $tx->invitation ? ($tx->invitation->groom_nickname . ' & ' . $tx->invitation->bride_nickname) : 'Slot Undangan Baru' }}
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-900 whitespace-nowrap">Rp{{ number_format($tx->amount, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    @if($tx->status === 'success')
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Berhasil</span>
                                    @elseif($tx->status === 'pending')
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Menunggu</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">Gagal</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $tx->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($transactions->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        @else
            <div class="p-8 text-center text-sm text-slate-500">
                Belum ada riwayat transaksi pembayaran.
            </div>
        @endif
    </div>
</div>
@endsection
