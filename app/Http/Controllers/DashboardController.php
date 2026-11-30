<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Models\User;
use App\Support\DashboardCardRegistry;
use App\Support\PermissionCatalog;
use Illuminate\Support\Facades\Route;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $definitions = config('authorization.dashboard_cards');

        $visibleCards = collect($definitions)
            ->mapWithKeys(fn ($definition, $card) => [$card => PermissionCatalog::canSeeDashboardCard($user, $card)])
            ->all();

        $groups = [];
        foreach ($definitions as $card => $definition) {
            if (empty($definition['group']) || ! ($visibleCards[$card] ?? false)) {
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

        $recentUsers = $visibleCards['recent-users']
            ? User::visibleTo($user)->latest()->orderByDesc('id')->take(5)->get(['id', 'name', 'email', 'avatar', 'is_active'])
            : collect();
        $university = $visibleCards['system-info'] ? University::current(['name', 'timezone', 'currency', 'currency_symbol']) : null;

        return view('dashboard.index', compact('groups', 'recentUsers', 'visibleCards', 'university'));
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