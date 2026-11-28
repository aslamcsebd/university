<?php

// Five operational departments plus the administration area shown on login.
// Navigation grouping does not grant access; each route uses its existing permissions.
return [
    'areas' => [
        [
            'key' => 'student',
            'label' => 'Student Management',
            'icon' => 'users',
            'color' => '#818cf8',
            'groups' => [
                [
                    'label' => 'Academic',
                    'active' => ['academic.*', 'faculties.*', 'departments.*', 'programs.*', 'courses.*', 'sessions.*', 'batches.*', 'buildings.*', 'rooms.*', 'campuses.*'],
                    'items' => [
                        ['label' => 'Overview', 'route' => 'academic.index'],
                        ['label' => 'Faculties', 'route' => 'faculties.index'],
                        ['label' => 'Departments', 'route' => 'departments.index'],
                        ['label' => 'Programs', 'route' => 'programs.index'],
                        ['label' => 'Batches & Sections', 'route' => 'batches.index'],
                        ['label' => 'Courses', 'route' => 'courses.index'],
                        ['label' => 'Academic Sessions', 'route' => 'sessions.index'],
                        ['label' => 'Buildings & Rooms', 'route' => 'buildings.index'],
                        ['label' => 'Campuses', 'route' => 'campuses.index'],
                    ],
                    'icon' => 'academic-cap',
                ],
                [
                    'label' => 'Students',
                    'active' => ['students.*', 'enrollments.*', 'attendance.students.*', 'leave.*', 'alumni.*'],
                    'items' => [
                        ['label' => 'Student List', 'route' => 'students.index'],
                        ['label' => 'Enrollments', 'route' => 'enrollments.index'],
                        ['label' => 'Attendance', 'route' => 'attendance.students.index'],
                        ['label' => 'Leave Management', 'route' => 'leave.index'],
                        ['label' => 'Alumni', 'route' => 'alumni.index'],
                    ],
                    'icon' => 'users',
                ],
                [
                    'label' => 'Facilities',
                    'active' => ['hostel.*', 'transport.*'],
                    'items' => [
                        ['label' => 'Hostel List', 'route' => 'hostel.index'],
                        ['label' => 'Hostel Allocations', 'route' => 'hostel.allocations'],
                        ['label' => 'Vehicles & Routes', 'route' => 'transport.index'],
                        ['label' => 'Transport Alloc.', 'route' => 'transport.allocations'],
                    ],
                    'icon' => 'office-building',
                ],
                [
                    'label' => 'Study Materials',
                    'active' => ['study-materials.*'],
                    'items' => [
                        ['label' => 'Materials', 'route' => 'study-materials.index'],
                    ],
                    'icon' => 'book-open',
                ],
                [
                    'label' => 'Communicate',
                    'active' => ['notices.*', 'events.*'],
                    'items' => [
                        ['label' => 'Notices', 'route' => 'notices.index'],
                        ['label' => 'Events', 'route' => 'events.index'],
                    ],
                    'icon' => 'bell',
                ],
            ],
        ],
        [
            'key' => 'admission',
            'label' => 'Admission Management',
            'icon' => 'document-add',
            'color' => '#34d399',
            'groups' => [
                [
                    'label' => 'Admission',
                    'active' => ['admissions.*', 'admission.*'],
                    'items' => [
                        ['label' => 'Applications', 'route' => 'admissions.index'],
                        ['label' => 'New Registration', 'route' => 'admissions.create'],
                        ['label' => 'Transfer In/Out', 'route' => 'admissions.transfer'],
                        ['label' => 'ID Cards', 'route' => 'admissions.id-cards'],
                    ],
                    'icon' => 'document-add',
                ],
            ],
        ],
        [
            'key' => 'accounting',
            'label' => 'Accounting Management',
            'icon' => 'currency-dollar',
            'color' => '#fbbf24',
            'groups' => [
                [
                    'label' => 'Finance',
                    'active' => ['fee-types.*', 'fee-assignments.*', 'payments.*', 'scholarships.*', 'finance.*'],
                    'items' => [
                        ['label' => 'Overview', 'route' => 'finance.overview'],
                        ['label' => 'Fee Types', 'route' => 'fee-types.index'],
                        ['label' => 'Fee Assignments', 'route' => 'fee-assignments.index'],
                        ['label' => 'Payments', 'route' => 'payments.index'],
                        ['label' => 'Scholarships', 'route' => 'scholarships.index'],
                        ['label' => 'Incomes', 'route' => 'finance.incomes.index'],
                        ['label' => 'Expenses', 'route' => 'finance.expenses.index'],
                    ],
                    'icon' => 'currency-dollar',
                ],
                [
                    'label' => 'Payroll',
                    'active' => ['salary.*', 'payroll.*'],
                    'items' => [
                        ['label' => 'Salary Structures', 'route' => 'salary.index'],
                        ['label' => 'Payroll', 'route' => 'payroll.index'],
                    ],
                    'icon' => 'briefcase',
                ],
                [
                    'label' => 'Inventory',
                    'active' => ['inventory.*', 'suppliers.*'],
                    'items' => [
                        ['label' => 'Items & Stock', 'route' => 'inventory.index'],
                        ['label' => 'Suppliers', 'route' => 'suppliers.index'],
                    ],
                    'icon' => 'cube',
                ],
            ],
        ],
        [
            'key' => 'examination',
            'label' => 'Examination Management',
            'icon' => 'clipboard-check',
            'color' => '#fb7185',
            'groups' => [
                [
                    'label' => 'Timetable',
                    'active' => ['schedules.*', 'exam-schedules.*', 'timetable.*'],
                    'items' => [
                        ['label' => 'Class Schedules', 'route' => 'schedules.index'],
                        ['label' => 'Exam Schedules', 'route' => 'exam-schedules.index'],
                        ['label' => 'Timetables', 'route' => 'timetable.index'],
                    ],
                    'icon' => 'calendar',
                ],
                [
                    'label' => 'Examinations',
                    'active' => ['exam-types.*', 'mark-distributions.*', 'marks.*', 'admit-cards.*', 'results.*', 'mark-ledger.*', 'grading.*'],
                    'items' => [
                        ['label' => 'Exam Types', 'route' => 'exam-types.index'],
                        ['label' => 'Mark Distribution', 'route' => 'mark-distributions.index'],
                        ['label' => 'Mark Entry', 'route' => 'marks.index'],
                        ['label' => 'Admit Cards', 'route' => 'admit-cards.index'],
                        ['label' => 'Process Results', 'route' => 'results.index'],
                        ['label' => 'Mark Ledger', 'route' => 'mark-ledger.index'],
                        ['label' => 'Grading System', 'route' => 'grading.index'],
                    ],
                    'icon' => 'clipboard-check',
                ],
                [
                    'label' => 'Transcripts',
                    'active' => ['transcripts.*'],
                    'items' => [
                        ['label' => 'Transcripts & Certificates', 'route' => 'transcripts.index'],
                    ],
                    'icon' => 'document-text',
                ],
            ],
        ],
        [
            'key' => 'library',
            'label' => 'Library Management',
            'icon' => 'book-open',
            'color' => '#a78bfa',
            'groups' => [
                [
                    'label' => 'Library',
                    'icon' => 'book-open',
                    'active' => ['library.*'],
                    'items' => [
                        ['label' => 'Book List', 'route' => 'library.index'],
                        ['label' => 'Issue Book', 'route' => 'library.issue'],
                        ['label' => 'Book Return Due', 'route' => 'library.overdue'],
                        ['label' => 'Library Members', 'route' => 'library.members'],
                    ],
                ],
            ],
        ],
        [
            'key' => 'admin',
            'label' => 'Super Admin',
            'icon' => 'shield-check',
            'color' => '#38bdf8',
            'groups' => [
                [
                    'label' => 'Staff & HR',
                    'active' => ['staff.*', 'teachers.*', 'attendance.staff.*', 'staff-leave.*', 'designations.*', 'hr.*'],
                    'items' => [
                        ['label' => 'HR Management', 'route' => 'hr.index'],
                        ['label' => 'Staff List', 'route' => 'staff.index'],
                        ['label' => 'Teachers', 'route' => 'teachers.index'],
                        ['label' => 'Attendance', 'route' => 'attendance.staff.index'],
                        ['label' => 'Leave', 'route' => 'staff-leave.index'],
                        ['label' => 'Designations', 'route' => 'designations.index'],
                    ],
                    'icon' => 'user-group',
                ],
                [
                    'label' => 'Front Desk',
                    'active' => ['visitors.*', 'enquiries.*', 'complaints.*'],
                    'items' => [
                        ['label' => 'Visitor Log', 'route' => 'visitors.index'],
                        ['label' => 'Enquiries', 'route' => 'enquiries.index'],
                        ['label' => 'Complaints', 'route' => 'complaints.index'],
                    ],
                    'icon' => 'phone',
                ],
                [
                    'label' => 'Reports',
                    'active' => ['reports.*'],
                    'items' => [
                        ['label' => 'All Reports', 'route' => 'reports.index'],
                    ],
                    'icon' => 'chart-bar',
                ],
                [
                    'label' => 'Front Website',
                    'active' => ['frontweb.*'],
                    'items' => [
                        ['label' => 'Pages', 'route' => 'frontweb.pages.index'],
                        ['label' => 'News', 'route' => 'frontweb.news.index'],
                        ['label' => 'Sliders', 'route' => 'frontweb.sliders.index'],
                    ],
                    'icon' => 'globe',
                ],
            ],
            'links' => [
                [
                    'label' => 'Settings',
                    'route' => 'settings.general',
                    'icon' => 'cog',
                    'active' => ['settings.*'],
                ],
                [
                    'label' => 'Users',
                    'route' => 'users.index',
                    'icon' => 'users',
                    'active' => ['users.*'],
                ],
                [
                    'label' => 'Roles & Permissions',
                    'route' => 'roles.index',
                    'icon' => 'shield-check',
                    'active' => ['roles.*'],
                ],
                [
                    'label' => 'Audit Logs',
                    'route' => 'audit.index',
                    'icon' => 'clipboard-list',
                    'active' => ['audit.*'],
                ],
            ],
        ],
    ],
];
