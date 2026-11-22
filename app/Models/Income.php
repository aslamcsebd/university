<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Income extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['category_id','title','amount','date','reference','notes'];
    protected function casts(): array { return ['date'=>'date']; }
    public function category()  { return $this->belongsTo(IncomeCategory::class,'category_id'); }
}
