<?php

namespace App\Observers;

use App\Models\LeaveRequest;
use App\Models\User;
use Filament\Notifications\Notification;

class LeaveRequestObserver
{
    public function created(LeaveRequest $leaveRequest): void
    {
        $leaveRequest->loadMissing('employee.user');

        $name = $leaveRequest->employee->user->name;
        $from = $leaveRequest->start_date->format('d.m.Y');
        $to = $leaveRequest->end_date->format('d.m.Y');

        User::query()->chunk(50, function ($users) use ($name, $from, $to): void {
            Notification::make()
                ->title('Neuer Urlaubsantrag')
                ->body("{$name}: {$from} – {$to}")
                ->icon('heroicon-o-calendar-days')
                ->danger()
                ->sendToDatabase($users);
        });
    }
}
