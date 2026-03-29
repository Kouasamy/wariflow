<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Facture {{ $invoice->number }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            width: 100%;
            margin-bottom: 40px;
        }
        .header td {
            vertical-align: top;
        }
        .company-name {
            font-size: 28px;
            font-weight: bold;
            color: #e65c00;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .invoice-title {
            font-size: 30px;
            color: #333;
            text-align: right;
            font-weight: 300;
        }
        .info-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .info-table td {
            width: 50%;
            vertical-align: top;
        }
        .details-title {
            font-weight: bold;
            margin-bottom: 5px;
            color: #777;
            text-transform: uppercase;
            font-size: 12px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th {
            background-color: #f7f7f7;
            padding: 10px;
            border-bottom: 2px solid #ddd;
            text-align: left;
            font-size: 14px;
        }
        .items-table th.text-right {
            text-align: right;
        }
        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }
        .items-table td.text-right {
            text-align: right;
        }
        .totals-table {
            width: 50%;
            float: right;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 8px 10px;
            text-align: right;
            font-size: 14px;
        }
        .totals-table .total-row {
            font-weight: bold;
            font-size: 18px;
            border-top: 2px solid #333;
            color: #e65c00;
        }
        .footer {
            clear: both;
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .platform-badge {
            display: inline-block;
            background: #eee;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
            color: #555;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    @php
        $currencySymbols = [
            'XOF' => 'CFA',
            'USD' => '$',
            'EUR' => '€',
        ];
        $symbol = $currencySymbols[$invoice->currency ?? 'XOF'] ?? 'CFA';
    @endphp

    <table class="header">
        <tr>
            <td>
                <div class="company-name">WariFlow</div>
                <div class="platform-badge">Compte : {{ tenant('id') }}</div>
                <div style="font-size: 12px; color: #888; margin-top: 5px;">Système de Facturation PME</div>
            </td>
            <td style="text-align: right;">
                <div class="invoice-title">FACTURE</div>
                <div style="font-size: 14px; color: #555; margin-top: 5px;">N° {{ $invoice->number }}</div>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td>
                <div class="details-title">Facturé à :</div>
                <div style="font-size: 16px; font-weight: bold;">{{ $invoice->customer->name ?? 'Client Inconnu' }}</div>
                @if($invoice->customer && $invoice->customer->address)
                    <div>{{ $invoice->customer->address }}</div>
                @endif
                @if($invoice->customer && $invoice->customer->city)
                    <div>{{ $invoice->customer->city }}</div>
                @endif
                @if($invoice->customer && $invoice->customer->email)
                    <div>{{ $invoice->customer->email }}</div>
                @endif
                @if($invoice->customer && $invoice->customer->phone)
                    <div>{{ $invoice->customer->phone }}</div>
                @endif
            </td>
            <td style="text-align: right;">
                <div class="details-title">Détails :</div>
                <div><strong>Date de facturation :</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') }}</div>
                @if($invoice->due_date)
                    <div><strong>Date d'échéance :</strong> {{ \Carbon\Carbon::parse($invoice->due_date)->format('d/m/Y') }}</div>
                @endif
                <div><strong>Statut :</strong> {{ ucfirst($invoice->status) }}</div>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Description / Article</th>
                <th class="text-right">Qté</th>
                <th class="text-right">Prix Unitaire</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product->name ?? 'Article' }}</strong>
                        @if($item->description)
                            <br><small style="color: #666;">{{ $item->description }}</small>
                        @endif
                    </td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->unit_price, 0, ',', ' ') }} {{ $symbol }}</td>
                    <td class="text-right">{{ number_format($item->total, 0, ',', ' ') }} {{ $symbol }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td>Sous-total :</td>
            <td>{{ number_format($invoice->subtotal, 0, ',', ' ') }} {{ $symbol }}</td>
        </tr>
        <tr>
            <td>TVA (18%) :</td>
            <td>{{ number_format($invoice->tax_total, 0, ',', ' ') }} {{ $symbol }}</td>
        </tr>
        <tr class="total-row">
            <td>Total TTC :</td>
            <td>{{ number_format($invoice->total, 0, ',', ' ') }} {{ $symbol }}</td>
        </tr>
    </table>

    <div class="footer">
        Merci pour votre confiance. <br>
        Ce document a été généré via la plateforme <strong>WariFlow</strong> - La solution de gestion des PME.
    </div>

</body>
</html>
