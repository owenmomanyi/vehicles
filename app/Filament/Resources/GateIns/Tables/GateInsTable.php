<?php

namespace App\Filament\Resources\GateIns\Tables;

use App\Enums\GateTransactionStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class GateInsTable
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
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('gatedInBy.name')
                    ->label('Gated In By')
                    ->sortable(),
                TextColumn::make('remarks')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                // EditAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                // DeleteBulkAction::make(),
                // ForceDeleteBulkAction::make(),
                // RestoreBulkAction::make(),
            ]);
    }
}
