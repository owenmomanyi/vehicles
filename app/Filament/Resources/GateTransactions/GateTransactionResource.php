<?php

namespace App\Filament\Resources\GateTransactions;

use App\Filament\Resources\GateTransactions\Pages\CreateGateTransaction;
use App\Filament\Resources\GateTransactions\Pages\EditGateTransaction;
use App\Filament\Resources\GateTransactions\Pages\ListGateTransactions;
use App\Filament\Resources\GateTransactions\Schemas\GateTransactionForm;
use App\Filament\Resources\GateTransactions\Tables\GateTransactionsTable;
use App\Models\GateTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;


class GateTransactionResource extends Resource
{
    protected static ?string $model = GateTransaction::class;

    protected static string|UnitEnum|null $navigationGroup = 'Gate Operations';

    protected static ?string $modelLabel = 'All Gate Transactions';

    protected static ?string $navigationLabel = 'All Gate Transactions';

    protected static ?int $navigationSort =3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static ?string $recordTitleAttribute = 'reference_no';

    public static function form(Schema $schema): Schema
    {
        return GateTransactionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GateTransactionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGateTransactions::route('/'),
            'create' => CreateGateTransaction::route('/create'),
            'edit' => EditGateTransaction::route('/{record}/edit'),
        ];
    }
}
