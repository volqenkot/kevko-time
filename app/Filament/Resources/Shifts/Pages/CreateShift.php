<?php

namespace App\Filament\Resources\Shifts\Pages;

use App\Filament\Resources\Shifts\ShiftResource;
use Filament\Resources\Pages\CreateRecord;

class CreateShift extends CreateRecord
{
    protected static string $resource = ShiftResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (! empty($data['starts_at'])) {
            $data['work_date'] = \Carbon\Carbon::parse($data['starts_at'])->toDateString();
        }

        return $data;
    }
}
