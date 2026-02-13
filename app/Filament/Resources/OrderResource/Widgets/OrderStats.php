<?php

namespace App\Filament\Resources\OrderResource\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class OrderStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Pending Orders', Order::query()->where('status', 'pending')->count()),
            Stat::make('Processing Orders', Order::query()->where('status', 'processing')->count()),
            Stat::make('Completed Orders', Order::query()->where('status', 'completed')->count()),
            // Stat::make('Average Price', Number::currency(Order::query()->avg('grand_total'), 'KSH')),
        ];
    }
}
