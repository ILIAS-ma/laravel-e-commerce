<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Bon d'envoi - Commande #{{ $order->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }

        .header {
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .info-section {
            margin-bottom: 20px;
        }

        .info-section h2 {
            font-size: 14px;
            margin-bottom: 10px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }

        .info-row {
            margin-bottom: 5px;
        }

        .label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .items-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>BON D'ENVOI</h1>
        <p><strong>Commande #{{ $order->id }}</strong> - Date: {{ $order->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <div class="info-section">
        <h2>Adresse de livraison</h2>
        <div class="info-row">
            <span class="label">Nom:</span>
            <span>{{ $order->shipping_name ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="label">Adresse:</span>
            <span>{{ $order->shipping_address_line1 ?? 'N/A' }}</span>
        </div>
        @if($order->shipping_address_line2)
        <div class="info-row">
            <span class="label">Complément:</span>
            <span>{{ $order->shipping_address_line2 }}</span>
        </div>
        @endif
        <div class="info-row">
            <span class="label">Ville:</span>
            <span>
                @if($order->shipping_postal_code){{ $order->shipping_postal_code }} @endif
                {{ $order->shipping_city ?? 'N/A' }}
            </span>
        </div>
        @if($order->shipping_state)
        <div class="info-row">
            <span class="label">Région:</span>
            <span>{{ $order->shipping_state }}</span>
        </div>
        @endif
        <div class="info-row">
            <span class="label">Pays:</span>
            <span>{{ strtoupper($order->shipping_country ?? 'N/A') }}</span>
        </div>
        @if($order->shipping_phone)
        <div class="info-row">
            <span class="label">Téléphone:</span>
            <span>{{ $order->shipping_phone }}</span>
        </div>
        @endif
        @if($order->shipping_email)
        <div class="info-row">
            <span class="label">Email:</span>
            <span>{{ $order->shipping_email }}</span>
        </div>
        @endif
    </div>

    <div class="info-section">
        <h2>Informations client</h2>
        <div class="info-row">
            <span class="label">Nom:</span>
            <span>{{ $order->user->name }}</span>
        </div>
        <div class="info-row">
            <span class="label">Email:</span>
            <span>{{ $order->user->email }}</span>
        </div>
    </div>

    <div class="info-section">
        <h2>Articles à expédier</h2>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Produit supprimé' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price, 2) }} €</td>
                    <td>{{ number_format($item->price * $item->quantity, 2) }} €</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right; font-weight: bold;">Total:</td>
                    <td style="font-weight: bold;">{{ number_format($order->total, 2) }} €</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="info-section">
        <h2>Statut de la commande</h2>
        <div class="info-row">
            <span class="label">Statut:</span>
            <span>
                @if($order->status === 'paid') Payé
                @elseif($order->status === 'processing') En préparation
                @elseif($order->status === 'shipped') Expédié
                @elseif($order->status === 'delivered') Livré
                @elseif($order->status === 'cancelled') Annulé
                @else En attente
                @endif
            </span>
        </div>
    </div>

    <div class="footer">
        <p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>Commande #{{ $order->id }} - Total: {{ number_format($order->total, 2) }} €</p>
    </div>
</body>

</html>
