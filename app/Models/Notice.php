<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Notice extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['category_id','title','content','audience','published_at','expires_at','is_pinned','attachments'];
    protected function casts(): array { return ['published_at'=>'datetime','expires_at'=>'datetime','is_pinned'=>'boolean','attachments'=>'array']; }
    public function category()  { return $this->belongsTo(NoticeCategory::class,'category_id'); }
    public function isActive(): bool { return $this->published_at && $this->published_at->isPast() && (!$this->expires_at || $this->expires_at->isFuture()); }
}
