<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['permission_categories', 'roles', 'permissions', 'role_user', 'permission_role', 'permission_user'];
        $existing = array_filter($tables, fn (string $table) => Schema::hasTable($table));

        if (count($existing) === count($tables)) {
            $required = [
                'permission_categories' => ['id', 'name', 'slug'],
                'roles' => ['id', 'name', 'label'],
                'permissions' => ['id', 'name', 'label', 'permission_category_id'],
                'role_user' => ['role_id', 'user_id'],
                'permission_role' => ['permission_id', 'role_id'],
                'permission_user' => ['permission_id', 'user_id'],
            ];
            foreach ($required as $table => $columns) {
                if (! Schema::hasColumns($table, $columns)) {
                    throw new RuntimeException('The existing authorization schema does not match the custom system.');
                }
            }

            return;
        }
        $legacy = Schema::hasColumns('roles', ['id', 'name', 'guard_name'])
            && Schema::hasColumns('permissions', ['id', 'name', 'guard_name'])
            && ! Schema::hasColumn('permissions', 'permission_category_id')
            && count($existing) === 2;
        if ($legacy) {
            $this->prepareLegacyUpgrade();
        } elseif ($existing !== []) {
            throw new RuntimeException('Incomplete authorization schema. Restore or finish the existing schema before migrating.');
        }

        $this->createSchema();

        if ($legacy) {
            $this->copyLegacyGrants();
        }
    }

    private function createSchema(): void
    {
        Schema::create('permission_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('label')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('label');
            $table->foreignId('permission_category_id')->constrained()->restrictOnDelete();
            $table->timestamps();
        });
        Schema::create('role_user', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['role_id', 'user_id']);
            $table->index('user_id');
        });
        Schema::create('permission_role', function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->primary(['permission_id', 'role_id']);
            $table->index('role_id');
        });
        Schema::create('permission_user', function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['permission_id', 'user_id']);
            $table->index('user_id');
        });
    }

    private function prepareLegacyUpgrade(): void
    {
        $required = [
            'roles' => ['id', 'name', 'guard_name'],
            'permissions' => ['id', 'name', 'guard_name'],
            'model_has_roles' => ['role_id', 'model_type', 'model_id'],
            'model_has_permissions' => ['permission_id', 'model_type', 'model_id'],
            'role_has_permissions' => ['role_id', 'permission_id'],
        ];
        foreach ($required as $table => $columns) {
            if (! Schema::hasColumns($table, $columns) || Schema::hasTable('legacy_'.$table)) {
                throw new RuntimeException('Incomplete or conflicting legacy authorization schema. Restore it before upgrading.');
            }
            if (Schema::hasColumn($table, 'team_id')) {
                throw new RuntimeException('Team-specific authorization requires an explicit conversion before upgrading.');
            }
        }
        foreach (['roles', 'permissions'] as $table) {
            if (DB::table($table)->where('guard_name', '!=', 'web')->orWhereNull('guard_name')->exists()) {
                throw new RuntimeException('Only web-guard authorization can be upgraded automatically.');
            }
        }
        $userType = (new User)->getMorphClass();
        foreach (['model_has_roles' => 'role_id', 'model_has_permissions' => 'permission_id'] as $table => $foreignKey) {
            if (DB::table($table)->where('model_type', '!=', $userType)->orWhereNull('model_type')->exists()) {
                throw new RuntimeException('Non-user authorization grants require an explicit conversion before upgrading.');
            }
            $target = $foreignKey === 'role_id' ? 'roles' : 'permissions';
            if (DB::table($table)->whereNotIn('model_id', DB::table('users')->select('id'))->exists()
                || DB::table($table)->whereNotIn($foreignKey, DB::table($target)->select('id'))->exists()) {
                throw new RuntimeException('Orphaned legacy authorization grants must be restored before upgrading.');
            }
        }
        foreach (['role_id' => 'roles', 'permission_id' => 'permissions'] as $column => $table) {
            if (DB::table('role_has_permissions')->whereNotIn($column, DB::table($table)->select('id'))->exists()) {
                throw new RuntimeException('Orphaned legacy role permissions must be restored before upgrading.');
            }
        }

        $backup = ['created_at' => now()->toIso8601String(), 'tables' => []];
        foreach (array_keys($required) as $table) {
            $backup['tables'][$table] = [
                'columns' => Schema::getColumns($table),
                'indexes' => Schema::getIndexes($table),
                'foreign_keys' => Schema::getForeignKeys($table),
                'rows' => DB::table($table)->get()->all(),
            ];
        }
        $path = 'authorization-backups/legacy-upgrade-'.now()->format('Ymd-His').'-'.bin2hex(random_bytes(3)).'.json';
        if (! Storage::disk('local')->put($path, json_encode($backup, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR))) {
            throw new RuntimeException('Legacy authorization backup failed; no tables were changed.');
        }
        // Retain the original tables until the subsequent cleanup migration.
        foreach (array_keys($required) as $table) {
            Schema::rename($table, 'legacy_'.$table);
        }
    }

    private function copyLegacyGrants(): void
    {
        DB::transaction(function () {
            $categories = [];
            foreach (DB::table('legacy_roles')->orderBy('id')->get() as $role) {
                DB::table('roles')->insert([
                    'id' => $role->id, 'name' => $role->name,
                    'label' => $role->label ?? Str::headline($role->name),
                    'description' => $role->description ?? null,
                    'created_at' => $role->created_at ?? null, 'updated_at' => $role->updated_at ?? null,
                ]);
            }
            foreach (DB::table('legacy_permissions')->orderBy('id')->get() as $permission) {
                $definition = config('authorization.permissions')[$permission->name] ?? [];
                $slug = $definition['category'] ?? 'legacy-custom';
                if (! isset($categories[$slug])) {
                    $categories[$slug] = DB::table('permission_categories')->insertGetId([
                        'slug' => $slug, 'name' => config('authorization.categories')[$slug] ?? 'Legacy Custom Permissions',
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
                DB::table('permissions')->insert([
                    'id' => $permission->id, 'name' => $permission->name,
                    'label' => $permission->label ?? $definition['label'] ?? Str::headline($permission->name),
                    'permission_category_id' => $categories[$slug],
                    'created_at' => $permission->created_at ?? null, 'updated_at' => $permission->updated_at ?? null,
                ]);
            }
            foreach ([
                'legacy_model_has_roles' => ['role_user', ['role_id' => 'role_id', 'user_id' => 'model_id']],
                'legacy_model_has_permissions' => ['permission_user', ['permission_id' => 'permission_id', 'user_id' => 'model_id']],
                'legacy_role_has_permissions' => ['permission_role', ['permission_id' => 'permission_id', 'role_id' => 'role_id']],
            ] as $source => [$target, $columns]) {
                $query = DB::table($source);
                foreach (array_values($columns) as $column) {
                    $query->orderBy($column);
                }
                $query->chunk(500, function ($rows) use ($target, $columns) {
                    $grants = $rows->map(function ($row) use ($columns) {
                        $grant = [];
                        foreach ($columns as $column => $original) {
                            $grant[$column] = $row->{$original};
                        }

                        return $grant;
                    })->all();
                    DB::table($target)->insert($grants);
                });
            }
        });
    }

    public function down(): void
    {
        foreach (['permission_user', 'permission_role', 'role_user', 'permissions', 'roles', 'permission_categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
