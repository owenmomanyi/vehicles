<?php

namespace App\Filament\Resources\GateTransactions\Schemas;

use App\Enums\GateTransactionStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class GateTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('vehicle_id')
                    ->label('Vehicle')
                    ->relationship('vehicle', 'registration_number')
                    ->preload()
                    ->searchable()
                    ->required(),
                Select::make('driver_id')
                    ->label('Driver')
                    ->relationship('driver', 'name')
                    ->preload()
                    ->required()
                    ->searchable(),
                Textarea::make('remarks')
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Status')
                    ->options(GateTransactionStatus::options())
                    ->default(GateTransactionStatus::Processing->value)
                    ->required(),
            ]);
    }
}
