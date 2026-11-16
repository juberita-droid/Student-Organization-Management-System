<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the two roles and two DEMO accounts for testing RBAC.
 * Existing accounts are never modified or overwritten.
 *
 * Demo credentials (change or delete before any real deployment):
 *   admin@example.com  / Admin@12345
 *   member@example.com / Member@12345
 */
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $descriptions = [
            Role::ADMIN => 'Administrator with full access to all administrative features.',
            Role::MEMBER => 'Student organization member with access to member-facing features only.',
        ];

        foreach ($descriptions as $name => $description) {
            if (Role::idFor($name) === null) {
                Role::create(['name' => $name, 'description' => $description]);
            }
        }

        $accounts = [
            ['name' => 'System Administrator', 'email' => 'admin@example.com', 'password' => 'Admin@12345', 'role' => Role::ADMIN],
            ['name' => 'Sample Member', 'email' => 'member@example.com', 'password' => 'Member@12345', 'role' => Role::MEMBER],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);

            if ($user->exists) {
                continue; // never touch an existing account
            }

            // forceFill: role_id is intentionally not mass assignable.
            $user->forceFill([
                'name' => $account['name'],
                'password' => Hash::make($account['password']),
                'email_verified_at' => now(),
                'role_id' => Role::idFor($account['role']),
            ])->save();
        }
    }
}
