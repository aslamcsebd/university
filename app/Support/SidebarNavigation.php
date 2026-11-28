<?php

namespace App\Support;

use App\Models\User;

class SidebarNavigation
{
    public static function visibleAreas(?User $user): array
    {
        $access = [];
        $canVisit = function (array $item) use ($user, &$access): bool {
            $route = $item['route'];

            return $access[$route] ??= PermissionCatalog::canVisit($user, $route);
        };
        $areas = [];

        foreach (config('sidebar.areas', []) as $area) {
            $groups = [];
            foreach ($area['groups'] ?? [] as $group) {
                $group['items'] = array_values(array_filter($group['items'], $canVisit));
                if ($group['items']) {
                    $groups[] = $group;
                }
            }
            $area['groups'] = $groups;
            $area['links'] = array_values(array_filter($area['links'] ?? [], $canVisit));
            if ($area['groups'] || $area['links']) {
                $areas[] = $area;
            }
        }

        return $areas;
    }
}
