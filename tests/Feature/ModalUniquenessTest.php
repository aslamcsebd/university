<?php

namespace Tests\Feature;

use App\Models\Faculty;
use App\Models\Hostel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModalUniquenessTest extends TestCase
{
    use RefreshDatabase;

    public function test_check_uses_the_save_permission_and_does_not_write_records(): void
    {
        $faculty = Faculty::create(['name' => 'Science', 'short_name' => 'SCI', 'code' => 'SCI']);
        $actor = User::factory()->create();
        $actor->syncPermissions(['view.faculties', 'create.faculties']);
        $payload = ['field' => 'short_name', 'value' => 'SCI'];
        $url = route('modal-uniqueness', ['form' => 'faculties']);

        $this->postJson($url, $payload)->assertUnauthorized();
        $this->actingAs($actor)->postJson($url, $payload)->assertOk()->assertJson(['duplicate' => true]);
        $this->postJson($url, $payload + ['record' => $faculty->id])->assertForbidden();
        $this->postJson(route('modal-uniqueness', ['form' => 'suppliers']), ['field' => 'name', 'value' => 'Science'])
            ->assertForbidden();
        $this->postJson(route('faculties.store'), ['name' => 'Biology', 'short_name' => 'BIO', 'code' => 'SCI'])
            ->assertJsonValidationErrors('code');

        $actor->syncPermissions(['view.faculties', 'edit.faculties']);
        $this->postJson($url, $payload)->assertForbidden();
        $this->postJson($url, $payload + ['record' => $faculty->id])->assertOk()->assertJson(['duplicate' => false]);
        $actor->syncPermissions(['view.faculties']);
        $this->postJson($url, $payload + ['record' => $faculty->id])->assertForbidden();
        $this->assertDatabaseCount('faculties', 1);
    }

    public function test_room_number_checks_respect_the_parent_and_soft_deletion(): void
    {
        $actor = User::factory()->create();
        $actor->syncPermissions(['view.hostel-rooms', 'create.hostel-rooms', 'edit.hostel-rooms']);
        $hostel = Hostel::create(['name' => 'North Hall']);
        $other = Hostel::create(['name' => 'South Hall']);
        $room = $hostel->rooms()->create(['room_number' => '101', 'capacity' => 2]);
        $url = route('modal-uniqueness', ['form' => 'hostel-rooms']);
        $payload = ['field' => 'room_number', 'value' => '101'];

        $this->actingAs($actor)->postJson($url, $payload + ['parent' => $hostel->id])
            ->assertOk()->assertJson(['duplicate' => true]);
        $this->postJson($url, $payload + ['parent' => $other->id])->assertOk()->assertJson(['duplicate' => false]);
        $this->postJson($url, $payload + ['parent' => $other->id, 'record' => $room->id])->assertNotFound();
        $room->delete();
        $this->postJson($url, $payload + ['parent' => $hostel->id])->assertOk()->assertJson(['duplicate' => false]);
    }

    public function test_user_checks_keep_creator_isolation(): void
    {
        $actor = User::factory()->create();
        $actor->syncPermissions(['view.users', 'edit.users']);
        $owned = User::factory()->create(['created_by' => $actor->id]);
        $foreign = User::factory()->create();
        $url = route('modal-uniqueness', ['form' => 'users']);

        $this->actingAs($actor)->postJson($url, ['field' => 'email', 'value' => $owned->email, 'record' => $owned->id])
            ->assertOk()->assertJson(['duplicate' => false]);
        $this->postJson($url, ['field' => 'email', 'value' => $foreign->email, 'record' => $foreign->id])
            ->assertForbidden();
    }
}
