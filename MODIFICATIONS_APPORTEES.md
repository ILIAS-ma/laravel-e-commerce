# 📝 Récapitulatif des Modifications - Système de Facturation Automatique

## 🎯 Objectif

Créer un système complet qui génère automatiquement une facture PDF et l'envoie par email au client lorsqu'un paiement Stripe est réussi.

---

## ✅ Fichiers Créés

### 1. Contrôleur Webhook Stripe

**Fichier :** `app/Http/Controllers/StripeWebhookController.php`

**Fonctionnalités :**

-   Reçoit les webhooks Stripe (`payment_intent.succeeded`)
-   Vérifie la signature du webhook pour la sécurité
-   Récupère la commande via les metadata (`user_id`, `order_id`)
-   Met à jour le statut de la commande (`paid` + `paid_at`)
-   Génère la facture PDF via `InvoiceService`
-   Envoie l'email avec la facture via `PaymentSuccessMail`

**Méthodes principales :**

-   `handle()` - Point d'entrée du webhook
-   `handlePaymentIntentSucceeded()` - Traite l'événement de paiement réussi
-   `processSuccessfulPayment()` - Génère facture et envoie email

---

### 2. Service de Génération de Factures

**Fichier :** `app/Services/InvoiceService.php`

**Fonctionnalités :**

-   Génère des factures PDF avec DomPDF
-   Utilise le template Blade `pdf.invoice`
-   Stocke les factures dans `storage/app/invoices/`
-   Nom de fichier : `invoice_{order_id}_{date}.pdf`

**Méthode principale :**

-   `generateInvoicePDF($order)` - Génère et sauvegarde la facture PDF

---

### 3. Mailable pour Email de Confirmation

**Fichier :** `app/Mail/PaymentSuccessMail.php`

**Fonctionnalités :**

-   Email de confirmation de paiement
-   Attache automatiquement la facture PDF
-   Utilise le template `emails.payment.success`
-   Sujet : "Merci pour votre paiement"

**Propriétés publiques :**

-   `$user` - L'utilisateur
-   `$order` - La commande
-   `$invoicePath` - Chemin vers la facture PDF

---

### 4. Template PDF de Facture

**Fichier :** `resources/views/pdf/invoice.blade.php`

**Contenu :**

-   En-tête avec numéro de facture et date
-   Informations client (nom, email, adresse)
-   Informations commande (ID, dates, statut)
-   Tableau des produits (nom, quantité, prix unitaire, total)
-   Totaux (sous-total, frais de livraison si applicable, total TTC)
-   Style professionnel avec couleurs bleues

**Variables disponibles :**

-   `$order` - La commande avec relations chargées
-   `$user` - L'utilisateur

---

### 5. Template Email de Confirmation

**Fichier :** `resources/views/emails/payment/success.blade.php`

**Contenu :**

-   Titre : "🎉 Merci pour votre paiement !"
-   Message personnalisé avec nom du client
-   Informations de la commande (numéro, montant, date)
-   Bouton "Voir ma commande" (lien vers `/orders/{id}`)
-   Style responsive et moderne

**Variables disponibles :**

