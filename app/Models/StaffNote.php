<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class StaffNote extends ApplicationModel
{
    use HasUuids;
    protected $fillable = ['staff_id', 'note'];
    public function staff()   { return $this->belongsTo(Staff::class); }
}
