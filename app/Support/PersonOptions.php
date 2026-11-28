<?php

namespace App\Support;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PersonOptions
{
    private const LIMIT = 30;

    public static function initial(Builder $people, mixed $selected = null, bool $includeStatus = false): Collection
    {
        if (is_string($selected) && $selected !== '') {
            $people->orderByRaw('case when id = ? then 0 else 1 end', [$selected]);
        }

        return self::options($people, $includeStatus);
    }

    public static function search(Request $request, Builder $people, string $action, bool $includeStatus = false): JsonResponse
    {
        abort_unless(PermissionCatalog::canVisit($request->user(), $action), 403);
        $search = trim($request->validate(['q' => 'nullable|string|max:100'])['q'] ?? '');
        if ($search !== '') {
            $code = $people->getModel() instanceof Staff ? 'employee_id' : 'student_id';
            $pattern = '%'.$search.'%';
            $people->where(function (Builder $query) use ($code, $pattern, $search) {
                $query->whereLike($code, $pattern)->orWhere(function (Builder $names) use ($search) {
                    foreach (preg_split('/\s+/', $search) as $word) {
                        $names->where(fn (Builder $name) => $name->whereLike('first_name', '%'.$word.'%')
                            ->orWhereLike('last_name', '%'.$word.'%'));
                    }
                });
            })
                ->orderByRaw('case when lower('.$code.') = lower(?) then 0 else 1 end', [$search]);
        }

        return response()->json(self::options($people, $includeStatus))->header('Cache-Control', 'private, no-store');
    }

    private static function options(Builder $people, bool $includeStatus): Collection
    {
        $code = $people->getModel() instanceof Staff ? 'employee_id' : 'student_id';

        return $people->orderBy('first_name')->orderBy('last_name')->orderBy('id')->limit(self::LIMIT)
            ->get(['id', $code, 'first_name', 'last_name', 'status'])
            ->map(fn ($person) => [
                'id' => $person->id,
                'label' => $person->full_name.($includeStatus ? ' · '.ucfirst($person->status) : ''),
                'code' => $person->{$code},
            ]);
    }
}
