@extends('layouts.app')

@section('content')
<div class="mx-auto flex min-h-[calc(100vh-12rem)] max-w-lg flex-col justify-center px-4 py-12 sm:px-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <div class="text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 mb-4">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.765Z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Registrasi Akun Warga</h1>
            <p class="mt-1 text-sm text-slate-500">Daftarkan identitas Anda untuk menyampaikan laporan dan memantau respon atasan</p>
        </div>

        <form method="POST" action="{{ route('register.attempt') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Nama Lengkap</label>
                <input id="name" name="name" type="text" required autofocus
                    value="{{ old('name') }}"
                    placeholder="Contoh: Budi Santoso"
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Email</label>
                    <input id="email" name="email" type="email" required
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
                </div>

                <div>
                    <label for="no_whatsapp" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">No. WhatsApp</label>
                    <input id="no_whatsapp" name="no_whatsapp" type="tel" required
                        value="{{ old('no_whatsapp') }}"
                        placeholder="08xxxxxxxxxx"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Alamat Lengkap Domisili</label>
                <textarea id="alamat" name="alamat" rows="2" required
                    placeholder="Contoh: Jl. Merpati No. 12, RT 03 / RW 05, Kelurahan Sukamaju"
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">{{ old('alamat') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Password</label>
                    <input id="password" name="password" type="password" required
                        placeholder="Minimal 6 karakter"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Ulangi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        placeholder="Ulangi password"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
                </div>
            </div>

            <button type="submit" class="mt-2 w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                Daftar Sebagai Warga
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:text-emerald-500 underline">
                Masuk di sini
            </a>
        </div>
    </div>
</div>
@endsection

