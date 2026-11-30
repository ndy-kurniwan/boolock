<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', ['user' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['admin', 'customer'])],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create($validated);

        return redirect()->route('admin.users.index')->with('status', 'Akun berhasil ditambahkan.');
    }

    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['admin', 'customer'])],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        if ($user->is($request->user()) && $validated['role'] !== $user->role) {
            return back()->withErrors([
                'role' => 'Anda tidak dapat mengubah role akun yang sedang digunakan.',
            ])->withInput();
        }

        if ($user->role === 'admin' && $validated['role'] !== 'admin') {
            $otherAdmins = User::query()
                ->where('role', 'admin')
                ->where('id', '!=', $user->getKey())
                ->exists();

            if (! $otherAdmins) {
                return back()->withErrors([
                    'role' => 'Admin terakhir tidak dapat diubah menjadi customer.',
                ])->withInput();
            }
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('status', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors([
                'user' => 'Anda tidak dapat menghapus akun yang sedang digunakan.',
            ]);
        }

        if ($user->role === 'admin' && ! User::query()->where('role', 'admin')->where('id', '!=', $user->getKey())->exists()) {
            return back()->withErrors([
                'user' => 'Admin terakhir tidak dapat dihapus.',
            ]);
        }

        if ($user->bookings()->exists()) {
            return back()->withErrors([
                'user' => 'Akun tidak dapat dihapus karena memiliki riwayat pemesanan.',
            ]);
        }

        DB::transaction(function () use ($user): void {
            $user->reviews()->delete();
            $user->delete();
        });

        return redirect()->route('admin.users.index')->with('status', 'Akun berhasil dihapus.');
    }
}
