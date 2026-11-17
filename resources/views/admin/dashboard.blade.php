@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Dashboard Pimpinan & Atasan</h1>
            <p class="mt-1 text-sm text-slate-500">Pantau aspirasi warga, evaluasi laporan, dan instruksikan tindak lanjut penanganan masalah lingkungan.</p>
        </div>
        <a href="{{ route('admin.laporan.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
            Lihat Semua Pengaduan
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
        </a>
    </div>

    <!-- Statistik Utama -->
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <span class="block text-2xl sm:text-3xl font-extrabold text-slate-900">{{ number_format($stats['total_laporan']) }}</span>
            <span class="mt-1 block text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Laporan</span>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50/60 p-5 shadow-sm">
            <span class="block text-2xl sm:text-3xl font-extrabold text-amber-700">{{ number_format($stats['pending']) }}</span>
            <span class="mt-1 block text-xs font-semibold text-amber-700 uppercase tracking-wider">Perlu Respon</span>
        </div>
        <div class="rounded-2xl border border-blue-200 bg-blue-50/60 p-5 shadow-sm">
            <span class="block text-2xl sm:text-3xl font-extrabold text-blue-700">{{ number_format($stats['proses']) }}</span>
            <span class="mt-1 block text-xs font-semibold text-blue-700 uppercase tracking-wider">Sedang Diproses</span>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/60 p-5 shadow-sm">
            <span class="block text-2xl sm:text-3xl font-extrabold text-emerald-700">{{ number_format($stats['selesai']) }}</span>
            <span class="mt-1 block text-xs font-semibold text-emerald-700 uppercase tracking-wider">Telah Selesai</span>
        </div>
        <div class="rounded-2xl border border-purple-200 bg-purple-50/60 p-5 shadow-sm col-span-2 sm:col-span-1">
            <span class="block text-2xl sm:text-3xl font-extrabold text-purple-700">{{ number_format($stats['total_warga']) }}</span>
            <span class="mt-1 block text-xs font-semibold text-purple-700 uppercase tracking-wider">Warga Terdaftar</span>
        </div>
    </div>

    <!-- Bagian 1: Pengaduan Menunggu Peninjauan Segera -->
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 p-4 bg-amber-50/40">
            <div class="flex items-center gap-2">
                <span class="flex h-2.5 w-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                <h2 class="text-base font-bold text-slate-900">Perlu Tindak Lanjut Segera (Menunggu Peninjauan)</h2>
            </div>
            <a href="{{ route('admin.laporan.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-amber-800 hover:text-amber-900 underline">
                Lihat Semua Pending &rarr;
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($pendingLaporans as $laporan)
                <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-slate-50/60 transition">
                    <div class="space-y-1.5 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="font-bold text-slate-800">{{ $laporan->pelapor->name ?? 'Warga' }}</span>
                            <span class="text-slate-400">&bull;</span>
                            <span class="text-slate-500">WA: {{ $laporan->pelapor->no_whatsapp ?? '-' }}</span>
                            <span class="text-slate-400">&bull;</span>
                            <span class="text-slate-500">Kejadian: {{ $laporan->tanggal ? $laporan->tanggal->format('d M Y') : '-' }}</span>
                            <span class="text-slate-400">&bull;</span>
                            <span class="text-amber-700 font-medium">Diajukan: {{ $laporan->created_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 hover:text-emerald-600 transition">
                            <a href="{{ route('admin.laporan.show', $laporan) }}">{{ $laporan->judul }}</a>
                        </h3>
                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                            {{ $laporan->deskripsi }}
                        </p>
                    </div>
                    <div class="shrink-0">
                        <a href="{{ route('admin.laporan.show', $laporan) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-amber-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-amber-500 transition">
                            Tindak Lanjut &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-500">
                    Tidak ada pengaduan pending. Semua laporan saat ini telah direspon dan diproses!
                </div>
            @endforelse
        </div>
    </div>

    <!-- Bagian 2: Pengaduan Masuk Terbaru -->
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 p-4 bg-slate-50/50">
            <h2 class="text-base font-bold text-slate-900">Pengaduan Masuk Terbaru</h2>
            <a href="{{ route('admin.laporan.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-500 underline">
                Kelola Semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Warga Pelapor</th>
                        <th class="px-4 py-3 font-semibold">Judul Pengaduan</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentLaporans as $laporan)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-4 py-3.5 whitespace-nowrap text-slate-500">
                                {{ $laporan->tanggal ? $laporan->tanggal->format('d/m/Y') : $laporan->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-medium text-slate-900">
                                {{ $laporan->pelapor->name ?? 'Warga' }}
                            </td>
                            <td class="px-4 py-3.5 max-w-xs truncate font-semibold text-slate-800">
                                {{ $laporan->judul }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $laporan->statusBadgeClass() }}">
                                    {{ $laporan->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <a href="{{ route('admin.laporan.show', $laporan) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                                    Detail &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                Belum ada pengaduan tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

