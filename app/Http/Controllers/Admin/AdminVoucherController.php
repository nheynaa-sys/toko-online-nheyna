<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DiscountType;
use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminVoucherController extends Controller
{
    public function index(): View
    {
        return view('admin.vouchers.index', [
            'vouchers' => Voucher::query()->withCount('orders')->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:vouchers,code'],
            'discount_type' => ['required', Rule::enum(DiscountType::class)],
            'discount_value' => ['required', 'numeric', 'min:1'],
            'min_purchase' => ['required', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'valid_until' => ['nullable', 'date'],
        ]);

        Voucher::query()->create([
            'code' => strtoupper(trim($validated['code'])),
            'discount_type' => DiscountType::from($validated['discount_type']),
            'discount_value' => $validated['discount_value'],
            'min_purchase' => $validated['min_purchase'],
            'usage_limit' => ! empty($validated['usage_limit']) ? (int) $validated['usage_limit'] : null,
            'valid_from' => now(),
            'valid_until' => $validated['valid_until'] ?? null,
        ]);

        return back()->with('status', "Voucher {$validated['code']} berhasil dibuat.");
    }

    public function destroy(Voucher $voucher): RedirectResponse
    {
        if ($voucher->orders()->exists()) {
            return back()->withErrors(['voucher' => "Voucher {$voucher->code} sudah digunakan pada pesanan dan tidak dapat dihapus."]);
        }

        $voucher->delete();

        return back()->with('status', "Voucher {$voucher->code} dihapus.");
    }
}
