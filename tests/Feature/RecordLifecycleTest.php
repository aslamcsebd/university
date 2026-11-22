<?php

namespace Tests\Feature;

use App\Models\AcademicSession;
use App\Models\AdmissionApplication;
use App\Models\AdmissionStatus;
use App\Models\ApplicationModel;
use App\Models\Assignment;
use App\Models\Campus;
use App\Models\Course;
use App\Models\Department;
use App\Models\DocumentGeneration;
use App\Models\Faculty;
use App\Models\FeeAssignment;
use App\Models\FeeType;
use App\Models\LibraryMember;
use App\Models\LoginAudit;
use App\Models\Payment;
use App\Models\Payroll;
use App\Models\Program;
use App\Models\Semester;
use App\Models\SessionCourse;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RecordLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_application_table_has_lifecycle_columns_and_a_model_with_matching_defaults(): void
    {
        $migration = require database_path('migrations/2026_11_22_000000_add_application_record_lifecycle.php');
        $tables = array_keys((new \ReflectionProperty($migration, 'columns'))->getValue($migration));
        $covered = [];

        foreach (glob(app_path('Models/*.php')) as $file) {
            $class = 'App\\Models\\'.basename($file, '.php');
            if ($class === ApplicationModel::class) {
                continue;
            }
            $model = new $class;
            if (! in_array($model->getTable(), $tables, true)) {
                continue;
            }
            $table = $model->getTable();
            $covered[] = $table;
            $this->assertTrue(Schema::hasColumns($table, ['status', 'created_by', 'deleted_at']), $table);
            $this->assertTrue($model->hasGlobalScope(SoftDeletingScope::class), $class);
            $this->assertNotContains('created_by', $model->getFillable(), $class);
            $this->assertNotContains('deleted_at', $model->getFillable(), $class);
            $statusColumn = collect(Schema::getColumns($table))->firstWhere('name', 'status');
            if ($statusColumn['default'] !== null) {
                $this->assertSame(trim($statusColumn['default'], "'\""), $model->status, $class);
            }
        }

        $this->assertEqualsCanonicalizing($tables, $covered);
        foreach (['roles', 'permissions', 'permission_categories', 'permission_pages'] as $table) {
            $this->assertFalse(Schema::hasColumn($table, 'status'), $table);
            $this->assertFalse(Schema::hasColumn($table, 'deleted_at'), $table);
        }
    }

    public function test_models_stamp_the_creator_and_keep_status_consistent_with_active_controls(): void
    {
        $creator = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($creator);
        $campus = Campus::create([
            'name' => 'Main campus', 'created_by' => $other->id,
            'deleted_at' => now(), 'is_active' => false,
        ]);

        $this->assertSame($creator->id, $campus->created_by);
        $this->assertSame('inactive', $campus->status);
        $this->assertNull($campus->deleted_at);

        $this->actingAs($other);
        $campus->update(['name' => 'Renamed campus', 'is_active' => true]);
        $this->assertSame($creator->id, $campus->fresh()->created_by);
        $this->assertSame('active', $campus->fresh()->status);
        $campus->update(['status' => 'inactive']);
        $this->assertFalse($campus->fresh()->is_active);
        $inactiveUser = User::factory()->create(['status' => 'inactive']);
        $this->assertSame('inactive', $inactiveUser->fresh()->status);
        $this->assertFalse($inactiveUser->fresh()->is_active);

        try {
            $campus->forceFill(['created_by' => $other->id])->save();
            $this->fail('The original creator was changed.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('created_by', $exception->errors());
            $this->assertSame($creator->id, $campus->fresh()->created_by);
        }
    }

    public function test_related_records_are_stamped_and_soft_deleted_without_deleting_the_parent(): void
    {
        $creator = User::factory()->create();
        $this->actingAs($creator);
        $student = Student::create([
            'student_id' => 'LIFECYCLE-001', 'first_name' => 'Test', 'last_name' => 'Student',
        ]);
        $note = $student->notes()->create(['note' => 'Student note', 'created_by' => 999999]);
        $this->assertSame($creator->id, $note->created_by);
        $this->assertSame('active', $note->status);

        $note->delete();
        $this->assertSoftDeleted($note);
        $this->assertCount(0, $student->fresh()->notes);
        $this->assertNotNull($student->fresh());
        $note->restore();
        $this->assertCount(1, $student->fresh()->notes);
        $this->assertSame($creator->id, $note->fresh()->created_by);
    }

    public function test_copies_belong_to_the_copier_and_system_records_have_no_inferred_creator(): void
    {
        $creator = User::factory()->create();
        $copier = User::factory()->create();
        $this->actingAs($creator);
        $setting = Setting::create(['key' => 'original', 'value' => 'Value']);

        $this->actingAs($copier);
        $copy = $setting->replicate();
        $copy->key = 'copy';
        $copy->save();
        $this->assertSame($copier->id, $copy->created_by);
        $this->assertSame($creator->id, $setting->fresh()->created_by);

        Auth::forgetUser();
        $systemCopy = $setting->replicate();
        $systemCopy->key = 'system-copy';
        $systemCopy->save();
        $this->assertNull($systemCopy->created_by);
        $this->assertNull(Setting::create(['key' => 'system', 'value' => 'Value'])->created_by);
    }

    public function test_workflow_statuses_and_login_outcomes_are_preserved(): void
    {
        $creator = User::factory()->create();
        $this->actingAs($creator);
        $staff = Staff::create(['employee_id' => 'EMP-LC', 'first_name' => 'Test', 'last_name' => 'Staff']);
        $payroll = Payroll::create(['staff_id' => $staff->id, 'month' => 11, 'year' => 2026]);
        $this->assertSame('draft', $payroll->status);
        $payroll->update(['status' => 'approved']);
        $this->assertSame('approved', $payroll->fresh()->status);
        $this->assertSame($creator->id, $payroll->created_by);

        $this->assertNull((new LoginAudit)->status);
        $audit = LoginAudit::create(['user_id' => $creator->id, 'email' => $creator->email, 'status' => 'success']);
        $this->assertSame('success', $audit->status);
        $this->assertSame($creator->id, $audit->created_by);
        $audit->delete();
        $this->assertSoftDeleted($audit);
    }

    public function test_pages_hide_deleted_records_and_soft_delete_preserves_uploaded_files(): void
    {
        Storage::fake('public');
        $creator = User::factory()->create();
        $creator->assignRole('super_admin');
        $this->actingAs($creator);
        $campus = Campus::create(['name' => 'Hidden deleted campus']);
        $this->delete(route('campuses.destroy', $campus))->assertRedirect();
        $this->get(route('campuses.index'))->assertOk()->assertDontSee('Hidden deleted campus');
        $this->get(route('campuses.edit', $campus))->assertNotFound();

        Storage::disk('public')->put('assignments/example.pdf', 'Test attachment');
        $faculty = Faculty::create(['name' => 'Test faculty', 'short_name' => 'TF']);
        $department = Department::create(['faculty_id' => $faculty->id, 'name' => 'Test department']);
        $program = Program::create(['department_id' => $department->id, 'name' => 'Test program', 'short_name' => 'TP']);
        $admissionStatus = AdmissionStatus::create(['name' => 'Awaiting review']);
        $admission = AdmissionApplication::create([
            'program_id' => $program->id, 'applicant_name' => 'Lifecycle applicant',
            'email' => 'applicant@example.test', 'status_id' => $admissionStatus->id,
        ]);
        $history = $admission->statusHistory()->create([
            'status_id' => $admissionStatus->id, 'changed_by' => $creator->id, 'created_at' => now(),
        ]);
        $this->assertSame('active', $admission->status);
        $this->assertSame('active', $history->status);
        $this->assertTrue($admission->admissionStatus->is($admissionStatus));
        $this->assertTrue($history->admissionStatus->is($admissionStatus));
        $this->get(route('admissions.index'))->assertOk()->assertSee('Awaiting review');
        $this->get(route('admissions.show', $admission))->assertOk()->assertSee('Awaiting review');
        $course = Course::create(['department_id' => $department->id, 'name' => 'Test course', 'code' => 'LC-101']);
        $session = AcademicSession::create([
            'name' => 'Test session', 'start_date' => '2026-01-01', 'end_date' => '2026-12-31',
        ]);
        $semester = Semester::create(['academic_session_id' => $session->id, 'name' => 'Test semester']);
        $sessionCourse = SessionCourse::create(['semester_id' => $semester->id, 'course_id' => $course->id]);
        $assignment = Assignment::create([
            'session_course_id' => $sessionCourse->id,
            'title' => 'Lifecycle assignment', 'due_date' => now()->addDay(),
            'attachment_path' => 'assignments/example.pdf',
        ]);
        $this->delete(route('study-materials.assignments.destroy', $assignment))->assertRedirect();
        $this->assertSoftDeleted($assignment);
        Storage::disk('public')->assertExists('assignments/example.pdf');
        $assignment->restore();
        $this->assertSame('assignments/example.pdf', $assignment->fresh()->attachment_path);
    }

    public function test_number_generators_include_soft_deleted_records(): void
    {
        $student = Student::create(['student_id' => 'LIFECYCLE-002', 'first_name' => 'Test', 'last_name' => 'Student']);
        $receipt = Payment::generateReceiptNo();
        $feeType = FeeType::create(['name' => 'Test fee']);
        $fee = FeeAssignment::create(['student_id' => $student->id, 'fee_type_id' => $feeType->id, 'amount' => 100]);
        $payment = Payment::create([
            'fee_assignment_id' => $fee->id,
            'student_id' => $student->id, 'amount' => 100, 'payment_method' => 'cash',
            'paid_at' => now(), 'receipt_no' => $receipt,
        ]);
        $payment->delete();
        $this->assertNotSame($receipt, Payment::generateReceiptNo());

        $number = LibraryMember::generateMemberNo('student');
        $member = LibraryMember::create(['person_id' => $student->id, 'person_type' => 'student', 'member_no' => $number]);
        $member->delete();
        $this->assertNotSame($number, LibraryMember::generateMemberNo('student'));
    }

    public function test_document_numbers_include_soft_deleted_records_and_allow_no_semester(): void
    {
        $creator = User::factory()->create();
        $creator->assignRole('super_admin');
        $this->actingAs($creator);
        $student = Student::create([
            'student_id' => 'LIFECYCLE-DOC', 'first_name' => 'Test', 'last_name' => 'Student',
        ]);
        $data = ['student_id' => $student->id, 'document_type' => 'certificate'];

        $this->post(route('transcripts.generate'), $data)->assertRedirect()->assertSessionHasNoErrors();
        $original = DocumentGeneration::firstOrFail();
        $original->delete();
        $this->post(route('transcripts.generate'), $data)->assertRedirect()->assertSessionHasNoErrors();
        $next = DocumentGeneration::firstOrFail();
        $this->assertNotSame($original->certificate_no, $next->certificate_no);
        $this->assertNull($next->semester_id);
        $this->assertSame($creator->id, $next->created_by);
        $original->restore();
        $this->assertSame(2, DocumentGeneration::count());
    }

    public function test_migration_upgrade_and_rollback_preserve_preexisting_columns_and_workflow_data(): void
    {
        $migration = require database_path('migrations/2026_11_22_000000_add_application_record_lifecycle.php');
        $migration->down();
        $this->assertTrue(Schema::hasColumn('users', 'created_by'));
        $this->assertTrue(Schema::hasColumn('students', 'status'));
        $this->assertTrue(Schema::hasColumn('students', 'deleted_at'));
        $this->assertTrue(Schema::hasColumn('student_notes', 'created_by'));
        $this->assertFalse(Schema::hasColumn('campuses', 'status'));

        $id = (string) Str::uuid();
        DB::table('campuses')->insert(['id' => $id, 'name' => 'Legacy inactive campus', 'is_active' => false]);
        $migration->up();
        $this->assertDatabaseHas('campuses', ['id' => $id, 'status' => 'inactive', 'created_by' => null, 'deleted_at' => null]);
    }
}
