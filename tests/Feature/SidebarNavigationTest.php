<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Support\PermissionCatalog;
use App\Support\SidebarNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarNavigationTest extends TestCase
{
    use RefreshDatabase;

    private function userWith(array $keys): User
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'sidebar_'.$user->id]);
        $role->syncPermissions($keys);
        $user->assignRole($role->name);

        return $user;
    }

    private function routes(array $area): array
    {
        return [
            ...array_column($area['links'], 'route'),
            ...array_merge(...array_map(fn ($group) => array_column($group['items'], 'route'), $area['groups'])),
        ];
    }

    public function test_super_admin_sees_six_labeled_areas_with_registered_navigation_routes(): void
    {
        $user = User::factory()->create();
        $user->assignRole('super_admin');
        $areas = SidebarNavigation::visibleAreas($user);
        $this->assertSame(['student', 'admission', 'accounting', 'examination', 'library', 'admin'], array_column($areas, 'key'));
        $response = $this->actingAs($user)->get('/dashboard')->assertOk();

        $routes = [];
        foreach ($areas as $area) {
            $response->assertSee('data-sidebar-area="'.$area['key'].'"', false)->assertSee($area['label']);
            foreach ($this->routes($area) as $route) {
                $this->assertNotNull(PermissionCatalog::forRoute($route), $route);
                $routes[] = $route;
            }
        }

        $this->assertSame($routes, array_values(array_unique($routes)));
    }

    public function test_student_and_admission_links_are_in_their_own_areas(): void
    {
        $student = $this->userWith(['view.students']);
        $studentAreas = SidebarNavigation::visibleAreas($student);
        $this->assertSame(['student'], array_column($studentAreas, 'key'));
        $this->assertContains('students.index', $this->routes($studentAreas[0]));
        $this->actingAs($student)->get('/students')->assertOk()->assertSee('data-sidebar-area="student"', false)
            ->assertDontSee('data-sidebar-area="admission"', false);
        $this->get('/admissions')->assertForbidden();

        $admission = $this->userWith(['view.admissions']);
        $admissionAreas = SidebarNavigation::visibleAreas($admission);
        $this->assertSame(['admission'], array_column($admissionAreas, 'key'));
        $this->assertContains('admissions.index', $this->routes($admissionAreas[0]));
        $this->assertNotContains('students.index', $this->routes($admissionAreas[0]));
        $this->actingAs($admission)->get('/admissions')->assertOk();
        $this->get('/students')->assertForbidden();
    }

    public function test_library_and_accounting_permissions_do_not_expose_other_areas_or_create_actions(): void
    {
        $library = $this->userWith(['view.library']);
        $areas = SidebarNavigation::visibleAreas($library);
        $this->assertSame(['library'], array_column($areas, 'key'));
        $this->assertSame(['library.index'], $this->routes($areas[0]));
        $this->actingAs($library)->get('/library')->assertOk()->assertSee('Library Management')
            ->assertDontSee('data-sidebar-area="accounting"', false);
        $this->post('/library/books', [])->assertForbidden();

        $accounting = $this->userWith(['view.finance']);
        $areas = SidebarNavigation::visibleAreas($accounting);
        $this->assertSame(['accounting'], array_column($areas, 'key'));
        $this->assertContains('finance.overview', $this->routes($areas[0]));
        $this->actingAs($accounting)->get('/finance/overview')->assertOk()->assertSee('Accounting Management');
        $this->get('/library')->assertForbidden();
    }

    public function test_administration_links_require_their_own_permissions_and_do_not_promote_an_actor(): void
    {
        $user = $this->userWith(['view.roles']);
        $areas = SidebarNavigation::visibleAreas($user);
        $this->assertSame(['admin'], array_column($areas, 'key'));
        $this->assertSame(['roles.index'], $this->routes($areas[0]));
        $this->actingAs($user)->get('/roles')->assertOk()->assertSee('data-sidebar-area="admin"', false);
        $this->get('/users')->assertForbidden();
        $this->get('/settings/general')->assertForbidden();
        $this->assertFalse($user->isSuperAdmin());
    }

    public function test_revocation_removes_links_and_empty_sections_on_the_next_request(): void
    {
        $user = $this->userWith(['view.students', 'view.library']);
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('data-sidebar-area="library"', false);
        $user->roles()->first()->syncPermissions(['view.students']);
        $this->actingAs($user->fresh())->get('/dashboard')->assertOk()
            ->assertSee('data-sidebar-area="student"', false)->assertDontSee('data-sidebar-area="library"', false);
        $this->get('/library')->assertForbidden();
    }

    public function test_redirect_links_require_permissions_for_their_destinations(): void
    {
        $aliases = ['view.hr', 'view.timetable'];
        $destinations = ['view.staff', 'view.schedules'];
        $user = $this->userWith($aliases);
        $role = $user->roles()->first();

        $this->actingAs($user)->get('/dashboard')->assertOk()
            ->assertDontSee('href="'.route('hr.index').'"', false)
            ->assertDontSee('href="'.route('timetable.index').'"', false);
        $this->get('/hr')->assertForbidden();
        $this->get('/timetable')->assertForbidden();

        $role->syncPermissions([...$aliases, ...$destinations]);
        $this->actingAs($user->fresh())->get('/dashboard')->assertOk()
            ->assertSee('href="'.route('hr.index').'"', false)
            ->assertSee('href="'.route('timetable.index').'"', false);
        $this->get('/hr')->assertRedirectToRoute('staff.index');
        $this->get('/staff')->assertOk();
        $this->get('/timetable')->assertRedirectToRoute('schedules.index');
        $this->get('/schedules')->assertOk();

        $role->syncPermissions($aliases);
        $this->actingAs($user->fresh())->get('/dashboard')->assertOk()
            ->assertDontSee('href="'.route('hr.index').'"', false)
            ->assertDontSee('href="'.route('timetable.index').'"', false);
        $this->get('/hr')->assertForbidden();
        $this->get('/timetable')->assertForbidden();
    }

    public function test_users_without_module_permissions_do_not_get_empty_department_labels_or_settings_links(): void
    {
        $user = User::factory()->create();
        $this->assertSame([], SidebarNavigation::visibleAreas($user));
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertDontSee('data-sidebar-area=', false)
            ->assertDontSee('href="'.route('settings.general').'"', false);
    }
}
