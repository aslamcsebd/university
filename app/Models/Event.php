<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Event extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['title','description','start_at','end_at','location','audience','is_published'];
    protected function casts(): array { return ['start_at'=>'datetime','end_at'=>'datetime','is_published'=>'boolean']; }
}
