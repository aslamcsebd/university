<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class StudyContent extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['session_course_id','content_type_id','title','description','file_path','file_size','uploaded_by','is_published'];
    protected function casts(): array { return ['is_published'=>'boolean']; }
    public function sessionCourse() { return $this->belongsTo(SessionCourse::class); }
    public function contentType()   { return $this->belongsTo(ContentType::class,'content_type_id'); }
    public function uploader()      { return $this->belongsTo(User::class,'uploaded_by'); }
}
