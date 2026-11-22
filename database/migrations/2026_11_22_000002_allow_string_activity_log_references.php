<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Audited records include both integer user/role IDs and UUID data IDs.
        Schema::connection(config('activitylog.database_connection'))
            ->table(config('activitylog.table_name', 'activity_log'), function (Blueprint $table) {
                $table->string('subject_id', 64)->nullable()->change();
                $table->string('causer_id', 64)->nullable()->change();
            });
    }

    public function down(): void
    {
        $connection = config('activitylog.database_connection');
        $table = config('activitylog.table_name', 'activity_log');

        // Refuse a lossy rollback once UUID references have been recorded.
        DB::connection($connection)->table($table)->select(['id', 'subject_id', 'causer_id'])
            ->orderBy('id')->chunkById(500, function ($rows) {
                foreach ($rows as $row) {
                    foreach (['subject_id', 'causer_id'] as $column) {
                        $value = $row->{$column};
                        if ($value !== null && (! preg_match('/^[0-9]+$/D', (string) $value)
                            || strlen((string) $value) > 20
                            || (strlen((string) $value) === 20 && strcmp((string) $value, '18446744073709551615') > 0))) {
                            throw new RuntimeException('Activity log references cannot be converted to integers without losing audit history.');
                        }
                    }
                }
            });

        Schema::connection($connection)->table($table, function (Blueprint $blueprint) {
            $blueprint->unsignedBigInteger('subject_id')->nullable()->change();
            $blueprint->unsignedBigInteger('causer_id')->nullable()->change();
        });
    }
};
