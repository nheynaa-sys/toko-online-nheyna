@extends('layouts.admin')

@section('title', 'Voucher Promo — Admin Podium Sport')
@section('page_title', 'Manajemen Voucher Promo')

@section('content')
    <div class="rounded-3xl border border-sand bg-white p-6 space-y-4">
        <h2 class="text-base font-black uppercase tracking-wider text-stadium">Buat Voucher Baru</h2>
        <form action="{{ route('admin.vouchers.store') }}" method="POST" class="grid gap-3 sm:grid-cols-3 lg:grid-cols-6">
            @csrf
            <input type="text" name="code" required placeholder="KODE (mis. JUARA20)" class="rounded-xl border border-sand bg-canvas px-3 py-2 font-mono text-sm uppercase">
            <select name="discount_type" class="rounded-xl border border-sand bg-canvas px-3 py-2 text-sm font-semibold">
                <option value="percentage">Persentase (%)</option>
                <option value="fixed_amount">Potongan Tetap (Rp)</option>
            </select>
            <input type="number" name="discount_value" min="1" required placeholder="Nilai diskon" class="rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
            <input type="number" name="min_purchase" min="0" value="100000" required placeholder="Min. belanja" class="rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
            <input type="number" name="usage_limit" min="1" placeholder="Kuota (opsional)" class="rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
            <button type="submit" class="rounded-xl bg-track px-4 py-2 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track-hover cursor-pointer">
                Buat Voucher
            </button>
        </form>
    </div>

    <div class="rounded-3xl border border-sand bg-white p-6">
        <div class="divide-y divide-sand/60">
            @foreach ($vouchers as $voucher)
                <div class="py-3.5 flex flex-wrap items-center justify-between gap-4 text-sm">
                    <div>
                        <span class="rounded bg-stadium px-2.5 py-1 font-mono text-xs font-bold text-white">{{ $voucher->code }}</span>
                        <span class="ml-2 font-bold text-stadium">
                            {{ $voucher->discount_type === \App\Enums\DiscountType::Percentage ? number_format((float) $voucher->discount_value, 0) . '%' : 'Rp ' . number_format((float) $voucher->discount_value, 0, ',', '.') }}
                        </span>
                        <p class="mt-1 font-mono text-[11px] text-slate-ink">
                            Min. Belanja: Rp {{ number_format((float) $voucher->min_purchase, 0, ',', '.') }} · Dipakai: {{ $voucher->orders_count }}x
                        </p>
                    </div>

                    @if ($voucher->orders_count === 0)
                        <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-50 cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection
