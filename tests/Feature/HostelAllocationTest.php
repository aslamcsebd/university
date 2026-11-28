<?php

namespace Tests\Feature;

use App\Models\Hostel;
use App\Models\HostelAllocation;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class HostelAllocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_roster_options_are_bounded_and_search_respects_allocation_permissions(): void
    {
        $user = User::factory()->create();
        $user->syncPermissions(['view.hostel-allocations', 'allocate.hostel-allocations']);
        Student::insert(array_map(fn ($number) => [
            'id' => (string) Str::uuid(), 'student_id' => 'ROSTER-'.$number, 'first_name' => 'First', 'last_name' => (string) $number,
        ], range(1, 35)));
        $last = Student::create(['student_id' => 'ROSTER-LAST', 'first_name' => 'Zara', 'last_name' => 'Rahman']);
        $inactive = Student::create(['student_id' => 'ROSTER-INACTIVE', 'first_name' => 'Zara', 'last_name' => 'Rahman']);
        $inactive->setRecordActive(false);
        $hostel = Hostel::create(['name' => 'North Hall']);
        $hostel->rooms()->create(['room_number' => '101', 'capacity' => 2]);

        $index = route('hostel.allocations');
        $this->actingAs($user)->get($index)->assertOk()->assertViewHas('students', fn ($options) => $options->count() === 30)
            ->assertDontSee('ROSTER-LAST');
        $search = route('hostel.allocations', ['person_options' => 'student', 'q' => 'zara rahman']);
        $this->getJson($search)->assertOk()->assertExactJson([
            ['id' => $last->id, 'label' => $last->full_name, 'code' => 'ROSTER-LAST'],
        ]);
        $user->syncPermissions(['view.hostel-allocations']);
        $this->getJson($search)->assertForbidden();
    }

    public function test_student_can_be_allocated_from_the_hostel_page(): void
    {
        $allocator = User::factory()->create();
        $allocator->syncPermissions(['view.hostel-allocations', 'allocate.hostel-allocations']);
        $student = Student::create(['student_id' => 'ST-101', 'first_name' => 'Nadia', 'last_name' => 'Rahman']);
        $hostel = Hostel::create(['name' => 'North Hall']);
        $room = $hostel->rooms()->create(['room_number' => '101', 'capacity' => 1]);
        $spareRoom = $hostel->rooms()->create(['room_number' => '102', 'capacity' => 2]);

        $this->actingAs($allocator)->get(route('hostel.allocations'))->assertOk()
            ->assertSee('Allocate Student')->assertSee('ST-101')->assertSee('North Hall');
        $this->get(route('transport.allocations'))->assertForbidden();

        $data = [
            'room_id' => $room->id,
            'person_id' => $student->id,
            'person_type' => 'student',
            'move_in_date' => '2026-11-28',
            'created_by' => $student->id,
        ];
        $this->from(route('hostel.allocations'))->post(route('hostel.allocate'), $data)
            ->assertRedirect(route('hostel.allocations'))->assertSessionHasNoErrors();

        $allocation = HostelAllocation::sole();
        $this->assertSame($student->id, $allocation->person_id);
        $this->assertEquals($allocator->id, $allocation->created_by);
        $this->assertEquals(1, $room->refresh()->current_occupants);
        $this->assertFalse($room->is_available);
        $this->get(route('hostel.allocations'))->assertOk()->assertSeeText('Nadia Rahman')
            ->assertViewHas('rooms', fn ($rooms) => $rooms->modelKeys() === [$spareRoom->id]);

        $this->post(route('hostel.allocate'), array_replace($data, ['room_id' => $spareRoom->id]))
            ->assertSessionHasErrors('person_id');
        $secondStudent = Student::create(['student_id' => 'ST-102', 'first_name' => 'Sami', 'last_name' => 'Rahman']);
        $this->post(route('hostel.allocate'), array_replace($data, ['person_id' => $secondStudent->id]))
            ->assertSessionHasErrors('room_id');
        $secondStudent->setRecordActive(false);
        $this->get(route('hostel.allocations'))->assertOk()->assertDontSee('ST-102');
        $this->post(route('hostel.allocate'), array_replace($data, [
            'room_id' => $spareRoom->id,
            'person_id' => $secondStudent->id,
        ]))->assertSessionHasErrors('person_id');
        $this->assertDatabaseCount('hostel_allocations', 1);
    }

    public function test_revoking_allocation_access_hides_the_form_and_blocks_submission(): void
    {
        $allocator = User::factory()->create();
        $allocator->syncPermissions(['view.hostel-allocations', 'allocate.hostel-allocations']);
        $this->actingAs($allocator)->get(route('hostel.allocations'))->assertOk()->assertSee('Allocate Student');

        $allocator->syncPermissions(['view.hostel-allocations']);
        $this->get(route('hostel.allocations'))->assertOk()->assertDontSee('Allocate Student');
        $this->post(route('hostel.allocate'))->assertForbidden();
        $this->assertDatabaseCount('hostel_allocations', 0);
    }

    public function test_repeated_vacating_does_not_release_another_bed(): void
    {
        $allocator = User::factory()->create();
        $allocator->syncPermissions(['vacate.hostel-allocations']);
        $hostel = Hostel::create(['name' => 'North Hall']);
        $room = $hostel->rooms()->create(['room_number' => '101', 'capacity' => 2, 'current_occupants' => 2, 'is_available' => false]);
        $student = Student::create(['student_id' => 'ST-101', 'first_name' => 'Nadia', 'last_name' => 'Rahman']);
        $allocation = $room->allocations()->create(['person_id' => $student->id, 'person_type' => 'student', 'move_in_date' => '2026-11-28']);

        $route = route('hostel.vacate', $allocation);
        $this->actingAs($allocator)->patch($route)->assertRedirect();
        $this->patch($route)->assertRedirect();

        $this->assertSame('vacated', $allocation->refresh()->status);
        $this->assertEquals(1, $room->refresh()->current_occupants);
        $this->assertTrue($room->is_available);
    }
}
