@extends('emails.layout')

@section('content')
    <h2>Bienvenue sur WariFlow !</h2>
    
    <p>Bonjour {{ $tenant->owner?->name ?? 'Partenaire' }},</p>
    
    <p>Nous sommes ravis de vous compter parmi nous. Votre espace de gestion **WariFlow** est désormais prêt et opérationnel.</p>
    
    <div class="panel">
        <strong>Période d'essai activée :</strong><br>
        • Durée : {{ $trialDays }} jours<br>
        • Fin de l'essai : {{ $tenant->trial_ends_at->format('d/m/Y') }}
    </div>
    
    <p>Profitez de ce temps pour explorer toutes nos fonctionnalités :</p>
    <ul>
        <li>Création de factures et devis professionnels.</li>
        <li>Suivi de votre trésorerie en temps réel.</li>
        <li>Gestion simplifiée de vos clients.</li>
    </ul>
    
    <div style="text-align: center;">
        <a href="{{ config('app.url') }}/app/login" class="btn">
            Accéder à mon tableau de bord
        </a>
    </div>

    <p style="margin-top: 30px;">Si vous avez des questions, notre équipe est à votre disposition pour vous accompagner dans la réussite de votre entreprise.</p>
    
    <p>À très vite,<br><strong>L'équipe WariFlow</strong></p>
@endsection
