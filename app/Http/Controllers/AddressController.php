<?php

namespace App\Http\Controllers;

use App\Models\UserAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    /**
     * Store a new user address and set it as default.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone_number' => ['required', 'string', 'max:30'],
            'full_address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user, $validated): void {
            $user->addresses()->update(['is_default' => false]);

            $user->addresses()->create([
                'label' => $validated['label'],
                'recipient_name' => $validated['recipient_name'],
                'phone_number' => $validated['phone_number'],
                'full_address' => $validated['full_address'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'],
                'is_default' => true,
            ]);
        });

        return back()->with('status', 'Alamat pengiriman baru berhasil disimpan sebagai alamat utama.');
    }

    /**
     * Mark the specified address as default.
     */
    public function setDefault(Request $request, UserAddress $address): RedirectResponse
    {
        abort_unless($address->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($request, $address): void {
            $request->user()->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('status', "Alamat '{$address->label}' dijadikan alamat utama.");
    }

    /**
     * Delete a saved address if it is not referenced by an existing order.
     */
    public function destroy(Request $request, UserAddress $address): RedirectResponse
    {
        abort_unless($address->user_id === $request->user()->id, 403);

        if (\App\Models\Order::query()->where('address_id', $address->id)->exists()) {
            return back()->withErrors(['address' => 'Alamat yang sudah terpakai pada riwayat pesanan tidak dapat dihapus.']);
        }

        $address->delete();

        return back()->with('status', 'Alamat berhasil dihapus.');
    }
}
