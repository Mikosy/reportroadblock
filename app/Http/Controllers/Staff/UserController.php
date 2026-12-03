<?php

namespace App\Http\Controllers\Staff;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Office;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->with('office:id,name')
            ->orderBy('name')
            ->paginate(20);

        return view('staff.users.index', ['users' => $users]);
    }

    public function create(): View
    {
        return view('staff.users.create', [
            'roles' => UserRole::cases(),
            'offices' => Office::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::enum(UserRole::class)],
            'office_id' => ['nullable', 'integer', 'exists:offices,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'office_id' => $validated['office_id'] ?? null,
        ]);

        return redirect()->route('staff.users.show', $user)->with('status', 'Staff user created.');
    }

    public function show(User $user): View
    {
        $user->load('office');

        return view('staff.users.show', ['staffUser' => $user]);
    }

    public function edit(User $user): View
    {
        return view('staff.users.edit', [
            'staffUser' => $user,
            'roles' => UserRole::cases(),
            'offices' => Office::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::enum(UserRole::class)],
            'office_id' => ['nullable', 'integer', 'exists:offices,id'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'office_id' => $validated['office_id'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        return redirect()->route('staff.users.show', $user)->with('status', 'Staff user updated.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_if($request->user()->id === $user->id, 422, 'Cannot delete your own account.');

        $user->delete();

        return redirect()->route('staff.users.index')->with('status', 'Staff user deleted.');
    }
}