@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 space-y-8">
    <!-- Header Page -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Dashboard Pengaduan Warga</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola dan pantau seluruh pengaduan yang telah Anda kirimkan kepada atasan & petugas.</p>
        </div>
        <a href="{{ route('warga.laporan.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Buat Pengaduan Baru
        </a>
    </div>

    <!-- Statistik Warga -->
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <span class="block text-2xl font-bold text-slate-900">{{ number_format($stats['total']) }}</span>
            <span class="mt-1 block text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Laporan Saya</span>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-5 shadow-sm">
            <span class="block text-2xl font-bold text-amber-700">{{ number_format($stats['pending']) }}</span>
            <span class="mt-1 block text-xs font-semibold text-amber-700 uppercase tracking-wider">Menunggu Peninjauan</span>
        </div>
        <div class="rounded-2xl border border-blue-200 bg-blue-50/50 p-5 shadow-sm">
            <span class="block text-2xl font-bold text-blue-700">{{ number_format($stats['proses']) }}</span>
            <span class="mt-1 block text-xs font-semibold text-blue-700 uppercase tracking-wider">Sedang Diproses</span>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-5 shadow-sm">
            <span class="block text-2xl font-bold text-emerald-700">{{ number_format($stats['selesai']) }}</span>
            <span class="mt-1 block text-xs font-semibold text-emerald-700 uppercase tracking-wider">Laporan Selesai</span>
        </div>
    </div>

    <!-- Filter & Daftar Laporan -->
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-slate-200 p-4 gap-3 bg-slate-50/50">
            <h2 class="text-base font-bold text-slate-900">Riwayat Pengaduan Anda</h2>

            <!-- Status Tabs -->
            <div class="flex flex-wrap items-center gap-1.5 text-xs font-medium">
                <a href="{{ route('warga.dashboard') }}" class="rounded-lg px-3 py-1.5 transition {{ !request('status') ? 'bg-slate-900 text-white font-semibold' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    Semua
                </a>
                <a href="{{ route('warga.dashboard', ['status' => 'pending']) }}" class="rounded-lg px-3 py-1.5 transition {{ request('status') === 'pending' ? 'bg-amber-600 text-white font-semibold' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    Menunggu ({{ $stats['pending'] }})
                </a>
                <a href="{{ route('warga.dashboard', ['status' => 'proses']) }}" class="rounded-lg px-3 py-1.5 transition {{ request('status') === 'proses' ? 'bg-blue-600 text-white font-semibold' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    Diproses ({{ $stats['proses'] }})
                </a>
                <a href="{{ route('warga.dashboard', ['status' => 'selesai']) }}" class="rounded-lg px-3 py-1.5 transition {{ request('status') === 'selesai' ? 'bg-emerald-600 text-white font-semibold' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    Selesai ({{ $stats['selesai'] }})
                </a>
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($laporans as $laporan)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-slate-50/60 transition">
                    <div class="space-y-1.5 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $laporan->statusBadgeClass() }}">
                                {{ $laporan->statusLabel() }}
                            </span>
                            <span class="text-xs text-slate-400">
                                Kejadian: {{ $laporan->tanggal ? $laporan->tanggal->format('d M Y') : '-' }}
                            </span>
                            <span class="text-xs text-slate-400">
                                &bull; Diajukan: {{ $laporan->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <h3 class="text-base font-bold text-slate-900 hover:text-emerald-600 transition">
                            <a href="{{ route('warga.laporan.show', $laporan) }}">{{ $laporan->judul }}</a>
                        </h3>

                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                            {{ $laporan->deskripsi }}
                        </p>

                        @if($laporan->tanggapan)
                            <div class="mt-2 rounded-lg bg-emerald-50/70 border border-emerald-100 p-2.5 text-xs text-emerald-900">
                                <span class="font-bold text-emerald-800">Tanggapan Atasan:</span>
                                <span class="line-clamp-1 text-emerald-700 mt-0.5">{{ $laporan->tanggapan }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('warga.laporan.show', $laporan) }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                            Lihat Detail &rarr;
                        </a>

                        @if($laporan->status === 'pending')
                            <form method="POST" action="{{ route('warga.laporan.destroy', $laporan) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan dan menghapus pengaduan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 bg-white px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition" title="Batalkan Pengaduan">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-slate-500">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 mb-3">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-slate-700">Belum Ada Pengaduan Pada Kategori Ini</p>
                    <p class="text-xs text-slate-500 mt-1">Sampaikan keluhan dan laporan fasilitas warga di lingkungan Anda kapan saja.</p>
                    <div class="mt-4">
                        <a href="{{ route('warga.laporan.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-500 transition">
                            + Buat Pengaduan Sekarang
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if($laporans->hasPages())
            <div class="border-t border-slate-200 p-4">
                {{ $laporans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

