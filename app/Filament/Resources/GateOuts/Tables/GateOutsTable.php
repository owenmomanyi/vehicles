<?php

namespace App\Filament\Resources\GateOuts\Tables;

use App\Enums\GateTransactionStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use App\Models\GateTransaction;

class GateOutsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('time_in', 'desc')
            ->columns([
                TextColumn::make('reference_no')
                    ->label('Reference No')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('vehicle.registration_number')
                    ->label('Vehicle')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('driver.name')
                    ->label('Driver')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('driver.national_id')
                    ->label('ID')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('time_in')
                    ->label('Time In')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('gatedInBy.name')
                    ->label('Gated In By')
                    ->sortable(),
                TextColumn::make('remarks')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('gateOut')
                    ->label('Gate Out')
                    ->icon('heroicon-o-arrow-right-start-on-rectangle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Confirm Gate Out')
                    ->modalDescription('Are you sure you want to gate out this vehicle?')
                    ->modalSubmitActionLabel('Gate Out')
                    ->action(function (GateTransaction $record): void {
                        $record->update([
                            'time_out' => now(),
                            'gated_out_by' => Auth::id(),
                            'status' => GateTransactionStatus::Completed,
                        ]);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
