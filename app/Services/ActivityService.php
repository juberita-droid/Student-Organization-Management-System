<?php

namespace App\Services;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ActivityService
{
    /**
     * Activities for the listing page, newest activity date first.
     */
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Activity::latest('activity_date')->paginate($perPage);
    }

    /**
     * Every activity, ordered for use in dropdowns (latest date first,
     * then by start time).
     */
    public function listForSelection(): Collection
    {
        return Activity::orderBy('activity_date', 'desc')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * The next upcoming activities, soonest first.
     */
    public function upcoming(int $limit = 5): Collection
    {
        return Activity::where('status', 'upcoming')
            ->orderBy('activity_date')
            ->take($limit)
            ->get();
    }

    public function count(): int
    {
        return Activity::count();
    }

    public function create(array $data): Activity
    {
        return Activity::create($data);
    }

    public function update(Activity $activity, array $data): Activity
    {
        $activity->update($data);

        return $activity;
    }

    public function delete(Activity $activity): void
    {
        $activity->delete();
    }
}
