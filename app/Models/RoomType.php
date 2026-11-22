<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class RoomType extends ApplicationModel
{
    use HasUuids;
    protected $fillable = ['name'];
    public function rooms() { return $this->hasMany(Room::class); }
}
