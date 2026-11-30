<?php

namespace Tests\Feature;

use App\Models\AcademicSession;
use App\Models\FeeAssignment;
use App\Models\FeeType;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecordFormDialogTest extends TestCase
{
    use RefreshDatabase;

    public function test_supplier_form_links_and_actions_follow_the_same_permissions(): void
    {
        $reader = User::factory()->create();
        $reader->syncPermissions(['view.suppliers']);
        $supplier = Supplier::create(['name' => 'Supplier One']);

        $this->actingAs($reader)->get(route('suppliers.index'))
            ->assertOk()->assertSee('Supplier One')->assertDontSee('data-record-form-dialog', false);
        $this->get(route('suppliers.create'))->assertForbidden();
        $this->get(route('suppliers.edit', $supplier))->assertForbidden();
        $this->putJson(route('suppliers.update', $supplier), ['name' => 'Forbidden'])->assertForbidden();

        $reader->syncPermissions(['view.suppliers', 'edit.suppliers']);
        $this->get(route('suppliers.index'))->assertOk()
            ->assertSee('data-record-form-dialog="Edit supplier"', false)
            ->assertDontSee('data-record-form-dialog="Add supplier"', false);
        $this->get(route('suppliers.edit', $supplier))->assertOk()->assertSee('data-record-form', false);
        $this->putJson(route('suppliers.update', $supplier), ['name' => 'Supplier One', 'phone' => '01000000000'])
            ->assertRedirect(route('suppliers.index'));
        $this->assertSame('01000000000', $supplier->fresh()->phone);

        $reader->syncPermissions(['view.suppliers', 'create.suppliers']);
        $this->get(route('suppliers.edit', $supplier))->assertForbidden();
        $this->get(route('suppliers.create'))->assertOk()->assertSee('data-record-form', false);
        $this->postJson(route('inventory.suppliers.store'), ['name' => 'Supplier One'])->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->postJson(route('inventory.suppliers.store'), ['name' => 'Supplier Two', 'address' => 'Sample address'])
            ->assertRedirect(route('suppliers.index'));
        $this->assertDatabaseHas('suppliers', ['name' => 'Supplier Two', 'created_by' => $reader->id, 'address' => 'Sample address']);
    }

    public function test_payment_and_enrollment_errors_can_be_shown_without_leaving_the_modal(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');
        $this->actingAs($admin);
        $student = Student::create(['student_id' => 'DIALOG-1001', 'first_name' => 'Sample', 'last_name' => 'Student']);
        $session = AcademicSession::create(['name' => 'Session', 'start_date' => today(), 'end_date' => today()->addMonths(3)]);
        $semester = Semester::create(['name' => 'Semester', 'academic_session_id' => $session->id]);
        StudentEnrollment::create(['student_id' => $student->id, 'semester_id' => $semester->id, 'enrolled_at' => today()]);
        $feeType = FeeType::create(['name' => 'Tuition']);
        $fee = FeeAssignment::create(['student_id' => $student->id, 'fee_type_id' => $feeType->id, 'amount' => 100, 'net_amount' => 100]);

        $this->postJson(route('payments.store'), [
            'fee_assignment_id' => $fee->id, 'amount' => 101, 'payment_method' => 'cash', 'transaction_ref' => null,
        ])->assertUnprocessable()->assertJsonValidationErrors('amount');
        $this->assertDatabaseCount('payments', 0);

        $this->postJson(route('enrollments.store'), ['student_id' => $student->id, 'semester_id' => $semester->id, 'section_id' => null])
            ->assertUnprocessable()->assertJsonValidationErrors('semester_id');
        $this->assertDatabaseCount('student_enrollments', 1);
    }
}
