@extends('layouts.dashboard')

@section('title', 'Bantuan & Panduan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs">
        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#DBF6FF] text-[#0284C7] border border-[#BAEAF8] mb-1.5">
            Pusat Bantuan Pengguna
        </span>
        <h1 class="font-heading text-xl sm:text-2xl font-bold" style="color: #162E54; font-family: 'Outfit', var(--font-heading); letter-spacing: -0.025em;">
            Panduan &amp; Bantuan SimpulTemu
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 mt-1">
            Temukan panduan cepat membuat undangan, aturan kuota &amp; paket, serta kontak dukungan langsung jika Anda membutuhkan bantuan.
        </p>
    </div>

    <!-- Panduan 6 Langkah -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-xs space-y-3 sm:space-y-4">
        <h2 class="font-heading text-base sm:text-lg font-bold text-slate-900">Cara Membuat Undangan dalam 6 Langkah</h2>
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-2.5 sm:gap-4">
            @php
                $guideSteps = [
                    ['no' => '1', 'title' => 'Pilih Tema', 'desc' => 'Pilih salah satu dari 10 tema Basic atau 10 tema Premium di menu Tema Undangan atau Wizard Langkah 1.'],
                    ['no' => '2', 'title' => 'Header & Foto Tema', 'desc' => 'Tentukan judul undangan, link unik (slug), serta unggah foto cover & galeri sesuai tema yang dipilih.'],
                    ['no' => '3', 'title' => 'Data Mempelai', 'desc' => 'Isi nama lengkap, nama panggilan, data orang tua kedua mempelai, dan foto profil.'],
                    ['no' => '4', 'title' => 'Jadwal Acara', 'desc' => 'Atur tanggal, jam akad nikah & resepsi, lokasi gedung, dan tautan Google Maps.'],
                    ['no' => '5', 'title' => 'Fitur & Kado', 'desc' => 'Pilih musik latar sesuai kuota paket, aktifkan amplop digital (rekening/QRIS), dan kutipan doa.'],
                    ['no' => '6', 'title' => 'Sebar & Tamu', 'desc' => 'Tambahkan daftar nama tamu lalu publikasikan dan bagikan tautan personal 1-klik via WhatsApp.'],
                ];
            @endphp
            @foreach($guideSteps as $g)
                <div class="p-3 sm:p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1 sm:space-y-1.5">
                    <span class="inline-block px-2 py-0.5 rounded-md text-[9.5px] sm:text-[10px] font-bold bg-[#DBF6FF] text-[#0284C7]">Langkah {{ $g['no'] }}</span>
                    <h3 class="font-heading font-bold text-xs sm:text-sm text-slate-900">{{ $g['title'] }}</h3>
                    <p class="text-[11px] sm:text-xs text-slate-600 leading-snug sm:leading-relaxed">{{ $g['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Pertanyaan yang Sering Diajukan -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-xs space-y-3 sm:space-y-4">
        <h2 class="font-heading text-base sm:text-lg font-bold text-slate-900">Informasi Penting Seputar Paket &amp; Kuota</h2>
        <div class="grid grid-cols-2 gap-2.5 sm:gap-3 text-[11px] sm:text-sm">
            <div class="p-3 sm:p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                <h3 class="font-bold text-slate-900 leading-snug">1. Mengapa undangan kedua berbayar Rp10.000?</h3>
                <p class="text-slate-600 mt-1 leading-snug sm:leading-relaxed">Paket Basic Gratis hanya berlaku khusus untuk <strong>1 undangan pertama</strong> per akun. Setelah undangan pertama selesai diterbitkan, kuota gratis dianggap terpakai (tidak reset meskipun undangan dihapus). Undangan ke-2 dan seterusnya dikenakan biaya <strong>Rp10.000/undangan</strong>.</p>
            </div>
            <div class="p-3 sm:p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                <h3 class="font-bold text-slate-900 leading-snug">2. Apakah paket Add-On atau Premium berlaku untuk semua undangan saya?</h3>
                <p class="text-slate-600 mt-1 leading-snug sm:leading-relaxed">Tidak. Setiap undangan memiliki paket dan status pembayaran masing-masing. Pembelian Add-On Basic 1 (Rp17.000), Add-On Basic 2 (Rp25.000), maupun Premium (Rp59.000) hanya berlaku untuk <strong>satu undangan yang dibeli</strong>.</p>
            </div>
            <div class="col-span-2 p-3 sm:p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                <h3 class="font-bold text-slate-900 leading-snug">3. Bisakah saya mengedit undangan setelah dipublikasikan?</h3>
                <p class="text-slate-600 mt-1 leading-snug sm:leading-relaxed">Bisa dan bebas revisi kapan saja melalui menu <strong>Undangan Saya &gt; Editor</strong>. Perubahan data akan langsung tampil pada link undangan Anda.</p>
            </div>
        </div>
    </div>

    <!-- Kontak Dukungan Langsung -->
    <div class="bg-white rounded-2xl border border-[#BAEAF8] p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-heading text-base sm:text-lg font-bold text-slate-900">Butuh Bantuan Langsung?</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">Tim SimpulTemu siap membantu kendala pembuatan undangan atau verifikasi pembayaran Anda.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="https://wa.me/6285113272182" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold transition shadow-xs">
                <span>Chat WhatsApp (+6285113272182)</span>
            </a>
            <a href="mailto:simpultemu2026@gmail.com" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs sm:text-sm font-semibold transition">
                <span>Email Dukungan</span>
            </a>
        </div>
    </div>
</div>
@endsection
