<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * RBAC: link users to the existing "roles" table.
 *
 * The earlier "add_role_id_to_users_table" migrations in this project are
 * empty, so users.role_id was never created. This migration is safe to run on
 * a database that already has the column (it checks first) and it never deletes
 * users or roles.
 *
 *  1. Adds users.role_id (nullable FK -> roles.id) if it does not exist.
 *  2. Makes sure the two roles used by the app exist: admin and member.
 *  3. Gives every existing user without a role the "member" role.
 *     (No one is promoted automatically - see README to create/promote an admin.)
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('role_id')
                    ->nullable()
                    ->after('password')
                    ->constrained('roles')
                    ->nullOnDelete();
            });
        }

        $roles = [
            'admin' => 'Administrator with full access to all administrative features.',
            'member' => 'Student organization member with access to member-facing features only.',
        ];

        foreach ($roles as $name => $description) {
            $exists = DB::table('roles')->whereRaw('LOWER(name) = ?', [$name])->exists();

            if (! $exists) {
                DB::table('roles')->insert([
                    'name' => $name,
                    'description' => $description,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $memberId = DB::table('roles')->whereRaw('LOWER(name) = ?', ['member'])->value('id');

        DB::table('users')->whereNull('role_id')->update(['role_id' => $memberId]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('role_id');
            });
        }
    }
};
