<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Book extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['category_id','title','author','publisher','isbn','edition','quantity','available','shelf_no','cover_image','description'];
    public function category() { return $this->belongsTo(BookCategory::class,'category_id'); }
    public function issues()   { return $this->hasMany(BookIssue::class); }
}
