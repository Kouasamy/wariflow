<?php

namespace App\Filament\Widgets;

use App\Models\Tenant;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalTenants = Tenant::count();
        $proTenants = Tenant::where('plan', 'pro')->count();
        $enterpriseTenants = Tenant::where('plan', 'enterprise')->count();
        $freeTenants = Tenant::where('plan', 'free')->count();

        return [
            Stat::make('Total Entreprises', $totalTenants)
                ->description('Entreprises inscrites')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('primary')
                ->chart([2, 4, 6, 8, 10, 12, $totalTenants]),

            Stat::make('Plan Pro', $proTenants)
                ->description('Abonnements Pro actifs')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning'),

            Stat::make('Plan Enterprise', $enterpriseTenants)
                ->description('Abonnements Enterprise')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('success'),

            Stat::make('Plan Gratuit', $freeTenants)
                ->description('Comptes gratuits')
                ->descriptionIcon('heroicon-m-gift')
                ->color('gray'),
        ];
    }
}
