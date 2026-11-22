<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'book_issues',
        'book_requests',
        'complaints',
        'enquiries',
        'fee_assignments',
        'hostel_allocations',
        'leave_applications',
        'login_audits',
        'payrolls',
        'scholarship_applications',
        'staff_attendances',
        'students',
        'student_attendances',
        'student_course_enrollments',
        'student_enrollments',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->boolean('is_active')->default(true)->index();
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->tables) as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->dropIndex(['is_active']);
                $blueprint->dropColumn('is_active');
            });
        }
    }
};
