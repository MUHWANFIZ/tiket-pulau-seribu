@extends('layouts.app')

@section('title', 'Daftar Akun')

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
            <h1 class="text-xl font-bold uppercase tracking-wide text-white">Daftar Wisatawan</h1>
            <p class="text-xs text-text-muted mt-1">Buat akun untuk memesan tiket &amp; menyimpan e-ticket</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wide text-brand-yellow mb-1.5">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                    placeholder="Nama sesuai KTP"
                    class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-3 text-sm text-white placeholder:text-text-muted focus:outline-none focus:border-brand-yellow focus:ring-1 focus:ring-brand-yellow">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-brand-yellow mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    placeholder="nama@email.com"
                    class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-3 text-sm text-white placeholder:text-text-muted focus:outline-none focus:border-brand-yellow focus:ring-1 focus:ring-brand-yellow">
            </div>

            <div>
                <label for="no_hp" class="block text-xs font-semibold uppercase tracking-wide text-brand-yellow mb-1.5">Nomor HP / WhatsApp</label>
                <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}" required
                    placeholder="08xxxxxxxxxx"
                    class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-3 text-sm text-white placeholder:text-text-muted focus:outline-none focus:border-brand-yellow focus:ring-1 focus:ring-brand-yellow">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wide text-brand-yellow mb-1.5">Kata Sandi</label>
                <input id="password" type="password" name="password" required
                    placeholder="Minimal 8 karakter"
                    class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-3 text-sm text-white placeholder:text-text-muted focus:outline-none focus:border-brand-yellow focus:ring-1 focus:ring-brand-yellow">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wide text-brand-yellow mb-1.5">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    placeholder="Ulangi kata sandi"
                    class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-3 text-sm text-white placeholder:text-text-muted focus:outline-none focus:border-brand-yellow focus:ring-1 focus:ring-brand-yellow">
            </div>

            @if(config('services.turnstile.sitekey'))
                <div class="cf-turnstile flex justify-center" data-sitekey="{{ config('services.turnstile.sitekey') }}" data-action="register" data-theme="dark"></div>
            @endif

            <button type="submit" class="w-full bg-brand-yellow text-navy font-bold uppercase tracking-wide rounded-xl py-3 px-6 hover:bg-brand-hover transition cursor-pointer">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-xs text-text-muted mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-brand-yellow font-semibold hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
