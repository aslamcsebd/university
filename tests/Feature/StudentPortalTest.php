<?php

namespace Tests\Feature;

use App\Models\AcademicSession;
use App\Models\Assignment;
use App\Models\Batch;
use App\Models\ClassSchedule;
use App\Models\ContentType;
use App\Models\Course;
use App\Models\Department;
use App\Models\ExamSchedule;
use App\Models\FeeAssignment;
use App\Models\FeeType;
use App\Models\Notice;
use App\Models\Program;
use App\Models\Role;
use App\Models\Section;
use App\Models\Semester;
use App\Models\SessionCourse;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentCourseEnrollment;
use App\Models\StudentEnrollment;
use App\Models\StudentResult;
use App\Models\StudyContent;
use App\Models\User;
use App\Support\StudentPortalNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal_permissions_appear_in_the_role_editor_and_are_explicitly_granted_and_revoked(): void
    {
        [$account, $student] = $this->student('First');
        [, $otherStudent] = $this->student('Other');
        $role = Role::whereName('student')->firstOrFail();
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');
        $this->assertSame([], $role->permissions()->pluck('name')->all());

        $this->get('/student-portal')->assertRedirect('/login');
        $this->actingAs($account)->get('/student-portal')->assertForbidden();
        $this->actingAs($admin)->get('/roles')->assertOk()->assertViewHas('workspaceModules', function ($modules) {
            $portal = collect($modules)->firstWhere('key', 'student-portal');

            return count($portal['pages'] ?? []) === 9
                && collect($portal['permissions'])->every(fn ($permission) => $permission['action'] === 'View');
        });
        $this->get('/settings/student-panel')->assertOk()->assertSee('Open Roles');
        $this->get('/student-portal')->assertForbidden();
        $this->putJson(route('roles.update', $role), [
            'name' => $role->name, 'label' => $role->label, 'permissions' => ['view.student-portal'],
        ])->assertOk();

        $response = $this->actingAs($account)->get('/student-portal?student_id='.$otherStudent->id);
        $response->assertOk()->assertSee($student->student_id)->assertDontSee($otherStudent->student_id);
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $this->get('/student-portal/attendance')->assertForbidden();
        $this->get('/students/'.$otherStudent->id)->assertForbidden();
        $this->get('/settings/student-panel')->assertForbidden();

        $this->actingAs($admin)->putJson(route('roles.update', $role), [
            'name' => $role->name, 'label' => $role->label, 'permissions' => [],
        ])->assertOk();
        $this->actingAs($account)->get('/student-portal')->assertForbidden();
    }

    public function test_student_sign_in_uses_the_first_permitted_page_and_sign_out_revokes_access(): void
    {
        [$account] = $this->student('First');
        $account->syncPermissions(['view.student-portal-courses']);

        $this->post('/login', ['email' => $account->email, 'password' => 'password'])
            ->assertRedirect('/student-portal/courses');
        $this->get('/student-portal/courses')->assertOk()
            ->assertSee('data-sidebar-page="student-portal"', false)
            ->assertSee('aria-label="Student Portal"', false)
            ->assertSee('aria-current="page"  aria-label="Courses"', false)
            ->assertDontSee('aria-label="My profile"', false)
            ->assertDontSee('data-sidebar-area=', false);
        $this->get('/profile')->assertOk()
            ->assertSee('data-sidebar-page="student-portal"', false)
            ->assertSee('aria-label="Courses"', false)
            ->assertSee('aria-current="page"  aria-label="Account settings"', false);
        $this->post('/logout')->assertRedirect('/');
        $this->get('/student-portal/courses')->assertRedirect('/login');
    }

    public function test_portal_requires_one_active_student_record_and_the_student_role(): void
    {
        [$account, $student] = $this->student('First');
        $account->syncPermissions(['view.student-portal']);
        $duplicate = Student::create(['user_id' => $account->id, 'student_id' => 'DUPLICATE', 'first_name' => 'Other', 'last_name' => 'Student']);

        $this->actingAs($account)->get('/student-portal')->assertForbidden();
        $duplicate->delete();
        $this->get('/student-portal')->assertOk();
        $student->setRecordActive(false);
        $this->get('/student-portal')->assertForbidden();
        $student->setRecordActive(true);
        $account->syncRoles([]);
        $this->get('/student-portal')->assertForbidden();
    }

    public function test_student_sections_scope_records_and_downloads_and_hide_unpublished_data(): void
    {
        [$account, $student] = $this->student('First');
        [, $otherStudent] = $this->student('Other');
        $account->syncPermissions(collect(StudentPortalNavigation::PAGES)->keys()
            ->map(fn (string $route) => 'view.'.str_replace('.', '-', $route))->all());
        $session = AcademicSession::create(['name' => 'Academic year', 'start_date' => '2026-01-01', 'end_date' => '2026-12-31']);
        $semester = Semester::create(['academic_session_id' => $session->id, 'name' => 'Current semester', 'is_current' => true]);
        $department = Department::create(['name' => 'Academic department']);
        $course = $this->course($semester, $department, 'OWN101', 'Own registered course');
        $unpublishedCourse = $this->course($semester, $department, 'OWN202', 'Unpublished result course');
        $otherCourse = $this->course($semester, $department, 'OTHER101', 'Other registered course');
        foreach ([[$student, $course], [$otherStudent, $otherCourse]] as [$owner, $registration]) {
            StudentCourseEnrollment::create(['student_id' => $owner->id, 'session_course_id' => $registration->id, 'enrolled_at' => today()]);
            StudentAttendance::create([
                'student_id' => $owner->id, 'session_course_id' => $registration->id, 'date' => today(), 'status' => 'present',
            ]);
            StudentResult::create([
                'student_id' => $owner->id, 'semester_id' => $semester->id, 'session_course_id' => $registration->id, 'is_published' => true,
            ]);
            ClassSchedule::create(['session_course_id' => $registration->id, 'day_of_week' => 1, 'start_time' => '09:00:00', 'end_time' => '10:00:00']);
            ExamSchedule::create([
                'session_course_id' => $registration->id, 'date' => today()->addDay(), 'start_time' => '11:00:00', 'end_time' => '13:00:00', 'is_published' => true,
            ]);
        }
        StudentResult::create([
            'student_id' => $student->id, 'semester_id' => $semester->id, 'session_course_id' => $unpublishedCourse->id, 'is_published' => false,
        ]);
        foreach ([[$student, 'Own tuition'], [$otherStudent, 'Other tuition']] as [$owner, $name]) {
            $feeType = FeeType::create(['name' => $name]);
            FeeAssignment::create(['student_id' => $owner->id, 'fee_type_id' => $feeType->id, 'amount' => 500, 'net_amount' => 500]);
        }
        Storage::fake('public');
        Storage::fake('local');
        Storage::disk('local')->put('study-materials/lecture.pdf', 'Published lecture');
        $contentType = ContentType::create(['name' => 'Lecture']);
        $material = StudyContent::create([
            'session_course_id' => $course->id, 'content_type_id' => $contentType->id, 'title' => 'Own course material',
            'file_path' => 'study-materials/lecture.pdf', 'is_published' => true,
        ]);
        $otherMaterial = StudyContent::create([
            'session_course_id' => $otherCourse->id, 'content_type_id' => $contentType->id, 'title' => 'Other course material',
            'file_path' => 'study-materials/lecture.pdf', 'is_published' => true,
        ]);
        $draft = Assignment::create(['session_course_id' => $course->id, 'title' => 'Draft assignment', 'due_date' => today()->addWeek(), 'is_published' => false]);
        Notice::create(['title' => 'Student notice', 'content' => 'Everyone in class can see this.', 'audience' => 'students', 'published_at' => now()->subHour()]);
        Notice::create(['title' => 'Staff notice', 'content' => 'For staff only.', 'audience' => 'staff', 'published_at' => now()->subHour()]);
        Notice::create(['title' => 'Future notice', 'content' => 'Scheduled for tomorrow.', 'audience' => 'students', 'published_at' => now()->addDay()]);

        $this->actingAs($account);
        foreach (['courses', 'schedule', 'attendance', 'results'] as $page) {
            $this->get('/student-portal/'.$page.'?student_id='.$otherStudent->id)
                ->assertOk()->assertSee('Own registered course')->assertDontSee('Other registered course')->assertDontSee('Unpublished result course');
        }
        $this->get('/student-portal/fees')->assertOk()->assertSee('Own tuition')->assertDontSee('Other tuition');
        $this->get('/student-portal/resources')->assertOk()->assertSee('Own course material')->assertDontSee('Other course material')->assertDontSee('Draft assignment');
        $this->get(route('student-portal.resources.material', $material))->assertDownload('lecture.pdf');
        $this->get(route('student-portal.resources.material', $otherMaterial))->assertNotFound();
        $this->get(route('student-portal.resources.assignment', $draft))->assertNotFound();
        $this->get('/student-portal/notices')->assertOk()->assertSee('Student notice')->assertDontSee('Staff notice')->assertDontSee('Future notice');
        $this->get('/student-portal/services')->assertOk()->assertSee('Library loans');

        $account->syncPermissions(['view.student-portal']);
        $this->get(route('student-portal.resources.material', $material))->assertForbidden();
    }

    public function test_section_enrollment_includes_only_matching_courses_and_respects_explicit_drops(): void
    {
        [$account, $student] = $this->student('First');
        $account->syncPermissions(['view.student-portal-courses', 'view.student-portal-resources']);
        $session = AcademicSession::create(['name' => 'Academic year', 'start_date' => '2026-01-01', 'end_date' => '2026-12-31']);
        $semester = Semester::create(['academic_session_id' => $session->id, 'name' => 'Current semester']);
        $department = Department::create(['name' => 'Academic department']);
        $program = Program::create(['department_id' => $department->id, 'name' => 'Test program', 'short_name' => 'TEST']);
        $batch = Batch::create(['program_id' => $program->id, 'academic_session_id' => $session->id, 'name' => 'Test batch']);
        $section = Section::create(['batch_id' => $batch->id, 'semester_id' => $semester->id, 'name' => 'Own section']);
        $otherSection = Section::create(['batch_id' => $batch->id, 'semester_id' => $semester->id, 'name' => 'Other section']);
        $own = $this->course($semester, $department, 'OWN101', 'Course in own section');
        $other = $this->course($semester, $department, 'OTHER101', 'Course in other section');
        $own->update(['section_id' => $section->id]);
        $other->update(['section_id' => $otherSection->id]);
        StudentEnrollment::create(['student_id' => $student->id, 'semester_id' => $semester->id, 'section_id' => $section->id, 'enrolled_at' => today()]);
        $type = ContentType::create(['name' => 'Lecture']);
        foreach ([[$own, 'Own section material'], [$other, 'Other section material']] as [$course, $title]) {
            StudyContent::create(['session_course_id' => $course->id, 'content_type_id' => $type->id, 'title' => $title, 'is_published' => true]);
        }

        $this->actingAs($account)->get('/student-portal/courses')->assertOk()->assertSee('Course in own section')->assertDontSee('Course in other section');
        $this->get('/student-portal/resources')->assertOk()->assertSee('Own section material')->assertDontSee('Other section material');

        StudentCourseEnrollment::create(['student_id' => $student->id, 'session_course_id' => $own->id, 'enrolled_at' => today(), 'status' => 'dropped']);
        $this->get('/student-portal/resources')->assertOk()->assertDontSee('Own section material');
    }

    private function student(string $name): array
    {
        $user = User::factory()->create();
        $user->assignRole('student');
        $student = Student::create(['user_id' => $user->id, 'student_id' => 'PORTAL-'.$name, 'first_name' => $name, 'last_name' => 'Student']);

        return [$user, $student];
    }

    private function course(Semester $semester, Department $department, string $code, string $name): SessionCourse
    {
        $course = Course::create(['department_id' => $department->id, 'name' => $name, 'code' => $code]);

        return SessionCourse::create(['semester_id' => $semester->id, 'course_id' => $course->id]);
    }
}
