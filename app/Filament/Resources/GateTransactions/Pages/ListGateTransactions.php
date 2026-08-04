<?php

namespace App\Filament\Resources\GateTransactions\Pages;

use App\Filament\Resources\GateTransactions\GateTransactionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGateTransactions extends ListRecords
{
    protected static string $resource = GateTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
