<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class StudentNote extends ApplicationModel
{
    use HasUuids;
    protected $fillable = ['student_id', 'note'];
    public function student() { return $this->belongsTo(Student::class); }
}
