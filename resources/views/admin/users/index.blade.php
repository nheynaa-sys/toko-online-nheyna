@extends('layouts.admin')

@section('title', 'Pengguna & Ulasan — Admin Podium Sport')
@section('page_title', 'Manajemen Pengguna & Role')

@section('content')
    {{-- Summary Metrics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-3xl border border-sand bg-white p-5">
            <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-slate-ink">Total Pengguna</p>
            <p class="mt-2 font-mono text-2xl font-black text-stadium tabular-nums">{{ $totalUsers }}</p>
        </div>
        <div class="rounded-3xl border border-sand bg-white p-5">
            <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">Admin</p>
            <p class="mt-2 font-mono text-2xl font-black text-track tabular-nums">{{ $adminCount }}</p>
        </div>
        <div class="rounded-3xl border border-sand bg-white p-5">
            <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-slate-ink">User (Customer)</p>
            <p class="mt-2 font-mono text-2xl font-black text-stadium tabular-nums">{{ $customerCount }}</p>
        </div>
    </div>

    {{-- Create User Card --}}
    <details class="rounded-3xl border border-sand bg-white p-6">
        <summary class="flex cursor-pointer items-center justify-between text-sm font-black uppercase tracking-wider text-stadium">
            <span>+ Tambah Pengguna Baru</span>
            <span class="rounded-full bg-canvas border border-sand px-3 py-1 font-mono text-[10px] font-bold text-slate-ink">Create User</span>
        </summary>

        <form action="{{ route('admin.users.store') }}" method="POST" class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 border-t border-sand pt-5">
            @csrf
            <div>
                <label for="create-full-name" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Nama Lengkap</label>
                <input id="create-full-name" type="text" name="full_name" required placeholder="Contoh: Bima Sakti" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3.5 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
            </div>
            <div>
                <label for="create-email" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Email</label>
                <input id="create-email" type="email" name="email" required placeholder="bima@podiumsport.id" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3.5 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
            </div>
            <div>
                <label for="create-phone" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">No. HP / WhatsApp</label>
                <input id="create-phone" type="text" name="phone_number" required placeholder="081234567890" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3.5 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
            </div>
            <div>
                <label for="create-role" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Role Akun</label>
                <select id="create-role" name="role" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3.5 py-2.5 text-sm font-bold text-stadium focus:border-stadium focus:bg-white focus:outline-none">
                    <option value="customer">User (Customer)</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div>
                <x-password-input id="create-password" name="password" label="Kata Sandi Awal" />
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full rounded-xl bg-track px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track-hover transition-colors cursor-pointer">
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </details>

    {{-- Users Table & Filters --}}
    <div class="rounded-3xl border border-sand bg-white p-6 space-y-5">
        <div class="flex flex-col justify-between gap-4 border-b border-sand pb-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-base font-black uppercase tracking-wider text-stadium">Daftar Pengguna</h2>
                <p class="text-xs text-slate-ink">Kelola data akun, ubah role, edit profil pengguna, atau hapus akun.</p>
            </div>

            <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama, email, HP..."
                    class="rounded-xl border border-sand bg-canvas px-3.5 py-2 text-xs font-medium text-stadium focus:border-stadium focus:bg-white focus:outline-none"
                >
                <select name="role" class="rounded-xl border border-sand bg-canvas px-3 py-2 text-xs font-bold text-stadium">
                    <option value="">Semua Role</option>
                    <option value="customer" @selected($roleFilter === 'customer')>User (Customer)</option>
                    <option value="admin" @selected($roleFilter === 'admin')>Admin</option>
                </select>
                <button type="submit" class="rounded-xl bg-stadium px-4 py-2 text-xs font-bold text-white hover:bg-track transition-colors cursor-pointer">
                    Filter
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-sand font-mono text-[10px] uppercase tracking-wider text-slate-ink">
                        <th class="py-3 pr-4">Pengguna</th>
                        <th class="py-3 pr-4">No. HP</th>
                        <th class="py-3 pr-4">Role</th>
                        <th class="py-3 pr-4">Aktivitas</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand/60">
                    @forelse ($users as $user)
                        <tr class="hover:bg-canvas/60">
                            <td class="py-3.5 pr-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $user->isAdmin() ? 'bg-track text-white' : 'bg-stadium text-white' }} font-mono text-xs font-black">
                                        {{ strtoupper(substr($user->full_name, 0, 1)) }}
                                    </span>
                                    <div>
                                        <p class="font-bold text-stadium">{{ $user->full_name }}</p>
                                        <p class="font-mono text-xs text-slate-ink">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 pr-4 font-mono text-xs text-slate-ink">
                                {{ $user->phone_number ?: '-' }}
                            </td>
                            <td class="py-3.5 pr-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase {{ $user->isAdmin() ? 'bg-track text-white' : 'bg-canvas border border-sand text-stadium' }}">
                                    {{ $user->isAdmin() ? 'Admin' : 'User' }}
                                </span>
                            </td>
                            <td class="py-3.5 pr-4 font-mono text-xs text-slate-ink">
                                {{ $user->orders_count }} order · {{ $user->reviews_count }} ulasan
                            </td>
                            <td class="py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button
                                        type="button"
                                        data-edit-user
                                        data-action="{{ route('admin.users.update', $user) }}"
                                        data-full-name="{{ $user->full_name }}"
                                        data-email="{{ $user->email }}"
                                        data-phone="{{ $user->phone_number }}"
                                        data-role="{{ $user->role->value }}"
                                        class="rounded-lg border border-sand bg-white px-3 py-1.5 text-xs font-bold text-stadium hover:border-stadium cursor-pointer"
                                    >
                                        Edit
                                    </button>

                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna {{ $user->full_name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="rounded-lg bg-canvas px-2.5 py-1.5 font-mono text-[10px] font-semibold text-slate-ink">Akun Anda</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-sm text-slate-ink">Tidak ada pengguna sesuai pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Reviews --}}
    <div class="rounded-3xl border border-sand bg-white p-6 space-y-4">
        <h2 class="text-sm font-black uppercase tracking-wider text-stadium">Ulasan Pembeli Terbaru</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @forelse ($reviews as $review)
                <div class="rounded-2xl border border-sand bg-canvas p-4 space-y-1">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-stadium">{{ $review->user?->full_name }}</span>
                        <span class="font-mono font-bold text-track">{{ str_repeat('★', $review->rating) }}</span>
                    </div>
                    <p class="text-xs font-semibold text-slate-ink">{{ $review->product?->name }}</p>
                    @if ($review->comment)
                        <p class="text-xs text-slate-ink">{{ $review->comment }}</p>
                    @endif
                </div>
            @empty
                <p class="sm:col-span-2 py-4 text-center text-sm text-slate-ink">Belum ada ulasan masuk.</p>
            @endforelse
        </div>
    </div>

    {{-- Edit User Modal --}}
    <div id="edit-user-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-stadium/60 p-4 backdrop-blur-xs">
        <div class="w-full max-w-lg rounded-3xl border border-sand bg-white p-6 shadow-2xl space-y-5">
            <div class="flex items-center justify-between border-b border-sand pb-3">
                <div>
                    <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">Edit Akun</p>
                    <h3 class="text-lg font-black text-stadium">Perbarui Data Pengguna</h3>
                </div>
                <button type="button" id="edit-user-modal-close" class="rounded-lg border border-sand p-1.5 text-slate-ink hover:text-stadium cursor-pointer" aria-label="Tutup modal">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="edit-user-form" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label for="edit-full-name" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Nama Lengkap</label>
                    <input id="edit-full-name" type="text" name="full_name" required class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3.5 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="edit-email" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Email</label>
                        <input id="edit-email" type="email" name="email" required class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3.5 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="edit-phone" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">No. HP</label>
                        <input id="edit-phone" type="text" name="phone_number" required class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3.5 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="edit-role" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Role</label>
                        <select id="edit-role" name="role" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3.5 py-2.5 text-sm font-bold text-stadium">
                            <option value="customer">User (Customer)</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label for="edit-password" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Kata Sandi Baru (Opsional)</label>
                        <div class="relative mt-1">
                            <input id="edit-password" type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full rounded-xl border border-sand bg-canvas py-2.5 pl-3.5 pr-10 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                            <button
                                type="button"
                                data-toggle-password="edit-password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-lg p-1 text-slate-ink hover:text-stadium transition-colors cursor-pointer"
                            >
                                <svg data-eye-open class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <svg data-eye-closed class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" id="edit-user-cancel" class="rounded-xl border border-sand px-4 py-2.5 text-xs font-bold text-slate-ink hover:text-stadium cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-track px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track-hover cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
