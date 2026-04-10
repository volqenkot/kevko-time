<?php

namespace App\Services;

use App\Enums\WorkLogType;
use App\Models\Employee;
use App\Models\WorkLog;
use App\Support\GermanHolidays;
use App\Mail\PayrollMonthMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PayrollExportService
{
    /**
     * @return array{rows: Collection<int, array<string, mixed>>, summary: array<string, mixed>}
     */
    public function buildReport(Employee $employee, int $year, int $month): array
    {
        $employee->loadMissing('user');

        $start = CarbonImmutable::create($year, $month, 1)->startOfMonth();
        $end = $start->endOfMonth();

        $logs = WorkLog::query()
            ->where('employee_id', $employee->id)
            ->whereBetween('start_time', [$start, $end])
            ->whereNotNull('end_time')
            ->orderBy('start_time')
            ->get();

        $rate = (float) $employee->hourly_rate;
        $targetMonth = $employee->target_hours_month !== null ? (float) $employee->target_hours_month : null;

        $rows = $logs->map(function (WorkLog $log) use ($employee, $rate) {
            $netMin = $log->net_work_minutes;
            if ($netMin === null && $log->end_time !== null) {
                $netMin = (int) floor($log->netWorkSeconds(now()) / 60);
            }
            $netHours = $netMin !== null ? round($netMin / 60, 2) : null;
            $earnings = ($log->type === WorkLogType::Work && $netHours !== null)
                ? round($netHours * $rate, 2)
                : null;

            $typeLabel = match ($log->type) {
                WorkLogType::Work => 'Arbeit',
                WorkLogType::Sick => 'Krank',
                WorkLogType::Vacation => 'Urlaub',
            };

            return [
                'name' => $employee->user->name,
                'date' => $log->start_time->format('d.m.Y'),
                'weekday' => $log->start_time->translatedFormat('l'),
                'kommen' => $log->start_time->format('H:i'),
                'gehen' => $log->end_time?->format('H:i') ?? '—',
                'pause_min' => (int) ($log->pause_duration_minutes ?? 0),
                'net_hours' => $netHours,
                'hourly_rate' => $rate,
                'earnings' => $earnings,
                'type' => $typeLabel,
            ];
        });

        $payableLogs = $logs->filter(fn (WorkLog $l) => $l->type === WorkLogType::Work);
        $totalNetMinutes = $payableLogs->sum(fn (WorkLog $l) => $l->net_work_minutes ?? 0);
        $totalNetHours = round($totalNetMinutes / 60, 2);
        $totalEarnings = round($totalNetHours * $rate, 2);

        $sickDays = $logs->where('type', WorkLogType::Sick)->count();
        $vacationDays = $logs->where('type', WorkLogType::Vacation)->count();
        $holidayWeekdays = GermanHolidays::weekdayHolidayCountInMonth($year, $month);

        $businessWeekdays = 0;
        for ($d = $start; $d->lte($end); $d = $d->addDay()) {
            if ($d->isWeekend()) {
                continue;
            }
            $businessWeekdays++;
        }

        $netWorkingWeekdays = max(0, $businessWeekdays - $holidayWeekdays);

        $effectiveTarget = null;
        if ($targetMonth !== null && $businessWeekdays > 0) {
            $effectiveTarget = round($targetMonth * ($netWorkingWeekdays / $businessWeekdays), 2);
        }

        $summary = [
            'period' => $start->translatedFormat('F Y'),
            'employee' => $employee->user->name,
            'target_hours_month' => $targetMonth,
            'effective_target_hours' => $effectiveTarget,
            'total_net_hours' => $totalNetHours,
            'total_earnings' => $totalEarnings,
            'holiday_weekdays' => $holidayWeekdays,
            'sick_log_days' => $sickDays,
            'vacation_log_days' => $vacationDays,
            'business_weekdays' => $businessWeekdays,
            'net_working_weekdays' => $netWorkingWeekdays,
        ];

        return [
            'rows' => $rows,
            'summary' => $summary,
        ];
    }

    public function downloadPdf(Employee $employee, int $year, int $month): \Illuminate\Http\Response
    {
        $data = $this->buildReport($employee, $year, $month);

        $pdf = Pdf::loadView('pdf.payroll', [
            'rows' => $data['rows'],
            'summary' => $data['summary'],
        ])->setPaper('a4', 'portrait');

        $filename = sprintf(
            'lohnabrechnung-%s-%04d-%02d.pdf',
            preg_replace('/[^a-z0-9_-]+/i', '-', $employee->user->name),
            $year,
            $month
        );

        return $pdf->download($filename);
    }

    public function downloadCsv(Employee $employee, int $year, int $month): StreamedResponse
    {
        $data = $this->buildReport($employee, $year, $month);

        $filename = sprintf(
            'lohnexport-%s-%04d-%02d.csv',
            preg_replace('/[^a-z0-9_-]+/i', '-', $employee->user->name),
            $year,
            $month
        );

        return response()->streamDownload(function () use ($data): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Name', 'Datum', 'Wochentag', 'Kommen', 'Gehen', 'Pause (Min)', 'Netto (h)', 'Typ', 'Stundensatz', 'Verdienst'], ';');
            foreach ($data['rows'] as $row) {
                fputcsv($out, [
                    $row['name'],
                    $row['date'],
                    $row['weekday'],
                    $row['kommen'],
                    $row['gehen'],
                    $row['pause_min'],
                    $row['net_hours'] ?? '',
                    $row['type'],
                    $row['hourly_rate'],
                    $row['earnings'] ?? '',
                ], ';');
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function sendToPayrollEmail(Employee $employee, int $year, int $month, ?string $to = null): void
    {
        $to = $to ?? config('timeflow.payroll_email');
        if (! $to) {
            throw new \InvalidArgumentException('Keine Lohnbüro-E-Mail konfiguriert (TIMEFLOW_PAYROLL_EMAIL).');
        }

        $data = $this->buildReport($employee, $year, $month);

        $pdfContent = Pdf::loadView('pdf.payroll', [
            'rows' => $data['rows'],
            'summary' => $data['summary'],
        ])->setPaper('a4', 'portrait')->output();

        $csvBody = $this->buildCsvBody($data);

        $pdfFilename = sprintf(
            'lohnabrechnung-%s-%04d-%02d.pdf',
            preg_replace('/[^a-z0-9_-]+/i', '-', $employee->user->name),
            $year,
            $month
        );

        $csvFilename = sprintf(
            'lohnexport-%s-%04d-%02d.csv',
            preg_replace('/[^a-z0-9_-]+/i', '-', $employee->user->name),
            $year,
            $month
        );

        Mail::to($to)->send(new PayrollMonthMail(
            employeeName: $employee->user->name,
            year: $year,
            month: $month,
            pdfContent: $pdfContent,
            csvContent: $csvBody,
            pdfFilename: $pdfFilename,
            csvFilename: $csvFilename,
        ));
    }

    /**
     * @param  array{rows: Collection<int, array<string, mixed>>, summary: array<string, mixed>}  $data
     */
    private function buildCsvBody(array $data): string
    {
        $buffer = fopen('php://temp', 'r+');
        fwrite($buffer, "\xEF\xBB\xBF");
        fputcsv($buffer, ['Name', 'Datum', 'Wochentag', 'Kommen', 'Gehen', 'Pause (Min)', 'Netto (h)', 'Typ', 'Stundensatz', 'Verdienst'], ';');
        foreach ($data['rows'] as $row) {
            fputcsv($buffer, [
                $row['name'],
                $row['date'],
                $row['weekday'],
                $row['kommen'],
                $row['gehen'],
                $row['pause_min'],
                $row['net_hours'] ?? '',
                $row['type'],
                $row['hourly_rate'],
                $row['earnings'] ?? '',
            ], ';');
        }
        rewind($buffer);

        return (string) stream_get_contents($buffer);
    }
}
