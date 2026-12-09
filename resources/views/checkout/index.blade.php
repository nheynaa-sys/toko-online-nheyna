@extends('layouts.app')

@section('title', 'Checkout — Podium Sport')

@section('content')
    @php
        $voucherPayloads = $vouchers->map(fn ($v): array => [
            'code' => $v->code,
            'discount_type' => $v->discount_type->value,
            'discount_value' => (float) $v->discount_value,
            'min_purchase' => (float) $v->min_purchase,
        ])->values()->all();
    @endphp

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">Podium Sport · Checkout</span>
                <h1 class="mt-1 text-2xl font-black tracking-tight text-stadium sm:text-3xl">Checkout Pesanan</h1>
                <p class="mt-1 text-sm text-slate-ink">Pilih alamat pengiriman, kurir, voucher diskon, dan metode pembayaran.</p>
            </div>
            <a href="{{ route('home') }}#katalog" class="rounded-full border border-sand bg-white px-4 py-2 font-mono text-xs font-bold uppercase tracking-wider text-stadium hover:border-stadium transition-colors">
                + Tambah Produk
            </a>
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-7 space-y-6">
                {{-- User Addresses --}}
                <div class="rounded-3xl border border-sand bg-white p-6 space-y-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-black uppercase tracking-wider text-stadium">1. Alamat Tujuan Pengiriman</h2>
                        <span class="font-mono text-[10px] font-bold uppercase text-slate-ink">{{ $addresses->count() }} Alamat</span>
                    </div>

                    @if ($addresses->isNotEmpty())
                        <div class="space-y-3">
                            @foreach ($addresses as $address)
                                @php
                                    $isSelected = $defaultAddress && $defaultAddress->id === $address->id;
                                @endphp
                                <div class="flex items-start justify-between gap-4 rounded-2xl border p-4 transition-colors has-[:checked]:border-stadium has-[:checked]:bg-canvas {{ $isSelected ? 'border-stadium bg-canvas' : 'border-sand' }}">
                                    <label class="flex flex-1 cursor-pointer items-start gap-3">
                                        <input
                                            type="radio"
                                            name="selected_address_radio"
                                            value="{{ $address->id }}"
                                            data-checkout-address-radio
                                            @checked($isSelected)
                                            class="mt-1 accent-stadium"
                                        >
                                        <div class="space-y-1 text-sm">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="rounded bg-stadium px-2 py-0.5 font-mono text-[10px] font-bold uppercase text-white">{{ $address->label }}</span>
                                                <span class="font-bold text-stadium">{{ $address->recipient_name }}</span>
                                                <span class="font-mono text-xs text-slate-ink">({{ $address->phone_number }})</span>
                                                @if ($address->is_default)
                                                    <span class="rounded-full bg-track/10 px-2 py-0.5 font-mono text-[10px] font-bold text-track">UTAMA</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-slate-ink">{{ $address->full_address }}, {{ $address->city }} {{ $address->postal_code }}</p>
                                        </div>
                                    </label>

                                    @if (! $address->is_default)
                                        <form action="{{ route('addresses.default', $address) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="shrink-0 rounded-lg border border-sand bg-white px-3 py-1.5 text-xs font-bold text-stadium hover:border-stadium cursor-pointer">
                                                Jadikan Utama
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <details class="rounded-2xl border border-sand bg-canvas p-4" @if($addresses->isEmpty()) open @endif>
                        <summary class="cursor-pointer font-mono text-xs font-bold uppercase tracking-wider text-stadium">+ Tambah Alamat Baru (Rumah, Kantor, GOR)</summary>
                        <form action="{{ route('addresses.store') }}" method="POST" class="mt-4 grid gap-3 sm:grid-cols-2">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-ink">Label</label>
                                <input type="text" name="label" required placeholder="Rumah / Kantor / GOR" class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm focus:border-stadium focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-ink">Nama Penerima</label>
                                <input type="text" name="recipient_name" required value="{{ auth()->user()->full_name }}" class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm focus:border-stadium focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-ink">No. HP Penerima</label>
                                <input type="text" name="phone_number" required value="{{ auth()->user()->phone_number }}" class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm focus:border-stadium focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-ink">Kota</label>
                                <input type="text" name="city" required placeholder="Jakarta Selatan" class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm focus:border-stadium focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-ink">Kode Pos</label>
                                <input type="text" name="postal_code" required placeholder="12180" class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm focus:border-stadium focus:outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-ink">Alamat Lengkap</label>
                                <textarea name="full_address" rows="2" required class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm focus:border-stadium focus:outline-none"></textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <button type="submit" class="rounded-xl bg-stadium px-4 py-2 text-xs font-bold uppercase tracking-wider text-white hover:bg-track transition-colors cursor-pointer">
                                    Simpan Alamat
                                </button>
                            </div>
                        </form>
                    </details>
                </div>

                {{-- Checkout Form --}}
                <form
                    action="{{ route('checkout.store') }}"
                    method="POST"
                    id="checkout-form"
                    data-subtotal="{{ $subtotalAmount }}"
                    data-billable-kg="{{ $billableKg }}"
                    data-rates='@json($courierRates)'
                    data-vouchers='@json($voucherPayloads)'
                    class="rounded-3xl border border-sand bg-white p-6 space-y-6 shadow-xs"
                >
                    @csrf
                    <input type="hidden" id="checkout-address-id" name="address_id" value="{{ $defaultAddress?->id }}">

                    <div>
                        <h2 class="text-base font-black uppercase tracking-wider text-stadium mb-4">2. Pengiriman &amp; Voucher</h2>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="courier" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-ink">Kurir</label>
                                <select id="courier" name="courier" class="mt-1.5 w-full rounded-xl border border-sand bg-canvas px-3 py-2.5 text-sm font-bold text-stadium focus:border-stadium focus:outline-none">
                                    @foreach (array_keys($courierRates) as $courier)
                                        <option value="{{ $courier }}">{{ $courier }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="service_type" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-ink">Layanan</label>
                                <select id="service_type" name="service_type" class="mt-1.5 w-full rounded-xl border border-sand bg-canvas px-3 py-2.5 text-sm font-bold text-stadium focus:border-stadium focus:outline-none">
                                    <option value="REG">REG (2-3 Hari)</option>
                                    <option value="YES">YES (1 Hari)</option>
                                    <option value="Cargo">Cargo (3-5 Hari)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="voucher_code" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-ink">Kode Voucher (Opsional)</label>
                        <input id="voucher_code" type="text" name="voucher_code" value="{{ old('voucher_code') }}" placeholder="Contoh: SPORT10 atau ONGKIR25K" class="mt-1.5 w-full rounded-xl border border-sand bg-canvas px-4 py-2.5 font-mono text-sm uppercase focus:border-stadium focus:bg-white focus:outline-none">
                        <p id="voucher-live-feedback" class="hidden mt-1.5 font-mono text-[11px]"></p>

                        @if ($vouchers->isNotEmpty())
                            <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                <span class="font-mono text-[10px] font-bold uppercase text-slate-ink">Klik untuk pakai:</span>
                                @foreach ($vouchers as $voucher)
                                    <button
                                        type="button"
                                        data-apply-voucher="{{ $voucher->code }}"
                                        class="rounded-full border border-sand bg-canvas px-3 py-1 font-mono text-[11px] font-bold text-stadium hover:border-track hover:text-track transition-colors cursor-pointer"
                                    >
                                        {{ $voucher->code }} ({{ $voucher->discount_type === \App\Enums\DiscountType::Percentage ? number_format((float) $voucher->discount_value, 0) . '%' : 'Rp ' . number_format((float) $voucher->discount_value, 0, ',', '.') }})
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div>
                        <h2 class="text-base font-black uppercase tracking-wider text-stadium">3. Metode Pembayaran</h2>
                        <div class="mt-2.5 grid gap-3 sm:grid-cols-3">
                            @foreach (['VA', 'E-Wallet', 'Kartu Kredit'] as $index => $method)
                                <label class="flex cursor-pointer items-center gap-2.5 rounded-2xl border border-sand p-3.5 transition-colors hover:border-stadium/40 has-[:checked]:border-stadium has-[:checked]:bg-canvas">
                                    <input type="radio" name="payment_method" value="{{ $method }}" @checked($index === 0) class="accent-stadium">
                                    <span class="text-sm font-bold text-stadium">{{ $method }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" @disabled(! $defaultAddress) class="w-full rounded-xl bg-track px-6 py-3.5 text-xs font-black uppercase tracking-wider text-white hover:bg-track-hover disabled:bg-sand disabled:text-slate-ink transition-all active:scale-[0.99] cursor-pointer">
                        Buat Pesanan Sekarang
                    </button>
                </form>
            </div>

            <div class="lg:col-span-5">
                <div class="sticky top-24 rounded-3xl border border-sand bg-white p-6 space-y-5 shadow-xs">
                    <h2 class="text-base font-black uppercase tracking-wider text-stadium">Ringkasan Belanja</h2>

                    <div class="divide-y divide-sand/70">
                        @foreach ($cartItems as $item)
                            <div class="py-3 flex items-start justify-between gap-3 text-sm">
                                <div>
                                    <p class="font-bold text-stadium">{{ $item->quantity }}x {{ $item->variant->product->name }}</p>
                                    <p class="font-mono text-[11px] text-slate-ink">{{ $item->variant->summaryLabel() }} · {{ $item->variant->weight_gram * $item->quantity }}g</p>
                                </div>
                                <p class="font-mono font-bold text-stadium tabular-nums">
                                    Rp {{ number_format($item->variant->effectivePrice() * $item->quantity, 0, ',', '.') }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-sand pt-4 space-y-2 text-sm">
                        <div class="flex justify-between text-slate-ink">
                            <span>Subtotal Produk</span>
                            <span class="font-mono tabular-nums">Rp {{ number_format($subtotalAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-slate-ink">
                            <span>Berat Terhitung ({{ $billableKg }} kg)</span>
                            <span class="font-mono tabular-nums">{{ number_format($totalWeightGram, 0, ',', '.') }}g</span>
                        </div>
                        <div class="flex justify-between text-slate-ink">
                            <span>Ongkos Kirim (<span id="summary-courier-label">JNE REG</span>)</span>
                            <span id="summary-shipping-cost" class="font-mono tabular-nums">Rp {{ number_format($billableKg * 15000, 0, ',', '.') }}</span>
                        </div>
                        <div id="summary-discount-row" class="hidden flex justify-between font-semibold text-emerald-700">
                            <span>Potongan Voucher</span>
                            <span id="summary-discount-amount" class="font-mono tabular-nums">-Rp 0</span>
                        </div>
                        <div class="flex justify-between border-t border-sand pt-3 text-base font-extrabold text-stadium">
                            <span>Total Estimasi</span>
                            <span id="summary-total-amount" class="font-mono tabular-nums text-track">Rp {{ number_format($subtotalAmount + ($billableKg * 15000), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
