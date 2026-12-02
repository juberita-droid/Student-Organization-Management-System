<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AnnouncementService
{
    /**
     * Announcements the given user is allowed to see.
     * Administrators see everything; everyone else only sees published items.
     */
    public function paginateFor(User $user, int $perPage = 10): LengthAwarePaginator
    {
        $query = Announcement::query();

        if (! $user->isAdmin()) {
            $query->where('status', 'published');
        }

        return $query->latest('publish_date')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Whether the given user may open this announcement. Members must not be
     * able to read drafts or archived items by guessing the id.
     */
    public function isVisibleTo(Announcement $announcement, User $user): bool
    {
        return $user->isAdmin() || $announcement->status === 'published';
    }

    /**
     * The most recent published announcements.
     */
    public function latestPublished(int $limit = 3): Collection
    {
        return Announcement::where('status', 'published')
            ->latest('publish_date')
            ->latest()
            ->take($limit)
            ->get();
    }

    public function count(): int
    {
        return Announcement::count();
    }

    public function create(array $data): Announcement
    {
        return Announcement::create($data);
    }

    public function update(Announcement $announcement, array $data): Announcement
    {
        $announcement->update($data);

        return $announcement;
    }

    public function delete(Announcement $announcement): void
    {
        $announcement->delete();
    }
}
