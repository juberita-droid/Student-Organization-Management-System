<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Administrator-only: list registered users and assign roles.
 * Routes are protected by role:admin; the Gate check below is a second layer.
 */
class UserController extends Controller
{
    public function index(): View
    {
        $this->authorize('admin');

        $users = User::with('role')->orderBy('name')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $this->authorize('admin');

        // Only the two known roles are accepted; anything else is rejected.
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in([Role::ADMIN, Role::MEMBER])],
        ]);

        // An administrator cannot change their own role. This also guarantees
        // the system can never be left without an administrator.
        if ($request->user()->is($user)) {
            return back()->withErrors(['role' => 'You cannot change your own role.']);
        }

        $roleId = Role::idFor($validated['role']);

        abort_if($roleId === null, 500, 'Role is not configured. Run: php artisan migrate');

        // role_id is not mass assignable, so it is set explicitly here.
        $user->forceFill(['role_id' => $roleId])->save();

        return back()->with('success', "Role for {$user->name} updated to ".ucfirst($validated['role']).'.');
    }
}
