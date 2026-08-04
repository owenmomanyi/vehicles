<?php

namespace App\Filament\Resources\GateIns\Pages;

use App\Filament\Resources\GateIns\GateInResource;
use Filament\Actions\CreateAction;
use App\Enums\GateTransactionStatus;
use App\Models\GateTransaction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListGateIns extends ListRecords
{
    protected static string $resource = GateInResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('New Gate In')
                ->icon('heroicon-o-arrow-right-start-on-rectangle')
                ->mutateDataUsing(function (array $data): array {
                    $lastId = GateTransaction::max('id') ?? 0;

                    $data['reference_no'] = 'GT-' . str_pad((string) ($lastId + 1), 5, '0', STR_PAD_LEFT);
                    $data['time_in'] = now();

                    $data['gated_in_by'] = Auth::id();

                    $data['status'] = GateTransactionStatus::Processing->value;

                    return $data;
                }),
        ];
    }
}
