<?php

namespace App\Filament\Resources\LeaveRequests\Pages;

use App\Filament\Resources\LeaveRequests\LeaveRequestResource;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditLeaveRequest extends EditRecord
{
    protected static string $resource = LeaveRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                DeleteAction::make()
                    ->label('Antrag löschen')
                    ->modalHeading('Urlaubsantrag wirklich löschen?')
                    ->requiresConfirmation(),
            ])
                ->label('Gefahrenbereich')
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->color('danger')
                ->button(),
        ];
    }
}
