<?php

namespace App\Filament\Widgets;

use App\Enums\WorkLogType;
use App\Models\WorkLog;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class EmployeeAttendanceWidget extends TableWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Wer ist gerade eingestochen? (Details)')
            ->query(
                WorkLog::query()
                    ->where('type', WorkLogType::Work)
                    ->whereNull('end_time')
                    ->with(['employee.user'])
            )
            ->columns([
                IconColumn::make('anwesend')
                    ->label('')
                    ->boolean()
                    ->getStateUsing(fn (): bool => true)
                    ->trueColor('success')
                    ->trueIcon('heroicon-s-signal'),
                TextColumn::make('employee.user.name')
                    ->label('Name')
                    ->weight('bold'),
                TextColumn::make('start_time')
                    ->label('Eingestochen seit')
                    ->dateTime('d.m.Y H:i'),
            ])
            ->paginated(false)
            ->poll('15s');
    }
}
