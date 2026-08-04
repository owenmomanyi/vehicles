<?php

namespace App\Filament\Resources\GateIns\Pages;

use App\Filament\Resources\GateIns\GateInResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditGateIn extends EditRecord
{
    protected static string $resource = GateInResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
