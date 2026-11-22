<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Campus extends ApplicationModel
{
    use HasUuids, LogsActivity;

    protected $fillable = ['university_id', 'name', 'address', 'phone', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty();
    }

    public function university() { return $this->belongsTo(University::class); }
    public function buildings()  { return $this->hasMany(Building::class); }
}
