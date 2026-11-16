<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * /dashboard keeps working for everyone: it sends each user to the
     * dashboard that matches their role. A user without a valid role is denied.
     */
    public function index(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isMember()) {
            return redirect()->route('member.dashboard');
        }

        abort(403, 'Your account has no valid role. Please contact an administrator.');
    }

    /**
     * Administrator dashboard (route is protected by role:admin).
     */
    public function admin(): View
    {
        return view('admin.dashboard', [
            'memberCount' => Member::count(),
            'activityCount' => Activity::count(),
            'announcementCount' => Announcement::count(),
            'attendanceCount' => Attendance::count(),
            'userCount' => User::count(),
        ]);
    }

    /**
     * Member dashboard (route is protected by role:member).
     */
    public function member(): View
    {
        return view('member.dashboard', [
            'announcements' => Announcement::where('status', 'published')
                ->latest('publish_date')
                ->latest()
                ->take(3)
                ->get(),
            'activities' => Activity::where('status', 'upcoming')
                ->orderBy('activity_date')
                ->take(5)
                ->get(),
        ]);
    }
}
