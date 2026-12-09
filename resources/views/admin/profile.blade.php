@extends('layouts.admin')

@section('title', 'Profil Admin — Podium Sport')
@section('page_title', 'Profil Akun Admin')

@section('content')
    <div class="grid items-start gap-6 lg:grid-cols-12">
        {{-- Profile Summary --}}
        <div class="lg:col-span-4 rounded-3xl border border-sand bg-white p-6 space-y-4">
            <div class="flex items-center gap-4">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-stadium font-mono text-xl font-black text-white">
                    {{ strtoupper(substr($user->full_name, 0, 1)) }}
                </span>
                <div>
                    <span class="inline-flex rounded-full bg-track px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase text-white">
                        Administrator
                    </span>
                    <h2 class="mt-1 text-lg font-black text-stadium">{{ $user->full_name }}</h2>
                    <p class="font-mono text-xs text-slate-ink">{{ $user->email }}</p>
                </div>
            </div>

            <div class="border-t border-sand pt-4 space-y-2 text-xs text-slate-ink font-mono">
                <p><strong class="text-stadium">No. HP:</strong> {{ $user->phone_number ?: '-' }}</p>
                <p><strong class="text-stadium">Bergabung:</strong> {{ $user->created_at?->format('d M Y') }}</p>
            </div>
        </div>

        {{-- Forms --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="rounded-3xl border border-sand bg-white p-6 space-y-5">
                <h2 class="text-base font-black uppercase tracking-wider text-stadium">Informasi Profil</h2>
                <form action="{{ route('admin.profile.update') }}" method="POST" class="grid gap-4 sm:grid-cols-2">
                    @csrf
                    @method('PATCH')
                    <div class="sm:col-span-2">
                        <label for="admin-full-name" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Nama Lengkap</label>
                        <input id="admin-full-name" type="text" name="full_name" required value="{{ old('full_name', $user->full_name) }}" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-4 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="admin-email" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Email</label>
                        <input id="admin-email" type="email" name="email" required value="{{ old('email', $user->email) }}" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-4 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="admin-phone" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">No. HP / WhatsApp</label>
                        <input id="admin-phone" type="text" name="phone_number" required value="{{ old('phone_number', $user->phone_number) }}" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-4 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                    </div>
                    <div class="sm:col-span-2 flex justify-end">
                        <button type="submit" class="rounded-xl bg-stadium px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track transition-colors cursor-pointer">
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>

            <div class="rounded-3xl border border-sand bg-white p-6 space-y-5">
                <h2 class="text-base font-black uppercase tracking-wider text-stadium">Ubah Kata Sandi</h2>
                <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <x-password-input id="admin_current_password" name="current_password" label="Kata Sandi Saat Ini" />
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-password-input id="admin_new_password" name="password" label="Kata Sandi Baru" />
                        <x-password-input id="admin_confirm_password" name="password_confirmation" label="Konfirmasi Kata Sandi Baru" />
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="rounded-xl bg-track px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track-hover transition-colors cursor-pointer">
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
