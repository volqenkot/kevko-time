<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shift extends Model
{
    protected $fillable = [
        'employee_id',
        'work_date',
        'starts_at',
        'ends_at',
        'break_minutes',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'break_minutes' => 'integer',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function plannedMinutes(): int
    {
        $gross = (int) $this->starts_at->diffInMinutes($this->ends_at);

        return max(0, $gross - (int) $this->break_minutes);
    }
}
