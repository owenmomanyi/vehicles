<?php

namespace App\Filament\Widgets;

use App\Models\Driver;
use App\Models\GateTransaction;
use App\Models\Vehicle;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Gate Transactions', GateTransaction::count())
                ->description('Total number of gate transactions')
                ->color('primary')
                ->descriptionIcon('heroicon-o-truck'),
            Stat::make('Vehicles inside Terminal', GateTransaction::where('status', 'processing')->count())
                ->description('Vehicles awaiting gate out')
                ->color('warning')
                ->descriptionIcon('heroicon-o-truck'),
            Stat::make('Active Drivers', Driver::where('status', '1')->count())
                ->description('Total number of active drivers')
                ->color('info')
                ->descriptionIcon('heroicon-o-user'),
            Stat::make('Active Vehicles', Vehicle::where('status', '1')->count())
                ->description('Total number of active vehicles in the system')
                ->color('success')
                ->descriptionIcon('heroicon-o-truck')

        ];
    }
}
