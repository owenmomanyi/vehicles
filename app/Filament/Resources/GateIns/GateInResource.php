<?php

namespace App\Filament\Resources\GateIns;

use App\Enums\GateTransactionStatus;
use App\Filament\Resources\GateIns\Pages\CreateGateIn;
use App\Filament\Resources\GateIns\Pages\EditGateIn;
use App\Filament\Resources\GateIns\Pages\ListGateIns;
use App\Filament\Resources\GateIns\Schemas\GateInForm;
use App\Filament\Resources\GateIns\Tables\GateInsTable;
use App\Models\GateTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class GateInResource extends Resource
{
    protected static ?string $model = GateTransaction::class;

    protected static ?string $modelLabel = 'Gate In Transactions';

    protected static string|UnitEnum|null $navigationGroup = 'Gate Operations';

    protected static ?string $navigationLabel = 'Gate In';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowRightEndOnRectangle;

    protected static ?string $recordTitleAttribute = 'reference_no';

    public static function form(Schema $schema): Schema
    {
        return GateInForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GateInsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('status', GateTransactionStatus::Processing);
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
            'index' => ListGateIns::route('/'),
            // 'create' => CreateGateIn::route('/create'),
            // 'edit' => EditGateIn::route('/{record}/edit'),
        ];
    }
}
