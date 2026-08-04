<?php

namespace App\Filament\Resources\Drivers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DriverForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('national_id')
                    ->label('National ID')
                    ->unique(ignoreRecord: true)
                    ->required(),
                TextInput::make('phone_number')
                    ->tel()
                    ->required(),
                Toggle::make('status')
                    ->label('Active')
                    ->default(true)
                    ->required(),
            ]);
    }
}
