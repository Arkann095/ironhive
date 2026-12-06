<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;


class StatsOverview extends StatsOverviewWidget
{
protected function getStats(): array
{
    return [
        Stat::make(__('filament.users'), User::count())
            ->description(__('filament.total_users'))
            ->descriptionIcon('heroicon-m-users')
            ->color('success'),

        Stat::make(__('filament.products'), Product::count())
            ->description(__('filament.total_products'))
            ->descriptionIcon('heroicon-m-shopping-bag')
            ->color('warning'),

        Stat::make(__('filament.orders'), Order::count())
            ->description('Всего заказов')
            ->descriptionIcon('heroicon-m-clipboard-document-list')
            ->color('info'),

        Stat::make('Выручка', Order::where('status', 'paid')->sum('total') . ' ₽')
            ->description('Оплаченные заказы')
            ->descriptionIcon('heroicon-m-currency-dollar')
            ->color('success'),
    ];
}
}
