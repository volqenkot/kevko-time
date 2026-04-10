<?php

namespace App\Models;

use App\Enums\LeaveRequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    protected $fillable = [
        'employee_id',
        'start_date',
        'end_date',
        'status',
        'admin_comment',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'status' => LeaveRequestStatus::class,
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /** Kalendertage des Antrags, die in das Jahr fallen. */
    public function daysInYear(int $year): int
    {
        $yStart = \Carbon\CarbonImmutable::create($year, 1, 1)->startOfDay();
        $yEnd = \Carbon\CarbonImmutable::create($year, 12, 31)->startOfDay();
        $s = \Carbon\CarbonImmutable::parse($this->start_date)->startOfDay();
        $e = \Carbon\CarbonImmutable::parse($this->end_date)->startOfDay();
        $rangeStart = $s->max($yStart);
        $rangeEnd = $e->min($yEnd);
        if ($rangeStart->gt($rangeEnd)) {
            return 0;
        }

        return (int) $rangeStart->diffInDays($rangeEnd) + 1;
    }
}
