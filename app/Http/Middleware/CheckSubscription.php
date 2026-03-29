<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = \tenant();

        // Si pas de tenant (dev/admin central), on continue
        if (!$tenant) {
            return $next($request);
        }

        // Ne pas rediriger si on est déjà sur la page de billing ou si c'est une requête de déconnexion
        // Ne pas rediriger si on est déjà sur la page de billing, sur la route de réparation, ou si c'est une requête Livewire/Auth
        if ($request->routeIs('filament.app.pages.billing') || 
            $request->is('fix-trial') || 
            $request->is('logout') || 
            $request->is('livewire/*')) {
            return $next($request);
        }

        // Vérifier l'accès (Période d'essai active OU Abonnement actif)
        $hasActiveTrial = $tenant->trial_ends_at && $tenant->trial_ends_at->isFuture();

        if ($hasActiveTrial || $tenant->subscribed('default')) {
            return $next($request);
        }

        // Redirection vers la page de facturation si l'accès est expiré
        return \redirect()->to(\Filament\Facades\Filament::getPanel('app')->getUrl() . '/billing');
    }
}
