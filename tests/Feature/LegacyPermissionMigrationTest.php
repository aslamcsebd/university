<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class LegacyPermissionMigrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Schema::create('users', fn (Blueprint $table) => $table->id());
        DB::table('users')->insert(['id' => 42]);
        foreach (['roles', 'permissions'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('guard_name');
                $table->string('label')->nullable();
                $table->timestamps();
                $table->unique(['name', 'guard_name']);
            });
        }
        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('roles');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['role_id', 'model_type', 'model_id']);
        });
        Schema::create('model_has_permissions', function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained('permissions');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['permission_id', 'model_type', 'model_id']);
        });
        Schema::create('role_has_permissions', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('roles');
            $table->foreignId('permission_id')->constrained('permissions');
            $table->primary(['role_id', 'permission_id']);
        });
        DB::table('roles')->insert(['id' => 17, 'name' => 'reader', 'guard_name' => 'web', 'label' => 'My Reader']);
        DB::table('permissions')->insert([
            ['id' => 31, 'name' => 'view.students', 'guard_name' => 'web', 'label' => 'My Student View'],
            ['id' => 39, 'name' => 'custom.archive', 'guard_name' => 'web', 'label' => 'My Archive'],
        ]);
        DB::table('model_has_roles')->insert(['role_id' => 17, 'model_type' => 'App\\Models\\User', 'model_id' => 42]);
        DB::table('model_has_permissions')->insert(['permission_id' => 39, 'model_type' => 'App\\Models\\User', 'model_id' => 42]);
        DB::table('role_has_permissions')->insert(['role_id' => 17, 'permission_id' => 31]);
    }

    private function migrateLegacy(): void
    {
        $migration = require database_path('migrations/2026_11_21_000000_create_custom_permission_tables.php');
        $migration->up();
    }

    public function test_upgrade_preserves_ids_labels_and_exact_grants_and_can_be_repeated(): void
    {
        $this->migrateLegacy();
        $this->assertDatabaseHas('roles', ['id' => 17, 'name' => 'reader', 'label' => 'My Reader']);
        $this->assertDatabaseHas('permissions', ['id' => 31, 'name' => 'view.students', 'label' => 'My Student View']);
        $this->assertDatabaseHas('permissions', ['id' => 39, 'name' => 'custom.archive', 'label' => 'My Archive']);
        $this->assertDatabaseHas('role_user', ['role_id' => 17, 'user_id' => 42]);
        $this->assertDatabaseHas('permission_role', ['role_id' => 17, 'permission_id' => 31]);
        $this->assertDatabaseHas('permission_user', ['user_id' => 42, 'permission_id' => 39]);
        $this->assertDatabaseCount('permissions', 2);
        $this->assertDatabaseCount('permission_role', 1);
        $this->assertDatabaseCount('permission_user', 1);
        $this->assertDatabaseHas('permission_categories', ['slug' => 'legacy-custom']);
        $this->assertTrue(Schema::hasTable('legacy_roles'));
        $this->assertFalse(Schema::hasColumn('roles', 'guard_name'));
        $this->migrateLegacy();
        $this->assertDatabaseCount('permission_role', 1);
        $files = Storage::disk('local')->files('authorization-backups');
        $this->assertCount(1, $files);
        $backup = json_decode(Storage::disk('local')->get($files[0]), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame(17, $backup['tables']['roles']['rows'][0]['id']);
        $this->assertNotEmpty($backup['tables']['role_has_permissions']['foreign_keys']);
        // Subsequent inserts must work without the obsolete required guard column.
        DB::table('roles')->insert(['name' => 'new_empty_role']);
        $this->assertDatabaseCount('permission_role', 1);
    }

    public function test_non_web_guards_are_rejected_before_any_changes(): void
    {
        DB::table('roles')->update(['guard_name' => 'api']);
        $this->assertUpgradeRejected('Only web-guard');
    }

    public function test_non_user_grants_are_rejected_before_any_changes(): void
    {
        DB::table('model_has_roles')->update(['model_type' => 'App\\Models\\Student']);
        $this->assertUpgradeRejected('Non-user authorization');
    }

    public function test_orphaned_grants_are_rejected_before_any_changes(): void
    {
        DB::table('model_has_roles')->update(['model_id' => 999]);
        $this->assertUpgradeRejected('Orphaned legacy');
    }

    public function test_incomplete_legacy_schema_is_rejected_before_any_changes(): void
    {
        Schema::drop('model_has_permissions');
        $this->assertUpgradeRejected('Incomplete or conflicting');
    }

    private function assertUpgradeRejected(string $message): void
    {
        try {
            $this->migrateLegacy();
            $this->fail('An unsafe legacy upgrade must be rejected.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString($message, $exception->getMessage());
        }
        $this->assertFalse(Schema::hasTable('legacy_roles'));
        $this->assertFalse(Schema::hasTable('role_user'));
        $this->assertDatabaseCount('roles', 1);
        $this->assertDatabaseCount('permissions', 2);
        $this->assertSame([], Storage::disk('local')->files('authorization-backups'));
    }
}
