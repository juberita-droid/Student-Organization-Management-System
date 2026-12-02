<?php

namespace App\Services;

class DashboardService
{
    public function __construct(
        protected MemberService $memberService,
        protected ActivityService $activityService,
        protected AnnouncementService $announcementService,
        protected AttendanceService $attendanceService,
        protected UserService $userService,
    ) {}

    /**
     * Totals shown on the administrator dashboard.
     *
     * @return array<string, int>
     */
    public function adminStatistics(): array
    {
        return [
            'memberCount' => $this->memberService->count(),
            'activityCount' => $this->activityService->count(),
            'announcementCount' => $this->announcementService->count(),
            'attendanceCount' => $this->attendanceService->count(),
            'userCount' => $this->userService->count(),
        ];
    }

    /**
     * Data shown on the member dashboard: the latest published
     * announcements and the next upcoming activities.
     *
     * @return array<string, \Illuminate\Database\Eloquent\Collection>
     */
    public function memberOverview(): array
    {
        return [
            'announcements' => $this->announcementService->latestPublished(3),
            'activities' => $this->activityService->upcoming(5),
        ];
    }
}
