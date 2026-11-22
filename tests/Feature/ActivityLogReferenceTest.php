<?php

namespace Tests\Feature;

use App\Models\Faculty;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use PDOException;
use RuntimeException;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class ActivityLogReferenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_reference_columns_support_string_ids(): void
    {
        $columns = collect(Schema::getColumns('activity_log'))->keyBy('name');
        foreach (['subject_id', 'causer_id'] as $column) {
            $this->assertSame('varchar', $columns[$column]['type_name']);
            $this->assertTrue($columns[$column]['nullable']);
        }
        $indexes = collect(Schema::getIndexes('activity_log'))->pluck('name')->all();
        $this->assertContains('subject', $indexes);
        $this->assertContains('causer', $indexes);
    }

    public function test_uuid_subjects_and_numeric_users_remain_resolvable_from_the_audit_log(): void
    {
        $actor = User::factory()->create();
        $this->actingAs($actor);
        $faculty = Faculty::create(['name' => 'UUID audit faculty', 'short_name' => 'UAF']);
        $faculty->setRecordActive(false);

        $entry = Activity::forSubject($faculty)->where('event', 'updated')->latest('id')->firstOrFail();
        $this->assertSame($faculty->id, $entry->subject_id);
        $this->assertSame((string) $actor->id, $entry->causer_id);
        $this->assertTrue($entry->subject->is($faculty));
        $this->assertTrue($entry->causer->is($actor));
        $this->assertSame('inactive', $entry->properties['attributes']['status']);
        $this->assertSame('active', $entry->properties['old']['status']);

        $actor->update(['name' => 'Updated audit actor']);
        $userEntry = Activity::forSubject($actor)->where('event', 'updated')->latest('id')->firstOrFail();
        $this->assertSame((string) $actor->id, $userEntry->subject_id);
        $this->assertTrue($userEntry->subject->is($actor));
        $this->assertTrue($userEntry->causer->is($actor));
    }

    public function test_audit_failure_rolls_back_the_status_and_returns_a_readable_error(): void
    {
        $actor = User::factory()->create();
        $actor->assignRole('super_admin');
        $this->actingAs($actor);
        $faculty = Faculty::create(['name' => 'Atomic audit faculty', 'short_name' => 'AAF']);
        $count = Activity::count();
        $event = 'eloquent.creating: '.Activity::class;
        Event::listen($event, function () {
            throw new QueryException('sqlite', 'insert into activity_log (subject_id) values (?)', [], new PDOException('Audit storage unavailable'));
        });

        try {
            $this->patchJson(route('faculties.active', $faculty->id), ['is_active' => false])
                ->assertStatus(500)->assertExactJson(['message' => 'Unable to save the status. Please try again.'])
                ->assertDontSee('SQLSTATE')->assertDontSee('insert into activity_log');
        } finally {
            Event::forget($event);
        }

        $this->assertSame('active', $faculty->fresh()->status);
        $this->assertTrue($faculty->fresh()->is_active);
        $this->assertSame($count, Activity::count());
        $this->patchJson(route('faculties.active', $faculty->id), ['is_active' => false])
            ->assertOk()->assertJsonPath('active', false);
        $this->assertSame('inactive', $faculty->fresh()->status);
        $this->assertSame($count + 1, Activity::count());
    }

    public function test_migration_round_trip_preserves_numeric_references_and_indexes(): void
    {
        $actor = User::factory()->create();
        $entry = Activity::forSubject($actor)->firstOrFail();
        $indexes = Schema::getIndexes('activity_log');
        $migration = require database_path('migrations/2026_11_22_000002_allow_string_activity_log_references.php');
        $migration->down();
        $migration->up();

        $this->assertSame((string) $actor->id, $entry->fresh()->subject_id);
        $this->assertTrue($entry->fresh()->subject->is($actor));
        $this->assertSame($indexes, Schema::getIndexes('activity_log'));
    }

    public function test_rollback_refuses_to_discard_uuid_audit_references(): void
    {
        $faculty = Faculty::create(['name' => 'Preserved UUID faculty', 'short_name' => 'PUF']);
        $migration = require database_path('migrations/2026_11_22_000002_allow_string_activity_log_references.php');
        $count = Activity::count();
        try {
            $migration->down();
            $this->fail('UUID audit references were converted to integers.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('without losing audit history', $exception->getMessage());
        }
        $this->assertSame($count, Activity::count());
        $this->assertSame($faculty->id, Activity::forSubject($faculty)->firstOrFail()->subject_id);
    }
}
