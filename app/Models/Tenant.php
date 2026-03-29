<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Laravel\Cashier\Billable;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains, Billable;

    protected $casts = [
        'trial_ends_at' => 'datetime',
    ];

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'plan',
            'owner_id',
            'stripe_id',
            'pm_type',
            'pm_last_four',
            'trial_ends_at',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($tenant) {
            // Activer une période d'essai dynamique par défaut
            $days = config('billing.trial_days', 14);
            $tenant->trial_ends_at = now()->addDays($days);
        });
    }
}
