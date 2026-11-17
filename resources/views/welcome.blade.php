@extends('layouts.app')

@section('content')
<div class="space-y-16 py-8 sm:py-12">
    <!-- Hero Section -->
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900 px-6 py-16 sm:px-12 sm:py-24 text-white shadow-xl">
            <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full bg-emerald-500/10 blur-3xl"></div>
            <div class="absolute -bottom-16 -left-16 h-72 w-72 rounded-full bg-teal-500/10 blur-3xl"></div>

            <div class="relative max-w-3xl">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3.5 py-1 text-xs font-semibold text-emerald-300 ring-1 ring-inset ring-emerald-500/30">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Portal Layanan Pengaduan Resmi Terpadu
                </span>
                <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-5xl text-white">
                    Suara Warga, Tindakan Nyata untuk Lingkungan Bersama.
                </h1>
                <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed">
                    Sampaikan keluhan, kerusakan fasilitas umum, atau aspirasi lingkungan Anda langsung kepada pimpinan dan atasan berwenang secara cepat, transparan, dan dapat dipantau setiap saat.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ auth()->user()->dashboardRoute() }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-sm transition hover:bg-emerald-400">
                            Buka Dashboard Saya
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-sm transition hover:bg-emerald-400">
                            Laporkan Pengaduan Sekarang
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20">
                            Masuk Akun Petugas / Warga
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Counters -->
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-sm">
                <span class="block text-3xl font-extrabold text-slate-900">{{ number_format($stats['total']) }}</span>
                <span class="mt-1 block text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Laporan Masuk</span>
            </div>
            <div class="rounded-2xl border border-amber-200 bg-amber-50/60 p-5 text-center shadow-sm">
                <span class="block text-3xl font-extrabold text-amber-700">{{ number_format($stats['pending']) }}</span>
                <span class="mt-1 block text-xs font-semibold text-amber-700 uppercase tracking-wider">Menunggu Peninjauan</span>
            </div>
            <div class="rounded-2xl border border-blue-200 bg-blue-50/60 p-5 text-center shadow-sm">
                <span class="block text-3xl font-extrabold text-blue-700">{{ number_format($stats['proses']) }}</span>
                <span class="mt-1 block text-xs font-semibold text-blue-700 uppercase tracking-wider">Sedang Ditindaklanjuti</span>
            </div>
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/60 p-5 text-center shadow-sm">
                <span class="block text-3xl font-extrabold text-emerald-700">{{ number_format($stats['selesai']) }}</span>
                <span class="mt-1 block text-xs font-semibold text-emerald-700 uppercase tracking-wider">Selesai Ditangani</span>
            </div>
        </div>
    </section>

    <!-- 3 Langkah Alur Pengaduan -->
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Alur Penanganan</h2>
            <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Bagaimana Laporan Anda Diproses?</p>
            <p class="mt-2 text-sm text-slate-600">Setiap pengaduan yang diajukan oleh warga langsung terhubung ke dashboard pimpinan / atasan untuk instruksi cepat.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:border-emerald-300 transition">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 font-bold text-lg mb-4">
                    1
                </div>
                <h3 class="text-base font-bold text-slate-900">1. Tulis Laporan & Bukti</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Warga mengisi form pengaduan dengan judul jelas, tanggal kejadian, deskripsi masalah, serta melampirkan foto bukti lapangan.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:border-blue-300 transition">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-700 font-bold text-lg mb-4">
                    2
                </div>
                <h3 class="text-base font-bold text-slate-900">2. Verifikasi & Respon Atasan</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Atasan/petugas meninjau laporan, mengubah status menjadi "Diproses", dan mengirimkan instruksi lapangan serta tanggapan resmi.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:border-emerald-300 transition">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 font-bold text-lg mb-4">
                    3
                </div>
                <h3 class="text-base font-bold text-slate-900">3. Solusi & Selesai</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Setelah masalah di lapangan tertangani, status pengaduan diperbarui menjadi "Selesai" dan warga dapat melihat catatan penyelesaian.
                </p>
            </div>
        </div>
    </section>

    <!-- Pengaduan Publik Terkini -->
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900">Pengaduan Warga Terkini</h2>
                <p class="text-xs text-slate-500">Transparansi penanganan keluhan fasilitas dan layanan warga.</p>
            </div>
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.laporan.index') : route('warga.dashboard') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-500 underline">
                    Lihat Semua &rarr;
                </a>
            @endauth
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($publicLaporans as $laporan)
                <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $laporan->statusBadgeClass() }}">
                                {{ $laporan->statusLabel() }}
                            </span>
                            <span class="text-xs text-slate-400">
                                {{ $laporan->tanggal ? $laporan->tanggal->format('d M Y') : $laporan->created_at->format('d M Y') }}
                            </span>
                        </div>

                        <h3 class="font-bold text-slate-900 line-clamp-1 text-sm">
                            {{ $laporan->judul }}
                        </h3>

                        <p class="mt-2 text-xs text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $laporan->deskripsi }}
                        </p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span class="truncate">Oleh: {{ $laporan->pelapor->name ?? 'Warga' }}</span>
                        @if($laporan->tanggapan)
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                Ada Tanggapan
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                    Belum ada pengaduan yang diajukan. Jadilah yang pertama melaporkan keluhan lingkungan Anda!
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
