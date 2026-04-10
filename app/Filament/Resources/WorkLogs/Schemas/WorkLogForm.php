<?php

namespace App\Filament\Resources\WorkLogs\Schemas;

use App\Enums\WorkLogType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WorkLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('employee_id')
                    ->label('Mitarbeiter')
                    ->relationship(
                        name: 'employee',
                        titleAttribute: 'id',
                        modifyQueryUsing: fn ($query) => $query->with('user'),
                    )
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->user->name)
                    ->searchable()
                    ->required(),
                DateTimePicker::make('start_time')
                    ->required(),
                DateTimePicker::make('end_time'),
                TextInput::make('pause_duration_minutes')
                    ->required()
                    ->numeric()
                    ->default(0),
                DateTimePicker::make('pause_started_at'),
                Select::make('type')
                    ->options(WorkLogType::class)
                    ->required(),
            ]);
    }
}
