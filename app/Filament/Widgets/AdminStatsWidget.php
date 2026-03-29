<?php

namespace App\Filament\Widgets;

use App\Models\Tenant;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class AdminStatsWidget extends BaseWidget
{
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $totalTenants = Tenant::count();
        $activeSubscriptions = DB::table('subscriptions')->where('stripe_status', 'active')->count();
        $trialingSubscriptions = DB::table('subscriptions')->where('stripe_status', 'trialing')->count();

        // Une estimation fictive du MRR basée sur les tenants actifs
        $estimatedMrr = $activeSubscriptions * 15000;

        return [
            Stat::make('Total Entreprises', $totalTenants)
                ->description('Tenants enregistrés')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('info')
                ->chart([7, 10, 5, 2, 20, 30, 45]),

            Stat::make('Abonnements Actifs', $activeSubscriptions)
                ->description($trialingSubscriptions . ' en période d\'essai')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('success')
                ->chart([3, 5, 10, 8, 15, 12, 18]),

            Stat::make('Revenu Mensuel Estimé (MRR)', number_format($estimatedMrr, 0, ',', ' ') . ' XOF')
                ->description('Basé sur le plan Pro')
                ->descriptionIcon('heroicon-m-presentation-chart-line')
                ->color('warning')
                ->chart([15000, 30000, 45000, 60000, 90000, 120000, 150000]),
        ];
    }
}