-   `$user` - L'utilisateur
-   `$order` - La commande
-   `$invoicePath` - Chemin vers la facture (pour l'attachement)

---

### 6. Migration : Ajout du champ `paid_at`

**Fichier :** `database/migrations/2025_11_16_092611_add_paid_at_to_orders_table.php`

**Modifications :**

-   Ajoute la colonne `paid_at` (timestamp nullable) à la table `orders`
-   Positionnée après la colonne `status`

**Pour exécuter :**

```bash
php artisan migrate
```

---

## 🔄 Fichiers Modifiés

### 1. Modèle Order

**Fichier :** `app/Models/Order.php`

**Modifications :**

-   Ajout de `'paid_at'` dans `$fillable`
-   Ajout de `$casts` avec `'paid_at' => 'datetime'`

**Avant :**

```php
protected $fillable = [
    'user_id',
    'total',
    'status',
    // ...
];
```

**Après :**

```php
protected $fillable = [
    'user_id',
    'total',
    'status',
    'paid_at',  // ← Ajouté
    // ...
];

protected $casts = [
    'paid_at' => 'datetime',  // ← Ajouté
];
```

---

### 2. Configuration Services

**Fichier :** `config/services.php`

**Modifications :**

-   Ajout de `'webhook_secret'` dans la configuration Stripe

**Avant :**

```php
'stripe' => [
    'key' => env('STRIPE_KEY'),
    'secret' => env('STRIPE_SECRET'),
],
```

**Après :**

```php
'stripe' => [
    'key' => env('STRIPE_KEY'),
    'secret' => env('STRIPE_SECRET'),
    'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),  // ← Ajouté
],
```

---

### 3. Routes Web

**Fichier :** `routes/web.php`

**Modifications :**

-   Ajout de l'import `StripeWebhookController`
-   Ajout de la route webhook `/stripe/webhook`

**Ajouté :**

```php
use App\Http\Controllers\StripeWebhookController;

// Webhook Stripe (sans middleware CSRF car c'est un webhook externe)
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])
    ->name('stripe.webhook');
```

---

### 4. Configuration Middleware

**Fichier :** `bootstrap/app.php`

**Modifications :**

-   Exclusion de la route webhook du middleware CSRF

**Avant :**

```php
->withMiddleware(function (Middleware $middleware): void {
    //
})
```

**Après :**

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->validateCsrfTokens(except: [
        'stripe/webhook',  // ← Ajouté
    ]);
})
```

---

## 📋 Variables d'Environnement à Ajouter

Dans votre fichier `.env`, ajoutez :

```env
# Stripe Webhook Secret (obtenu depuis Stripe Dashboard)
STRIPE_WEBHOOK_SECRET=whsec_...
```

**Comment l'obtenir :**

1. Allez sur [Stripe Dashboard](https://dashboard.stripe.com)
2. **Developers** > **Webhooks**
3. Créez un endpoint : `https://votre-domaine.com/stripe/webhook`
4. Sélectionnez l'événement : `payment_intent.succeeded`
5. Copiez le **Signing secret** (commence par `whsec_`)

---

## 🔐 Sécurité

### Vérification de Signature

Le contrôleur vérifie automatiquement que le webhook vient bien de Stripe en utilisant le `STRIPE_WEBHOOK_SECRET`.

### Exclusion CSRF

La route webhook est exclue du middleware CSRF car c'est un appel externe depuis Stripe.

---

## 📦 Dépendances

Toutes les dépendances sont déjà installées :

-   ✅ `barryvdh/laravel-dompdf` - Génération PDF
-   ✅ `stripe/stripe-php` - SDK Stripe

---

## 🚀 Workflow Complet

1. **Client paie** → Stripe Checkout Session créée
2. **Paiement réussi** → Stripe envoie webhook `payment_intent.succeeded`
3. **Webhook reçu** → `StripeWebhookController@handle`
4. **Vérification** → Signature vérifiée
5. **Récupération** → Commande récupérée via metadata
6. **Mise à jour** → Statut = `paid`, `paid_at` = maintenant
7. **Génération** → Facture PDF créée via `InvoiceService`
8. **Envoi** → Email avec facture via `PaymentSuccessMail`
9. **Client reçoit** → Email avec facture PDF en pièce jointe

---

## ⚠️ Important : Metadata dans PaymentIntent

Pour que le webhook fonctionne, vous devez passer les metadata suivantes lors de la création du PaymentIntent :

```php
$paymentIntent = \Stripe\PaymentIntent::create([
    'amount' => $amount,
    'currency' => 'eur',
    'metadata' => [
        'user_id' => $user->id,
        'order_id' => $order->id,
    ],
]);
```

