<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merci pour votre paiement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #2563eb;
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .content {
            background-color: #f9fafb;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }

        .message {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .button {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
            font-weight: bold;
        }

        .button:hover {
            background-color: #1d4ed8;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 12px;
        }

        .order-info {
            background-color: #eff6ff;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }

        .order-info strong {
            color: #2563eb;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>🎉 Merci pour votre paiement !</h1>
    </div>

    <div class="content">
        <div class="message">
            <p>Bonjour <strong>{{ $user->name }}</strong>,</p>

            <p>Votre paiement a été reçu avec succès ! 👍</p>

            <p>Nous vous remercions pour votre achat. Votre commande a été enregistrée et sera traitée dans les plus brefs délais.</p>

            <div class="order-info">
                <p><strong>Numéro de commande :</strong> #{{ $order->id }}</p>
                <p><strong>Montant total :</strong> {{ number_format($order->total, 2, ',', ' ') }} €</p>
                <p><strong>Date :</strong> {{ $order->created_at->format('d/m/Y à H:i') }}</p>
            </div>

            <p>Votre facture est disponible en pièce jointe de cet email. Vous pouvez la télécharger et la conserver pour vos archives.</p>

            <p>Vous pouvez suivre l'état de votre commande à tout moment depuis votre espace client.</p>

            <a href="{{ route('orders.show', $order->id) }}" class="button">
                Voir ma commande
            </a>
        </div>

        <div class="footer">
            <p>Si vous avez des questions, n'hésitez pas à nous contacter.</p>
            <p>&copy; {{ date('Y') }} - Tous droits réservés</p>
        </div>
    </div>
</body>

</html>