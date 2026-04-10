<?php

namespace App\Filament\Resources\LeaveRequests\Schemas;

use App\Enums\LeaveRequestStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LeaveRequestForm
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
                DatePicker::make('start_date')
                    ->label('Von')
                    ->native(false)
                    ->required(),
                DatePicker::make('end_date')
                    ->label('Bis')
                    ->native(false)
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options(LeaveRequestStatus::class)
                    ->required(),
                Textarea::make('admin_comment')
                    ->label('Kommentar (intern)')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
