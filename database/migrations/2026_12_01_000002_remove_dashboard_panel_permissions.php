<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('permissions')->whereIn('name', [
            'view.dashboard-recent-users',
            'view.dashboard-system-info',
        ])->delete();
    }

    public function down(): void
    {
        // Synchronizing the prior catalog restores the permission definitions.
    }
};