**Note :** Si vous utilisez `Checkout\Session` (comme dans votre `CheckoutController` actuel), vous pouvez passer les metadata via :

```php
$session = Session::create([
    // ...
    'payment_intent_data' => [
        'metadata' => [
            'user_id' => Auth::id(),
            'order_id' => $order->id,
        ],
    ],
]);
```

### ⚠️ IMPORTANT : Adaptation nécessaire pour votre CheckoutController

Votre `CheckoutController` actuel crée la commande **après** le paiement (dans la méthode `success()`). Pour que le webhook fonctionne avec les metadata, vous avez deux options :

**Option A (Recommandée) :** Créer la commande avant le paiement

-   Créez la commande avec le statut `pending` avant de créer la session Stripe
-   Passez l'`order_id` dans les metadata du PaymentIntent
-   Le webhook pourra alors récupérer la commande et générer la facture

**Option B :** Adapter le webhook pour gérer `checkout.session.completed`

-   Ajoutez la gestion de l'événement `checkout.session.completed` dans le webhook
-   Récupérez l'`order_id` depuis les metadata de la session ou depuis la base de données (via l'email ou d'autres identifiants)

**Option C :** Utiliser les deux événements

-   Le webhook actuel gère `payment_intent.succeeded` (nécessite metadata)
-   Vous pouvez aussi écouter `checkout.session.completed` et chercher la commande par email/utilisateur

---

## 📁 Structure des Fichiers

```
app/
├── Http/
│   └── Controllers/
│       └── StripeWebhookController.php  ← NOUVEAU
├── Mail/
│   └── PaymentSuccessMail.php          ← NOUVEAU
├── Models/
│   └── Order.php                        ← MODIFIÉ
└── Services/
    └── InvoiceService.php               ← NOUVEAU

database/
└── migrations/
    └── 2025_11_16_092611_add_paid_at_to_orders_table.php  ← NOUVEAU

resources/
└── views/
    ├── emails/
    │   └── payment/
    │       └── success.blade.php        ← NOUVEAU
    └── pdf/
        └── invoice.blade.php            ← NOUVEAU

routes/
└── web.php                              ← MODIFIÉ

config/
└── services.php                         ← MODIFIÉ

bootstrap/
└── app.php                              ← MODIFIÉ
```

---

## ✅ Checklist de Vérification

-   [x] Contrôleur webhook créé
-   [x] Service de génération PDF créé
-   [x] Mailable créé
-   [x] Templates PDF et email créés
-   [x] Migration créée
-   [x] Modèle Order mis à jour
-   [x] Configuration Stripe mise à jour
-   [x] Route webhook ajoutée
-   [x] Middleware CSRF configuré
-   [ ] Migration exécutée (`php artisan migrate`)
-   [ ] `STRIPE_WEBHOOK_SECRET` configuré dans `.env`
-   [ ] Webhook configuré dans Stripe Dashboard

---

## 🧪 Tests à Effectuer

1. **Test de génération PDF :**

    ```bash
    php artisan tinker
    ```

    ```php
    $order = App\Models\Order::with(['user', 'items.product'])->first();
    $service = new App\Services\InvoiceService();
    $path = $service->generateInvoicePDF($order);
    ```

2. **Test d'envoi email :**

    ```php
    Mail::to($order->user->email)->send(
        new App\Mail\PaymentSuccessMail($order->user, $order, $path)
    );
    ```

3. **Test du webhook :**
    - Utiliser Stripe CLI : `stripe trigger payment_intent.succeeded`
    - Ou depuis Stripe Dashboard : Send test webhook

---

## 📚 Documentation Complémentaire

-   `GUIDE_COMPLET.md` - Guide complet d'utilisation
-   `STRIPE_WEBHOOK_SETUP.md` - Configuration détaillée du webhook Stripe

---

**Date de création :** 16 novembre 2025  
**Version Laravel :** 12.0+  
**Statut :** ✅ Prêt à l'emploi
