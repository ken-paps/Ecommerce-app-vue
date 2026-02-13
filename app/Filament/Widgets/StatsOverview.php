<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?string $pollingInterval = '15s';

    protected static bool $isLazy = true;

    protected static ?int $sort = 2;
    
    protected function getStats(): array
    {
        return [
            Stat::make('Total Customers', User::role('customer')->count())
                ->description('Increase in customers')
                ->descriptionIcon('heroicon-m-user-group', IconPosition::Before)
                ->color('success')
                ->chart([4, 2, 5, 8, 12, 9, 10, 15]),

            Stat::make('Total Products', Product::count())
                ->description('Total products in app')
                ->descriptionIcon('heroicon-m-squares-2x2', IconPosition::Before)
                ->color('info')
                ->chart([3, 5, 6, 9, 4, 2, 8, 9]),

            Stat::make('Total Orders', Order::count())
                ->description('Total orders in app')
                ->descriptionIcon('heroicon-m-shopping-bag', IconPosition::Before)
                ->color('warning')
                ->chart([3, 5, 6, 9, 4, 2, 8, 9]),
        ];
    }
}
