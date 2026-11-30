<?php

namespace App\Support;

use App\Models\AcademicSession;
use App\Models\AdmissionApplication;
use App\Models\Batch;
use App\Models\Book;
use App\Models\BookIssue;
use App\Models\Building;
use App\Models\Campus;
use App\Models\ClassSchedule;
use App\Models\Complaint;
use App\Models\Course;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Enquiry;
use App\Models\Event;
use App\Models\ExamSchedule;
use App\Models\ExamType;
use App\Models\Expense;
use App\Models\Faculty;
use App\Models\FeeAssignment;
use App\Models\FeeType;
use App\Models\FrontNews;
use App\Models\GradingSystem;
use App\Models\Hostel;
use App\Models\HostelAllocation;
use App\Models\HostelRoom;
use App\Models\Income;
use App\Models\Item;
use App\Models\LeaveApplication;
use App\Models\LibraryMember;
use App\Models\LoginAudit;
use App\Models\MarkDistribution;
use App\Models\Notice;
use App\Models\Payment;
use App\Models\Payroll;
use App\Models\Program;
use App\Models\Role;
use App\Models\Room;
use App\Models\SalaryStructure;
use App\Models\ScholarshipApplication;
use App\Models\Semester;
use App\Models\Slider;
use App\Models\Staff;
use App\Models\StaffAttendance;
use App\Models\Store;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentEnrollment;
use App\Models\StudentMark;
use App\Models\StudentResult;
use App\Models\StudyContent;
use App\Models\Supplier;
use App\Models\TransportAllocation;
use App\Models\TransportRoute;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VisitorLog;
use Illuminate\Support\Facades\Auth;

class DashboardCardRegistry
{
    /**
     * Logical department/group order (matches the sidebar).
     */
    public const GROUP_ORDER = [
        'Academic', 'Students', 'Hostel', 'Transport', 'Study Materials',
        'Communication', 'Admissions', 'Accounting', 'Finance', 'HR & Payroll',
        'Inventory', 'Examinations', 'Library', 'Front Desk', 'Front Website', 'Administration',
    ];

    /**
     * Serial card order (matches the sidebar item order).
     */
    public const CARD_ORDER = [
        'faculties', 'departments', 'programs', 'batches', 'courses', 'sessions',
        'buildings', 'rooms', 'campuses',
        'students', 'enrollments', 'student-attendance',
        'hostels', 'hostel-rooms', 'hostel-allocations',
        'vehicles', 'routes', 'allocations',
        'study-materials',
        'notices', 'events',
        'applications', 'admissions',
        'fee-types', 'fee-assignments',
        'payments', 'scholarships', 'incomes', 'expenses',
        'staff', 'salary', 'payrolls', 'staff-attendance', 'leaves', 'designations',
        'items', 'stores', 'suppliers',
        'schedules', 'exams', 'exam-types', 'mark-distributions', 'marks', 'results', 'grading',
        'books', 'library-issue', 'library-overdue', 'library-members',
        'visitors', 'enquiries', 'complaints',
        'frontweb-news', 'frontweb-sliders',
        'users', 'roles', 'audit',
    ];

