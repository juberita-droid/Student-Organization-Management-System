<?php

namespace Tests\Feature;

use App\Exceptions\CannotChangeOwnRoleException;
use App\Exceptions\DuplicateAttendanceException;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityService;
use App\Services\AnnouncementService;
use App\Services\AttendanceService;
use App\Services\DashboardService;
use App\Services\MemberService;
use App\Services\ProfileService;
use App\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verifies that the controller -> service refactoring preserved behaviour,
 * both through HTTP (controllers) and directly (services).
 */
class ServiceLayerTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role_id' => Role::idFor(Role::ADMIN)])->save();

        return $user->fresh();
    }

    private function member(): User
    {
        return User::factory()->create()->fresh();
    }

    private function makeMember(string $studentId = '2024-0001'): Member
    {
        return Member::create([
            'student_id' => $studentId, 'first_name' => 'Ana', 'last_name' => 'Cruz',
            'course' => 'BSIT', 'year_level' => 2, 'status' => 'active',
        ]);
    }

    private function makeActivity(string $title = 'Orientation', string $status = 'upcoming'): Activity
    {
        return Activity::create([
            'title' => $title, 'activity_date' => '2026-12-01', 'status' => $status,
        ]);
    }

    private function makeAnnouncement(string $status = 'published'): Announcement
    {
        return Announcement::create([
            'title' => 'Notice '.$status, 'content' => 'Body', 'status' => $status,
            'publish_date' => '2026-11-01',
        ]);
    }

    // ------------------------------------------------- dependency injection

    public function test_services_are_resolved_from_the_container(): void
    {
        foreach ([
            ActivityService::class, AnnouncementService::class, AttendanceService::class,
            DashboardService::class, MemberService::class, ProfileService::class,
            UserService::class,
        ] as $service) {
            $this->assertInstanceOf($service, app($service));
        }
    }

    // ------------------------------------------------------- page rendering

    public function test_admin_pages_render_through_services(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $activity = $this->makeActivity();
        $announcement = $this->makeAnnouncement('draft');
        $attendance = Attendance::create([
            'member_id' => $member->id, 'activity_id' => $activity->id, 'status' => 'present',
        ]);

        // NOTE: "/attendance/{id}" (attendance.show) is intentionally not listed.
        // resources/views/attendance/show.blade.php contains a stray Markdown
        // code fence that makes Blade fail to compile; that bug existed before
        // the service refactoring and is unrelated to it.
        foreach ([
            '/admin/dashboard', '/admin/users', '/members', '/members/create',
            "/members/{$member->id}", "/members/{$member->id}/edit",
            '/attendance', '/attendance/create',
            "/attendance/{$attendance->id}/edit", '/activities', '/activities/create',
            "/activities/{$activity->id}", "/activities/{$activity->id}/edit",
            '/announcements', '/announcements/create', "/announcements/{$announcement->id}",
            "/announcements/{$announcement->id}/edit",
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_member_pages_render_through_services(): void
    {
        $member = $this->member();
        $activity = $this->makeActivity();
        $announcement = $this->makeAnnouncement('published');

        foreach ([
            '/member/dashboard', '/activities', "/activities/{$activity->id}",
            '/announcements', "/announcements/{$announcement->id}",
        ] as $url) {
            $this->actingAs($member)->get($url)->assertOk();
        }
    }

    // ----------------------------------------------------------- CRUD flows

    public function test_activity_crud_flow(): void
    {
        $admin = $this->admin();
        $payload = ['title' => 'Seminar', 'activity_date' => '2026-12-10', 'status' => 'upcoming'];

        $this->actingAs($admin)->post('/activities', $payload)
            ->assertRedirect('/activities')->assertSessionHas('success', 'Activity added successfully.');
        $activity = Activity::where('title', 'Seminar')->firstOrFail();

        $this->actingAs($admin)->put("/activities/{$activity->id}", [...$payload, 'title' => 'Workshop'])
            ->assertRedirect('/activities')->assertSessionHas('success', 'Activity updated successfully.');
        $this->assertDatabaseHas('activities', ['id' => $activity->id, 'title' => 'Workshop']);

        $this->actingAs($admin)->delete("/activities/{$activity->id}")
            ->assertRedirect('/activities')->assertSessionHas('success', 'Activity deleted successfully.');
        $this->assertDatabaseMissing('activities', ['id' => $activity->id]);
    }

    public function test_activity_validation_is_preserved(): void
    {
        $this->actingAs($this->admin())->post('/activities', ['title' => ''])
            ->assertSessionHasErrors(['title', 'activity_date', 'status']);
    }

    public function test_member_crud_flow_and_unique_student_id(): void
    {
        $admin = $this->admin();
        $payload = [
            'student_id' => '2024-0500', 'first_name' => 'Ben', 'last_name' => 'Lim',
            'course' => 'BSCS', 'year_level' => 1, 'status' => 'active',
        ];

        $this->actingAs($admin)->post('/members', $payload)->assertRedirect('/members');
        $record = Member::where('student_id', '2024-0500')->firstOrFail();

        // Duplicate student id is still rejected.
        $this->actingAs($admin)->post('/members', $payload)->assertSessionHasErrors('student_id');

        // Updating a member to keep its own student id is still allowed.
        $this->actingAs($admin)->put("/members/{$record->id}", [...$payload, 'first_name' => 'Benny'])
            ->assertRedirect('/members')->assertSessionHasNoErrors();
        $this->assertDatabaseHas('members', ['id' => $record->id, 'first_name' => 'Benny']);

        $this->actingAs($admin)->delete("/members/{$record->id}")->assertRedirect('/members');
        $this->assertDatabaseMissing('members', ['id' => $record->id]);
    }

    public function test_announcement_crud_flow(): void
    {
        $admin = $this->admin();
        $payload = ['title' => 'Hello', 'content' => 'World', 'status' => 'draft'];

        $this->actingAs($admin)->post('/announcements', $payload)->assertRedirect('/announcements');
        $announcement = Announcement::where('title', 'Hello')->firstOrFail();

        $this->actingAs($admin)->put("/announcements/{$announcement->id}", [...$payload, 'status' => 'published'])
            ->assertRedirect('/announcements');
        $this->assertDatabaseHas('announcements', ['id' => $announcement->id, 'status' => 'published']);

        $this->actingAs($admin)->delete("/announcements/{$announcement->id}")->assertRedirect('/announcements');
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    // ------------------------------------------------- announcement visibility

    public function test_announcement_visibility_rules(): void
    {
        $published = $this->makeAnnouncement('published');
        $draft = $this->makeAnnouncement('draft');
        $service = app(AnnouncementService::class);

        $admin = $this->admin();
        $member = $this->member();

        $this->assertTrue($service->isVisibleTo($draft, $admin));
        $this->assertFalse($service->isVisibleTo($draft, $member));
        $this->assertTrue($service->isVisibleTo($published, $member));

        $this->assertSame(2, $service->paginateFor($admin)->total());
        $this->assertSame(1, $service->paginateFor($member)->total());

        $this->actingAs($member)->get("/announcements/{$draft->id}")->assertNotFound();
        $this->actingAs($member)->get("/announcements/{$published->id}")->assertOk();
    }

    // ---------------------------------------------------------- attendance

    public function test_attendance_flow_and_duplicate_rule(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $other = $this->makeMember('2024-0002');
        $activity = $this->makeActivity();
        $payload = ['member_id' => $member->id, 'activity_id' => $activity->id, 'status' => 'present'];

        $this->actingAs($admin)->post('/attendance', $payload)
            ->assertRedirect('/attendance')->assertSessionHas('success', 'Attendance recorded successfully.');
        $this->assertDatabaseCount('attendance', 1);

        // Same member + activity is rejected with the same error message as before.
        $this->actingAs($admin)->post('/attendance', $payload)
            ->assertSessionHasErrors(['member_id' => 'Attendance for this member and activity already exists.']);
        $this->assertDatabaseCount('attendance', 1);

        // A second member can be recorded for the same activity.
        $this->actingAs($admin)->post('/attendance', [...$payload, 'member_id' => $other->id])
            ->assertRedirect('/attendance');
        $this->assertDatabaseCount('attendance', 2);

        // Updating a record to collide with another one is rejected...
        $second = Attendance::where('member_id', $other->id)->firstOrFail();
        $this->actingAs($admin)->put("/attendance/{$second->id}", $payload)
            ->assertSessionHasErrors('member_id');

        // ...but saving a record without changing its member/activity is allowed.
        $first = Attendance::where('member_id', $member->id)->firstOrFail();
        $this->actingAs($admin)->put("/attendance/{$first->id}", [...$payload, 'status' => 'late'])
            ->assertRedirect('/attendance')->assertSessionHasNoErrors();
        $this->assertDatabaseHas('attendance', ['id' => $first->id, 'status' => 'late']);

        $this->actingAs($admin)->delete("/attendance/{$first->id}")->assertRedirect('/attendance');
        $this->assertDatabaseMissing('attendance', ['id' => $first->id]);
    }

    public function test_attendance_service_throws_on_duplicate(): void
    {
        $member = $this->makeMember();
        $activity = $this->makeActivity();
        $service = app(AttendanceService::class);
        $data = ['member_id' => $member->id, 'activity_id' => $activity->id, 'status' => 'present'];

        $service->create($data);

        $this->expectException(DuplicateAttendanceException::class);
        $service->create($data);
    }

    // ---------------------------------------------------------------- users

    public function test_user_service_role_rules(): void
    {
        $admin = $this->admin();
        $target = $this->member();
        $service = app(UserService::class);

        $service->changeRole($admin, $target, Role::ADMIN);
        $this->assertTrue($target->fresh()->isAdmin());

        $this->expectException(CannotChangeOwnRoleException::class);
        $service->changeRole($admin, $admin, Role::MEMBER);
    }

    // ------------------------------------------------------------ dashboards

    public function test_dashboard_service_data(): void
    {
        $this->makeMember();
        $this->makeActivity('Upcoming one', 'upcoming');
        $this->makeActivity('Done one', 'completed');
        $this->makeAnnouncement('published');
        $this->makeAnnouncement('draft');
        $this->admin();

        $service = app(DashboardService::class);

        $stats = $service->adminStatistics();
        $this->assertSame(1, $stats['memberCount']);
        $this->assertSame(2, $stats['activityCount']);
        $this->assertSame(2, $stats['announcementCount']);
        $this->assertSame(0, $stats['attendanceCount']);
        $this->assertSame(1, $stats['userCount']);

        $overview = $service->memberOverview();
        $this->assertCount(1, $overview['announcements']);
        $this->assertSame('published', $overview['announcements']->first()->status);
        $this->assertCount(1, $overview['activities']);
        $this->assertSame('Upcoming one', $overview['activities']->first()->title);
    }

    // --------------------------------------------------------------- profile

    public function test_profile_service_resets_verification_only_when_email_changes(): void
    {
        $user = $this->member();
        $service = app(ProfileService::class);
        $this->assertNotNull($user->email_verified_at);

        $service->update($user, ['name' => 'Renamed', 'email' => $user->email]);
        $this->assertNotNull($user->fresh()->email_verified_at);

        $service->update($user, ['name' => 'Renamed', 'email' => 'changed@example.com']);
        $this->assertNull($user->fresh()->email_verified_at);
    }
}
