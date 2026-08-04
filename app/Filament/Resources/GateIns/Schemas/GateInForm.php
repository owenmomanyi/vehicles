<?php

namespace App\Filament\Resources\GateIns\Schemas;

use App\Enums\GateTransactionStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;


class GateInForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('vehicle_id')
                    ->label('Vehicle')
                    ->relationship(
                        name: 'vehicle',
                        titleAttribute: 'registration_number',
                        modifyQueryUsing: function ($query) {
                            $query
                                ->where('status', true)
                                ->whereDoesntHave('gateTransactions', function ($query) {
                                    $query->where('status', GateTransactionStatus::Processing);
                                });
                        }
                    )
                    ->preload()
                    ->searchable()
                    ->required(),
                Select::make('driver_id')
                    ->label('Driver')
                    ->preload()
                    ->relationship(
                        name: 'driver',
                        titleAttribute: 'name',
                        modifyQueryUsing: function ($query) {
                            $query
                                ->where('status', true)
                                ->whereDoesntHave('gateTransactions', function ($query) {
                                    $query->where(
                                        'status',
                                        GateTransactionStatus::Processing
                                    );
                                });
                        }
                    )
                    ->searchable()
                    ->required(),
                Textarea::make('remarks')
                    ->label('Remarks')
                    ->maxLength(255)
                    ->columnSpanFull()
                    ->rows(2),
            ]);
    }
}
