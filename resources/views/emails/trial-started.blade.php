<x-mail::message>
# Bienvenue sur WariFlow !

Bonjour {{ $tenant->owner?->name ?? 'Partenaire' }},

Nous sommes ravis de vous compter parmi nous. Votre espace de gestion **WariFlow** est désormais prêt et votre période d'essai de **14 jours** a été activée automatiquement.

<x-mail::panel>
**Détails de votre accès :**
- **Entreprise :** {{ $tenant->id }}
- **Fin de l'essai :** {{ $tenant->trial_ends_at->format('d/m/Y') }}
</x-mail::panel>

Profitez de ce temps pour explorer toutes nos fonctionnalités :
- Création de factures et devis professionnels.
- Suivi de votre trésorerie en temps réel.
- Gestion simplifiée de vos clients.

<x-mail::button :url="config('app.url') . '/app/login'">
Accéder à mon tableau de bord
</x-mail::button>

Si vous avez des questions, notre équipe est là pour vous accompagner.

À très vite,<br>
L'équipe **{{ config('app.name') }}**
</x-mail::message>
