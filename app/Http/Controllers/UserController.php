<?php

namespace App\Http\Controllers;

use App\Exceptions\CannotChangeOwnRoleException;
use App\Exceptions\RoleNotConfiguredException;
use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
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
    public function __construct(
        protected UserService $userService
    ) {}

    public function index(): View
    {
        $this->authorize('admin');

        $users = $this->userService->paginateWithRoles();

        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $this->authorize('admin');

        // Only the two known roles are accepted; anything else is rejected.
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in([Role::ADMIN, Role::MEMBER])],
        ]);

        try {
            $this->userService->changeRole($request->user(), $user, $validated['role']);
        } catch (CannotChangeOwnRoleException $e) {
            return back()->withErrors(['role' => $e->getMessage()]);
        } catch (RoleNotConfiguredException $e) {
            abort(500, $e->getMessage());
        }

        return back()->with('success', "Role for {$user->name} updated to ".ucfirst($validated['role']).'.');
    }
}
