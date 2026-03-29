<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Devis {{ $quote->number }}</title>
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
            color: #2d3748;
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
            color: #2d3748;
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
            background: #edf2f7;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
            color: #4a5568;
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
        $symbol = $currencySymbols[$quote->currency ?? 'XOF'] ?? 'CFA';
    @endphp

    <table class="header">
        <tr>
            <td>
                <div class="company-name">WariFlow</div>
                <div class="platform-badge">Compte : {{ tenant('id') }}</div>
                <div style="font-size: 12px; color: #888; margin-top: 5px;">Devis Professionnel</div>
            </td>
            <td style="text-align: right;">
                <div class="invoice-title">DEVIS</div>
                <div style="font-size: 14px; color: #555; margin-top: 5px;">N° {{ $quote->number }}</div>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td>
                <div class="details-title">Devis pour :</div>
                <div style="font-size: 16px; font-weight: bold;">{{ $quote->customer->name ?? 'Client Inconnu' }}</div>
                @if($quote->customer && $quote->customer->address)
                    <div>{{ $quote->customer->address }}</div>
                @endif
                @if($quote->customer && $quote->customer->city)
                    <div>{{ $quote->customer->city }}</div>
                @endif
                @if($quote->customer && $quote->customer->email)
                    <div>{{ $quote->customer->email }}</div>
                @endif
                @if($quote->customer && $quote->customer->phone)
                    <div>{{ $quote->customer->phone }}</div>
                @endif
            </td>
            <td style="text-align: right;">
                <div class="details-title">Détails :</div>
                <div><strong>Date d'émission :</strong> {{ \Carbon\Carbon::parse($quote->issue_date)->format('d/m/Y') }}</div>
                @if($quote->expiry_date)
                    <div><strong>Valide jusqu'au :</strong> {{ \Carbon\Carbon::parse($quote->expiry_date)->format('d/m/Y') }}</div>
                @endif
                <div><strong>Statut :</strong> {{ ucfirst($quote->status) }}</div>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Description / Produit</th>
                <th class="text-right">Qté</th>
                <th class="text-right">Prix Unitaire</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quote->items as $item)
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
            <td>{{ number_format($quote->subtotal, 0, ',', ' ') }} {{ $symbol }}</td>
        </tr>
        <tr>
            <td>TVA (18%) :</td>
            <td>{{ number_format($quote->tax_total, 0, ',', ' ') }} {{ $symbol }}</td>
        </tr>
        <tr class="total-row">
            <td>Total Global :</td>
            <td>{{ number_format($quote->total, 0, ',', ' ') }} {{ $symbol }}</td>
        </tr>
    </table>

    <div class="footer">
        Ce devis vous est proposé par la plateforme <strong>WariFlow</strong>. <br>
        Merci de nous contacter pour toute modification.
    </div>

</body>
</html>
