<?php

namespace App\Support;

use App\Models\User;

class StudentPortalNavigation
{
    public const PAGES = [
        'student-portal' => ['label' => 'My profile', 'icon' => 'identification'],
        'student-portal.courses' => ['label' => 'Courses', 'icon' => 'academic-cap'],
        'student-portal.schedule' => ['label' => 'Schedule', 'icon' => 'calendar'],
        'student-portal.attendance' => ['label' => 'Attendance', 'icon' => 'clipboard-check'],
        'student-portal.results' => ['label' => 'Results', 'icon' => 'chart-bar'],
        'student-portal.fees' => ['label' => 'Fees', 'icon' => 'currency-dollar'],
        'student-portal.resources' => ['label' => 'Study resources', 'icon' => 'book-open'],
        'student-portal.services' => ['label' => 'Student services', 'icon' => 'library'],
        'student-portal.notices' => ['label' => 'Notices', 'icon' => 'bell'],
    ];

    public static function homeFor(User $user): ?string
    {
        if ($user->hasRole('student')) {
            foreach (array_keys(self::PAGES) as $route) {
                if (PermissionCatalog::canVisit($user, $route)) {
                    return $route;
                }
            }
        }

        return null;
    }
}
