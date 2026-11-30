<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const LOOKUPS = [
        'students' => ['user_id', 'deleted_at'],
        'hostel_allocations' => ['person_id', 'person_type'],
        'transport_allocations' => ['person_id', 'person_type'],
        'notices' => ['audience', 'published_at'],
    ];

    public function up(): void
    {
        foreach (self::LOOKUPS as $table => $columns) {
            Schema::table($table, fn (Blueprint $blueprint) => $blueprint->index($columns, $table.'_portal_lookup'));
        }
    }

    public function down(): void
    {
        foreach (array_keys(self::LOOKUPS) as $table) {
            Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropIndex($table.'_portal_lookup'));
        }
    }
};
