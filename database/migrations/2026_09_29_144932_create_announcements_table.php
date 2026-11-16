<?php

use Illuminate\Database\Migrations\Migration;

/**
 * Superseded by 2026_09_29_172912_create_announcements_table.php, which creates the same
 * "announcements" table with the columns the application actually uses.
 *
 * Both files tried to create "announcements", so a fresh `php artisan migrate`
 * stopped with "Base table 'announcements' already exists". This earlier copy is now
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
