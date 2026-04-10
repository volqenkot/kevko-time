<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Models\Employee;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Benutzer')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->options(function (Select $component): array {
                        $record = $component->getRecord();

                        $query = User::query()->orderBy('name');
                        $query->where(function ($q) use ($record): void {
                            $q->whereDoesntHave('employee');
                            if ($record instanceof Employee) {
                                $q->orWhere('id', $record->user_id);
                            }
                        });

                        return $query->pluck('name', 'id')->all();
                    })
                    ->helperText('Legen Sie den Benutzer zuerst unter „Benutzer & Rollen“ mit Rolle „Mitarbeiter“ an — inkl. initialem Passwort.'),
                TextInput::make('hourly_rate')
                    ->label('Stundensatz')
                    ->numeric()
                    ->suffix('€ / h')
                    ->step(0.01)
                    ->default(0)
                    ->required(),
                TextInput::make('target_hours_month')
                    ->label('Soll-Stunden / Monat')
                    ->numeric()
                    ->suffix('h')
                    ->step(0.01)
                    ->helperText('Optional: Zielarbeitszeit pro Monat.'),
                TextInput::make('vacation_days_entitlement')
                    ->label('Urlaubsanspruch')
                    ->numeric()
                    ->suffix('Tage / Jahr')
                    ->default(25)
                    ->required(),
                DatePicker::make('start_date')
                    ->label('Eintrittsdatum')
                    ->native(false)
                    ->displayFormat('d.m.Y'),
            ]);
    }
}
