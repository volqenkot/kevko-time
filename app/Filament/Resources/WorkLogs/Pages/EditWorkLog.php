<?php

namespace App\Filament\Resources\WorkLogs\Pages;

use App\Filament\Resources\WorkLogs\WorkLogResource;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditWorkLog extends EditRecord
{
    protected static string $resource = WorkLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                DeleteAction::make()
                    ->label('Zeiteintrag löschen')
                    ->modalHeading('Zeiteintrag wirklich löschen?')
                    ->requiresConfirmation(),
            ])
                ->label('Gefahrenbereich')
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->color('danger')
                ->button(),
        ];
    }
}
