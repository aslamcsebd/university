<?php

namespace App\Models\Concerns;

use App\Support\RecordStatusRegistry;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;

trait HasRecordLifecycle
{
    use RecordsCreator, SoftDeletes;

    public function initializeHasRecordLifecycle(): void
    {
        $this->attributes = array_merge([
            'created_by' => null,
            'deleted_at' => null,
        ], $this->attributes);
        if ($this->defaultRecordStatus() !== null && ! array_key_exists('status', $this->attributes)) {
            $this->attributes['status'] = $this->defaultRecordStatus();
        }
        if (RecordStatusRegistry::usesWorkflowStatus($this)) {
            $this->attributes['is_active'] ??= true;
            $this->mergeCasts(['is_active' => 'boolean']);
        }

        // These fields belong to the model, never to submitted form data.
        $this->fillable = array_values(array_diff($this->fillable, ['created_by', 'deleted_at']));
        if (! in_array('status', $this->fillable, true)) {
            $this->fillable[] = 'status';
        }
    }

    protected function defaultRecordStatus(): ?string
    {
        return 'active';
    }

    public function isRecordActive(): bool
    {
        return RecordStatusRegistry::usesWorkflowStatus($this) ? (bool) $this->is_active : $this->status === 'active';
    }

    public function setRecordActive(bool $active): void
    {
        $this->getConnection()->transaction(function () use ($active) {
            if (RecordStatusRegistry::usesWorkflowStatus($this)) {
                $this->is_active = $active;
            } else {
                $this->status = $active ? 'active' : 'inactive';
            }
            $this->save();
        });
    }

    public static function bootHasRecordLifecycle(): void
    {
        static::creating(function ($model) {
            $model->deleted_at = null;
        });

        static::saving(function ($model) {
            if (RecordStatusRegistry::usesWorkflowStatus($model)) {
                return;
            }
            if (! in_array($model->status, ['active', 'inactive'], true)) {
                throw ValidationException::withMessages(['status' => 'Status must be active or inactive.']);
            }
            // Keep existing active/inactive form controls consistent with status.
            if (in_array('is_active', $model->getFillable(), true)) {
                if (! $model->exists) {
                    $active = ($model->is_active ?? true) && $model->status === 'active';
                    $model->is_active = $active;
                    $model->status = $active ? 'active' : 'inactive';
                } elseif ($model->isDirty('is_active')) {
                    $model->status = $model->is_active ? 'active' : 'inactive';
                } elseif ($model->isDirty('status')) {
                    $model->is_active = $model->status === 'active';
                }
            }
        });
    }
}
