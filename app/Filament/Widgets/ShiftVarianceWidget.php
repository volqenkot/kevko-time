<?php

namespace App\Filament\Widgets;

use App\Models\Employee;
use Filament\Widgets\Widget;

class ShiftVarianceWidget extends Widget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    protected string $view = 'filament.widgets.shift-variance';

    protected function getViewData(): array
    {
        $year = (int) now()->year;
        $month = (int) now()->month;

        $rows = Employee::query()->with('user')->get()->map(function (Employee $employee) use ($year, $month) {
            $plannedMin = $employee->plannedShiftMinutesInMonth($year, $month);
            $actualMin = $employee->netWorkMinutesInMonth($year, $month);
            $diffMin = $actualMin - $plannedMin;

            return [
                'name' => $employee->user->name,
                'planned_hours' => round($plannedMin / 60, 2),
                'actual_hours' => round($actualMin / 60, 2),
                'diff_hours' => round($diffMin / 60, 2),
            ];
        })->sortByDesc(fn (array $r) => abs($r['diff_hours']))->values()->all();

        return [
            'rows' => $rows,
            'period' => now()->translatedFormat('F Y'),
        ];
    }
}
