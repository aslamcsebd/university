<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Only columns introduced here are removed by rollback.
    private array $columns = [
        'academic_sessions' => ['status', 'created_by'],
        'admission_applications' => ['status', 'created_by'],
        'admission_status_history' => ['status', 'created_by', 'deleted_at'],
        'admission_statuses' => ['status', 'created_by', 'deleted_at'],
        'assignments' => ['status'],
        'batches' => ['status', 'created_by'],
        'book_categories' => ['status', 'created_by', 'deleted_at'],
        'book_issues' => ['created_by', 'deleted_at'],
        'book_requests' => ['created_by', 'deleted_at'],
        'books' => ['status', 'created_by'],
        'buildings' => ['status', 'created_by'],
        'campuses' => ['status', 'created_by'],
        'class_schedules' => ['status', 'created_by', 'deleted_at'],
        'complaint_types' => ['status', 'created_by', 'deleted_at'],
        'complaints' => ['created_by', 'deleted_at'],
        'content_types' => ['status', 'created_by', 'deleted_at'],
        'countries' => ['status', 'created_by', 'deleted_at'],
        'courses' => ['status', 'created_by'],
        'custom_field_definitions' => ['status', 'created_by', 'deleted_at'],
        'departments' => ['status', 'created_by'],
        'designations' => ['status', 'created_by', 'deleted_at'],
        'districts' => ['status', 'created_by', 'deleted_at'],
        'document_generations' => ['status', 'created_by', 'deleted_at'],
        'enquiries' => ['created_by', 'deleted_at'],
        'enquiry_sources' => ['status', 'created_by', 'deleted_at'],
        'enrollment_settings' => ['status', 'created_by', 'deleted_at'],
        'events' => ['status'],
        'exam_schedules' => ['status', 'created_by', 'deleted_at'],
        'exam_types' => ['status', 'created_by', 'deleted_at'],
        'expense_categories' => ['status', 'created_by', 'deleted_at'],
        'expenses' => ['status', 'deleted_at'],
        'faculties' => ['status', 'created_by'],
        'fee_assignments' => ['created_by', 'deleted_at'],
        'fee_types' => ['status', 'created_by', 'deleted_at'],
        'front_news' => ['status', 'created_by'],
        'grade_rules' => ['status', 'created_by', 'deleted_at'],
        'grading_systems' => ['status', 'created_by', 'deleted_at'],
        'hostel_allocations' => ['created_by', 'deleted_at'],
        'hostel_room_types' => ['status', 'created_by', 'deleted_at'],
        'hostel_rooms' => ['status', 'created_by', 'deleted_at'],
        'hostels' => ['status', 'created_by'],
        'income_categories' => ['status', 'created_by', 'deleted_at'],
        'incomes' => ['status', 'deleted_at'],
        'item_categories' => ['status', 'created_by', 'deleted_at'],
        'item_issues' => ['status', 'created_by', 'deleted_at'],
        'item_stocks' => ['status', 'created_by', 'deleted_at'],
        'items' => ['status', 'created_by', 'deleted_at'],
        'leave_applications' => ['created_by'],
        'leave_balances' => ['status', 'created_by', 'deleted_at'],
        'leave_types' => ['status', 'created_by', 'deleted_at'],
        'library_members' => ['status', 'created_by', 'deleted_at'],
        'login_audits' => ['created_by', 'deleted_at'],
        'mark_distributions' => ['status', 'created_by', 'deleted_at'],
        'notice_categories' => ['status', 'created_by', 'deleted_at'],
        'notices' => ['status'],
        'notifications' => ['status', 'created_by', 'deleted_at'],
        'payments' => ['status', 'created_by', 'deleted_at'],
        'payrolls' => ['created_by', 'deleted_at'],
        'programs' => ['status', 'created_by'],
        'room_types' => ['status', 'created_by', 'deleted_at'],
        'rooms' => ['status', 'created_by'],
        'salary_structures' => ['status', 'created_by', 'deleted_at'],
        'scholarship_applications' => ['created_by', 'deleted_at'],
        'scholarships' => ['status', 'created_by', 'deleted_at'],
        'sections' => ['status', 'created_by'],
        'semesters' => ['status', 'created_by'],
        'session_courses' => ['status', 'created_by', 'deleted_at'],
        'settings' => ['status', 'created_by', 'deleted_at'],
        'sliders' => ['status', 'created_by', 'deleted_at'],
        'staff' => ['status', 'created_by'],
        'staff_attendances' => ['created_by', 'deleted_at'],
        'staff_notes' => ['status', 'deleted_at'],
        'states' => ['status', 'created_by', 'deleted_at'],
        'stores' => ['status', 'created_by', 'deleted_at'],
        'student_attendances' => ['created_by', 'deleted_at'],
        'student_course_enrollments' => ['created_by', 'deleted_at'],
        'student_enrollments' => ['created_by', 'deleted_at'],
        'student_marks' => ['status', 'created_by', 'deleted_at'],
        'student_notes' => ['status', 'deleted_at'],
        'student_results' => ['status', 'created_by', 'deleted_at'],
        'student_semester_summaries' => ['status', 'created_by', 'deleted_at'],
        'student_status_history' => ['status', 'created_by', 'deleted_at'],
        'students' => ['created_by'],
        'study_contents' => ['status', 'created_by'],
        'subjects' => ['status', 'created_by', 'deleted_at'],
        'suppliers' => ['status', 'created_by', 'deleted_at'],
        'tax_settings' => ['status', 'created_by', 'deleted_at'],
        'transport_allocations' => ['status', 'created_by', 'deleted_at'],
        'transport_routes' => ['status', 'created_by', 'deleted_at'],
        'transport_stops' => ['status', 'created_by', 'deleted_at'],
        'universities' => ['status', 'created_by', 'deleted_at'],
        'users' => ['status'],
        'vehicles' => ['status', 'created_by'],
        'visit_purposes' => ['status', 'created_by', 'deleted_at'],
        'visitor_logs' => ['status', 'created_by', 'deleted_at'],
        'work_shifts' => ['status', 'created_by', 'deleted_at'],
    ];

    public function up(): void
    {
        foreach ($this->columns as $table => $columns) {
            Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                if (in_array('status', $columns, true)) {
                    $blueprint->string('status', 30)->default('active')->index();
                }
                if (in_array('created_by', $columns, true)) {
                    $blueprint->foreignId('created_by')->nullable()->index()->constrained('users')->nullOnDelete();
                }
                if (in_array('deleted_at', $columns, true)) {
                    $blueprint->softDeletes();
                }
            });

            // Preserve the active/inactive state of existing records.
            if (in_array('status', $columns, true) && Schema::hasColumn($table, 'is_active')) {
                DB::table($table)->where('is_active', false)->update(['status' => 'inactive']);
            }
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->columns, true) as $table => $columns) {
            Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                if (in_array('created_by', $columns, true)) {
                    $blueprint->dropIndex(['created_by']);
                    $blueprint->dropConstrainedForeignId('created_by');
                }
                if (in_array('status', $columns, true)) {
                    $blueprint->dropIndex(['status']);
                    $blueprint->dropColumn('status');
                }
                if (in_array('deleted_at', $columns, true)) {
                    $blueprint->dropSoftDeletes();
                }
            });
        }
    }
};
