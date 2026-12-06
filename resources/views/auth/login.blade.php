@extends('layouts.app')

@section('title', 'Masuk — eVoters.id')

@section('content')
<div class="max-w-[420px] mx-auto py-8 sm:py-12">
    <div class="bg-white border border-slate-200/90 rounded-2xl p-7 sm:p-8 shadow-sm space-y-6">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Masuk ke akun</h1>
            <p class="text-xs text-slate-500 mt-1">Gunakan email atau username yang sudah terdaftar.</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label for="login_identity" class="block text-xs font-semibold text-slate-700">Email atau Username</label>
                <input
                    type="text"
                    name="login_identity"
                    id="login_identity"
                    required
                    autofocus
                    value="{{ old('login_identity') }}"
                    placeholder="nama@email.com"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-gold-600 focus:ring-2 focus:ring-gold-600/15 transition"
                >
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-semibold text-slate-700">Kata Sandi</label>
                <div class="relative">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        placeholder="••••••••"
                        class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-gold-600 focus:ring-2 focus:ring-gold-600/15 transition"
                    >
                    <button
                        type="button"
                        onclick="togglePasswordVisibility('password', 'toggle-pass-icon')"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                        aria-label="Tampilkan kata sandi"
                    >
                        <i id="toggle-pass-icon" class="fa-regular fa-eye text-xs"></i>
                    </button>
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer select-none">
                <input type="checkbox" name="remember" class="rounded border-slate-300 h-4 w-4 accent-gold-600 cursor-pointer">
                <span>Ingat saya</span>
            </label>

            <button type="submit" class="btn-gold w-full py-2.5 px-4 rounded-xl text-sm font-semibold cursor-pointer">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 pt-2 border-t border-slate-100">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-gold-700 hover:text-gold-800 ml-1">Daftar sekarang</a>
        </p>
    </div>
</div>

<script>
function togglePasswordVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fa-regular fa-eye-slash text-xs';
    } else {
        input.type = 'password';
        icon.className = 'fa-regular fa-eye text-xs';
    }
}
</script>
@endsection
