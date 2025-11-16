<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture #{{ $order->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 30px;
        }

        .header {
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2563eb;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header .invoice-number {
            font-size: 14px;
            color: #666;
        }

        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .info-block {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .info-block h3 {
            font-size: 14px;
            color: #2563eb;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .info-block p {
            margin: 5px 0;
            color: #555;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .items-table thead {
            background-color: #2563eb;
            color: white;
        }

        .items-table th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .items-table tbody tr:hover {
            background-color: #f9fafb;
        }

        .text-right {
            text-align: right;
        }

        .totals {
            margin-top: 20px;
            margin-left: auto;
            width: 300px;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .totals-row.total {
            font-size: 16px;
            font-weight: bold;
            color: #2563eb;
            border-top: 2px solid #2563eb;
            border-bottom: 2px solid #2563eb;
            padding: 12px 0;
            margin-top: 10px;
        }

        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>FACTURE</h1>
            <div class="invoice-number">Facture N° {{ $order->id }} - Date : {{ $order->created_at->format('d/m/Y') }}</div>
        </div>

        <div class="info-section">
            <div class="info-block">
                <h3>Informations Client</h3>
                <p><strong>{{ $user->name }}</strong></p>
                <p>{{ $user->email }}</p>
                @if($order->shipping_address_line1)
                <p>{{ $order->shipping_address_line1 }}</p>
                @if($order->shipping_address_line2)
                <p>{{ $order->shipping_address_line2 }}</p>
                @endif
                <p>{{ $order->shipping_postal_code }} {{ $order->shipping_city }}</p>
                @if($order->shipping_state)
                <p>{{ $order->shipping_state }}</p>
                @endif
                <p>{{ $order->shipping_country }}</p>
                @endif
            </div>
            <div class="info-block">
                <h3>Informations Commande</h3>
                <p><strong>Commande N° :</strong> {{ $order->id }}</p>
                <p><strong>Date de commande :</strong> {{ $order->created_at->format('d/m/Y à H:i') }}</p>
                @if($order->paid_at)
                <p><strong>Date de paiement :</strong> {{ $order->paid_at->format('d/m/Y à H:i') }}</p>
                @endif
                <p><strong>Statut :</strong> {{ ucfirst($order->status) }}</p>
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th class="text-right">Quantité</th>
                    <th class="text-right">Prix unitaire</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Produit supprimé' }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->price, 2, ',', ' ') }} €</td>
                    <td class="text-right">{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} €</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            @if($order->shipping_cost && $order->shipping_cost > 0)
            <div class="totals-row">
                <span>Sous-total :</span>
                <span>{{ number_format($order->total - $order->shipping_cost, 2, ',', ' ') }} €</span>
            </div>
            <div class="totals-row">
                <span>Frais de livraison :</span>
                <span>{{ number_format($order->shipping_cost, 2, ',', ' ') }} €</span>
            </div>
            @endif
            <div class="totals-row total">
                <span>TOTAL TTC :</span>
                <span>{{ number_format($order->total, 2, ',', ' ') }} €</span>
            </div>
        </div>

        <div class="footer">
            <p>Merci pour votre achat !</p>
            <p>Cette facture est générée automatiquement et fait foi de preuve d'achat.</p>
        </div>
    </div>
</body>

</html>