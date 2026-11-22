<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

class RecordStatusRegistry
{
    public static function forModel(Model $model, ?string $resource = null): ?array
    {
        foreach (config('record-status.resources', []) as $key => $definition) {
            if ($definition['model'] === $model::class && ($resource === null || $key === $resource)) {
                foreach ($definition['where'] ?? [] as $attribute => $value) {
                    if ($model->getAttribute($attribute) != $value) {
                        continue 2;
                    }
                }

                return ['resource' => $key, 'route' => $definition['route'] ?? $definition['prefix'].'.active', ...$definition];
            }
        }

        return null;
    }

    public static function usesWorkflowStatus(Model $model): bool
    {
        return in_array($model::class, config('record-status.workflow_models', []), true);
    }
}
