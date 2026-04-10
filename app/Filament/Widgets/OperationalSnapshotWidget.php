<?php

namespace App\Filament\Widgets;

use App\Enums\LeaveRequestStatus;
use App\Enums\WorkLogType;
use App\Models\LeaveRequest;
use App\Models\WorkLog;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OperationalSnapshotWidget extends StatsOverviewWidget
{
    protected static ?int $sort = -2;

    protected ?string $heading = 'Überblick';

    protected ?string $description = 'Die wichtigsten Zahlen auf einen Blick — ohne Tabellen suchen.';

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $onDuty = WorkLog::query()
            ->where('type', WorkLogType::Work)
            ->whereNull('end_time')
            ->count();

        $pendingLeave = LeaveRequest::query()
            ->where('status', LeaveRequestStatus::Pending)
            ->count();

        return [
            Stat::make('Aktuell im Dienst', $onDuty)
                ->description('Eingestochen, Schicht noch offen')
                ->descriptionIcon(Heroicon::OutlinedUserGroup)
                ->color('success'),
            Stat::make('Offene Urlaubsanträge', $pendingLeave)
                ->description('Noch zu bearbeiten')
                ->descriptionIcon(Heroicon::OutlinedCalendarDays)
                ->color($pendingLeave > 0 ? 'warning' : 'gray'),
        ];
    }
}
