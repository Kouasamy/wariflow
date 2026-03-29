<?php

namespace App\Filament\App\Widgets;

use Filament\Widgets\ChartWidget;

class RevenueChartWidget extends ChartWidget
{
    protected ?string $heading = 'Évolution du Chiffre d\'Affaire (7 Jours)';

    protected function getData(): array
    {
        // On utilise une requête manuelle pour les 7 derniers jours pour plus de précision.
        
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->format('Y-m-d'));
        
        $revenueData = $days->map(function ($date) {
            return \App\Models\Invoice::where('status', 'paid')
                ->whereDate('updated_at', $date)
                ->sum('total');
        });

        return [
            'datasets' => [
                [
                    'label' => 'Recettes (FCFA)',
                    'data' => $revenueData->toArray(),
                    'fill' => 'start',
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                ],
            ],
            'labels' => $days->map(fn($date) => \Carbon\Carbon::parse($date)->translatedFormat('D d M'))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
