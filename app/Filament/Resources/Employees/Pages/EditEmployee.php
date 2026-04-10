<?php

namespace App\Filament\Resources\Employees\Pages;

use App\Filament\Resources\Employees\EmployeeResource;
use App\Services\TerminalQrPdfService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditEmployee extends EditRecord
{
    protected static string $resource = EmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('printQr')
                ->label('Portal-QR (PDF)')
                ->icon('heroicon-o-qr-code')
                ->color('gray')
                ->action(fn () => app(TerminalQrPdfService::class)->downloadPdf($this->record)),
            ActionGroup::make([
                DeleteAction::make()
                    ->label('Mitarbeiter-Datensatz löschen')
                    ->modalHeading('Mitarbeiter wirklich löschen?')
                    ->requiresConfirmation(),
            ])
                ->label('Gefahrenbereich')
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->color('danger')
                ->button(),
        ];
    }
}
