<?php

namespace App\Services;

use App\Enums\WorkLogType;
use App\Models\Employee;
use App\Models\WorkLog;
use Illuminate\Support\Facades\DB;

class TimeTrackingService
{
    public function clockIn(Employee $employee): WorkLog
    {
        if ($employee->currentWorkLog() !== null) {
            throw new \RuntimeException('Bereits eingestochen.');
        }

        return $employee->workLogs()->create([
            'start_time' => now(),
            'end_time' => null,
            'pause_duration_minutes' => 0,
            'pause_started_at' => null,
            'type' => WorkLogType::Work,
        ]);
    }

    public function clockOut(WorkLog $log): void
    {
        if ($log->end_time !== null) {
            throw new \RuntimeException('Bereits ausgestochen.');
        }

        DB::transaction(function () use ($log): void {
            if ($log->pause_started_at) {
                $this->finalizeActivePause($log);
            }
            $log->refresh();
            $log->end_time = now();
            $log->net_work_minutes = (int) floor($log->netWorkSeconds(now()) / 60);
            $log->save();
        });
    }

    public function startPause(WorkLog $log): void
    {
        if ($log->end_time !== null) {
            throw new \RuntimeException('Keine laufende Schicht.');
        }
        if ($log->pause_started_at !== null) {
            throw new \RuntimeException('Pause ist bereits aktiv.');
        }

        $log->pause_started_at = now();
        $log->save();
    }

    public function endPause(WorkLog $log): void
    {
        if ($log->pause_started_at === null) {
            throw new \RuntimeException('Keine aktive Pause.');
        }

        $this->finalizeActivePause($log);
    }

    private function finalizeActivePause(WorkLog $log): void
    {
        $start = $log->pause_started_at;
        if ($start === null) {
            return;
        }

        $addedMinutes = (int) floor($start->diffInSeconds(now()) / 60);
        $log->pause_duration_minutes = ($log->pause_duration_minutes ?? 0) + $addedMinutes;
        $log->pause_started_at = null;
        $log->save();
    }
}
