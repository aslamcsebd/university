<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class TransportAllocation extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['route_id','person_id','person_type','stop_id','start_date','end_date','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean','start_date'=>'date','end_date'=>'date']; }
    public function route() { return $this->belongsTo(TransportRoute::class,'route_id'); }
    public function stop() { return $this->belongsTo(TransportStop::class); }
}
