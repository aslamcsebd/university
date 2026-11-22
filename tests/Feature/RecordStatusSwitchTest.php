<?php

namespace Tests\Feature;

use App\Http\Middleware\AuthorizeModule;
use App\Models\Campus;
use App\Models\Faculty;
use App\Models\Hostel;
use App\Models\HostelRoom;
use App\Models\HostelRoomType;
use App\Models\Payroll;
use App\Models\Role;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RecordStatusSwitchTest extends TestCase
{
    use RefreshDatabase;

    private function actor(array $permissions): User
    {
        $actor = User::factory()->create();
        $role = Role::create(['name' => 'status_actor_'.$actor->id]);
        $role->syncPermissions($permissions);
        $actor->assignRole($role->name);

        return $actor;
    }

    public function test_every_status_route_has_explicit_page_permissions_and_authentication(): void
    {
        foreach (config('record-status.resources') as $resource => $definition) {
            $routeName = $definition['route'] ?? $definition['prefix'].'.active';
            $route = Route::getRoutes()->getByName($routeName);
            $this->assertNotNull($route, $resource);
            $this->assertContains('auth', $route->gatherMiddleware());
            $this->assertContains(AuthorizeModule::class, $route->gatherMiddleware());
            $this->assertSame(['edit.'.$definition['page'], 'view.'.$definition['page']], PermissionCatalog::forRoute($routeName), $resource);
            if (! isset($definition['route'])) {
                $this->assertSame($resource, $route->defaults['status_resource']);
            }
        }
    }

    public function test_view_only_users_cannot_switch_and_grant_revocation_takes_effect(): void
    {
        $actor = $this->actor(['view.campuses']);
        $this->actingAs($actor);
        $campus = Campus::create(['name' => 'Switch campus']);
        $url = route('campuses.active', $campus->id);
        $this->get(route('campuses.index'))->assertOk()->assertDontSee('role="switch"', false);
        $this->patchJson($url, ['is_active' => false])->assertForbidden();

        $role = $actor->roles()->first();
        $role->syncPermissions(['view.campuses', 'edit.campuses']);
        $this->get(route('campuses.index'))->assertOk()->assertSee('role="switch"', false)->assertSee('aria-checked="true"', false);
        $this->patchJson($url, ['is_active' => false, 'created_by' => 999999, 'deleted_at' => now()])
            ->assertOk()->assertJsonPath('active', false);
        $this->assertSame('inactive', $campus->fresh()->status);
        $this->assertFalse($campus->fresh()->is_active);
        $this->assertSame($actor->id, $campus->fresh()->created_by);
        $this->assertNull($campus->fresh()->deleted_at);
        $this->patchJson($url, ['is_active' => false])->assertOk()->assertJsonPath('active', false);
        $this->patchJson($url, ['is_active' => true])->assertOk()->assertJsonPath('active', true);

        $role->syncPermissions(['view.campuses']);
        $this->patchJson($url, ['is_active' => false])->assertForbidden();
        $this->assertSame('active', $campus->fresh()->status);
    }

    public function test_edit_permission_alone_does_not_bypass_page_isolation_or_allow_target_substitution(): void
    {
        $actor = $this->actor(['edit.campuses']);
        $this->actingAs($actor);
        $campus = Campus::create(['name' => 'Isolated campus']);
        $faculty = Faculty::create(['name' => 'Isolated faculty', 'short_name' => 'IF']);
        $this->patchJson(route('campuses.active', $campus->id), ['is_active' => false])->assertForbidden();

        $actor->roles()->first()->syncPermissions(['edit.campuses', 'view.campuses']);
        $this->patchJson(route('faculties.active', $faculty->id), ['is_active' => false])->assertForbidden();
        $this->patchJson(route('campuses.active', $faculty->id), ['is_active' => false])->assertNotFound();
        $this->patchJson(route('campuses.active', $campus->id), ['is_active' => false, 'resource' => 'faculties'])->assertOk();
        $this->assertSame('active', $faculty->fresh()->status);
        $this->assertSame('inactive', $campus->fresh()->status);
    }

    public function test_workflow_outcomes_and_creator_ownership_survive_both_switch_directions(): void
    {
        $actor = $this->actor(['view.payroll', 'edit.payroll', 'view.students', 'edit.students']);
        $this->actingAs($actor);
        $staff = Staff::create(['employee_id' => 'STATUS-EMP', 'first_name' => 'Test', 'last_name' => 'Staff']);
        $payroll = Payroll::create(['staff_id' => $staff->id, 'month' => 11, 'year' => 2026]);
        $url = route('payroll.active', $payroll->id);
        $this->patchJson($url, ['is_active' => false, 'status' => 'paid'])->assertOk()->assertJsonPath('active', false);
        $this->assertSame('draft', $payroll->fresh()->status);
        $this->assertSame($actor->id, $payroll->fresh()->created_by);
        $this->patchJson($url, ['is_active' => true])->assertOk()->assertJsonPath('active', true);
        $this->assertSame('draft', $payroll->fresh()->status);

        $student = Student::create(['student_id' => 'STATUS-STU', 'first_name' => 'Test', 'last_name' => 'Graduate', 'status' => 'graduated']);
        $this->patchJson(route('students.active', $student->id), ['is_active' => false])->assertOk();
        $this->patchJson(route('students.active', $student->id), ['is_active' => true])->assertOk();
        $this->assertSame('graduated', $student->fresh()->status);
        $this->get(route('students.index'))->assertOk()->assertSee('Graduated')->assertSee('role="switch"', false);
    }

    public function test_invalid_values_and_soft_deleted_targets_are_rejected(): void
    {
        $actor = $this->actor(['view.campuses', 'edit.campuses']);
        $this->actingAs($actor);
        $campus = Campus::create(['name' => 'Validation campus']);
        $this->patchJson(route('campuses.active', $campus->id), [])->assertUnprocessable();
        $this->patchJson(route('campuses.active', $campus->id), ['is_active' => 'pending'])->assertUnprocessable();
        $this->assertSame('active', $campus->fresh()->status);
        $campus->delete();
        $this->patchJson(route('campuses.active', $campus->id), ['is_active' => false])->assertNotFound();
    }

    public function test_users_keep_creator_scope_and_privilege_escalation_protection(): void
    {
        $actor = $this->actor(['view.users', 'edit.users']);
        $foreign = User::factory()->create();
        $this->actingAs($actor);
        $owned = User::factory()->create();
        $this->patchJson(route('users.toggle', $foreign->id), ['is_active' => false])->assertForbidden();
        $this->patchJson(route('users.toggle', $owned->id), ['is_active' => false])->assertOk()->assertJsonPath('active', false);
        $this->patchJson(route('users.toggle', $owned->id), ['is_active' => true])->assertOk()->assertJsonPath('active', true);
        $this->patchJson(route('users.toggle', $actor->id), ['is_active' => false])->assertForbidden();

        $privileged = Role::create(['name' => 'privileged_status_target']);
        $privileged->syncPermissions(['manage.permissions']);
        $owned->assignRole($privileged->name);
        $this->patchJson(route('users.toggle', $owned->id), ['is_active' => false])->assertForbidden();
        $this->assertTrue($owned->fresh()->is_active);
        $this->assertSame($actor->id, $owned->fresh()->created_by);
    }

    public function test_user_status_requires_view_and_edit_and_respects_revocation(): void
    {
        $actor = $this->actor(['edit.users']);
        $this->actingAs($actor);
        $owned = User::factory()->create();
        $url = route('users.toggle', $owned->id);
        $this->patchJson($url, ['is_active' => false])->assertForbidden();
        $this->assertTrue($owned->fresh()->is_active);

        $role = $actor->roles()->first();
        $role->syncPermissions(['edit.users', 'view.users']);
        $this->patchJson($url, ['is_active' => false])->assertOk()->assertJsonPath('active', false);
        $role->syncPermissions(['view.users']);
        $this->patchJson($url, ['is_active' => true])->assertForbidden();
        $this->assertFalse($owned->fresh()->is_active);
    }

    public function test_teacher_status_actions_cannot_target_non_teacher_staff(): void
    {
        $actor = $this->actor(['view.teachers', 'edit.teachers']);
        $this->actingAs($actor);
        $staff = Staff::create(['employee_id' => 'STATUS-OTHER', 'first_name' => 'Test', 'last_name' => 'Staff']);
        $this->patchJson(route('teachers.active', $staff->id), ['is_active' => false])->assertNotFound();
        $staff->update(['is_teacher' => true]);
        $this->patchJson(route('teachers.active', $staff->id), ['is_active' => false])->assertOk()->assertJsonPath('active', false);
        $actor->roles()->first()->syncPermissions(['view.teachers', 'edit.teachers', 'view.staff', 'edit.staff']);
        $this->patchJson(route('staff.active', $staff->id), ['is_active' => true])->assertNotFound();
        $this->assertFalse($staff->fresh()->is_active);
        $this->get(route('teachers.index'))->assertOk()->assertSee('role="switch"', false)
            ->assertSee(str_replace('/', '\\/', route('teachers.active', $staff->id)), false);
    }

    public function test_new_room_lists_render_switches_and_new_permissions_are_not_granted_to_existing_roles(): void
    {
        $actor = User::factory()->create();
        $actor->assignRole('super_admin');
        $this->actingAs($actor);
        $hostel = Hostel::create(['name' => 'Status hostel']);
        $type = HostelRoomType::create(['name' => 'Single', 'capacity' => 1]);
        $room = HostelRoom::create(['hostel_id' => $hostel->id, 'room_type_id' => $type->id, 'room_number' => 'A-101', 'capacity' => 1]);
        $this->get(route('hostel.rooms', $hostel))->assertOk()->assertSee('A-101')->assertSee('role="switch"', false);
        $this->patchJson(route('hostel.rooms.active', $room->id), ['is_active' => false])->assertOk()->assertJsonPath('active', false);

        $role = Role::create(['name' => 'unchanged_status_grants']);
        $role->syncPermissions(['view.library']);
        $before = $role->permissions->modelKeys();
        $this->artisan('permissions:sync')->assertSuccessful();
        $this->assertSame($before, $role->fresh()->permissions->modelKeys());
        $this->assertArrayHasKey('edit.library', PermissionCatalog::definitions());
        $this->assertFalse($role->permissions->contains('name', 'edit.library'));
    }

    public function test_non_workflow_models_accept_only_active_or_inactive_status(): void
    {
        $this->expectException(ValidationException::class);
        Campus::create(['name' => 'Invalid status campus', 'status' => 'pending']);
    }
}
