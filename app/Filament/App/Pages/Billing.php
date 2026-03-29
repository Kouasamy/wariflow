<?php

namespace App\Filament\App\Pages;

use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use BackedEnum;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

class Billing extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';
    protected static string|\UnitEnum|null $navigationGroup = 'Paramètres';
    protected static ?string $title = 'Abonnement & Facturation';
    protected string $view = 'filament.app.pages.billing';

    public function getTrialDaysLeft(): int
    {
        $tenant = \tenant();
        if (!$tenant || !$tenant->trial_ends_at) return 0;
        
        return max(0, (int) Carbon::now()->diffInDays($tenant->trial_ends_at, false));
    }

    public function subscribe(string $planKey): mixed
    {
        $tenant = \tenant();
        $plan = Config::get("billing.plans.{$planKey}");
        $priceId = $plan['price_id'] ?? null;

        if (!$priceId || $priceId === 'price_basic_id_here' || str_contains($priceId, '_here')) {
            Notification::make()
                ->title('Configuration Stripe requise')
                ->body("L'ID de prix pour le plan {$planKey} n'est pas encore configuré.")
                ->danger()
                ->send();
            return null;
        }

        // Utiliser Stripe Checkout pour l'abonnement
        try {
            return $tenant->newSubscription('default', $priceId)
                ->checkout([
                    'success_url' => \route('filament.app.pages.billing'),
                    'cancel_url' => \route('filament.app.pages.billing'),
                    'locale' => 'fr',
                ]);
        } catch (\Exception $e) {
            \Filament\Notifications\Notification::make()
                ->title('Erreur Stripe')
                ->body("Impossible d'initier le paiement : " . $e->getMessage())
                ->danger()
                ->send();
            return null;
        }
    }

    protected function getHeaderActions(): array
    {
        $tenant = \tenant();

        if (!$tenant) return [];

        return [
            Action::make('manage_billing')
                ->label('Gérer mon compte Stripe')
                ->color('gray')
                ->url(fn () => $tenant->billingPortalUrl(\route('filament.app.pages.billing')))
                ->visible(fn () => $tenant->subscribed('default')),
        ];
    }
}
