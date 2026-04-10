<?php

namespace App\Filament\Resources\Shifts\Tables;

use App\Models\Shift;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShiftsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.user.name')
                    ->label('Mitarbeiter')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('work_date')
                    ->label('Tag')
                    ->date('d.m.Y')
                    ->sortable(),
                TextColumn::make('starts_at')
                    ->label('Beginn')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
                TextColumn::make('ends_at')
                    ->label('Ende')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
                TextColumn::make('break_minutes')
                    ->label('Pause')
                    ->suffix(' Min.')
                    ->sortable(),
                TextColumn::make('planned')
                    ->label('Plan h')
                    ->state(fn (Shift $record): string => number_format($record->plannedMinutes() / 60, 2, ',', '.'))
                    ->toggleable(),
            ])
            ->defaultSort('work_date', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }
}
