<?php

namespace App\Http\Controllers;

use App\Support\DashboardCardRegistry;
use App\Support\PermissionCatalog;
use Illuminate\Support\Facades\Route;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $definitions = config('authorization.dashboard_cards');

        $groups = [];
        foreach ($definitions as $card => $definition) {
            if (empty($definition['group']) || ! PermissionCatalog::canSeeDashboardCard($user, $card)) {
                continue;
            }
            $value = DashboardCardRegistry::value($card);
            if ($value === null) {
                continue;
            }
            $route = DashboardCardRegistry::route($card);
            $groups[$definition['group']][] = [
                'key' => $card,
                'label' => $definition['label'],
                'value' => $value,
                'icon' => $definition['icon'] ?? null,
                'tone' => $definition['tone'] ?? null,
                'href' => $route && Route::has($route) ? route($route) : null,
            ];
        }

        // Order groups logically (sidebar order) and cards serially within each group.
        uksort($groups, fn ($a, $b) => self::groupRank($a) <=> self::groupRank($b));
        foreach ($groups as $group => $cards) {
            usort($cards, fn ($a, $b) => self::cardRank($a['key']) <=> self::cardRank($b['key']));
            $groups[$group] = $cards;
        }

        return view('dashboard.index', compact('groups'));
    }

    private static function groupRank(string $group): int
    {
        $order = DashboardCardRegistry::GROUP_ORDER;
        $index = array_search($group, $order, true);

        return $index === false ? count($order) : $index;
    }

    private static function cardRank(string $card): int
    {
        $order = DashboardCardRegistry::CARD_ORDER;
        $index = array_search($card, $order, true);

        return $index === false ? count($order) : $index;
    }
}
