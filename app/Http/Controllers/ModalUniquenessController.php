<?php

namespace App\Http\Controllers;

use App\Models\Hostel;
use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ModalUniquenessController extends Controller
{
    public function __invoke(Request $request, string $form): JsonResponse
    {
        $definition = config('modal-uniqueness')[$form] ?? null;
        abort_unless($definition, 404);

        [$store, $update, $model, $fields] = $definition;
        $editing = $request->filled('record');
        $route = $editing ? $update : $store;
        abort_unless($route && PermissionCatalog::canVisit($request->user(), $route), 403);

        $data = $request->validate([
            'field' => ['required', 'string', 'max:40'],
            'value' => ['required', 'string', 'max:500'],
            'record' => ['nullable', $model === User::class ? 'integer' : 'uuid'],
            'parent' => [$form === 'hostel-rooms' ? 'required' : 'nullable', 'uuid'],
        ]);
        $field = $fields[$data['field']] ?? null;
        abort_unless($field, 404);

        [$table, $column] = $field;
        $query = DB::table($table)->where($column, $data['value']);
        $records = $model ? $model::query() : null;

        if ($form === 'hostel-rooms') {
            $hostel = Hostel::findOrFail($data['parent']);
            $records->where('hostel_id', $hostel->id);
            $query->where('hostel_id', $hostel->id)->whereNull('deleted_at');
        }
        if ($editing) {
            abort_if(in_array($form, ['staff', 'teachers'], true) && $data['field'] === 'email', 404);
            $record = $records->findOrFail($data['record']);
            if ($record instanceof User) {
                Gate::authorize('update', $record);
            }
            $query->where($record->getKeyName(), '!=', $record->getKey());
        }

        return response()->json(['duplicate' => $query->exists()])->header('Cache-Control', 'no-store');
    }
}
