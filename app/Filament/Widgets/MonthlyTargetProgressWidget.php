<?php

namespace App\Filament\Widgets;

use App\Models\Employee;
use Filament\Widgets\Widget;

class MonthlyTargetProgressWidget extends Widget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected string $view = 'filament.widgets.monthly-target-progress';

    protected function getViewData(): array
    {
        $year = (int) now()->year;
        $month = (int) now()->month;

        $rows = Employee::query()->with('user')->get()->map(function (Employee $employee) use ($year, $month) {
            $target = (float) ($employee->target_hours_month ?? 0);
            $netMin = $employee->netWorkMinutesInMonth($year, $month);
            $netHours = $netMin / 60;

            if ($target > 0) {
                $pct = round(($netHours / $target) * 100, 1);
            } else {
                $pct = $netHours > 0 ? 100.0 : 0.0;
            }

            $barWidth = min(100, max(0, $pct));

            if ($target <= 0) {
                $tier = $netHours > 0 ? 'mid' : 'low';
            } elseif ($pct < 50) {
                $tier = 'low';
            } elseif ($pct <= 90) {
                $tier = 'mid';
            } elseif ($pct <= 100) {
                $tier = 'high';
            } else {
                $tier = 'overtime';
            }

            return [
                'name' => $employee->user->name,
                'percent' => $pct,
                'bar_width' => $barWidth,
                'tier' => $tier,
                'net_hours' => round($netHours, 2),
                'target_hours' => $target,
            ];
        })->sortByDesc('percent')->values()->all();

        return [
            'rows' => $rows,
            'period' => now()->translatedFormat('F Y'),
        ];
    }
}
