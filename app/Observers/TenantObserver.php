<?php

namespace App\Observers;

use App\Models\Tenant;
use App\Mail\TrialStarted;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TenantObserver
{
    /**
     * Handle the Tenant "created" event.
     */
    public function created(Tenant $tenant): void
    {
        // On initialise les rôles et permissions pour le nouveau tenant
        $tenant->run(function () use ($tenant) {
            // Créer les rôles de base s'ils n'existent pas
            $ownerRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'owner']);
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'member']);

            // Donner toutes les permissions au rôle owner (simplifié)
            // Dans une vraie app, on utiliserait le Seeder complet
            $ownerRole->syncPermissions(\Spatie\Permission\Models\Permission::all());

            // Assigner le rôle au créateur
            if ($owner = $tenant->owner) {
                $owner->assignRole('owner');
            }
        });

        // Envoyer l'email de bienvenue
        try {
            \Illuminate\Support\Facades\Mail::to($tenant->owner?->email ?? 'admin@wariflow.com')
                ->send(new \App\Mail\TrialStarted($tenant));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Erreur d'envoi mail trial: " . $e->getMessage());
        }
    }

    /**
     * Handle the Tenant "updated" event.
     */
    public function updated(Tenant $tenant): void
    {
        //
    }

    /**
     * Handle the Tenant "deleted" event.
     */
    public function deleted(Tenant $tenant): void
    {
        //
    }

    /**
     * Handle the Tenant "restored" event.
     */
    public function restored(Tenant $tenant): void
    {
        //
    }

    /**
     * Handle the Tenant "force deleted" event.
     */
    public function forceDeleted(Tenant $tenant): void
    {
        //
    }
}
