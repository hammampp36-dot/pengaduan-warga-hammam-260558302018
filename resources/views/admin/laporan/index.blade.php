@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Kelola Seluruh Pengaduan Warga</h1>
            <p class="mt-1 text-sm text-slate-500">Daftar laporan pengaduan masyarakat untuk diverifikasi, ditindaklanjuti, dan diselesaikan.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            &larr; Kembali ke Dashboard Atasan
        </a>
    </div>

    <!-- Filter & Pencarian -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <!-- Status Tabs -->
            <div class="flex flex-wrap items-center gap-1.5 text-xs font-medium">
                <a href="{{ route('admin.laporan.index', ['q' => request('q')]) }}" class="rounded-lg px-3 py-1.5 transition {{ !request('status') ? 'bg-slate-900 text-white font-semibold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua ({{ $stats['all'] }})
                </a>
                <a href="{{ route('admin.laporan.index', ['status' => 'pending', 'q' => request('q')]) }}" class="rounded-lg px-3 py-1.5 transition {{ request('status') === 'pending' ? 'bg-amber-600 text-white font-semibold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Menunggu ({{ $stats['pending'] }})
                </a>
                <a href="{{ route('admin.laporan.index', ['status' => 'proses', 'q' => request('q')]) }}" class="rounded-lg px-3 py-1.5 transition {{ request('status') === 'proses' ? 'bg-blue-600 text-white font-semibold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Diproses ({{ $stats['proses'] }})
                </a>
                <a href="{{ route('admin.laporan.index', ['status' => 'selesai', 'q' => request('q')]) }}" class="rounded-lg px-3 py-1.5 transition {{ request('status') === 'selesai' ? 'bg-emerald-600 text-white font-semibold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Selesai ({{ $stats['selesai'] }})
                </a>
            </div>

            <!-- Search Form -->
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex items-center gap-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, warga, no WA..."
                        class="w-full sm:w-64 rounded-xl border border-slate-300 py-1.5 pl-3 pr-8 text-xs shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    @if(request('q'))
                        <a href="{{ route('admin.laporan.index', ['status' => request('status')]) }}" class="absolute right-2.5 top-1.5 text-xs text-slate-400 hover:text-slate-600">✕</a>
                    @endif
                </div>
                <button type="submit" class="rounded-xl bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                    Cari
                </button>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3.5 font-semibold">ID</th>
                        <th class="px-4 py-3.5 font-semibold">Tanggal</th>
                        <th class="px-4 py-3.5 font-semibold">Warga Pelapor</th>
                        <th class="px-4 py-3.5 font-semibold">Judul Pengaduan</th>
                        <th class="px-4 py-3.5 font-semibold">Foto</th>
                        <th class="px-4 py-3.5 font-semibold">Status</th>
                        <th class="px-4 py-3.5 font-semibold text-right">Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($laporans as $laporan)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3.5 whitespace-nowrap font-mono text-slate-400">
                                #{{ $laporan->id }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-slate-500">
                                {{ $laporan->tanggal ? $laporan->tanggal->format('d M Y') : $laporan->created_at->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="block font-bold text-slate-900">{{ $laporan->pelapor->name ?? 'Warga' }}</span>
                                <span class="block text-[11px] text-slate-400">WA: {{ $laporan->pelapor->no_whatsapp ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5 max-w-sm">
                                <a href="{{ route('admin.laporan.show', $laporan) }}" class="font-bold text-slate-900 hover:text-emerald-600 transition block truncate">
                                    {{ $laporan->judul }}
                                </a>
                                <span class="block text-[11px] text-slate-500 line-clamp-1 mt-0.5">
                                    {{ $laporan->deskripsi }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($laporan->foto)
                                    <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 px-2 py-0.5 text-[10px] font-medium text-emerald-700 border border-emerald-200">
                                        Ada Foto
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[10px]">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $laporan->statusBadgeClass() }}">
                                    {{ $laporan->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <a href="{{ route('admin.laporan.show', $laporan) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                                    Tindak Lanjut &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-slate-500">
                                Tidak ada pengaduan warga yang sesuai dengan kriteria filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($laporans->hasPages())
            <div class="border-t border-slate-200 p-4">
                {{ $laporans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

