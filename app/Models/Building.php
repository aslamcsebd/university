<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Building extends ApplicationModel
{
    use HasUuids, LogsActivity;

    protected $fillable = ['campus_id', 'name', 'floors', 'description', 'is_active'];

    protected function casts(): array { return ['is_active' => 'boolean']; }

    public function getActivitylogOptions(): LogOptions
    { return LogOptions::defaults()->logAll()->logOnlyDirty(); }

    public function campus() { return $this->belongsTo(Campus::class); }
    public function rooms()  { return $this->hasMany(Room::class); }
}
