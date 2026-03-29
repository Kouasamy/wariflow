<?php

namespace App\Filament\App\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected function getStats(): array
    {
        $revenue = \App\Models\Invoice::where('status', 'paid')->sum('total');
        $customersCount = \App\Models\Customer::count();
        $quotesPendingTotal = \App\Models\Quote::whereIn('status', ['draft', 'sent'])->sum('total');

        return [
            Stat::make('Chiffre d\'Affaire Réalisé', number_format($revenue, 0, ',', ' ') . ' FCFA')
                ->description('Total des factures payées')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->chart([10, 5, 20, 15, 30, 45]),
            Stat::make('Total Clients', $customersCount)
                ->description('Nombre de clients dans votre base')
                ->descriptionIcon('heroicon-m-users')
                ->color('info')
                ->chart([2, 5, 8, 12, 10, 15]),
            Stat::make('En cours de négociation', number_format($quotesPendingTotal, 0, ',', ' ') . ' FCFA')
                ->description('Total des devis en attente')
                ->descriptionIcon('heroicon-m-presentation-chart-line')
                ->color('warning')
                ->chart([30, 20, 45, 10, 60, 25]),
        ];
    }
}
