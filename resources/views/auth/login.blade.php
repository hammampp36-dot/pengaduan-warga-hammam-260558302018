@extends('layouts.app')

@section('content')
<div class="mx-auto flex min-h-[calc(100vh-12rem)] max-w-md flex-col justify-center px-4 py-12 sm:px-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <div class="text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 mb-4">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Masuk ke AduWarga</h1>
            <p class="mt-1 text-sm text-slate-500">Silakan masuk menggunakan akun Warga atau Akun Atasan/Admin</p>
        </div>

        <!-- Quick Demo Switcher Helper -->
        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs text-slate-600">
            <div class="font-semibold text-slate-800 mb-2 flex items-center justify-between">
                <span>Akun Uji Coba Tersedia:</span>
                <span class="text-[10px] bg-slate-200 px-2 py-0.5 rounded text-slate-700">Klik untuk isi otomatis</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="fillLogin('admin@gmail.com', 'password')" class="text-left rounded-lg border border-purple-200 bg-purple-50 p-2 hover:bg-purple-100 transition">
                    <span class="block font-bold text-purple-800">Atasan / Admin</span>
                    <span class="block text-[11px] text-purple-700 truncate">admin@gmail.com</span>
                </button>
                <button type="button" onclick="fillLogin('warga@gmail.com', 'password')" class="text-left rounded-lg border border-emerald-200 bg-emerald-50 p-2 hover:bg-emerald-100 transition">
                    <span class="block font-bold text-emerald-800">Warga Pelapor</span>
                    <span class="block text-[11px] text-emerald-700 truncate">warga@gmail.com</span>
                </button>
            </div>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Email</label>
                <input id="email" name="email" type="email" required autocomplete="email" autofocus
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Password</label>
                </div>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                    placeholder="••••••••"
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-xs text-slate-600">Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500">
            Belum memiliki akun warga?
            <a href="{{ route('register') }}" class="font-semibold text-emerald-600 hover:text-emerald-500 underline">
                Daftar sebagai warga di sini
            </a>
        </div>
    </div>
</div>

<script>
    function fillLogin(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection

