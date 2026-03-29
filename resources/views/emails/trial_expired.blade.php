@extends('emails.layout')

@section('content')
    <h2>Votre période d'essai est terminée</h2>
    
    <p>Bonjour {{ $tenant->owner?->name ?? 'Partenaire' }},</p>
    
    <p>Nous espérons que vous avez apprécié votre expérience sur **WariFlow** au cours des derniers jours.</p>
    
    <div class="panel" style="border-left: 4px solid #ef4444; background: rgba(239, 68, 68, 0.05);">
        <strong>Accès restreint :</strong><br>
        Votre période d'essai gratuite a pris fin le {{ $tenant->trial_ends_at->format('d/m/Y') }}. Pour continuer à accéder à votre tableau de bord et à vos données, nous vous invitons à choisir un plan d'abonnement.
    </div>
    
    <p>Ne perdez pas le fil de votre gestion :</p>
    <ul>
        <li>Récupérez l'accès à vos factures et devis.</li>
        <li>Reprenez le suivi de votre trésorerie.</li>
        <li>Bénéficiez d'un support prioritaire.</li>
    </ul>
    
    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ config('app.url') }}/app/billing" class="btn" style="background-color: #ef4444;">
            Choisir mon abonnement
        </a>
    </div>

    <p style="margin-top: 30px;">Besoin d'un délai supplémentaire ou d'une démonstration personnalisée ? Répondez simplement à cet email, notre équipe est là pour vous aider.</p>
    
    <p>À très vite,<br><strong>L'équipe WariFlow</strong></p>
@endsection
