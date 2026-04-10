<?php

namespace App\Filament\Resources\Shifts\Pages;

use App\Filament\Resources\Shifts\ShiftResource;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditShift extends EditRecord
{
    protected static string $resource = ShiftResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! empty($data['starts_at'])) {
            $data['work_date'] = \Carbon\Carbon::parse($data['starts_at'])->toDateString();
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                DeleteAction::make()
                    ->label('Schicht löschen')
                    ->modalHeading('Schicht wirklich löschen?')
                    ->requiresConfirmation(),
            ])
                ->label('Gefahrenbereich')
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->color('danger')
                ->button(),
        ];
    }
}
