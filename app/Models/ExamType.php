<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ExamType extends ApplicationModel
{
    use HasUuids;
    protected $fillable = ['semester_id', 'name', 'description'];
    public function semester()          { return $this->belongsTo(Semester::class); }
    public function markDistributions() { return $this->hasMany(MarkDistribution::class); }
}
