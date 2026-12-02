<?php

namespace App\Services;

use App\Exceptions\CannotChangeOwnRoleException;
use App\Exceptions\RoleNotConfiguredException;
use App\Models\Role;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService
{
    /**
     * Registered users (with their role) for the admin user list.
     */
    public function paginateWithRoles(int $perPage = 10): LengthAwarePaginator
    {
        return User::with('role')->orderBy('name')->paginate($perPage);
    }

    public function count(): int
    {
        return User::count();
    }

    /**
     * Assign a role to a user.
     *
     * An administrator cannot change their own role. This also guarantees the
     * system can never be left without an administrator.
     *
     * @throws CannotChangeOwnRoleException
     * @throws RoleNotConfiguredException
     */
    public function changeRole(User $actor, User $target, string $role): User
    {
        if ($actor->is($target)) {
            throw new CannotChangeOwnRoleException();
        }

        $roleId = Role::idFor($role);

        if ($roleId === null) {
            throw new RoleNotConfiguredException();
        }

        // role_id is not mass assignable, so it is set explicitly here.
        $target->forceFill(['role_id' => $roleId])->save();

        return $target;
    }
}
