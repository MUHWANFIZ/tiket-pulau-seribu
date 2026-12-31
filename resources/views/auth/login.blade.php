@extends('layouts.app')

@section('title', 'Masuk Akun')

@if(config('services.turnstile.sitekey'))
@push('head')
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endpush
@endif

@section('content')
<div class="max-w-md mx-auto px-4 py-10">
    <div class="bg-navy-elevated border border-brand-yellow/30 rounded-2xl p-6 shadow-xl">
        <div class="text-center mb-6">
            <img src="{{ asset('images/logo-pulau-seribu.jpg') }}" alt="Logo Pulau Seribu" class="inline-block w-14 h-14 rounded-2xl object-cover shadow-md mb-3">
            <h1 class="text-xl font-bold uppercase tracking-wide text-white">Masuk Akun</h1>
            <p class="text-xs text-text-muted mt-1">Pesan tiket kapal ke Pulau Seribu dengan cepat &amp; aman</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-brand-yellow mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="nama@email.com"
                    class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-3 text-sm text-white placeholder:text-text-muted focus:outline-none focus:border-brand-yellow focus:ring-1 focus:ring-brand-yellow">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wide text-brand-yellow mb-1.5">Kata Sandi</label>
                <input id="password" type="password" name="password" required
                    placeholder="••••••••"
                    class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-3 text-sm text-white placeholder:text-text-muted focus:outline-none focus:border-brand-yellow focus:ring-1 focus:ring-brand-yellow">
            </div>

            <label class="flex items-center gap-2 text-xs text-text-muted cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-brand-yellow/50 bg-navy text-brand-yellow focus:ring-brand-yellow">
                Ingat saya di perangkat ini
            </label>

            @if(config('services.turnstile.sitekey'))
                <div class="cf-turnstile flex justify-center" data-sitekey="{{ config('services.turnstile.sitekey') }}" data-action="login" data-theme="dark"></div>
            @endif

            <button type="submit" class="w-full bg-brand-yellow text-navy font-bold uppercase tracking-wide rounded-xl py-3 px-6 hover:bg-brand-hover transition cursor-pointer">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-text-muted mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-brand-yellow font-semibold hover:underline">Daftar sekarang</a>
        </p>

        <div class="mt-6 pt-4 border-t border-white/10 text-[11px] text-text-muted space-y-1">
            <p class="font-semibold text-white/80">Akun Demo (password: <code class="font-mono text-brand-yellow">password</code>):</p>
            <p>Admin: <code class="font-mono">admin@pulauseribu.test</code></p>
            <p>Pengelola: <code class="font-mono">pengelola@pulauseribu.test</code></p>
            <p>Wisatawan: <code class="font-mono">wisatawan@pulauseribu.test</code></p>
        </div>
    </div>
</div>
@endsection
