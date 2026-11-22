<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class ExpenseCategory extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['name','description'];
    public function expenses() { return $this->hasMany(Expense::class,'category_id'); }
}
