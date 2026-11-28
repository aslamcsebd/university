<?php

namespace Tests\Feature;

use App\Models\AcademicSession;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Department;
use App\Models\ExamSchedule;
use App\Models\Faculty;
use App\Models\Hostel;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\PermissionPage;
use App\Models\Program;
use App\Models\Scholarship;
use App\Models\Section;
use App\Models\Semester;
use App\Models\SessionCourse;
use App\Models\Store;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\TransportAllocation;
use App\Models\TransportRoute;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_facility_setup_actions_have_scoped_permissions_and_preserve_referenced_records(): void
    {
        $admin = User::factory()->create();
        $admin->syncPermissions(['view.hostel-rooms', 'create.hostel-rooms', 'edit.hostel-rooms', 'delete.hostel-rooms', 'view.transport', 'edit.transport', 'delete.transport']);
        $hostel = Hostel::create(['name' => 'North Hall']);
        $otherHostel = Hostel::create(['name' => 'South Hall']);
        $this->assertTrue(PermissionPage::where('key', 'hostel-rooms')->firstOrFail()->permissions()->where('name', 'delete.hostel-rooms')->exists());

        $index = route('hostel.rooms', $hostel);
        $data = ['room_number' => '101', 'floor' => 1, 'capacity' => 2];
        $this->actingAs($admin)->from($index)->post(route('hostel.rooms.store', $hostel), $data)->assertSessionHasNoErrors();
        $room = $hostel->rooms()->sole();
        $this->get($index)->assertOk()->assertSee('Edit Room');
        $this->put(route('hostel.rooms.update', [$otherHostel, $room]), $data)->assertNotFound();
        $this->put(route('hostel.rooms.update', [$hostel, $room]), array_replace($data, ['capacity' => 3]))->assertSessionHasNoErrors();
        $this->assertEquals(3, $room->refresh()->capacity);
        $this->delete(route('hostel.rooms.destroy', [$hostel, $room]))->assertSessionHasNoErrors();
        $this->assertSoftDeleted($room);

        $vehicle = Vehicle::create(['plate_no' => 'SETUP-BUS', 'type' => 'bus', 'capacity' => 20]);
        $route = TransportRoute::create(['vehicle_id' => $vehicle->id, 'name' => 'North']);
        $otherRoute = TransportRoute::create(['vehicle_id' => $vehicle->id, 'name' => 'South']);
        $stop = $route->stops()->create(['name' => 'Station', 'order' => 1]);
        $this->get(route('transport.index'))->assertOk()->assertSee('Edit Vehicle')->assertSee('Edit Stop');
        $this->put(route('transport.stops.update', [$otherRoute, $stop]), ['name' => 'Market'])->assertNotFound();
        $this->delete(route('transport.vehicles.destroy', $vehicle))->assertSessionHasErrors('vehicle');
        $this->assertNotSoftDeleted($vehicle);

        $admin->syncPermissions(['view.transport']);
        $this->get(route('transport.index'))->assertOk()->assertDontSee('Edit Vehicle');
        $this->delete(route('transport.stops.destroy', [$route, $stop]))->assertForbidden();
    }

    public function test_transport_form_records_the_selected_stop_and_retains_ended_history(): void
    {
        $admin = User::factory()->create();
        $admin->syncPermissions(['view.transport-allocations', 'allocate.transport-allocations', 'deallocate.transport-allocations']);
        $student = Student::create(['student_id' => 'ST-001', 'first_name' => 'Arif', 'last_name' => 'Hasan']);
        $vehicle = Vehicle::create(['plate_no' => 'TEST-BUS', 'type' => 'bus', 'capacity' => 20]);
        $route = TransportRoute::create(['vehicle_id' => $vehicle->id, 'name' => 'North']);
        $otherRoute = TransportRoute::create(['vehicle_id' => $vehicle->id, 'name' => 'South']);
        $stop = $route->stops()->create(['name' => 'Station', 'order' => 1]);
        $otherStop = $otherRoute->stops()->create(['name' => 'Market', 'order' => 1]);

        $index = route('transport.allocations');
        $this->actingAs($admin)->get($index)->assertOk()->assertSee('ST-001');
        $data = ['route_id' => $route->id, 'person_type' => 'student', 'person_id_student' => $student->id, 'start_date' => '2026-11-28'];
        $this->from($index)->post(route('transport.allocate'), $data + ['stop_id' => $otherStop->id])
            ->assertSessionHasErrors('stop_id');
        $this->post(route('transport.allocate'), $data + ['stop_id' => $stop->id])->assertSessionHasNoErrors();
        $allocation = TransportAllocation::sole();
        $this->assertSame($stop->id, $allocation->stop_id);
        $this->post(route('transport.allocate'), $data)->assertSessionHasErrors('person_id');

        $this->patch(route('transport.deallocate', $allocation))->assertRedirect();
        $this->assertNotNull($allocation->refresh()->end_date);
        $this->get($index)->assertOk()->assertSee('Station')->assertSee('Ended');
        $this->post(route('transport.allocate'), $data)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('transport_allocations', 2);
    }

    public function test_transfers_update_the_student_and_keep_history(): void
    {
        $admin = User::factory()->create();
        $admin->syncPermissions(['view.admissions-transfer', 'create.admissions-transfer']);
        $student = Student::create(['student_id' => 'ST-002', 'first_name' => 'Nasrin', 'last_name' => 'Akter']);
        $index = route('admissions.transfer');
        $this->actingAs($admin)->get($index)->assertOk()->assertSee('ST-002')->assertSee('Record Transfer');
        $this->from($index)->post(route('admissions.transfer.store'), [
            'student_id' => $student->id, 'direction' => 'out', 'reason' => 'Another university',
        ])->assertSessionHasNoErrors();
        $this->assertSame('transferred', $student->refresh()->status);
        $this->get($index)->assertOk()->assertSeeText('Another university');
        $this->post(route('admissions.transfer.store'), ['student_id' => $student->id, 'direction' => 'in'])
            ->assertSessionHasNoErrors();
        $this->assertSame('active', $student->refresh()->status);
        $this->assertSame(2, $student->statusHistory()->count());
    }

    public function test_student_leave_creation_and_review_are_isolated_from_staff_leave(): void
    {
        $admin = User::factory()->create();
        $admin->syncPermissions(['view.leave', 'create.leave', 'approve.leave', 'approve.staff-leave']);
        $account = User::factory()->create();
        $student = Student::create(['user_id' => $account->id, 'student_id' => 'ST-003', 'first_name' => 'Nadia', 'last_name' => 'Rahman']);
        $type = LeaveType::create(['name' => 'Medical', 'days_allowed' => 5]);
        $index = route('leave.index');
        $this->actingAs($admin)->get($index)->assertOk()->assertSee('ST-003');
        $data = ['person_id' => $student->id, 'leave_type_id' => $type->id, 'from_date' => '2026-11-28', 'to_date' => '2026-11-29'];
        $this->from($index)->post(route('leave.store'), $data)->assertRedirect($index)->assertSessionHasNoErrors();
        $leave = LeaveApplication::sole();
        $this->assertSame('student', $leave->applicant_type);
        $this->assertEquals(2, $leave->days_count);
        $this->post(route('leave.store'), $data)->assertSessionHasErrors('from_date');
        $this->post(route('staff-leave.approve', $leave))->assertNotFound();
        $this->post(route('leave.approve', $leave))->assertSessionHasNoErrors();
        $this->assertSame('approved', $leave->refresh()->status);
        $admin->syncPermissions(['view.leave']);
        $this->get($index)->assertOk()->assertDontSee('Add Leave Application');
        $this->post(route('leave.store'), $data)->assertForbidden();
    }

    public function test_inventory_issue_checks_stock_and_records_the_reduction(): void
    {
        $admin = User::factory()->create();
        $admin->syncPermissions(['view.inventory', 'issue.inventory']);
        $student = Student::create(['student_id' => 'ST-004', 'first_name' => 'Nadia', 'last_name' => 'Rahman']);
        $item = Item::create([
            'name' => 'Paper', 'category_id' => ItemCategory::create(['name' => 'Supplies'])->id,
            'store_id' => Store::create(['name' => 'Main Store'])->id, 'unit' => 'ream', 'quantity' => 4,
        ]);
        $index = route('inventory.index');
        $this->actingAs($admin)->get($index)->assertOk()->assertSee('Issue Stock')->assertSee('ST-004');
        $data = ['item_id' => $item->id, 'recipient' => 'student:'.$student->id, 'purpose' => 'Class supplies'];
        $this->from($index)->post(route('inventory.issue'), $data + ['quantity' => 5])->assertSessionHasErrors('quantity');
        $this->assertEquals(4, $item->refresh()->quantity);
        $this->post(route('inventory.issue'), $data + ['quantity' => 2])->assertSessionHasNoErrors();
        $this->assertEquals(2, $item->refresh()->quantity);
        $this->assertEquals($student->id, $item->issues()->sole()->issued_to_id);
        $this->get($index)->assertOk()->assertSeeText('Class supplies');
    }

    public function test_scholarship_application_can_be_made_without_an_optional_semester(): void
    {
        $admin = User::factory()->create();
        $admin->syncPermissions(['view.scholarship-applications', 'apply.scholarship-applications']);
        $student = Student::create(['student_id' => 'ST-005', 'first_name' => 'Nadia', 'last_name' => 'Rahman']);
        $scholarship = Scholarship::create(['name' => 'Merit', 'type' => 'merit', 'value_type' => 'fixed', 'value' => 100]);
        $index = route('scholarships.applications');
        $this->actingAs($admin)->get($index)->assertOk()->assertSee('Add Application')->assertSee('ST-005');
        $data = ['student_id' => $student->id, 'scholarship_id' => $scholarship->id];
        $this->from($index)->post(route('scholarships.apply'), $data)->assertSessionHasNoErrors();
        $this->post(route('scholarships.apply'), $data)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('scholarship_applications', 1);
    }

    public function test_id_cards_and_alumni_use_the_correct_student_records(): void
    {
        $reader = User::factory()->create();
        $reader->syncPermissions(['view.admissions-id-cards', 'view.alumni']);
        $student = Student::create(['student_id' => 'CURRENT-001', 'first_name' => 'Arif', 'last_name' => 'Hasan']);
        $alumnus = Student::create(['student_id' => 'ALUMNI-001', 'first_name' => 'Nadia', 'last_name' => 'Rahman', 'status' => 'graduated']);
        $this->actingAs($reader)->get(route('alumni.index'))->assertOk()->assertSee('ALUMNI-001')->assertDontSee('CURRENT-001');
        $this->get(route('admissions.id-cards'))->assertOk()->assertSee('CURRENT-001')->assertDontSee('ALUMNI-001');
        $this->get(route('admissions.id-cards', ['search' => 'Arif Hasan']))
            ->assertOk()->assertViewHas('students', fn ($students) => $students->total() === 1)
            ->assertSee('CURRENT-001');
        $this->get(route('admissions.id-cards', ['search' => 'CURRENT-001']))
            ->assertOk()->assertViewHas('students', fn ($students) => $students->total() === 1);
        $this->get(route('admissions.id-cards', ['preview_student' => $student->id]))
            ->assertOk()->assertViewIs('admission.id-card-preview')->assertSee('CURRENT-001');
        $this->get(route('admissions.id-cards', ['preview_student' => $alumnus->id]))->assertNotFound();
        $this->get(route('admissions.id-cards', ['print_students' => [$student->id]]))->assertOk()->assertSee('Arif Hasan')->assertSee('window.print()');
        $this->get(route('admissions.id-cards', ['print_students' => [$alumnus->id]]))->assertNotFound();
    }

    public function test_admit_cards_require_a_published_schedule_and_a_matching_enrollment(): void
    {
        $reader = User::factory()->create();
        $reader->syncPermissions(['view.admit-cards']);
        $faculty = Faculty::create(['name' => 'Science', 'short_name' => 'SCI']);
        $department = Department::create(['name' => 'Computer Science', 'short_name' => 'CS', 'faculty_id' => $faculty->id]);
        $program = Program::create(['name' => 'Computer Science', 'short_name' => 'CS', 'department_id' => $department->id]);
        $session = AcademicSession::create(['name' => '2026', 'start_date' => '2026-01-01', 'end_date' => '2026-12-31']);
        $semester = Semester::create(['name' => 'Autumn', 'academic_session_id' => $session->id, 'is_current' => true]);
        $batch = Batch::create(['name' => '2026', 'program_id' => $program->id, 'academic_session_id' => $session->id]);
        $section = Section::create(['name' => 'A', 'batch_id' => $batch->id]);
        $otherSection = Section::create(['name' => 'B', 'batch_id' => $batch->id]);
        $course = Course::create(['name' => 'Programming', 'code' => 'CS101', 'department_id' => $department->id]);
        $offering = SessionCourse::create(['semester_id' => $semester->id, 'course_id' => $course->id, 'section_id' => $section->id]);
        $student = Student::create(['student_id' => 'SECTION-A', 'first_name' => 'Arif', 'last_name' => 'Hasan']);
        $otherStudent = Student::create(['student_id' => 'SECTION-B', 'first_name' => 'Nadia', 'last_name' => 'Rahman']);
        StudentEnrollment::create(['student_id' => $student->id, 'section_id' => $section->id, 'semester_id' => $semester->id, 'enrolled_at' => '2026-11-28']);
        StudentEnrollment::create(['student_id' => $otherStudent->id, 'section_id' => $otherSection->id, 'semester_id' => $semester->id, 'enrolled_at' => '2026-11-28']);
        $query = ['session_course_id' => $offering->id];
        $this->actingAs($reader)->get(route('admit-cards.index', $query))->assertOk()->assertSee('SECTION-A')->assertDontSee('SECTION-B')->assertSee('Publish an exam schedule');
        $this->get(route('admit-cards.index', $query + ['print_students' => [$student->id]]))->assertNotFound();
        ExamSchedule::create(['session_course_id' => $offering->id, 'date' => '2026-12-01', 'start_time' => '09:00', 'end_time' => '10:00', 'is_published' => true]);
        $this->get(route('admit-cards.index', $query + ['print_students' => [$student->id]]))->assertOk()->assertSee('Arif Hasan')->assertSee('01 Dec 2026');
        $this->get(route('admit-cards.index', $query + ['print_students' => [$otherStudent->id]]))->assertNotFound();
    }
}
