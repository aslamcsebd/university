<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class ItemCategory extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['name','description'];
    public function items() { return $this->hasMany(Item::class,'category_id'); }
}
