<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Subscription Plans
    |--------------------------------------------------------------------------
    |
    | Here you may define the plans available for your application.
    | Each plan should correspond to a Stripe Price ID.
    |
    */

    'plans' => [
        'basic' => [
            'name' => 'Basique',
            'price_id' => env('STRIPE_PRICE_BASIC', 'price_basic_id_here'),
            'price_amount' => 5000,
            'currency' => 'XOF',
            'interval' => 'mois',
            'description' => 'Idéal pour les petites entreprises débutantes.',
            'features' => [
                'Jusqu\'à 50 factures/mois',
                '1 utilisateur',
                'Support par email',
            ],
        ],
        'pro' => [
            'name' => 'Professionnel',
            'price_id' => env('STRIPE_PRICE_PREMIUM', 'price_premium_id_here'),
            'price_amount' => 15000,
            'currency' => 'XOF',
            'interval' => 'mois',
            'description' => 'Pour les entreprises en pleine croissance.',
            'features' => [
                'Factures illimitées',
                '5 utilisateurs',
                'Support prioritaire',
                'Analyses avancées',
            ],
        ],
        'business' => [
            'name' => 'Business',
            'price_id' => env('STRIPE_PRICE_BUSINESS', 'price_business_id_here'),
            'price_amount' => 30000,
            'currency' => 'XOF',
            'interval' => 'mois',
            'description' => 'La solution complète pour les grandes structures.',
            'features' => [
                'Tout ce qu\'il y a dans Pro',
                'Utilisateurs illimités',
                'Accompagnement dédié',
                'API Access',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Trial Period
    |--------------------------------------------------------------------------
    |
    | Define the number of days for the initial trial period after registration.
    |
    */

    'trial_days' => env('TRIAL_DAYS', 14),
];
