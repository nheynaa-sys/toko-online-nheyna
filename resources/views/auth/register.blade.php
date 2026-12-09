@extends('layouts.app')

@section('title', 'Daftar Akun — Podium Sport')

@section('content')
    <section class="mx-auto max-w-md px-4 py-14 sm:px-6">
        <div class="rounded-3xl border border-sand bg-white p-6 sm:p-8 shadow-sm">
            <div class="mb-6 flex justify-center">
                <x-brand-logo theme="light" size="lg" />
            </div>

            <div class="text-center">
                <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">Podium Club</span>
                <h1 class="mt-1 text-2xl font-black tracking-tight text-stadium">Daftar Anggota Baru</h1>
                <p class="mt-1 text-sm text-slate-ink">Akses koleksi terbaru, simpan keranjang, dan klaim voucher promo.</p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="full_name" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-ink">Nama Lengkap</label>
                    <input id="full_name" name="full_name" type="text" required value="{{ old('full_name') }}" class="mt-1.5 w-full rounded-xl border border-sand bg-canvas px-4 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label for="email" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-ink">Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" class="mt-1.5 w-full rounded-xl border border-sand bg-canvas px-4 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label for="phone_number" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-ink">Nomor WhatsApp / HP</label>
                    <input id="phone_number" name="phone_number" type="text" required placeholder="081234567890" value="{{ old('phone_number') }}" class="mt-1.5 w-full rounded-xl border border-sand bg-canvas px-4 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                </div>

                <x-password-input id="password" name="password" label="Kata Sandi" />

                <x-password-input id="password_confirmation" name="password_confirmation" label="Konfirmasi Kata Sandi" />

                <button type="submit" class="w-full rounded-xl bg-track px-5 py-3 text-xs font-black uppercase tracking-wider text-white hover:bg-track-hover transition-colors cursor-pointer">
                    Buat Akun
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-ink">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-track underline">Masuk di sini</a>
            </p>
        </div>
    </section>
@endsection
