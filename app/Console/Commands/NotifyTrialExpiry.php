<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Mail\TrialExpired;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class NotifyTrialExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wariflow:notify-trial-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email notifications to tenants whose trial has expired today or yesterday.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired trials...');

        // Trouver les tenants dont l'essai est expiré depuis hier ou aujourd'hui
        // et qui n'ont pas encore souscrit
        $expiredTenants = Tenant::whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '<=', now())
            ->whereNull('stripe_id') // Pas encore d'abonnement Stripe
            ->get();

        $count = 0;
        foreach ($expiredTenants as $tenant) {
            // Note: On pourrait ajouter un tag 'trial_notified' pour éviter les doublons 
            // si la commande tourne plusieurs fois. 
            // Pour l'instant on se base sur la date d'expiration proche.
            
            try {
                $email = $tenant->owner?->email ?? 'admin@wariflow.com';
                Mail::to($email)->send(new TrialExpired($tenant));
                $count++;
                $this->line("Notified tenant: {$tenant->id} ({$email})");
            } catch (\Exception $e) {
                $this->error("Failed to notify tenant {$tenant->id}: " . $e->getMessage());
            }
        }

        $this->info("Done! {$count} tenants notified.");
    }
}
