<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class VisitPurpose extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['name'];
    public function visitors() { return $this->hasMany(VisitorLog::class,'purpose_id'); }
}
