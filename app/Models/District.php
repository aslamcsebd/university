<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class District extends ApplicationModel
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = ['state_id', 'name'];

    public function state()
    {
        return $this->belongsTo(State::class);
    }
}
