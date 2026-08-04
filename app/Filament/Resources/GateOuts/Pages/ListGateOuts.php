<?php

namespace App\Filament\Resources\GateOuts\Pages;

use App\Filament\Resources\GateOuts\GateOutResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGateOuts extends ListRecords
{
    protected static string $resource = GateOutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
