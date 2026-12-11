@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
    <!-- Breadcrumb & Nav -->
    <div class="flex items-center justify-between text-xs text-slate-500">
        <div class="flex items-center gap-2">
            <a href="{{ route('warga.dashboard') }}" class="hover:text-emerald-600 transition">Dashboard</a>
            <span>/</span>
            <span class="font-medium text-slate-800">Detail Pengaduan #{{ $laporan->id }}</span>
        </div>
        <a href="{{ route('warga.dashboard') }}" class="inline-flex items-center gap-1 font-semibold text-emerald-600 hover:text-emerald-500 transition">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <!-- Main Card -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm space-y-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 border-b border-slate-100 pb-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold {{ $laporan->statusBadgeClass() }}">
                        {{ $laporan->statusLabel() }}
                    </span>
                    <span class="text-xs text-slate-400">ID Pengaduan: #{{ $laporan->id }}</span>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $laporan->judul }}</h1>
                <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
                    <span>Tanggal Kejadian: <strong class="text-slate-700">{{ $laporan->tanggal ? $laporan->tanggal->format('d M Y') : '-' }}</strong></span>
                    <span>&bull;</span>
                    <span>Waktu Pengajuan: <strong class="text-slate-700">{{ $laporan->created_at ? $laporan->created_at->format('d M Y H:i') : '-' }}</strong></span>
                </div>
            </div>

            @if($laporan->status === 'pending')
                <form method="POST" action="{{ route('warga.laporan.destroy', $laporan) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan dan menghapus pengaduan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition shadow-sm">
                        Batalkan Pengaduan
                    </button>
                </form>
            @endif
        </div>

        <!-- Timeline Status Penanganan -->
        <div>
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Progres Penanganan Oleh Atasan / Petugas</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <!-- Step 1 -->
                <div class="rounded-xl border p-4 bg-emerald-50/60 border-emerald-300">
                    <div class="flex items-center gap-2 text-emerald-800 font-bold text-sm">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-white text-xs">✓</span>
                        1. Laporan Masuk
                    </div>
                    <p class="mt-1 text-xs text-emerald-700">Telah tercatat di sistem pada {{ $laporan->created_at ? $laporan->created_at->format('d/m/Y') : '-' }}.</p>
                </div>

                <!-- Step 2 -->
                <div class="rounded-xl border p-4 {{ in_array($laporan->status, ['proses', 'selesai']) ? 'bg-blue-50/60 border-blue-300' : 'bg-slate-50 border-slate-200 opacity-60' }}">
                    <div class="flex items-center gap-2 {{ in_array($laporan->status, ['proses', 'selesai']) ? 'text-blue-800 font-bold' : 'text-slate-600 font-medium' }} text-sm">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full {{ in_array($laporan->status, ['proses', 'selesai']) ? 'bg-blue-600 text-white' : 'bg-slate-300 text-slate-700' }} text-xs">
                            {{ in_array($laporan->status, ['proses', 'selesai']) ? '✓' : '2' }}
                        </span>
                        2. Ditindaklanjuti
                    </div>
                    <p class="mt-1 text-xs {{ in_array($laporan->status, ['proses', 'selesai']) ? 'text-blue-700' : 'text-slate-500' }}">
                        {{ in_array($laporan->status, ['proses', 'selesai']) ? 'Pengaduan sedang ditangani oleh atasan/tim terkait.' : 'Menunggu peninjauan petugas.' }}
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="rounded-xl border p-4 {{ $laporan->status === 'selesai' ? 'bg-emerald-50/60 border-emerald-300' : 'bg-slate-50 border-slate-200 opacity-60' }}">
                    <div class="flex items-center gap-2 {{ $laporan->status === 'selesai' ? 'text-emerald-800 font-bold' : 'text-slate-600 font-medium' }} text-sm">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full {{ $laporan->status === 'selesai' ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700' }} text-xs">
                            {{ $laporan->status === 'selesai' ? '✓' : '3' }}
                        </span>
                        3. Selesai Ditangani
                    </div>
                    <p class="mt-1 text-xs {{ $laporan->status === 'selesai' ? 'text-emerald-700' : 'text-slate-500' }}">
                        {{ $laporan->status === 'selesai' ? 'Masalah telah berhasil diselesaikan.' : 'Menunggu hasil penanganan lapangan.' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Deskripsi Laporan -->
        <div class="space-y-3">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Deskripsi Keluhan</h2>
            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-5 text-sm text-slate-800 leading-relaxed whitespace-pre-line">
                {{ $laporan->deskripsi }}
            </div>
        </div>

        <!-- Foto Bukti Lapangan -->
        @if($laporan->foto)
            <div class="space-y-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Lampiran Foto Bukti Lapangan</h2>
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 max-w-lg shadow-sm">
                    <a href="{{ asset('storage/' . $laporan->foto) }}" target="_blank" title="Klik untuk memperbesar gambar">
                        <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Bukti" class="w-full h-auto object-cover hover:scale-[1.02] transition duration-200">
                    </a>
                    <div class="p-2.5 text-center text-xs text-slate-500 bg-white border-t border-slate-100">
                        Klik gambar untuk membuka ukuran penuh di tab baru.
                    </div>
                </div>
            </div>
        @endif

        <!-- Kotak Tanggapan Resmi Atasan / Petugas -->
        <div class="space-y-3 border-t border-slate-100 pt-6">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Respon & Tanggapan Resmi Pimpinan / Atasan</h2>
            @if($laporan->tanggapan)
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-6 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-600 text-white text-xs font-bold">
                                A
                            </span>
                            <span class="text-sm font-bold text-emerald-950">Atasan / Petugas Pemerintahan</span>
                        </div>
                        @if($laporan->tanggapan_at)
                            <span class="text-xs text-emerald-700">
                                Ditanggapi: {{ $laporan->tanggapan_at->format('d M Y H:i') }}
                            </span>
                        @endif
                    </div>
                    <div class="pt-2 text-sm text-emerald-900 leading-relaxed whitespace-pre-line">
                        {{ $laporan->tanggapan }}
                    </div>
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                    <p class="font-medium text-slate-700">Belum Ada Tanggapan Resmi</p>
                    <p class="text-xs text-slate-400 mt-1">Laporan Anda sedang dalam antrean evaluasi dan pengecekan oleh atasan / petugas berwenang.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

