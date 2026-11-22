<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnrollmentSetting extends ApplicationModel
{
    use HasUuids;

    protected $fillable = [
        'semester_id', 'enrollment_start', 'enrollment_end', 'withdrawal_deadline',
        'max_courses_per_semester', 'block_on_fees_due',
    ];

    protected function casts(): array
    {
        return [
            'enrollment_start' => 'date',
            'enrollment_end' => 'date',
            'withdrawal_deadline' => 'date',
            'max_courses_per_semester' => 'integer',
            'block_on_fees_due' => 'boolean',
        ];
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }
}
