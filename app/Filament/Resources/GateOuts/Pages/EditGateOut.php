<?php

namespace App\Filament\Resources\GateOuts\Pages;

use App\Filament\Resources\GateOuts\GateOutResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditGateOut extends EditRecord
{
    protected static string $resource = GateOutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
