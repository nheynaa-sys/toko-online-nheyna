@extends('layouts.app')

@section('title', 'Profil Saya — Podium Sport')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">Podium Sport · Akun Saya</span>
                <h1 class="mt-1 text-2xl font-black tracking-tight text-stadium sm:text-3xl">Profil &amp; Alamat Pengiriman</h1>
                <p class="mt-1 text-sm text-slate-ink">Kelola informasi pribadi, kata sandi, dan daftar alamat tujuan Anda.</p>
            </div>
            <a href="{{ route('orders.index') }}" class="rounded-full border border-sand bg-white px-5 py-2.5 text-xs font-bold text-stadium hover:border-stadium transition-colors">
                Riwayat Pesanan &rarr;
            </a>
        </div>

        <div class="grid items-start gap-8 lg:grid-cols-12">
            {{-- Left Column: Summary & Account Info --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="rounded-3xl border border-sand bg-white p-6 space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-stadium font-mono text-xl font-black text-white">
                            {{ strtoupper(substr($user->full_name, 0, 1)) }}
                        </span>
                        <div>
                            <span class="inline-flex rounded-full bg-canvas border border-sand px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase text-stadium">
                                {{ $user->isAdmin() ? 'Admin' : 'Member' }}
                            </span>
                            <h2 class="mt-1 text-lg font-black text-stadium">{{ $user->full_name }}</h2>
                            <p class="font-mono text-xs text-slate-ink">{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="border-t border-sand pt-4 space-y-1.5 font-mono text-xs text-slate-ink">
                        <p><strong class="text-stadium">No. HP:</strong> {{ $user->phone_number ?: '-' }}</p>
                        <p><strong class="text-stadium">Bergabung:</strong> {{ $user->created_at?->format('d M Y') }}</p>
                    </div>
                </div>

                {{-- Update Password --}}
                <div class="rounded-3xl border border-sand bg-white p-6 space-y-5">
                    <h2 class="text-base font-black uppercase tracking-wider text-stadium">Ubah Kata Sandi</h2>
                    <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <x-password-input id="user_current_password" name="current_password" label="Kata Sandi Saat Ini" />
                        <x-password-input id="user_new_password" name="password" label="Kata Sandi Baru" />
                        <x-password-input id="user_confirm_password" name="password_confirmation" label="Konfirmasi Kata Sandi Baru" />

                        <button type="submit" class="w-full rounded-xl bg-stadium px-5 py-3 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track transition-colors cursor-pointer">
                            Perbarui Kata Sandi
                        </button>
                    </form>
                </div>
            </div>

            {{-- Right Column: Profile Form & Addresses --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="rounded-3xl border border-sand bg-white p-6 space-y-5">
                    <h2 class="text-base font-black uppercase tracking-wider text-stadium">Informasi Akun</h2>
                    <form action="{{ route('profile.update') }}" method="POST" class="grid gap-4 sm:grid-cols-2">
                        @csrf
                        @method('PATCH')
                        <div class="sm:col-span-2">
                            <label for="user-full-name" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Nama Lengkap</label>
                            <input id="user-full-name" type="text" name="full_name" required value="{{ old('full_name', $user->full_name) }}" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-4 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="user-email" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Email</label>
                            <input id="user-email" type="email" name="email" required value="{{ old('email', $user->email) }}" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-4 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="user-phone" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Nomor WhatsApp / HP</label>
                            <input id="user-phone" type="text" name="phone_number" required value="{{ old('phone_number', $user->phone_number) }}" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-4 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                        </div>
                        <div class="sm:col-span-2 flex justify-end">
                            <button type="submit" class="rounded-xl bg-track px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track-hover transition-colors cursor-pointer">
                                Simpan Profil
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Addresses Management --}}
                <div class="rounded-3xl border border-sand bg-white p-6 space-y-5">
                    <h2 class="text-base font-black uppercase tracking-wider text-stadium">Alamat Tersimpan</h2>

                    <div class="space-y-3">
                        @forelse ($addresses as $address)
                            <div class="flex flex-wrap items-start justify-between gap-3 rounded-2xl border p-4 {{ $address->is_default ? 'border-stadium bg-canvas' : 'border-sand' }}">
                                <div class="space-y-1 text-sm">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded bg-stadium px-2 py-0.5 font-mono text-[10px] font-bold uppercase text-white">{{ $address->label }}</span>
                                        <span class="font-bold text-stadium">{{ $address->recipient_name }}</span>
                                        <span class="font-mono text-xs text-slate-ink">({{ $address->phone_number }})</span>
                                        @if ($address->is_default)
                                            <span class="rounded-full bg-track px-2 py-0.5 font-mono text-[10px] font-bold text-white">UTAMA</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-ink">{{ $address->full_address }}, {{ $address->city }} {{ $address->postal_code }}</p>
                                </div>

                                <div class="flex items-center gap-2">
                                    @if (! $address->is_default)
                                        <form action="{{ route('addresses.default', $address) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-lg border border-sand bg-white px-3 py-1.5 text-xs font-bold text-stadium hover:border-stadium cursor-pointer">
                                                Utama
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Hapus alamat {{ $address->label }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-ink">Belum ada alamat tersimpan.</p>
                        @endforelse
                    </div>

                    <details class="rounded-2xl border border-sand bg-canvas p-4">
                        <summary class="cursor-pointer font-mono text-xs font-bold uppercase tracking-wider text-stadium">+ Tambah Alamat Baru</summary>
                        <form action="{{ route('addresses.store') }}" method="POST" class="mt-4 grid gap-3 sm:grid-cols-2">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-ink">Label</label>
                                <input type="text" name="label" required placeholder="Rumah / Kantor / GOR" class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-ink">Nama Penerima</label>
                                <input type="text" name="recipient_name" required value="{{ $user->full_name }}" class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-ink">No. HP</label>
                                <input type="text" name="phone_number" required value="{{ $user->phone_number }}" class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-ink">Kota</label>
                                <input type="text" name="city" required placeholder="Jakarta Selatan" class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-ink">Kode Pos</label>
                                <input type="text" name="postal_code" required placeholder="12180" class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-ink">Alamat Lengkap</label>
                                <textarea name="full_address" rows="2" required class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm"></textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <button type="submit" class="rounded-xl bg-stadium px-4 py-2 text-xs font-bold uppercase tracking-wider text-white hover:bg-track cursor-pointer">
                                    Simpan Alamat
                                </button>
                            </div>
                        </form>
                    </details>
                </div>
            </div>
        </div>
    </section>
@endsection
