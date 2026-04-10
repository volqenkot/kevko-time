<?php

namespace App\Filament\Resources\Employees\Pages;

use App\Filament\Resources\Employees\EmployeeResource;
use App\Models\Employee;
use App\Services\PayrollExportService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListEmployees extends ListRecords
{
    protected static string $resource = EmployeeResource::class;

    /**
     * @param  array{year: int|string, month: int|string, email?: string|null}  $data
     */
    public function sendPayrollForEmployee(Employee $employee, array $data): void
    {
        $to = $data['email'] ?? null;
        if ($to === '') {
            $to = null;
        }

        $resolvedEmail = $to ?: config('timeflow.payroll_email');

        try {
            app(PayrollExportService::class)->sendToPayrollEmail(
                $employee,
                (int) $data['year'],
                (int) $data['month'],
                $to,
            );
        } catch (\InvalidArgumentException $e) {
            Notification::make()
                ->title('Versand fehlgeschlagen')
                ->body($e->getMessage())
                ->danger()
                ->send();

            return;
        }

        Notification::make()
            ->title('POST IST RAUS! ✉️')
            ->body('E-Mail an '.$resolvedEmail)
            ->success()
            ->send();

        $this->js('window.showTimeflowPayrollSuccess(' . json_encode($resolvedEmail) . ')');
    }

    protected function getHeaderActions(): array
    {
        $payrollSchema = [
            Select::make('employee_id')
                ->label('Mitarbeiter')
                ->options(fn (): array => Employee::query()->with('user')->get()
                    ->mapWithKeys(fn (Employee $e) => [$e->id => $e->user->name])
                    ->all())
                ->searchable()
                ->required(),
            Select::make('year')
                ->label('Jahr')
                ->options(collect(range((int) now()->year - 2, (int) now()->year + 1))
                    ->mapWithKeys(fn (int $y) => [$y => (string) $y]))
                ->default(now()->year)
                ->required(),
            Select::make('month')
                ->label('Monat')
                ->options(collect(range(1, 12))->mapWithKeys(
                    fn (int $m) => [$m => \Carbon\Carbon::create(2020, $m, 1)->translatedFormat('F')]
                ))
                ->default(now()->month)
                ->required(),
            TextInput::make('email')
                ->label('Empfänger (Lohnbüro)')
                ->email()
                ->placeholder('Leer = TIMEFLOW_PAYROLL_EMAIL')
                ->helperText('Optional: überschreibt die Standard-Adresse aus der Konfiguration.'),
        ];

        return [
            Action::make('sendPayroll')
                ->label('Abrechnung an Lohnbüro senden')
                ->icon('heroicon-o-envelope')
                ->color('gray')
                ->modalHeading('Abrechnung per E-Mail an das Lohnbüro')
                ->modalDescription('Es werden PDF und CSV erzeugt und automatisch versendet.')
                ->modalSubmitActionLabel('Senden')
                ->schema($payrollSchema)
                ->action(function (array $data): void {
                    $employee = Employee::query()->findOrFail($data['employee_id']);
                    $this->sendPayrollForEmployee($employee, [
                        'year' => $data['year'],
                        'month' => $data['month'],
                        'email' => $data['email'] ?? null,
                    ]);
                }),
            CreateAction::make(),
        ];
    }
}
