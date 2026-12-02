<?php

namespace App\Services;

use App\Exceptions\DuplicateAttendanceException;
use App\Models\Attendance;
use Illuminate\Pagination\LengthAwarePaginator;

class AttendanceService
{
    public function __construct(
        protected MemberService $memberService,
        protected ActivityService $activityService,
    ) {}

    /**
     * Attendance records (with member and activity) for the listing page.
     */
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Attendance::with(['member', 'activity'])
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Members and activities used to fill the create/edit form dropdowns.
     *
     * @return array{members: \Illuminate\Database\Eloquent\Collection, activities: \Illuminate\Database\Eloquent\Collection}
     */
    public function formOptions(): array
    {
        return [
            'members' => $this->memberService->listForSelection(),
            'activities' => $this->activityService->listForSelection(),
        ];
    }

    /**
     * Load the relations needed to display a single record.
     */
    public function withRelations(Attendance $attendance): Attendance
    {
        return $attendance->load(['member', 'activity']);
    }

    public function count(): int
    {
        return Attendance::count();
    }

    /**
     * Record attendance. A member can only have one record per activity.
     *
     * @throws DuplicateAttendanceException
     */
    public function create(array $data): Attendance
    {
        $this->ensureNotDuplicate($data['member_id'], $data['activity_id']);

        return Attendance::create($data);
    }

    /**
     * Update attendance, keeping the one-record-per-member-per-activity rule.
     *
     * @throws DuplicateAttendanceException
     */
    public function update(Attendance $attendance, array $data): Attendance
    {
        $this->ensureNotDuplicate($data['member_id'], $data['activity_id'], $attendance->id);

        $attendance->update($data);

        return $attendance;
    }

    public function delete(Attendance $attendance): void
    {
        $attendance->delete();
    }

    /**
     * @throws DuplicateAttendanceException
     */
    protected function ensureNotDuplicate(int|string $memberId, int|string $activityId, ?int $ignoreId = null): void
    {
        $exists = Attendance::where('member_id', $memberId)
            ->where('activity_id', $activityId)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();

        if ($exists) {
            throw new DuplicateAttendanceException();
        }
    }
}
