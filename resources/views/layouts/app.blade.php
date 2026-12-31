<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tiket Pulau Seribu') — Pemesanan Kapal Resmi</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-pulau-seribu.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-navy text-text-light font-sans antialiased flex flex-col">
    {{-- Desktop Top Navbar --}}
    <header class="hidden md:block sticky top-0 z-40 bg-navy-elevated/95 backdrop-blur border-b border-white/10">
        <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo-pulau-seribu.jpg') }}" alt="Logo Pulau Seribu" class="w-9 h-9 rounded-xl object-cover shadow-sm">
                <div class="leading-tight">
                    <span class="block text-sm font-bold uppercase tracking-wider text-white group-hover:text-brand-yellow transition">Pulau Seribu</span>
                    <span class="block text-[11px] text-text-muted">Tiket Kapal Online</span>
                </div>
            </a>

            <nav class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-brand-yellow' : 'text-white/80 hover:text-white' }} transition">Beranda</a>
                <a href="{{ route('jadwal.index') }}" class="{{ request()->routeIs('jadwal.*') ? 'text-brand-yellow' : 'text-white/80 hover:text-white' }} transition">Jadwal</a>
                @auth
                    <a href="{{ route('booking.index') }}" class="{{ request()->routeIs('booking.*') ? 'text-brand-yellow' : 'text-white/80 hover:text-white' }} transition">Pesanan</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'text-brand-yellow' : 'text-white/80 hover:text-white' }} transition">Admin</a>
                    @endif
                    @if(auth()->user()->isPengelola() || auth()->user()->isAdmin())
                        <a href="{{ route('pengelola.dashboard') }}" class="{{ request()->routeIs('pengelola.*') ? 'text-brand-yellow' : 'text-white/80 hover:text-white' }} transition">Laporan</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-xs font-bold uppercase tracking-wide border border-brand-yellow/60 text-brand-yellow px-3 py-1.5 rounded-lg hover:bg-brand-yellow hover:text-navy transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-white/80 hover:text-white transition">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-brand-yellow text-navy font-bold px-4 py-2 rounded-xl hover:bg-brand-hover transition">
                        Daftar
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Mobile Top Bar --}}
    <header class="md:hidden sticky top-0 z-40 bg-navy-elevated/95 backdrop-blur border-b border-white/10 px-4 h-14 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/logo-pulau-seribu.jpg') }}" alt="Logo Pulau Seribu" class="w-8 h-8 rounded-lg object-cover">
            <span class="text-sm font-bold uppercase tracking-wider text-white">Pulau Seribu</span>
        </a>
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-[11px] font-bold uppercase text-brand-yellow border border-brand-yellow/50 px-2.5 py-1 rounded-lg">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="text-xs font-bold uppercase bg-brand-yellow text-navy px-3 py-1.5 rounded-lg">Masuk</a>
        @endauth
    </header>

    {{-- Flash Messages --}}
    @if(session('success') || $errors->any())
        <div class="max-w-5xl w-full mx-auto px-4 pt-4">
            @if(session('success'))
                <div class="mb-3 rounded-xl bg-brand-yellow/15 border border-brand-yellow text-brand-yellow px-4 py-3 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-3 rounded-xl bg-seat-booked/15 border border-seat-booked text-red-300 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1 pb-24 md:pb-12">
        @yield('content')
    </main>

    {{-- Mobile Bottom Navigation Bar --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-navy-elevated border-t border-white/10">
        <div class="grid grid-cols-4 h-16">
            <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('home') ? 'text-brand-yellow' : 'text-brand-yellow/60' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z"/></svg>
                <span class="text-[10px] font-semibold">Beranda</span>
            </a>
            <a href="{{ route('jadwal.index') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('jadwal.*') ? 'text-brand-yellow' : 'text-brand-yellow/60' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10"/></svg>
                <span class="text-[10px] font-semibold">Jadwal</span>
            </a>
            <a href="{{ auth()->check() ? route('booking.index') : route('login') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('booking.*') || request()->routeIs('ticket.*') ? 'text-brand-yellow' : 'text-brand-yellow/60' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2a2 2 0 1 0 0 4v2a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2a2 2 0 1 0 0-4V8Z"/></svg>
                <span class="text-[10px] font-semibold">Tiket</span>
            </a>
            <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isPengelola() ? route('pengelola.dashboard') : route('booking.index'))) : route('login') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('admin.*') || request()->routeIs('pengelola.*') || request()->routeIs('login') ? 'text-brand-yellow' : 'text-brand-yellow/60' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0"/></svg>
                <span class="text-[10px] font-semibold">{{ auth()->check() ? (auth()->user()->isAdmin() ? 'Admin' : 'Profil') : 'Masuk' }}</span>
            </a>
        </div>
    </nav>

    <footer class="hidden md:block bg-navy-elevated border-t border-white/10 py-6 text-xs text-text-muted">
        <div class="max-w-5xl mx-auto px-4 flex items-center justify-center gap-2.5">
            <img src="{{ asset('images/logo-pulau-seribu.jpg') }}" alt="Logo Pulau Seribu" class="w-6 h-6 rounded-md object-cover">
            <span>&copy; {{ date('Y') }} Sistem Pemesanan Tiket Pulau Seribu &mdash; Dermaga Kali Adem &amp; Marina Ancol.</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
