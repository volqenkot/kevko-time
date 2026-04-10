<?php

namespace App\Filament\Resources\LeaveRequests\Tables;

use App\Enums\LeaveRequestStatus;
use App\Models\LeaveRequest;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LeaveRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.user.name')
                    ->label('Mitarbeiter')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('start_date')
                    ->label('Von')
                    ->date('d.m.Y')
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Bis')
                    ->date('d.m.Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (LeaveRequestStatus $state): string => match ($state) {
                        LeaveRequestStatus::Pending => 'warning',
                        LeaveRequestStatus::Approved => 'success',
                        LeaveRequestStatus::Rejected => 'danger',
                    })
                    ->sortable(),
                TextColumn::make('admin_comment')
                    ->label('Kommentar')
                    ->limit(40)
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Eingereicht')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Genehmigen')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (LeaveRequest $record): bool => $record->status === LeaveRequestStatus::Pending)
                    ->schema([
                        Textarea::make('admin_comment')
                            ->label('Kommentar (optional)')
                            ->rows(2),
                    ])
                    ->action(function (LeaveRequest $record, array $data): void {
                        $record->update([
                            'status' => LeaveRequestStatus::Approved,
                            'admin_comment' => $data['admin_comment'] ?? $record->admin_comment,
                        ]);
                        Notification::make()->title('Antrag genehmigt')->success()->send();
                    }),
                Action::make('reject')
                    ->label('Ablehnen')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (LeaveRequest $record): bool => $record->status === LeaveRequestStatus::Pending)
                    ->schema([
                        Textarea::make('admin_comment')
                            ->label('Kommentar (optional)')
                            ->rows(2),
                    ])
                    ->action(function (LeaveRequest $record, array $data): void {
                        $record->update([
                            'status' => LeaveRequestStatus::Rejected,
                            'admin_comment' => $data['admin_comment'] ?? $record->admin_comment,
                        ]);
                        Notification::make()->title('Antrag abgelehnt')->warning()->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }
}
