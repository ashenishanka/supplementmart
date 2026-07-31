<?php

namespace App\Filament\Resources\Admins\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class AdminForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Account Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->columnSpan(1),

                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->columnSpan(1),

                        TextInput::make('phone')
                            ->tel()
                            ->columnSpan(1),
                    ]),

                Section::make('Change Password')
                    ->description(fn (string $operation): string => $operation === 'edit'
                        ? 'Leave both fields blank to keep the current password.'
                        : 'Choose a strong password for this account.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('password')
                            ->label(fn (string $operation): string => $operation === 'edit' ? 'New Password' : 'Password')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->columnSpan(1),

                        TextInput::make('password_confirmation')
                            ->label('Confirm Password')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(false)
                            ->same('password')
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
