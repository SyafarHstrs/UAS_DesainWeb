<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user');
    }

    public function index(Request $request): View
    {
        $query = User::query()->latest('id');

        if (filled($q = $request->query('q'))) {
            $query->where(fn ($sub) => $sub->whereLike('name', \App\Support\SearchPattern::contains($q))->orWhereLike('email', \App\Support\SearchPattern::contains($q)));
        }

        if (filled($role = $request->query('role'))) {
            $query->where('role', $role);
        }

        return view('admin.users.index', [
            'users' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['q', 'role']),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', ['user' => new User]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        User::query()->create($request->validated());

        return redirect()->route('cms.users.index')->with('success', 'Pengguna berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        // Admin tidak dapat menurunkan role akunnya sendiri melalui formulir ini.
        if ((int) $user->id === (int) $request->user()->id) {
            $data['role'] = $user->role;
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('cms.users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('cms.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
