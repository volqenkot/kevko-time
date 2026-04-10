<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        $isCreate = fn (): bool => str_contains(request()->route()?->getName() ?? '', 'users.create');

        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('E-Mail')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('role')
                    ->label('Rolle')
                    ->options([
                        UserRole::Admin->value => 'Admin (Management)',
                        UserRole::Employee->value => 'Mitarbeiter',
                    ])
                    ->required()
                    ->native(false),
                TextInput::make('password')
                    ->label('Passwort')
                    ->password()
                    ->revealable()
                    ->required(fn (): bool => $isCreate())
                    ->minLength(8)
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->helperText(fn (): string => $isCreate()
                        ? 'Gib dieses Passwort dem Mitarbeiter. Er MUSS es beim ersten Login ändern. (Mindestens 8 Zeichen.)'
                        : 'Leer lassen, um das Passwort nicht zu ändern.'),
            ]);
    }
}
