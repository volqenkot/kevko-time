<?php

namespace App\Filament\Resources\WorkLogs\Pages;

use App\Filament\Resources\WorkLogs\WorkLogResource;
use App\Models\Employee;
use App\Services\PayrollExportService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListWorkLogs extends ListRecords
{
    protected static string $resource = WorkLogResource::class;

    protected function getHeaderActions(): array
    {
        $schema = [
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
        ];

        return [
            Action::make('exportPayrollPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->modalHeading('Lohnabrechnung als PDF')
                ->modalSubmitActionLabel('PDF erzeugen')
                ->schema($schema)
                ->action(function (array $data) {
                    $employee = Employee::query()->findOrFail($data['employee_id']);

                    return app(PayrollExportService::class)->downloadPdf(
                        $employee,
                        (int) $data['year'],
                        (int) $data['month'],
                    );
                }),
            Action::make('exportPayrollCsv')
                ->label('Export CSV')
                ->icon('heroicon-o-table-cells')
                ->color('gray')
                ->modalHeading('Lohnexport als CSV')
                ->modalSubmitActionLabel('CSV herunterladen')
                ->schema($schema)
                ->action(function (array $data) {
                    $employee = Employee::query()->findOrFail($data['employee_id']);

                    return app(PayrollExportService::class)->downloadCsv(
                        $employee,
                        (int) $data['year'],
                        (int) $data['month'],
                    );
                }),
            Action::make('sendPayrollEmail')
                ->label('An Lohnbüro senden')
                ->icon('heroicon-o-paper-airplane')
                ->color('gray')
                ->modalHeading('Monatsexport per E-Mail')
                ->modalSubmitActionLabel('Senden')
                ->schema([
                    ...$schema,
                    TextInput::make('email')
                        ->label('Empfänger (Lohnbüro)')
                        ->email()
                        ->placeholder('Leer = TIMEFLOW_PAYROLL_EMAIL aus .env')
                        ->helperText('Optional: überschreibt die Standard-Adresse aus der Konfiguration.'),
                ])
                ->action(function (array $data): void {
                    $employee = Employee::query()->findOrFail($data['employee_id']);
                    $to = $data['email'] ?? null;
                    if ($to === '') {
                        $to = null;
                    }

                    try {
                        app(PayrollExportService::class)->sendToPayrollEmail(
                            $employee,
                            (int) $data['year'],
                            (int) $data['month'],
                            $to,
                        );
                    } catch (\InvalidArgumentException $e) {
                        Notification::make()
                            ->title('E-Mail nicht gesendet')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();

                        return;
                    }

                    Notification::make()
                        ->title('E-Mail gesendet')
                        ->success()
                        ->send();
                }),
            CreateAction::make(),
        ];
    }
}
