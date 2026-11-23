@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-red">Akses Admin</p>

    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-black">Masuk ke Panel Admin</h1>
    <div class="mt-4 h-1 w-10 rounded bg-brand-red"></div>
    <p class="mt-4 text-sm leading-relaxed text-neutral-500">Gunakan akun admin Anda untuk mengelola konten website.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-9 space-y-5">
        @csrf

        <x-ui.input name="email" type="email" label="Email" icon="envelope" :value="old('email')"
                    placeholder="nama@perusahaan.com" autocomplete="username" required autofocus />

        <x-ui.input name="password" type="password" label="Kata Sandi" icon="lock"
                    placeholder="Masukkan kata sandi" autocomplete="current-password" required />

        <div class="pt-1">
            <x-ui.checkbox name="remember" label="Ingat saya di perangkat ini" />
        </div>

        <x-ui.button type="submit" size="lg" class="group w-full gap-2">
            Masuk
            <x-ui.icon name="chevron-right" stroke="2.5" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1 motion-reduce:transition-none" />
        </x-ui.button>
    </form>

    <div class="mt-10 border-t border-neutral-200 pt-6">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-neutral-500 transition hover:text-brand-red">
            <x-ui.icon name="chevron-left" stroke="2" class="h-4 w-4" />
            Kembali ke website
        </a>
    </div>
@endsection