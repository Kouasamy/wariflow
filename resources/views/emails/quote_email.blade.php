@extends('emails.layout')

@section('content')
    <h2>Nouveau Devis : {{ $quote->number }}</h2>
    
    <p>Bonjour {{ $quote->customer->name }},</p>
    
    <p>Nous avons le plaisir de vous transmettre le devis détaillé pour votre demande.</p>
    
    <div class="panel">
        <strong>Récapitulatif :</strong><br>
        • Montant Total : {{ number_format($quote->total, 0, ',', ' ') }} {{ $quote->currency ?? 'XOF' }}<br>
        @if($quote->expiry_date)
            • Date de validité : {{ $quote->expiry_date->format('d/m/Y') }}
        @endif
    </div>
    
    <p>Le document PDF complet est joint à cet email pour vos dossiers.</p>
    
    <div style="text-align: center;">
        <a href="{{ config('app.url') }}/app/quotes/{{ $quote->id }}" class="btn">
            Consulter & Accepter en ligne
        </a>
    </div>

    <p style="margin-top: 30px;">Si vous avez des questions ou si vous souhaitez apporter des modifications, n'hésitez pas à nous contacter.</p>
    
    <p>Bien cordialement,<br><strong>L'équipe WariFlow</strong></p>
@endsection
