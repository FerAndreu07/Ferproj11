<?php

namespace App\Filament\Resources\Departments\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Department Details')
                    ->schema([
                        TextInput::make('name')->required()->maxLength(255)->unique(ignoreRecord: true),
                        Textarea::make('description')->rows(4),
                    ]),
            ]);
    }
}
