<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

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
        return view('admin.dashboard', $this->dashboardService->adminStatistics());
    }

    /**
     * Member dashboard (route is protected by role:member).
     */
    public function member(): View
    {
        return view('member.dashboard', $this->dashboardService->memberOverview());
    }
}
