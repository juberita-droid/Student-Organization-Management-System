<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    /**
     * The only two roles used by the application.
     */
    public const ADMIN = 'admin';
    public const MEMBER = 'member';

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * A role can belong to many users.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Find the id of a role by name (case-insensitive, so roles that were
     * previously stored as "Admin" / "Member" are still recognised).
     */
    public static function idFor(string $name): ?int
    {
        $id = static::query()
            ->whereRaw('LOWER(name) = ?', [strtolower($name)])
            ->value('id');

        return $id === null ? null : (int) $id;
    }
}
