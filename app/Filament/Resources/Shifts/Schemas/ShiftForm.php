<?php

namespace App\Filament\Resources\Shifts\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ShiftForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('employee_id')
                    ->label('Mitarbeiter')
                    ->options(fn (): array => Employee::query()->with('user')->orderBy('id')->get()
                        ->mapWithKeys(fn (Employee $e) => [$e->id => $e->user->name])
                        ->all())
                    ->searchable()
                    ->required(),
                DateTimePicker::make('starts_at')
                    ->label('Beginn')
                    ->native(false)
                    ->seconds(false)
                    ->required(),
                DateTimePicker::make('ends_at')
                    ->label('Ende')
                    ->native(false)
                    ->seconds(false)
                    ->required(),
                TextInput::make('break_minutes')
                    ->label('Pause')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->suffix('Min.')
                    ->required(),
                Textarea::make('notes')
                    ->label('Notiz')
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }
}
