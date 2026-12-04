<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('registration_number')
                    ->unique(ignoreRecord: true)
                    ->required(),
                TextInput::make('description')
                    ->label('Vehicle Description')
                    ->required(),
                Select::make('status')
                    ->options([1 => 'Active', 0 => 'Inactive'])
                    ->default(1)
                    ->required(),
            ]);
    }
}
