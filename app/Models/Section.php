<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Section extends ApplicationModel
{
    use HasUuids;

    protected $fillable = ['batch_id', 'semester_id', 'name', 'capacity'];

    public function batch()    { return $this->belongsTo(Batch::class); }
    public function semester() { return $this->belongsTo(Semester::class); }
}
