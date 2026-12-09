<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $roleFilter = $request->string('role')->toString();

        $users = User::query()
            ->withCount(['orders', 'reviews'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%");
                });
            })
            ->when($roleFilter !== '', fn ($query) => $query->where('role', $roleFilter))
            ->latest()
            ->get();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'roleFilter' => $roleFilter,
            'totalUsers' => User::query()->count(),
            'adminCount' => User::query()->where('role', UserRole::Admin->value)->count(),
            'customerCount' => User::query()->where('role', UserRole::Customer->value)->count(),
            'reviews' => Review::query()->with(['user', 'product', 'order'])->latest()->limit(8)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone_number' => ['required', 'string', 'max:30'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::query()->create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'role' => UserRole::from($validated['role']),
            'password_hash' => $validated['password'],
            'email_verified_at' => now(),
        ]);

        return back()->with('status', "Pengguna {$user->full_name} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_number' => ['required', 'string', 'max:30'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $newRole = UserRole::from($validated['role']);
        if ($user->id === $request->user()->id && $newRole !== UserRole::Admin) {
            return back()->withErrors(['role' => 'Anda tidak dapat menurunkan role akun admin Anda sendiri.']);
        }

        $payload = [
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'role' => $newRole,
        ];

        if (! empty($validated['password'])) {
            $payload['password_hash'] = $validated['password'];
        }

        $user->update($payload);

        return back()->with('status', "Data pengguna {$user->full_name} berhasil diperbarui.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $newRole = UserRole::from($validated['role']);

        if ($user->id === $request->user()->id && $newRole !== UserRole::Admin) {
            return back()->withErrors(['role' => 'Anda tidak dapat menurunkan role akun admin Anda sendiri.']);
        }

        $user->update(['role' => $newRole]);

        return back()->with('status', "Role untuk {$user->full_name} diubah menjadi {$newRole->value}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.']);
        }

        $name = $user->full_name;
        $user->delete();

        return back()->with('status', "Pengguna {$name} berhasil dihapus.");
    }
}
