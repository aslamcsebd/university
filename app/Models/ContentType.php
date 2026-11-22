<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class ContentType extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['name','icon'];
    public function contents() { return $this->hasMany(StudyContent::class,'content_type_id'); }
}
