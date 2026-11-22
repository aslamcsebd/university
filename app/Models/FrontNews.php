<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class FrontNews extends ApplicationModel {
    use HasUuids;
    protected $table = 'front_news';
    protected $fillable = ['title','slug','body','thumbnail','published_at','author_id','is_published'];
    protected function casts(): array { return ['published_at'=>'datetime','is_published'=>'boolean']; }
    public function author() { return $this->belongsTo(User::class,'author_id'); }
}
