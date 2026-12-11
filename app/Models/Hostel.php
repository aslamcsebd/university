<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Hostel extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['campus_id','name','type','warden_id','description'];
    public function campus() { return $this->belongsTo(Campus::class); }
    public function rooms()  { return $this->hasMany(HostelRoom::class); }
    public function warden() { return $this->belongsTo(Staff::class, 'warden_id'); }
}
