<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use App\Services\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->query('sort') === 'desc' ? 'desc' : 'asc';
        $search = trim((string) $request->query('q'));

        $admins = User::admins()
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->orderBy('name', $sort)
            ->paginate(25)
            ->withQueryString();

        return view('admins.index', compact('admins', 'sort', 'search'));
    }

    public function create(): View
    {
        return view('admins.create', ['admin' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $admin = new User($data);
        $admin->role = Role::Admin;
        $admin->save();

        return redirect()->route('admins.show', $admin)->with('success', "{$admin->name} added as an admin.");
    }

    public function show(User $admin): View
    {
        return view('admins.show', compact('admin'));
    }

    public function edit(User $admin): View
    {
        return view('admins.edit', compact('admin'));
    }

    public function update(Request $request, User $admin): RedirectResponse
    {
        $data = $request->validate($this->rules($admin));

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $admin->update($data);

        return redirect()->route('admins.show', $admin)->with('success', 'Admin details updated.');
    }

    /**
     * Passwords are stored as one-way hashes, so the current password can't be shown.
     * Instead a new one is generated, shown once to the super admin and emailed to the admin.
     */
    public function resetPassword(Request $request, User $admin, Notifier $notifier): RedirectResponse
    {
        $password = Str::password(10, symbols: false);

        $admin->update(['password' => $password]);

        $notifier->adminPasswordReset($admin, $password, $request->user());

        return redirect()->route('admins.show', $admin)
            ->with('success', "New password generated for {$admin->name} and emailed to them.")
            ->with('new_password', $password);
    }

    public function destroy(Request $request, User $admin, Notifier $notifier): RedirectResponse
    {
        $name = $admin->name;
        $email = $admin->email;

        $admin->delete();

        $notifier->adminRemoved($name, $email, $request->user());

        return redirect()->route('admins.index')->with('success', "{$name} was removed.");
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?User $admin = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($admin)],
            'contact_no' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'password' => [$admin ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ];
    }
}
