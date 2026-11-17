@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('warga.dashboard') }}" class="hover:text-emerald-600 transition">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-slate-800">Ajukan Pengaduan</span>
    </div>

    <!-- Header Form -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
        <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Formulir Pengaduan Warga</h1>
                <p class="mt-1 text-sm text-slate-500">Sampaikan laporan atau keluhan Anda secara rinci agar atasan dan petugas dapat segera menindaklanjutinya.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('warga.laporan.store') }}" enctype="multipart/form-data" class="mt-8 space-y-6">
            @csrf

            <!-- Judul Pengaduan -->
            <div>
                <label for="judul" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                    Judul Pengaduan <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="judul" name="judul" required
                    value="{{ old('judul') }}"
                    placeholder="Contoh: Lampu PJU Padam di Jl. Melati RT 03 RW 02"
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
                <p class="mt-1 text-xs text-slate-400">Tulis ringkasan masalah secara singkat dan jelas.</p>
            </div>

            <!-- Tanggal Kejadian -->
            <div>
                <label for="tanggal" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                    Tanggal Kejadian / Ditemukan <span class="text-rose-500">*</span>
                </label>
                <input type="date" id="tanggal" name="tanggal" required
                    value="{{ old('tanggal', date('Y-m-d')) }}"
                    class="mt-1.5 block w-full sm:w-64 rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
            </div>

            <!-- Deskripsi Masalah -->
            <div>
                <label for="deskripsi" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                    Deskripsi Lengkap Masalah <span class="text-rose-500">*</span>
                </label>
                <textarea id="deskripsi" name="deskripsi" rows="5" required
                    placeholder="Jelaskan detail permasalahan, lokasi patokan/landmark, dampak yang ditimbulkan terhadap warga, dan hal-hal lain yang perlu diperhatikan oleh petugas..."
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 p-4 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">{{ old('deskripsi') }}</textarea>
                <p class="mt-1 text-xs text-slate-400">Minimal 10 karakter. Semakin detail penjelasan Anda, semakin cepat petugas menangani.</p>
            </div>

            <!-- Upload Foto Bukti -->
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                    Foto Bukti Lapangan (Opsional)
                </label>
                <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50/50 p-6 text-center hover:border-emerald-400 transition">
                    <div id="foto-preview-placeholder" class="space-y-2">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-white shadow-sm text-slate-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                        </div>
                        <div class="text-xs text-slate-600">
                            <label for="foto" class="relative cursor-pointer rounded-md font-semibold text-emerald-600 hover:text-emerald-500">
                                <span>Pilih file gambar</span>
                                <input id="foto" name="foto" type="file" accept="image/*" data-preview="foto-preview" class="sr-only">
                            </label>
                            <span class="pl-1">atau drag & drop ke sini</span>
                        </div>
                        <p class="text-[11px] text-slate-400">PNG, JPG, JPEG, WEBP hingga maksimal 4MB</p>
                    </div>

                    <img id="foto-preview" src="#" alt="Preview Foto" class="hidden mx-auto mt-2 max-h-64 rounded-xl object-contain shadow-sm border border-slate-200" />
                </div>
            </div>

            <!-- Petunjuk Informasi Pelapor -->
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs text-slate-600 space-y-1">
                <div class="font-semibold text-slate-800">Identitas Pelapor yang Dikirimkan:</div>
                <p>Nama: <span class="font-medium text-slate-900">{{ auth()->user()->name }}</span> | No. WA: <span class="font-medium text-slate-900">{{ auth()->user()->no_whatsapp }}</span></p>
                <p>Alamat: <span class="font-medium text-slate-900">{{ auth()->user()->alamat }}</span></p>
                <p class="text-slate-400 text-[11px] mt-1">*Atasan dan petugas akan menggunakan data ini untuk koordinasi tindak lanjut lapangan.</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('warga.dashboard') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                    </svg>
                    Kirim Pengaduan ke Atasan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

