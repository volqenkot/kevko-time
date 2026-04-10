<?php

namespace App\Models;

use App\Enums\WorkLogType;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkLog extends Model
{
    protected $fillable = [
        'employee_id',
        'start_time',
        'end_time',
        'pause_duration_minutes',
        'pause_started_at',
        'type',
        'net_work_minutes',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'pause_started_at' => 'datetime',
            'pause_duration_minutes' => 'integer',
            'type' => WorkLogType::class,
            'net_work_minutes' => 'integer',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function isOpen(): bool
    {
        return $this->end_time === null;
    }

    public function onPause(): bool
    {
        return $this->pause_started_at !== null;
    }

    /** Total pause seconds including an active pause window. */
    public function totalPauseSeconds(CarbonInterface $now): int
    {
        $seconds = (int) ($this->pause_duration_minutes ?? 0) * 60;
        if ($this->pause_started_at) {
            $seconds += (int) $this->pause_started_at->diffInSeconds($now);
        }

        return $seconds;
    }

    /**
     * Net work seconds for this row (only meaningful when end_time is set, or live estimate when open).
     */
    public function netWorkSeconds(CarbonInterface $now): ?int
    {
        $gross = (int) $this->start_time->diffInSeconds($now);
        if ($this->end_time) {
            $gross = (int) $this->start_time->diffInSeconds($this->end_time);
        }

        $pause = $this->totalPauseSeconds($now);

        return max(0, $gross - $pause);
    }

    public function durationMinutes(CarbonInterface $now): ?int
    {
        if ($this->end_time === null) {
            return null;
        }

        return (int) floor($this->netWorkSeconds($now) / 60);
    }
}