    /**
     * Route name a card should link to (list page).
     */
    public static function route(string $card): ?string
    {
        return match ($card) {
            'students' => 'students.index',
            'staff' => 'staff.index',
            'admissions', 'applications' => 'admissions.index',
            'payments' => 'payments.index',
            'faculties' => 'faculties.index',
            'departments' => 'departments.index',
            'programs' => 'programs.index',
            'courses' => 'courses.index',
            'sessions' => 'sessions.index',
            'semesters' => 'semesters.index',
            'buildings', 'rooms' => 'buildings.index',
            'batches' => 'batches.index',
            'campuses' => 'campuses.index',
            'enrollments' => 'enrollments.index',
            'student-attendance' => 'attendance.students.index',
            'hostel-allocations' => 'hostel.allocations',
            'study-materials' => 'study-materials.index',
            'fee-types' => 'fee-types.index',
            'fee-assignments' => 'fee-assignments.index',
            'salary' => 'salary.index',
            'schedules' => 'schedules.index',
            'exam-types' => 'exam-types.index',
            'mark-distributions' => 'mark-distributions.index',
            'marks' => 'marks.index',
            'grading' => 'grading.index',
            'exams' => 'exam-schedules.index',
            'results' => 'results.index',
            'library-issue' => 'library.issue',
            'library-overdue' => 'library.overdue',
            'library-members' => 'library.members',
            'books' => 'library.index',
            'staff-attendance' => 'attendance.staff.index',
            'designations' => 'designations.index',
            'payrolls' => 'payroll.index',
            'leaves' => 'staff-leave.index',
            'hostels', 'hostel-rooms' => 'hostel.index',
            'vehicles', 'routes' => 'transport.index',
            'allocations' => 'transport.allocations',
            'items', 'stores' => 'inventory.index',
            'suppliers' => 'suppliers.index',
            'incomes' => 'finance.incomes.index',
            'expenses' => 'finance.expenses.index',
            'scholarships' => 'scholarships.index',
            'visitors' => 'visitors.index',
            'enquiries' => 'enquiries.index',
            'complaints' => 'complaints.index',
            'notices' => 'notices.index',
            'events' => 'events.index',
            'frontweb-news' => 'frontweb.news.index',
            'frontweb-sliders' => 'frontweb.sliders.index',
            'users' => 'users.index',
            'roles' => 'roles.index',
            'audit' => 'audit.index',
            default => null,
        };
    }

    /**
     * Resolve a single card value by key. Only called for cards the user may see.
     */
    public static function value(string $card): ?int
    {
        $user = Auth::user();

        return match ($card) {
            'students' => Student::count(),
            'staff' => Staff::count(),
            'admissions' => AdmissionApplication::whereNull('reviewed_at')->count(),
            'applications' => AdmissionApplication::count(),
            'payments' => Payment::whereDate('paid_at', today())->count(),
            'faculties' => Faculty::count(),
            'departments' => Department::count(),
            'programs' => Program::count(),
            'courses' => Course::count(),
            'sessions' => AcademicSession::count(),
            'semesters' => Semester::count(),
            'buildings' => Building::count(),
            'rooms' => Room::count(),
            'batches' => Batch::count(),
            'campuses' => Campus::count(),
            'enrollments' => StudentEnrollment::count(),
            'student-attendance' => StudentAttendance::count(),
            'hostel-allocations' => HostelAllocation::count(),
            'study-materials' => StudyContent::count(),
            'fee-types' => FeeType::count(),
            'fee-assignments' => FeeAssignment::count(),
            'salary' => SalaryStructure::count(),
            'schedules' => ClassSchedule::count(),
            'exam-types' => ExamType::count(),
            'mark-distributions' => MarkDistribution::count(),
            'marks' => StudentMark::count(),
            'grading' => GradingSystem::count(),
            'library-issue' => BookIssue::count(),
            'library-overdue' => BookIssue::count(),
            'staff-attendance' => StaffAttendance::count(),
            'designations' => Designation::count(),
            'frontweb-news' => FrontNews::count(),
            'frontweb-sliders' => Slider::count(),
            'audit' => LoginAudit::count(),
            'exams' => ExamSchedule::count(),
            'results' => StudentResult::count(),
            'payrolls' => Payroll::count(),
            'leaves' => LeaveApplication::count(),
            'hostels' => Hostel::count(),
            'hostel-rooms' => HostelRoom::count(),
            'vehicles' => Vehicle::count(),
            'routes' => TransportRoute::count(),
            'allocations' => TransportAllocation::count(),
            'books' => Book::count(),
            'library-members' => LibraryMember::count(),
            'items' => Item::count(),
            'stores' => Store::count(),
            'suppliers' => Supplier::count(),
            'expenses' => Expense::count(),
            'incomes' => Income::count(),
            'scholarships' => ScholarshipApplication::count(),
            'visitors' => VisitorLog::count(),
            'enquiries' => Enquiry::count(),
            'complaints' => Complaint::count(),
            'notices' => Notice::count(),
            'events' => Event::count(),
            'users' => $user && $user->can('view.users') ? User::visibleTo($user)->count() : null,
            'roles' => $user && $user->can('view.roles') ? Role::visibleTo($user)->count() : null,
            default => null,
        };
    }
}