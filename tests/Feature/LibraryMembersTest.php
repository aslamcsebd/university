<?php

namespace Tests\Feature;

use App\Models\LibraryMember;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class LibraryMembersTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_number_and_type_filters_survive_pagination(): void
    {
        $reader = User::factory()->create();
        $reader->syncPermissions(['view.library-members']);
        $person = Student::create(['student_id' => 'ST-001', 'first_name' => 'Amina', 'last_name' => 'QA']);
        LibraryMember::insert(array_map(fn ($number) => [
            'id' => (string) Str::uuid(),
            'person_id' => $person->id,
            'person_type' => 'student',
            'member_no' => 'QA-LIB-'.$number,
        ], range(101, 150)));
        LibraryMember::create(['person_id' => $person->id, 'person_type' => 'staff', 'member_no' => 'QA-LIB-200']);

        $this->actingAs($reader)->get(route('library.members', ['search' => 'QA-LIB-', 'type' => 'student']))
            ->assertOk()
            ->assertViewHas('members', function ($page) {
                $next = $page->nextPageUrl();

                return $page->total() === 50 && $next
                    && str_contains($next, 'search=QA-LIB-') && str_contains($next, 'type=student');
            })
            ->assertDontSeeText('QA-LIB-200')
            ->assertDontSeeText('Add Member');

        $this->get(route('library.members', ['search' => 'MISSING']))
            ->assertOk()->assertSeeText('No members match your search.');
    }

    public function test_modal_lookup_and_creation_require_permission_and_a_matching_active_person(): void
    {
        $operator = User::factory()->create();
        $operator->syncPermissions(['view.library-members', 'create.library-members']);
        $student = Student::create(['student_id' => 'LIB-001', 'first_name' => 'Amina', 'last_name' => 'QA']);
        $inactive = Student::create(['student_id' => 'LIB-002', 'first_name' => 'Amina', 'last_name' => 'QA', 'status' => 'suspended']);
        $staff = Staff::create(['employee_id' => 'EMP-001', 'first_name' => 'Staff', 'last_name' => 'QA']);
        $lookup = route('library.members', ['person_options' => 'student', 'q' => 'Amina']);
        $list = route('library.members', ['type' => 'student']);
        $save = route('library.members.store');

        $this->actingAs($operator)->get($list)->assertOk()->assertSeeText('Add Member')->assertDontSee('LIB-001');
        $this->getJson($lookup)->assertOk()->assertExactJson([
            ['id' => $student->id, 'label' => 'Amina QA', 'code' => 'LIB-001'],
        ]);

        $this->from($list)->post($save, ['person_type' => 'student', 'person_id' => $staff->id])
            ->assertRedirect($list)->assertSessionHasErrorsIn('libraryMember', 'person_id');
        $this->post($save, ['person_type' => 'student', 'person_id' => $inactive->id])
            ->assertSessionHasErrorsIn('libraryMember', 'person_id');
        $this->post($save, ['person_type' => 'student', 'person_id' => $student->id, 'max_books' => 4])
            ->assertRedirect($list)->assertSessionHasNoErrors();

        $member = LibraryMember::sole();
        $this->assertSame($student->id, $member->person_id);
        $this->assertEquals($operator->id, $member->created_by);
        $this->assertSame(4, $member->max_books);

        $operator->syncPermissions(['view.library-members']);
        $this->getJson($lookup)->assertForbidden();
        $this->post($save, ['person_type' => 'staff', 'person_id' => $staff->id])->assertForbidden();
    }
}
