<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        $isHrStaff = auth()->user()?->hasRole('HR Staff') ?? false;
        $roleOptions = $isHrStaff
            ? ['Employee' => 'Employee']
            : ['HR Staff' => 'HR Staff', 'Employee' => 'Employee'];

        return $schema
            ->components([
                Section::make('User Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->required()->maxLength(255),
                        TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->dehydrated(fn ($state) => filled($state)),
                        Hidden::make('hr_role_lock')
                            ->default('Employee')
                            ->visible($isHrStaff)
                            ->dehydrated(false),
                        Select::make('roles')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->required()
                            ->options($roleOptions)
                            ->default(['Employee'])
                            ->disabled($isHrStaff)
                            ->dehydrated(! $isHrStaff)
                            ->helperText($isHrStaff ? 'HR Staff can only assign the Employee role.' : 'Choose either HR Staff or Employee for this user.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
