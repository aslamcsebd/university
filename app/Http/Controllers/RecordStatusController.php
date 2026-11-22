<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecordStatusController extends Controller
{
    public function update(Request $request, string $record): JsonResponse
    {
        $resource = $request->route()->defaults['status_resource'];
        $definition = config('record-status.resources.'.$resource);
        abort_unless($definition && empty($definition['route']), 404);
        $model = $definition['model']::query()->findOrFail($record);
        foreach ($definition['where'] ?? [] as $attribute => $value) {
            abort_unless($model->getAttribute($attribute) == $value, 404);
        }

        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        try {
            $model->setRecordActive((bool) $data['is_active']);
        } catch (QueryException $exception) {
            report($exception);

            return response()->json(['message' => 'Unable to save the status. Please try again.'], 500);
        }

        return response()->json(['active' => $model->isRecordActive(), 'message' => 'Status updated.']);
    }
}
