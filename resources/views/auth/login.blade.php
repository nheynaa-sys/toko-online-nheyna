@extends('layouts.app')

@section('title', 'Masuk — Podium Sport')

@section('content')
    <section class="mx-auto max-w-md px-4 py-14 sm:px-6">
        <div class="rounded-3xl border border-sand bg-white p-6 sm:p-8 shadow-sm">
            <div class="mb-6 flex justify-center">
                <x-brand-logo theme="light" size="lg" />
            </div>

            <div class="text-center">
                <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">Podium Sport · Akun</span>
                <h1 class="mt-1 text-2xl font-black tracking-tight text-stadium">Masuk ke Akun</h1>
                <p class="mt-1 text-sm text-slate-ink">Simpan keranjang, pilih alamat pengiriman, dan lacak resi kurir.</p>
            </div>

            <form action="{{ route('login') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-ink">Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" class="mt-1.5 w-full rounded-xl border border-sand bg-canvas px-4 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                </div>

                <x-password-input id="password" name="password" label="Kata Sandi" />

                <label class="flex items-center gap-2 text-xs text-slate-ink">
                    <input type="checkbox" name="remember" class="rounded border-sand accent-stadium">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="w-full rounded-xl bg-stadium px-5 py-3 text-xs font-black uppercase tracking-wider text-white hover:bg-track transition-colors cursor-pointer">
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-ink">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-track underline">Daftar di sini</a>
            </p>
        </div>
    </section>
@endsection
