<?php

namespace App\Http\Controllers;

use App\Support\PagePermissionRegistry;
use App\Support\PermissionCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ManualController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $catalog = app(PagePermissionRegistry::class)->catalog();
        $pages = $catalog['pages'];
        $routes = $catalog['routes'];

        $prefixes = [];
        foreach ($pages as $key => $page) {
            foreach ($page['prefixes'] ?? [$key] as $prefix) {
                $prefixes[$prefix] ??= $key;
            }
        }

        $accessible = [];
        foreach ($routes as $name => $required) {
            $pagePrefix = $name;
            while (! isset($prefixes[$pagePrefix]) && ($separator = strrpos($pagePrefix, '.')) !== false) {
                $pagePrefix = substr($pagePrefix, 0, $separator);
            }
            if (! isset($prefixes[$pagePrefix])) {
                continue;
            }
            $suffix = Str::afterLast($name, '.');
            if ($suffix !== 'index' && $name !== $pagePrefix) {
                continue;
            }
            if (PermissionCatalog::canVisit($user, $name)) {
                $accessible[$prefixes[$pagePrefix]] = true;
            }
        }

        $categories = config('authorization.categories', []);
        $grouped = [];
        foreach ($pages as $key => $page) {
            $category = $page['category'];
            $grouped[$category][] = [
                'key' => $key,
                'label' => $page['label'],
                'allowed' => isset($accessible[$key]),
            ];
        }

        $roadmap = $this->roadmap($pages);

        return view('manual.index', [
            'user' => $user,
            'categories' => $categories,
            'grouped' => $grouped,
            'accessibleCount' => count($accessible),
            'totalPages' => count($pages),
            'roleNames' => $user->getRoleNames(),
            'roadmap' => $roadmap,
        ]);
    }

    /**
     * Ordered, dependency-aware setup sequence that touches every registered page
     * exactly once, so an empty system can be filled part by part.
     */
    private function roadmap(array $pages): array
    {
        $phases = [
            ['title' => 'Sign in & Dashboard', 'role' => 'Super Admin', 'items' => [
                'dashboard-cards' => 'Open the dashboard and confirm the overview cards load.',
            ]],
            ['title' => 'University structure', 'role' => 'Super Admin', 'items' => [
                'campuses' => 'Create campuses first (top of the structure).',
                'buildings' => 'Add buildings under each campus.',
                'rooms' => 'Add rooms inside buildings.',
                'faculties' => 'Create faculties.',
                'departments' => 'Create departments under faculties.',
                'programs' => 'Create programs (degrees) under departments.',
                'sessions' => 'Create the academic session (year).',
                'batches' => 'Create batches and sections for the session.',
                'courses' => 'Create courses and their subjects.',
            ]],
            ['title' => 'Access control', 'role' => 'Super Admin', 'items' => [
                'roles' => 'Create roles (Admin, Manager, Teacher, Student, custom).',
                'permissions' => 'Review the permission catalog.',
                'permission-categories' => 'Group permissions by category if needed.',
                'users' => 'Create users and assign roles / direct grants.',
                'audit' => 'Verify audit logs record the setup actions.',
            ]],
            ['title' => 'Settings', 'role' => 'Super Admin', 'items' => [
                'settings' => 'Fill university profile (name, logo, tagline).',
                'settings-states' => 'Add states / provinces.',
                'settings-districts' => 'Add districts / cities under states.',
                'settings-online-application' => 'Configure the online admission form.',
                'settings-student-panel' => 'Configure the student portal behaviour.',
                'settings-mail' => 'Configure outgoing mail.',
                'settings-sms' => 'Configure SMS gateway.',
                'settings-payment' => 'Configure payment gateways.',
            ]],
            ['title' => 'Admissions', 'role' => 'Admission Manager', 'items' => [
                'admission-statuses' => 'Define admission statuses (New, Review, Approved...).',
                'admissions' => 'Create admission applications.',
                'admissions-transfer' => 'Record transfer in / out cases.',
                'admissions-id-cards' => 'Generate ID cards for admitted students.',
            ]],
            ['title' => 'Students', 'role' => 'Student Manager', 'items' => [
                'students' => 'Create student records (from approved admissions).',
                'enrollments' => 'Enroll students into programs / batches.',
                'leave' => 'Approve or reject student leave requests.',
                'student-attendance' => 'Mark and review student attendance.',
            ]],
            ['title' => 'Staff & HR', 'role' => 'HR Manager', 'items' => [
                'staff' => 'Create staff records.',
                'teachers' => 'Create teacher profiles linked to staff.',
                'designations' => 'Define job designations.',
                'shifts' => 'Define work shifts.',
                'leave-types' => 'Define leave types.',
                'staff-leave' => 'Approve or reject staff leave.',
                'staff-attendance' => 'Mark and review staff attendance.',
            ]],
            ['title' => 'Payroll', 'role' => 'HR / Accounts', 'items' => [
                'salary' => 'Define salary structures for designations.',
                'payroll' => 'Generate, approve and pay monthly payroll.',
            ]],
            ['title' => 'Academic delivery', 'role' => 'Teacher', 'items' => [
                'schedules' => 'Build the class timetable.',
                'study-materials' => 'Upload materials and assignments.',
            ]],
            ['title' => 'Examinations & results', 'role' => 'Examination Manager', 'items' => [
                'exam-types' => 'Define exam types.',
                'exam-schedules' => 'Create exam schedules and publish.',
                'mark-distributions' => 'Define mark distributions.',
                'marks' => 'Enter student marks.',
                'grading' => 'Configure grading systems and rules.',
                'admit-cards' => 'Generate exam admit cards.',
                'mark-ledger' => 'Review the mark ledger.',
                'results' => 'Process and publish results.',
                'transcripts' => 'Generate transcripts.',
            ]],
            ['title' => 'Fees & payments', 'role' => 'Accounting Manager', 'items' => [
                'fee-types' => 'Define fee types.',
                'fee-assignments' => 'Assign fees to students / batches.',
                'payments' => 'Collect and record payments.',
                'scholarships' => 'Create scholarship schemes.',
                'scholarship-applications' => 'Review and approve applications.',
            ]],
            ['title' => 'Finance', 'role' => 'Accounting Manager', 'items' => [
                'finance' => 'Open the finance overview.',
                'finance-incomes' => 'Record income and income categories.',
                'finance-expenses' => 'Record expenses and expense categories.',
            ]],
            ['title' => 'Hostel', 'role' => 'Hostel Warden', 'items' => [
                'hostel' => 'Create hostels.',
                'hostel-rooms' => 'Add hostel rooms and room types.',
                'hostel-allocations' => 'Allocate and vacate rooms.',
            ]],
            ['title' => 'Transport', 'role' => 'Transport Officer', 'items' => [
                'transport' => 'Create routes and vehicles.',
                'transport-allocations' => 'Allocate and deallocate students.',
            ]],
            ['title' => 'Library', 'role' => 'Library Manager', 'items' => [
                'library' => 'Add books and categories.',
                'library-members' => 'Register library members.',
                'library-issue' => 'Issue and return books.',
                'library-overdue' => 'Review overdue books.',
            ]],
            ['title' => 'Inventory', 'role' => 'Store Keeper', 'items' => [
                'inventory' => 'Create items, stores and stock.',
                'suppliers' => 'Add suppliers.',
            ]],
            ['title' => 'Front desk', 'role' => 'Front Desk Officer', 'items' => [
                'visitors' => 'Log visitors and check out.',
                'enquiries' => 'Record enquiries and sources.',
                'complaints' => 'Log and resolve complaints.',
            ]],
            ['title' => 'Communication', 'role' => 'Communication Officer', 'items' => [
                'notices' => 'Publish notices.',
                'events' => 'Create events.',
            ]],
            ['title' => 'Reports', 'role' => 'Managers', 'items' => [
                'reports' => 'Open the reports overview.',
                'reports-students' => 'Run the student report.',
                'reports-fees' => 'Run the fee report.',
                'reports-finance' => 'Run the finance report.',
                'reports-library' => 'Run the library report.',
                'reports-salary' => 'Run the salary report.',
            ]],
            ['title' => 'Website content', 'role' => 'Content Manager', 'items' => [
                'frontweb-pages' => 'Create website pages.',
                'frontweb-news' => 'Publish news.',
                'frontweb-sliders' => 'Manage homepage sliders.',
            ]],
            ['title' => 'Student portal', 'role' => 'Student', 'items' => [
                'student-portal' => 'Student signs in to the portal.',
                'student-portal-courses' => 'View enrolled courses.',
                'student-portal-schedule' => 'View the class schedule.',
                'student-portal-attendance' => 'View attendance.',
                'student-portal-results' => 'View results.',
                'student-portal-fees' => 'View and pay fees.',
                'student-portal-resources' => 'Download study resources.',
                'student-portal-services' => 'Use student services.',
                'student-portal-notices' => 'Read student notices.',
            ]],
        ];

        $used = [];
        $ordered = [];
        foreach ($phases as $index => $phase) {
            $items = [];
            foreach ($phase['items'] as $key => $description) {
                if (! isset($pages[$key])) {
                    continue;
                }
                $used[$key] = true;
                $items[] = ['key' => $key, 'label' => $pages[$key]['label'], 'description' => $description];
            }
            if ($items) {
                $ordered[] = [
                    'step' => count($ordered) + 1,
                    'title' => $phase['title'],
                    'role' => $phase['role'],
                    'items' => $items,
                ];
            }
        }

        // Safety net: append any page not covered above so the roadmap always
        // touches every registered page exactly once.
        $remaining = [];
        foreach ($pages as $key => $page) {
            if (! isset($used[$key])) {
                $remaining[] = ['key' => $key, 'label' => $page['label'], 'description' => 'Complete this page as part of the setup.'];
            }
        }
        if ($remaining) {
            $ordered[] = [
                'step' => count($ordered) + 1,
                'title' => 'Additional pages',
                'role' => 'Super Admin',
                'items' => $remaining,
            ];
        }

        return $ordered;
    }
}