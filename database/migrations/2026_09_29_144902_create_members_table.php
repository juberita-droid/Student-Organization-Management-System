<?php

use Illuminate\Database\Migrations\Migration;

/**
 * Superseded by 2026_09_29_172615_create_members_table.php, which creates the same
 * "members" table with the columns the application actually uses.
 *
 * Both files tried to create "members", so a fresh `php artisan migrate`
 * stopped with "Base table 'members' already exists". This earlier copy is now
 * intentionally a no-op. Databases that already ran it are unaffected.
 */
return new class extends Migration
{
    public function up(): void
    {
        //
    }

    public function down(): void
    {
        //
    }
};
