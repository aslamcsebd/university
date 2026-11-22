<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class StudentAttendance extends ApplicationModel
{
    use HasUuids;

    protected $attributes = ['status' => 'absent'];
    protected $fillable = ['student_id', 'session_course_id', 'date', 'status', 'marked_by'];
    protected function casts(): array { return ['date' => 'date']; }
    public function student()       { return $this->belongsTo(Student::class); }
    public function sessionCourse() { return $this->belongsTo(SessionCourse::class); }
    public function markedBy()      { return $this->belongsTo(User::class, 'marked_by'); }
}
