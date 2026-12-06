<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light only">
    <meta name="supported-color-schemes" content="light">
    <meta name="theme-color" content="#ffffff">
    <title>Masuk Admin — eVoters.id</title>

    <link rel="shortcut icon" href="/images/logo2.png" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-[#f7f7f8] text-slate-900 min-h-screen flex flex-col items-center justify-center p-4 antialiased">

    <div class="w-full max-w-[400px] space-y-6">
        <div class="bg-white border border-slate-200/90 rounded-2xl p-7 sm:p-8 shadow-sm space-y-6">
            <!-- Brand & Title -->
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="inline-block">
                    <img src="{{ asset('images/logo2.png') }}?v=20261207" alt="eVoters.id" decoding="async" class="h-10 w-auto object-contain">
                </a>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">Masuk Admin</h1>
                    <p class="text-xs text-slate-500 mt-1">Masuk dengan akun pengelola untuk mengakses panel CMS.</p>
                </div>
            </div>

            @if($errors->any())
                <div class="p-3 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/cms-admin/login') }}" method="POST" class="space-y-4">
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
                        placeholder="admin@evoters.id"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10 transition"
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
                            class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10 transition"
                        >
                        <button
                            type="button"
                            onclick="toggleAdminPassword()"
                            aria-label="Tampilkan kata sandi"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                        >
                            <i id="admin-pass-icon" class="fa-regular fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 h-4 w-4 accent-slate-900 cursor-pointer">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition cursor-pointer">
                    Masuk
                </button>
            </form>
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs font-medium text-slate-500 hover:text-slate-800 transition-colors">
                &larr; Kembali ke beranda
            </a>
        </div>
    </div>

    <script>
        function toggleAdminPassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('admin-pass-icon');
            if (!input || !icon) return;
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fa-regular fa-eye-slash text-xs';
            } else {
                input.type = 'password';
                icon.className = 'fa-regular fa-eye text-xs';
            }
        }
    </script>
</body>
</html>
