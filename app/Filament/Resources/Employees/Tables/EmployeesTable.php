<?php

namespace App\Filament\Resources\Employees\Tables;

use App\Filament\Resources\Employees\Pages\ListEmployees;
use App\Models\Employee;
use App\Services\TerminalQrPdfService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Livewire\Livewire;

class EmployeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->contentGrid([
                'default' => 1,
                'lg' => 2,
                'xl' => 3,
            ])
            ->recordClasses([
                'rounded-xl',
                'ring-1',
                'ring-slate-800',
                'shadow-xl',
                'p-6',
                'bg-slate-950/40',
            ])
            ->columns([
                TextColumn::make('user.name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('hourly_rate')
                    ->label('Stundensatz')
                    ->money('EUR', locale: 'de_DE')
                    ->sortable(),
                TextColumn::make('target_hours_month')
                    ->label('Soll h/Monat')
                    ->numeric(decimalPlaces: 1)
                    ->sortable(),
                TextColumn::make('vacation_days_entitlement')
                    ->label('Urlaub')
                    ->numeric(decimalPlaces: 1)
                    ->suffix(' T.')
                    ->sortable(),
                TextColumn::make('start_date')
                    ->label('Eintritt')
                    ->date('d.m.Y')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('user.name')
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('sendPayrollRow')
                    ->label('Lohn-Export')
                    ->icon('heroicon-o-envelope')
                    ->color('primary')
                    ->button()
                    ->extraAttributes([
                        'class' => 'min-h-14 w-full justify-center sm:min-h-12 sm:w-auto',
                    ])
                    ->modalHeading('Abrechnung an Lohnbüro senden')
                    ->modalDescription('PDF und CSV werden erzeugt und per E-Mail versendet.')
                    ->modalSubmitActionLabel('Senden')
                    ->schema([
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
                            ->placeholder('Leer = Standard aus Konfiguration')
                            ->helperText('Optional.'),
                    ])
                    ->fillForm(fn (): array => [
                        'year' => now()->year,
                        'month' => now()->month,
                        'email' => '',
                    ])
                    ->action(function (Employee $record, array $data): void {
                        $page = Livewire::current();
                        if ($page instanceof ListEmployees) {
                            $page->sendPayrollForEmployee($record, [
                                'year' => $data['year'],
                                'month' => $data['month'],
                                'email' => $data['email'] ?? null,
                            ]);
                        }
                    }),
                Action::make('printQr')
                    ->label('Portal-QR (PDF)')
                    ->icon('heroicon-o-qr-code')
                    ->color('gray')
                    ->action(fn (Employee $record) => app(TerminalQrPdfService::class)->downloadPdf($record)),
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }
}
