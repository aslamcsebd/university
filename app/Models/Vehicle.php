<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Vehicle extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['plate_no','type','capacity','model','year','driver_id','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean']; }
    public function routes() { return $this->hasMany(TransportRoute::class); }
}
