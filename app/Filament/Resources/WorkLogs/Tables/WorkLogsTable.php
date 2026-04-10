<?php

namespace App\Filament\Resources\WorkLogs\Tables;

use Carbon\Carbon;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class WorkLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.user.name')
                    ->label('Mitarbeiter')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('start_time')
                    ->label('Beginn')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
                TextColumn::make('end_time')
                    ->label('Ende')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
                TextColumn::make('pause_duration_minutes')
                    ->label('Pause (min, ges.)')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('net_work_minutes')
                    ->label('Netto-Arbeit (Min.)')
                    ->numeric()
                    ->sortable()
                    ->placeholder('—')
                    ->summarize(
                        Sum::make()
                            ->label('Summe (Min.)')
                            ->formatStateUsing(fn (?float $state): string => $state === null ? '—' : (round($state).' Min. ('.round($state / 60, 2).' h)'))
                    ),
                TextColumn::make('type')
                    ->label('Typ')
                    ->badge()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('month_period')
                    ->label('Monat (Auswertung)')
                    ->options(self::monthYearOptions())
                    ->default(now()->format('Y-m'))
                    ->query(function (Builder $query, array $data): void {
                        $v = $data['value'] ?? null;
                        if (blank($v) || ! is_string($v) || ! str_contains($v, '-')) {
                            return;
                        }
                        [$y, $m] = explode('-', $v, 2);
                        $query
                            ->whereYear('start_time', (int) $y)
                            ->whereMonth('start_time', (int) $m);
                    }),
            ])
            ->defaultSort('start_time', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }

    /**
     * @return array<string, string>
     */
    private static function monthYearOptions(): array
    {
        $options = [];
        $cursor = now()->subMonths(12)->startOfMonth();
        $end = now()->addMonths(6)->endOfMonth();

        while ($cursor <= $end) {
            $key = $cursor->format('Y-m');
            $options[$key] = $cursor->translatedFormat('F Y');
            $cursor = $cursor->copy()->addMonth();
        }

        return $options;
    }
}
