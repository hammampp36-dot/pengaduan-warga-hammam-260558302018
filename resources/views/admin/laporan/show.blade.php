@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
    <!-- Breadcrumb -->
    <div class="flex items-center justify-between text-xs text-slate-500">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-600 transition">Dashboard Atasan</a>
            <span>/</span>
            <a href="{{ route('admin.laporan.index') }}" class="hover:text-emerald-600 transition">Semua Pengaduan</a>
            <span>/</span>
            <span class="font-medium text-slate-800">Tindak Lanjut #{{ $laporan->id }}</span>
        </div>
        <a href="{{ route('admin.laporan.index') }}" class="font-semibold text-emerald-600 hover:text-emerald-500 transition">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri & Tengah: Rincian Pengaduan Warga (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm space-y-6">
                <!-- Header Laporan -->
                <div class="space-y-2 border-b border-slate-100 pb-5">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold {{ $laporan->statusBadgeClass() }}">
                            Status Saat Ini: {{ $laporan->statusLabel() }}
                        </span>
                        <span class="text-xs text-slate-400">ID Laporan #{{ $laporan->id }}</span>
                    </div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $laporan->judul }}</h1>
                    <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
                        <span>Tanggal Kejadian: <strong class="text-slate-700">{{ $laporan->tanggal ? $laporan->tanggal->format('d M Y') : '-' }}</strong></span>
                        <span>&bull;</span>
                        <span>Diajukan pada: <strong class="text-slate-700">{{ $laporan->created_at->format('d M Y H:i') }}</strong> ({{ $laporan->created_at->diffForHumans() }})</span>
                    </div>
                </div>

                <!-- Deskripsi Laporan -->
                <div class="space-y-2">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Deskripsi Keluhan Warga</h2>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-5 text-sm text-slate-800 leading-relaxed whitespace-pre-line">
                        {{ $laporan->deskripsi }}
                    </div>
                </div>

                <!-- Lampiran Foto Lapangan -->
                @if($laporan->foto)
                    <div class="space-y-2">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Lampiran Foto Bukti Lapangan</h2>
                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                            <a href="{{ asset('storage/' . $laporan->foto) }}" target="_blank" title="Klik untuk membuka ukuran asli">
                                <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Bukti" class="w-full max-h-96 object-contain hover:scale-[1.01] transition duration-200">
                            </a>
                            <div class="p-2 text-center text-xs text-slate-500 bg-white border-t border-slate-100">
                                Klik foto untuk melihat gambar dalam ukuran penuh di tab baru.
                            </div>
                        </div>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-slate-200 p-4 text-center text-xs text-slate-400">
                        Warga tidak melampirkan foto untuk pengaduan ini.
                    </div>
                @endif
            </div>
        </div>

        <!-- Kolom Kanan: Identitas Pelapor & Form Tindak Lanjut Atasan (1 col) -->
        <div class="space-y-6">
            <!-- Profil Pelapor -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100 pb-3">
                    Identitas Warga Pelapor
                </h2>
                <div class="space-y-3 text-xs">
                    <div>
                        <span class="block text-slate-400">Nama Lengkap:</span>
                        <span class="block text-sm font-bold text-slate-900">{{ $laporan->pelapor->name ?? 'Warga Tidak Diketahui' }}</span>
                    </div>

                    <div>
                        <span class="block text-slate-400">Nomor WhatsApp:</span>
                        <div class="flex items-center justify-between gap-2 mt-0.5">
                            <span class="font-semibold text-slate-800">{{ $laporan->pelapor->no_whatsapp ?? '-' }}</span>
                            @if(!empty($laporan->pelapor->no_whatsapp))
                                @php
                                    $cleanPhone = preg_replace('/[^0-9]/', '', $laporan->pelapor->no_whatsapp);
                                    if (str_starts_with($cleanPhone, '0')) {
                                        $cleanPhone = '62' . substr($cleanPhone, 1);
                                    }
                                @endphp
                                <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($laporan->pelapor?->name ?? 'Warga') }},%20kami%20dari%20pihak%20pimpinan/petugas%20mengenai%20laporan%20pengaduan%20Anda:%20{{ urlencode($laporan->judul) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-2 py-1 text-[11px] font-bold text-white hover:bg-emerald-500 transition">
                                    Chat WA
                                </a>
                            @endif
                        </div>
                    </div>

                    <div>
                        <span class="block text-slate-400">Alamat Email:</span>
                        <span class="font-medium text-slate-700">{{ $laporan->pelapor->email ?? '-' }}</span>
                    </div>

                    <div>
                        <span class="block text-slate-400">Alamat Lengkap Domisili:</span>
                        <span class="font-medium text-slate-700 leading-relaxed block">{{ $laporan->pelapor->alamat ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Form Tindak Lanjut Atasan -->
            <div class="rounded-2xl border border-emerald-200 bg-white p-6 shadow-sm space-y-4 ring-1 ring-emerald-500/10">
                <div class="border-b border-slate-100 pb-3">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-emerald-800">
                        <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Instruksi & Tindak Lanjut Atasan
                    </span>
                    <p class="text-[11px] text-slate-500 mt-1">Perbarui status laporan dan berikan tanggapan resmi yang dapat dilihat oleh warga pelapor.</p>
                </div>

                <form method="POST" action="{{ route('admin.laporan.update', $laporan) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <!-- Ubah Status -->
                    <div>
                        <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                            Perbarui Status <span class="text-rose-500">*</span>
                        </label>
                        <select id="status" name="status" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="pending" {{ old('status', $laporan->status) === 'pending' ? 'selected' : '' }}>
                                ⏳ Menunggu (Pending)
                            </option>
                            <option value="proses" {{ old('status', $laporan->status) === 'proses' ? 'selected' : '' }}>
                                🔧 Sedang Ditindaklanjuti (Proses)
                            </option>
                            <option value="selesai" {{ old('status', $laporan->status) === 'selesai' ? 'selected' : '' }}>
                                ✅ Telah Selesai Ditangani (Selesai)
                            </option>
                        </select>
                    </div>

                    <!-- Tanggapan / Catatan Atasan -->
                    <div>
                        <label for="tanggapan" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                            Tanggapan / Catatan Resmi Petugas
                        </label>
                        <textarea id="tanggapan" name="tanggapan" rows="4"
                            placeholder="Tuliskan catatan tindak lanjut, misalnya: 'Laporan telah diteruskan ke Dinas Pekerjaan Umum, perbaikan dijadwalkan tanggal 5 November'..."
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 p-3 text-xs shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">{{ old('tanggapan', $laporan->tanggapan) }}</textarea>
                        @if($laporan->tanggapan_at)
                            <p class="text-[10px] text-slate-400 mt-1">Terakhir diperbarui: {{ $laporan->tanggapan_at->format('d M Y H:i') }}</p>
                        @endif
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-emerald-500 transition">
                        Simpan Perubahan & Tindak Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

