<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Employee Details')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('avatar_path')
                            ->label('Employee Image')
                            ->image()
                            ->avatar()
                            ->disk('public')
                            ->directory('employees/avatars')
                            ->imageEditor()
                            ->columnSpanFull(),
                        TextInput::make('first_name')->required()->maxLength(255),
                        TextInput::make('last_name')->required()->maxLength(255),
                        TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
                        TextInput::make('phone')->tel()->maxLength(255),
                        Select::make('position')
                            ->options(config('employee.positions'))
                            ->searchable()
                            ->required(),
                        DatePicker::make('hire_date')->required()->native(false),
                        Select::make('status')
                            ->required()
                            ->options([
                                'active' => 'Active',
                                'probationary' => 'Probationary',
                                'on_leave' => 'On Leave',
                                'inactive' => 'Inactive',
                                'resigned' => 'Resigned',
                                'terminated' => 'Terminated',
                            ]),
                        Select::make('department_id')
                            ->label('Assign Department')
                            ->relationship('department', 'name')
                            ->searchable()
                            ->preload()
                            ->visible(fn (string $operation): bool => $operation !== 'create')
                            ->required(fn (string $operation): bool => $operation !== 'create'),
                    ]),
            ]);
    }
}
