<?php

namespace App\Filament\Resources\GateTransactions\Tables;

use App\Enums\GateTransactionStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GateTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('time_in', 'desc')
            ->columns([
                TextColumn::make('reference_no')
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
                TextColumn::make('time_in')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('gatedInBy.name')
                    ->label('Gated In By')
                    ->sortable(),
                TextColumn::make('time_out')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('gatedOutBy.name')
                    ->label('Gated Out By')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (GateTransactionStatus $state): string => match ($state) {
                        GateTransactionStatus::Processing => 'info',
                        GateTransactionStatus::Completed => 'success',
                        default => 'gray',
                    }),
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
                SelectFilter::make('status')
                    ->options(GateTransactionStatus::options()),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
