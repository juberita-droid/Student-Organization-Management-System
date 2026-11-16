<?php

use Illuminate\Database\Migrations\Migration;

/**
 * Superseded by 2026_09_29_172721_create_activities_table.php, which creates the same
 * "activities" table with the columns the application actually uses.
 *
 * Both files tried to create "activities", so a fresh `php artisan migrate`
 * stopped with "Base table 'activities' already exists". This earlier copy is now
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
