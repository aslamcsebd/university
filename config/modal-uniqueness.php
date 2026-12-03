<?php

use App\Models\AcademicSession;
use App\Models\Campus;
use App\Models\Course;
use App\Models\Faculty;
use App\Models\HostelRoom;
use App\Models\Program;
use App\Models\Role;
use App\Models\Staff;
use App\Models\Supplier;
use App\Models\User;

// The fields here mirror unique rules on the corresponding save actions.
return [
    'faculties' => ['faculties.store', 'faculties.update', Faculty::class, [
        'name' => ['faculties', 'name'], 'short_name' => ['faculties', 'short_name'], 'code' => ['faculties', 'code'],
    ]],
    'programs' => ['programs.store', 'programs.update', Program::class, [
        'short_name' => ['programs', 'short_name'], 'code' => ['programs', 'code'],
    ]],
    'campuses' => ['campuses.store', 'campuses.update', Campus::class, ['name' => ['campuses', 'name']]],
    'courses' => ['courses.store', 'courses.update', Course::class, ['code' => ['courses', 'code']]],
    'sessions' => ['sessions.store', 'sessions.update', AcademicSession::class, ['name' => ['academic_sessions', 'name']]],
    'hostel-rooms' => ['hostel.rooms.store', 'hostel.rooms.update', HostelRoom::class, ['room_number' => ['hostel_rooms', 'room_number']]],
    'grading' => ['grading.store', null, null, ['name' => ['grading_systems', 'name']]],
    'vehicles' => ['transport.vehicles.store', null, null, ['plate_no' => ['vehicles', 'plate_no']]],
    'book-categories' => ['library.categories.store', null, null, ['name' => ['book_categories', 'name']]],
    'item-categories' => ['inventory.categories.store', null, null, ['name' => ['item_categories', 'name']]],
    'stores' => ['inventory.stores.store', null, null, ['name' => ['stores', 'name']]],
    'suppliers' => ['suppliers.store', 'suppliers.update', Supplier::class, ['name' => ['suppliers', 'name']]],
    'users' => ['users.store', 'users.update', User::class, ['email' => ['users', 'email']]],
    'staff' => ['staff.store', 'staff.update', Staff::class, [
        'employee_id' => ['staff', 'employee_id'], 'email' => ['users', 'email'],
    ]],
    'teachers' => ['teachers.store', 'teachers.update', Staff::class, [
        'employee_id' => ['staff', 'employee_id'], 'email' => ['users', 'email'],
    ]],
    'students' => ['students.store', null, null, ['email_account' => ['users', 'email']]],
    'payments' => ['payments.store', null, null, ['transaction_ref' => ['payments', 'transaction_ref']]],
    'roles' => ['roles.store', 'roles.update', Role::class, ['name' => ['roles', 'name']]],
];
