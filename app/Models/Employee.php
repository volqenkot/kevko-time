<?php

namespace App\Models;

use App\Enums\LeaveRequestStatus;
use App\Enums\WorkLogType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'hourly_rate',
        'target_hours_month',
        'vacation_days_entitlement',
        'start_date',
    ];

    protected function casts(): array
    {
        return [
            'hourly_rate' => 'decimal:2',
            'target_hours_month' => 'decimal:2',
            'vacation_days_entitlement' => 'decimal:2',
            'start_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workLogs(): HasMany
    {
        return $this->hasMany(WorkLog::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class);
    }

    /** Summe geplanter Schichtminuten im Kalendermonat. */
    public function plannedShiftMinutesInMonth(int $year, int $month): int
    {
        return (int) $this->shifts()
            ->whereYear('work_date', $year)
            ->whereMonth('work_date', $month)
            ->get()
            ->sum(fn (Shift $shift) => $shift->plannedMinutes());
    }

    public function currentWorkLog(): ?WorkLog
    {
        return $this->workLogs()
            ->where('type', WorkLogType::Work)
            ->whereNull('end_time')
            ->latest('start_time')
            ->first();
    }

    public function remainingVacationDays(?int $year = null): float
    {
        $year ??= (int) now()->year;
        $entitlement = (float) ($this->vacation_days_entitlement ?? 25);
        $used = $this->leaveRequests()
            ->where('status', LeaveRequestStatus::Approved)
            ->get()
            ->sum(fn (LeaveRequest $r) => $r->daysInYear($year));

        return max(0, round($entitlement - $used, 2));
    }

    public function pendingLeaveRequestsCount(): int
    {
        return $this->leaveRequests()
            ->where('status', LeaveRequestStatus::Pending)
            ->count();
    }

    /** Netto-Arbeitsminuten (nur Typ Arbeit) im Kalendermonat. */
    public function netWorkMinutesInMonth(int $year, int $month): int
    {
        return (int) $this->workLogs()
            ->where('type', WorkLogType::Work)
            ->whereYear('start_time', $year)
            ->whereMonth('start_time', $month)
            ->whereNotNull('end_time')
            ->sum('net_work_minutes');
    }
}
