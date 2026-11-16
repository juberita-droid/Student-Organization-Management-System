<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * RBAC feature tests (Laboratory Activity 2).
 *
 * The roles "admin" and "member" are created by the RBAC migration, so
 * RefreshDatabase is enough - no seeder is required.
 */
class RbacTest extends TestCase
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
        // New users automatically receive the Member role.
        return User::factory()->create()->fresh();
    }

    private function makeMember(): Member
    {
        return Member::create([
            'student_id' => '2024-0001',
            'first_name' => 'Ana',
            'last_name' => 'Cruz',
            'course' => 'BSIT',
            'year_level' => 2,
            'status' => 'active',
        ]);
    }

    private function makeActivity(): Activity
    {
        return Activity::create([
            'title' => 'Orientation',
            'activity_date' => '2026-12-01',
            'status' => 'upcoming',
        ]);
    }

    private function makeAnnouncement(string $status = 'published'): Announcement
    {
        return Announcement::create([
            'title' => 'Notice '.$status,
            'content' => 'Body text',
            'status' => $status,
            'publish_date' => '2026-11-01',
        ]);
    }

    // ------------------------------------------------------------------ roles

    public function test_new_users_default_to_member_role(): void
    {
        $user = User::factory()->create()->fresh();

        $this->assertTrue($user->isMember());
        $this->assertFalse($user->isAdmin());
    }

    public function test_only_admin_and_member_roles_exist(): void
    {
        $this->assertEqualsCanonicalizing(
            ['admin', 'member'],
            Role::pluck('name')->map(fn ($n) => strtolower($n))->all()
        );
    }

    // ----------------------------------------------------------------- guests

    public function test_guests_are_redirected_to_login(): void
    {
        $member = $this->makeMember();

        foreach ([
            '/dashboard', '/admin/dashboard', '/member/dashboard', '/admin/users',
            '/members', "/members/{$member->id}", '/attendance', '/activities',
            '/activities/create', '/announcements', '/announcements/create', '/profile',
        ] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    // ------------------------------------------------------------------ admin

    public function test_admin_can_access_all_admin_features(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $activity = $this->makeActivity();
        $announcement = $this->makeAnnouncement('draft');

        foreach ([
            '/admin/dashboard', '/admin/users', '/members', '/members/create',
            "/members/{$member->id}", "/members/{$member->id}/edit", '/attendance',
            '/attendance/create', '/activities', '/activities/create',
            "/activities/{$activity->id}", "/activities/{$activity->id}/edit",
            '/announcements', '/announcements/create', "/announcements/{$announcement->id}",
            "/announcements/{$announcement->id}/edit", '/profile',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_dashboard_redirects_by_role(): void
    {
        $this->actingAs($this->admin())->get('/dashboard')->assertRedirect('/admin/dashboard');
        $this->actingAs($this->member())->get('/dashboard')->assertRedirect('/member/dashboard');
    }

    public function test_admin_can_create_update_and_delete_records(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/members', [
            'student_id' => '2024-0099', 'first_name' => 'Ben', 'last_name' => 'Lim',
            'course' => 'BSCS', 'year_level' => 1, 'status' => 'active',
        ])->assertRedirect('/members');
        $this->assertDatabaseHas('members', ['student_id' => '2024-0099']);

        $record = Member::where('student_id', '2024-0099')->first();
        $this->actingAs($admin)->delete("/members/{$record->id}")->assertRedirect('/members');
        $this->assertDatabaseMissing('members', ['student_id' => '2024-0099']);
    }

    public function test_admin_can_assign_roles_to_other_users(): void
    {
        $admin = $this->admin();
        $target = $this->member();

        $this->actingAs($admin)
            ->patch("/admin/users/{$target->id}/role", ['role' => 'admin'])
            ->assertSessionHasNoErrors();

        $this->assertTrue($target->fresh()->isAdmin());
    }

    public function test_admin_cannot_change_own_role(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->patch("/admin/users/{$admin->id}/role", ['role' => 'member'])
            ->assertSessionHasErrors('role');

        $this->assertTrue($admin->fresh()->isAdmin());
    }

    public function test_invalid_role_value_is_rejected(): void
    {
        $admin = $this->admin();
        $target = $this->member();

        $this->actingAs($admin)
            ->patch("/admin/users/{$target->id}/role", ['role' => 'superuser'])
            ->assertSessionHasErrors('role');

        $this->assertTrue($target->fresh()->isMember());
    }

    // ----------------------------------------------------------------- member

    public function test_member_can_access_member_features(): void
    {
        $member = $this->member();
        $activity = $this->makeActivity();
        $published = $this->makeAnnouncement('published');

        foreach ([
            '/member/dashboard', '/activities', "/activities/{$activity->id}",
            '/announcements', "/announcements/{$published->id}", '/profile',
        ] as $url) {
            $this->actingAs($member)->get($url)->assertOk();
        }
    }

    public function test_member_is_denied_administrator_urls(): void
    {
        $member = $this->member();
        $record = $this->makeMember();
        $activity = $this->makeActivity();
        $announcement = $this->makeAnnouncement();
        $attendance = Attendance::create([
            'member_id' => $record->id, 'activity_id' => $activity->id, 'status' => 'present',
        ]);

        foreach ([
            '/admin/dashboard', '/admin/users',
            '/members', '/members/create', "/members/{$record->id}", "/members/{$record->id}/edit",
            '/attendance', '/attendance/create', "/attendance/{$attendance->id}", "/attendance/{$attendance->id}/edit",
            '/activities/create', "/activities/{$activity->id}/edit",
            '/announcements/create', "/announcements/{$announcement->id}/edit",
            // ids that do not exist must also give 403, not 404
            '/members/999999', '/members/999999/edit', '/attendance/999999',
        ] as $url) {
            $this->actingAs($member)->get($url)->assertForbidden();
        }
    }

    public function test_admin_is_denied_member_only_dashboard(): void
    {
        $this->actingAs($this->admin())->get('/member/dashboard')->assertForbidden();
    }

    public function test_member_cannot_perform_restricted_actions(): void
    {
        $member = $this->member();
        $record = $this->makeMember();
        $activity = $this->makeActivity();
        $announcement = $this->makeAnnouncement();

        // Members
        $this->actingAs($member)->post('/members', [
            'student_id' => 'X-1', 'first_name' => 'A', 'last_name' => 'B',
            'course' => 'C', 'year_level' => 1, 'status' => 'active',
        ])->assertForbidden();
        $this->assertDatabaseMissing('members', ['student_id' => 'X-1']);

        $this->actingAs($member)->put("/members/{$record->id}", [
            'student_id' => 'HACKED', 'first_name' => 'A', 'last_name' => 'B',
            'course' => 'C', 'year_level' => 1, 'status' => 'active',
        ])->assertForbidden();
        $this->assertDatabaseHas('members', ['id' => $record->id, 'student_id' => '2024-0001']);

        $this->actingAs($member)->delete("/members/{$record->id}")->assertForbidden();
        $this->assertDatabaseHas('members', ['id' => $record->id]);

        // Activities
        $this->actingAs($member)->post('/activities', [
            'title' => 'Evil', 'activity_date' => '2026-12-31', 'status' => 'upcoming',
        ])->assertForbidden();
        $this->assertDatabaseMissing('activities', ['title' => 'Evil']);

        $this->actingAs($member)->put("/activities/{$activity->id}", [
            'title' => 'Changed', 'activity_date' => '2026-12-31', 'status' => 'upcoming',
        ])->assertForbidden();
        $this->actingAs($member)->delete("/activities/{$activity->id}")->assertForbidden();
        $this->assertDatabaseHas('activities', ['id' => $activity->id, 'title' => 'Orientation']);

        // Announcements
        $this->actingAs($member)->post('/announcements', [
            'title' => 'Evil', 'content' => 'x', 'status' => 'published',
        ])->assertForbidden();
        $this->actingAs($member)->delete("/announcements/{$announcement->id}")->assertForbidden();
        $this->assertDatabaseHas('announcements', ['id' => $announcement->id]);

        // Attendance
        $this->actingAs($member)->post('/attendance', [
            'member_id' => $record->id, 'activity_id' => $activity->id, 'status' => 'present',
        ])->assertForbidden();
        $this->assertDatabaseCount('attendance', 0);
    }

    public function test_member_cannot_assign_roles(): void
    {
        $member = $this->member();
        $other = $this->member();

        $this->actingAs($member)
            ->patch("/admin/users/{$other->id}/role", ['role' => 'admin'])
            ->assertForbidden();
        $this->actingAs($member)
            ->patch("/admin/users/{$member->id}/role", ['role' => 'admin'])
            ->assertForbidden();

        $this->assertTrue($member->fresh()->isMember());
        $this->assertTrue($other->fresh()->isMember());
    }

    public function test_member_cannot_escalate_role_through_profile_update(): void
    {
        $member = $this->member();

        $this->actingAs($member)->patch('/profile', [
            'name' => 'New Name',
            'email' => $member->email,
            'role' => 'admin',
            'role_id' => Role::idFor(Role::ADMIN),
        ])->assertSessionHasNoErrors();

        $fresh = $member->fresh();
        $this->assertSame('New Name', $fresh->name);   // permitted info is updated
        $this->assertTrue($fresh->isMember());          // role is untouched
        $this->assertFalse($fresh->isAdmin());
    }

    public function test_profile_only_ever_shows_the_logged_in_user(): void
    {
        $member = $this->member();
        $other = $this->member();

        $this->actingAs($member)->get('/profile')
            ->assertOk()
            ->assertSee($member->email)
            ->assertDontSee($other->email);
    }

    public function test_members_see_only_published_announcements(): void
    {
        $published = $this->makeAnnouncement('published');
        $draft = $this->makeAnnouncement('draft');
        $member = $this->member();

        $this->actingAs($member)->get('/announcements')
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);

        $this->actingAs($member)->get("/announcements/{$draft->id}")->assertNotFound();
        $this->actingAs($this->admin())->get("/announcements/{$draft->id}")->assertOk();
    }

    public function test_admin_buttons_are_hidden_from_members(): void
    {
        $this->makeActivity();
        $this->makeAnnouncement();

        $this->actingAs($this->member())->get('/activities')
            ->assertOk()
            ->assertDontSee('+ Add Activity')
            ->assertDontSee('Delete');

        $this->actingAs($this->admin())->get('/activities')
            ->assertOk()
            ->assertSee('+ Add Activity');
    }

    // ------------------------------------------------------------- middleware

    public function test_role_middleware_denies_when_no_roles_are_given(): void
    {
        \Illuminate\Support\Facades\Route::middleware(['web', 'auth', 'role'])
            ->get('/_rbac_no_roles', fn () => 'ok');

        $this->actingAs($this->admin())->get('/_rbac_no_roles')->assertForbidden();
    }
}
