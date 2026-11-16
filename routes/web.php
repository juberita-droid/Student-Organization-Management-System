<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect the homepage to the login page
Route::get('/', function () {
    return redirect()->route('login');
});

// Everything below requires a logged-in user. Guests are redirected to /login.
Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |----------------------------------------------------------------------
    | Dashboards
    |----------------------------------------------------------------------
    | /dashboard sends each user to the dashboard for their role.
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/member/dashboard', [DashboardController::class, 'member'])
        ->middleware('role:member')
        ->name('member.dashboard');

    /*
    |----------------------------------------------------------------------
    | Profile (any logged-in user; always operates on the logged-in user only)
    |----------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |----------------------------------------------------------------------
    | ADMIN ONLY  -  middleware('role:admin')
    |----------------------------------------------------------------------
    | NOTE: these must be registered BEFORE the shared read-only routes below,
    | so that e.g. /activities/create is not captured by /activities/{activity}.
    */
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
            ->name('admin.dashboard');

        // Registered users + role assignment
        Route::get('/admin/users', [UserController::class, 'index'])
            ->name('admin.users.index');

        Route::patch('/admin/users/{user}/role', [UserController::class, 'updateRole'])
            ->name('admin.users.role');

        // Member (student record) management - full CRUD
        Route::resource('members', MemberController::class);

        // Attendance management - full CRUD
        Route::resource('attendance', AttendanceController::class);

        // Activities: create / edit / delete
        Route::resource('activities', ActivityController::class)
            ->except(['index', 'show']);

        // Announcements: create / edit / delete
        Route::resource('announcements', AnnouncementController::class)
            ->except(['index', 'show']);
    });

    /*
    |----------------------------------------------------------------------
    | READ-ONLY for Admin AND Member  -  middleware('role:admin,member')
    |----------------------------------------------------------------------
    | Members only see published announcements (filtered in the controller).
    */
    Route::middleware('role:admin,member')->group(function () {
        Route::resource('activities', ActivityController::class)
            ->only(['index', 'show']);

        Route::resource('announcements', AnnouncementController::class)
            ->only(['index', 'show']);
    });
});

require __DIR__.'/auth.php';
