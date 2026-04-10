<?php

namespace App\Filament\Pages;

use App\Enums\LeaveRequestStatus;
use App\Models\LeaveRequest;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use BackedEnum;
use UnitEnum;

class TeamLeaveCalendar extends Page
{
    protected string $view = 'filament.pages.team-leave-calendar';

    protected static string | UnitEnum | null $navigationGroup = 'Personalverwaltung';

    protected static ?string $navigationLabel = 'Team-Kalender';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    public int $year;

    public int $month;

    public function mount(): void
    {
        $this->year = (int) request()->query('year', now()->year);
        $this->month = max(1, min(12, (int) request()->query('month', now()->month)));
    }

    public function getTitle(): string|Htmlable
    {
        return 'Urlaub & Freistellung — Team';
    }

    /**
     * @return array{weeks: list<list<array{day: int|null, in_month: bool, leaves: list<array{name: string, status: string, color: string}>}>>}
     */
    public function getCalendarPayload(): array
    {
        $monthStart = CarbonImmutable::create($this->year, $this->month, 1)->startOfDay();
        $monthEnd = $monthStart->endOfMonth();

        $current = $monthStart->startOfWeek(CarbonInterface::MONDAY);
        $endGrid = $monthEnd->endOfWeek(CarbonInterface::SUNDAY);

        $requests = LeaveRequest::query()
            ->with(['employee.user'])
            ->whereDate('start_date', '<=', $monthEnd)
            ->whereDate('end_date', '>=', $monthStart)
            ->orderBy('start_date')
            ->get();

        $weeks = [];

        while ($current->lte($endGrid)) {
            $row = [];
            for ($i = 0; $i < 7; $i++) {
                $inMonth = $current->month === $this->month && $current->year === $this->year;
                $dayNum = $inMonth ? $current->day : null;

                $leaves = [];
                if ($inMonth) {
                    $dayStr = $current->format('Y-m-d');
                    foreach ($requests as $req) {
                        if ($dayStr >= $req->start_date->format('Y-m-d')
                            && $dayStr <= $req->end_date->format('Y-m-d')) {
                            $leaves[] = [
                                'name' => $req->employee->user->name,
                                'status' => $req->status->value,
                                'label' => match ($req->status) {
                                    LeaveRequestStatus::Pending => 'Ausstehend',
                                    LeaveRequestStatus::Approved => 'Genehmigt',
                                    LeaveRequestStatus::Rejected => 'Abgelehnt',
                                },
                                'color' => match ($req->status) {
                                    LeaveRequestStatus::Pending => 'bg-amber-500/20 text-amber-200 border-amber-700/50',
                                    LeaveRequestStatus::Approved => 'bg-emerald-500/15 text-emerald-200 border-emerald-700/40',
                                    LeaveRequestStatus::Rejected => 'bg-slate-600/30 text-slate-300 border-slate-600/50',
                                },
                            ];
                        }
                    }
                }

                $row[] = [
                    'day' => $dayNum,
                    'in_month' => $inMonth,
                    'leaves' => $leaves,
                ];

                $current = $current->addDay();
            }
            $weeks[] = $row;
        }

        return [
            'weeks' => $weeks,
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $c = LeaveRequest::query()->where('status', LeaveRequestStatus::Pending)->count();

        return $c > 0 ? (string) $c : null;
    }
}
