<?php

namespace App\Filament\Resources\GateOuts;

use App\Filament\Resources\GateOuts\Pages\CreateGateOut;
use App\Filament\Resources\GateOuts\Pages\EditGateOut;
use App\Filament\Resources\GateOuts\Pages\ListGateOuts;
use App\Filament\Resources\GateOuts\Schemas\GateOutForm;
use App\Filament\Resources\GateOuts\Tables\GateOutsTable;
use App\Models\GateTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Enums\GateTransactionStatus;
use UnitEnum;

class GateOutResource extends Resource
{
    protected static ?string $model = GateTransaction::class;

    protected static ?string $navigationLabel = 'Gate Out';
    
    protected static string|UnitEnum|null $navigationGroup = 'Gate Operations';

    protected static ?string $modelLabel = 'Gate Out Transactions';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowRightStartOnRectangle;

    protected static ?string $recordTitleAttribute = 'reference_no';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('status', GateTransactionStatus::Processing);
    }

    public static function form(Schema $schema): Schema
    {
        return GateOutForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GateOutsTable::configure($table);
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
            'index' => ListGateOuts::route('/'),
            'create' => CreateGateOut::route('/create'),
            'edit' => EditGateOut::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
