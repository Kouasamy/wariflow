@extends('emails.layout')

@section('content')
    <h2>Facture : {{ $invoice->number }}</h2>
    
    <p>Bonjour {{ $invoice->customer->name }},</p>
    
    <p>Nous vous adressons votre facture pour les services fournis par WariFlow.</p>
    
    <div class="panel">
        <strong>Récapitulatif :</strong><br>
        • Montant Total : {{ number_format($invoice->total, 0, ',', ' ') }} {{ $invoice->currency ?? 'XOF' }}<br>
        @if($invoice->due_date)
            • Date d'échéance : {{ $invoice->due_date->format('d/m/Y') }}
        @endif
    </div>
    
    <p>Le document PDF d'origine est joint en pièce attachée.</p>
    
    <div style="text-align: center;">
        <a href="{{ config('app.url') }}/app/invoices/{{ $invoice->id }}/pay" class="btn">
            Payer en ligne
        </a>
    </div>

    <p style="margin-top: 30px;">Pour toute question relative à cette facture, notre service comptabilité est à votre écoute.</p>
    
    <p>Cordialement,<br><strong>L'équipe WariFlow</strong></p>
@endsection
