<?php

namespace App\Filament\Resources\GateTransactions\Pages;

use App\Filament\Resources\GateTransactions\GateTransactionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGateTransaction extends EditRecord
{
    protected static string $resource = GateTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
