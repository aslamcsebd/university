<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LoginAudit extends ApplicationModel
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'email', 'status', 'ip_address', 'user_agent', 'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    protected function defaultRecordStatus(): ?string
    {
        // A login attempt must supply its actual outcome.
        return null;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
