<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - KonsulinSpace Management</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <!-- Favicon & Touch Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#001845">

    <!-- Google Fonts: Geist -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Geist', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="bg-[#050820] min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo & Brand Header -->
        <div class="text-center mb-8">
            <img src="{{ asset('images/konsulinspace-logo-white.png') }}" alt="KonsulinSpace Logo" class="h-[100px] w-auto object-contain mx-auto mb-3">
            <p class="text-[#e7af52]/90 text-sm font-medium">Portal Admin & Manajemen Ruangan</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8 border border-[#d49f4a]/30 border-t-4 border-t-[#d49f4a]">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-[#050820]">Masuk ke Dashboard</h2>
                <p class="text-xs text-slate-500 mt-1">Masukkan kredensial administrator Anda untuk melanjutkan.</p>
            </div>

            <!-- Demo Credentials Helper -->
            <div class="mb-6 p-3.5 bg-[#fdf8ee] rounded-xl border border-[#e8d09e] text-xs text-[#001845]">
                <div class="flex items-center gap-1.5 font-bold mb-1 text-[#050820]">
                    <svg class="w-4 h-4 text-[#9a6922]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Kredensial Default:
                </div>
                <div class="flex flex-col gap-0.5 text-slate-700">
                    <p><span class="font-medium">Email:</span> <code class="bg-[#fbf1da] px-1.5 py-0.5 rounded text-[#050820] font-mono">admin@konsulinspace.com</code></p>
                    <p><span class="font-medium">Password:</span> <code class="bg-[#fbf1da] px-1.5 py-0.5 rounded text-[#050820] font-mono">password</code></p>
                </div>
            </div>

            @if($errors->any())
            <div class="mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-700">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <x-input type="email" name="email" label="Email Administrator" required autofocus value="admin@konsulinspace.com" placeholder="admin@konsulinspace.com" />

                <x-input type="password" name="password" label="Password" required value="password" placeholder="••••••••" />

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-[#001845] focus:ring-[#d49f4a] border-slate-300" checked>
                        <span>Ingat Sesi Saya</span>
                    </label>
                    <a href="{{ route('home') }}" class="text-[#001845] hover:text-[#9a6922] font-medium">Kembali ke Web</a>
                </div>

                <div class="pt-2">
                    <x-button type="submit" variant="primary" class="w-full py-3">
                        Masuk ke Admin Panel
                    </x-button>
                </div>
            </form>
        </div>

        <p class="text-center text-xs text-slate-500 mt-6">&copy; {{ date('Y') }} KonsulinSpace Management System</p>
    </div>

</body>
</html>
