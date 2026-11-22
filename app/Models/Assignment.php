<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Assignment extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['session_course_id','title','description','due_date','max_marks','attachment_path','is_published'];
    protected function casts(): array { return ['due_date'=>'date','is_published'=>'boolean']; }
    public function sessionCourse() { return $this->belongsTo(SessionCourse::class); }
}
