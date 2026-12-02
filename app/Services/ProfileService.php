<?php

namespace App\Services;

use App\Models\User;

class ProfileService
{
    /**
     * Update a user's profile information. Changing the email address
     * invalidates the previous email verification.
     */
    public function update(User $user, array $data): User
    {
        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return $user;
    }

    /**
     * Permanently delete a user account.
     */
    public function delete(User $user): void
    {
        $user->delete();
    }
}
