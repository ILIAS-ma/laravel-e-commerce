# 🚀 Guide Complet - Système de Facturation Automatique

## 📋 Table des matières

1. [Installation et Configuration](#installation-et-configuration)
2. [Lancement du Serveur](#lancement-du-serveur)
3. [Configuration de la Base de Données](#configuration-de-la-base-de-données)
4. [Configuration Stripe](#configuration-stripe)
5. [Test du Système](#test-du-système)
6. [Dépannage](#dépannage)

---

## 🔧 Installation et Configuration

### 1. Vérifier les dépendances

Les packages nécessaires sont déjà installés :

-   ✅ `barryvdh/laravel-dompdf` (génération PDF)
-   ✅ `stripe/stripe-php` (intégration Stripe)

Si besoin, réinstaller :

```bash
composer install
```

### 2. Configuration de l'environnement

Vérifiez que votre fichier `.env` contient les variables suivantes :

```env
# Application
APP_NAME="Mon E-commerce"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

# Base de données (SQLite par défaut)
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# OU MySQL si vous préférez
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=mon_ecommerce
# DB_USERNAME=root
# DB_PASSWORD=

# Stripe
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...

# Email (pour envoyer les factures)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre_username
MAIL_PASSWORD=votre_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 🗄️ Configuration de la Base de Données

### Option 1 : SQLite (Recommandé pour le développement)

1. Vérifiez que le fichier existe :

```bash
# Le fichier devrait être à : database/database.sqlite
ls database/database.sqlite
```

2. Si le fichier n'existe pas, créez-le :

```bash
touch database/database.sqlite
```

3. Exécutez les migrations :

```bash
php artisan migrate
```

### Option 2 : MySQL

1. Créez la base de données :

```sql
CREATE DATABASE mon_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Configurez `.env` avec les informations MySQL

3. Exécutez les migrations :

```bash
php artisan migrate
```

### Vérifier l'état des migrations

```bash
php artisan migrate:status
```

---

## 🚀 Lancement du Serveur

### Méthode 1 : Serveur de développement simple

```bash
php artisan serve
```

Le serveur sera accessible sur : **http://localhost:8000**

### Méthode 2 : Avec Vite (Frontend + Backend)

```bash
# Terminal 1 : Serveur Laravel
php artisan serve

# Terminal 2 : Vite (compilation des assets)
npm run dev
# ou
pnpm dev
```

### Méthode 3 : Script de développement complet (Recommandé)

Le projet contient un script `dev` dans `composer.json` :

```bash
composer run dev
```

Ce script lance automatiquement :

-   ✅ Serveur Laravel (port 8000)
-   ✅ Queue worker (pour les emails en arrière-plan)
-   ✅ Pail (logs en temps réel)
-   ✅ Vite (compilation des assets)

**Note :** Pour Windows, vous devrez peut-être utiliser PowerShell ou Git Bash.

### Méthode 4 : Avec Laravel Sail (Docker)

Si vous utilisez Docker :

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate
```

---

## 📧 Configuration Email

### Pour les tests locaux : Mailtrap (Recommandé)

1. Créez un compte sur [Mailtrap.io](https://mailtrap.io)
2. Créez une inbox de test
3. Copiez les identifiants dans `.env` :

```env
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre_username_mailtrap
MAIL_PASSWORD=votre_password_mailtrap
```

### Pour la production

Configurez avec votre service email (SendGrid, Mailgun, etc.)

---

## 💳 Configuration Stripe

### 1. Obtenir les clés API

1. Connectez-vous à [Stripe Dashboard](https://dashboard.stripe.com)
2. Allez dans **Developers** > **API keys**
3. Copiez :
    - **Publishable key** → `STRIPE_KEY` dans `.env`
    - **Secret key** → `STRIPE_SECRET` dans `.env`

### 2. Configurer le Webhook

1. Dans Stripe Dashboard : **Developers** > **Webhooks**
2. Cliquez sur **Add endpoint**
3. URL : `https://votre-domaine.com/stripe/webhook`
    - Pour les tests locaux, utilisez [Stripe CLI](#stripe-cli-pour-les-tests-locaux)
4. Sélectionnez l'événement : **`payment_intent.succeeded`**
5. Copiez le **Signing secret** (commence par `whsec_`)
6. Ajoutez-le dans `.env` : `STRIPE_WEBHOOK_SECRET=whsec_...`

### 3. Stripe CLI pour les tests locaux

Installez [Stripe CLI](https://stripe.com/docs/stripe-cli) :

```bash
# Windows (avec Chocolatey)
choco install stripe

# Ou téléchargez depuis : https://github.com/stripe/stripe-cli/releases
```

Puis lancez le forwarding :

```bash
stripe listen --forward-to localhost:8000/stripe/webhook
```

Cela vous donnera un `whsec_...` temporaire à mettre dans `.env`

---

## 🧪 Test du Système

### 1. Tester la génération de facture

```bash
php artisan tinker
```

```php
$order = App\Models\Order::with(['user', 'items.product'])->first();
$service = new App\Services\InvoiceService();
$path = $service->generateInvoicePDF($order);
echo $path;
```

Vérifiez que le fichier existe : `storage/app/invoices/invoice_X.pdf`

### 2. Tester l'envoi d'email

```bash
php artisan tinker
```

```php
$order = App\Models\Order::with(['user', 'items.product'])->first();
$service = new App\Services\InvoiceService();
$path = $service->generateInvoicePDF($order);
Mail::to($order->user->email)->send(
    new App\Mail\PaymentSuccessMail($order->user, $order, $path)
);
```

### 3. Tester le webhook Stripe

Avec Stripe CLI :

```bash
stripe trigger payment_intent.succeeded
```

Ou depuis le Dashboard Stripe : **Developers** > **Webhooks** > Votre endpoint > **Send test webhook**

---

## 📝 Modifications Apportées

### Fichiers créés :

1. ✅ `app/Http/Controllers/StripeWebhookController.php`

    - Gère les webhooks Stripe
    - Vérifie les signatures
    - Génère les factures et envoie les emails

2. ✅ `app/Services/InvoiceService.php`

    - Service pour générer les factures PDF

3. ✅ `app/Mail/PaymentSuccessMail.php`

    - Mailable pour l'email de confirmation avec facture

4. ✅ `resources/views/pdf/invoice.blade.php`

    - Template de facture PDF

5. ✅ `resources/views/emails/payment/success.blade.php`

    - Template d'email de confirmation

6. ✅ `database/migrations/2025_11_16_092611_add_paid_at_to_orders_table.php`
    - Migration pour ajouter le champ `paid_at`

### Fichiers modifiés :

1. ✅ `app/Models/Order.php`

    - Ajout de `paid_at` dans `$fillable` et `$casts`

2. ✅ `config/services.php`

    - Ajout de `webhook_secret` pour Stripe

3. ✅ `routes/web.php`

    - Ajout de la route `/stripe/webhook`

4. ✅ `bootstrap/app.php`
    - Exclusion du CSRF pour la route webhook

---

## 🔍 Vérification du Fonctionnement

### Checklist :

-   [ ] Migration exécutée : `php artisan migrate:status`
-   [ ] Variables Stripe configurées dans `.env`
-   [ ] Webhook configuré dans Stripe Dashboard
-   [ ] Configuration email testée
-   [ ] Serveur lancé : `php artisan serve`
-   [ ] Test de génération PDF réussi
-   [ ] Test d'envoi email réussi

### Logs à surveiller :

```bash
# Voir les logs en temps réel
tail -f storage/logs/laravel.log

# Ou avec Pail (si installé)
php artisan pail
```

---

## 🐛 Dépannage

### Erreur : "Aucune connexion n'a pu être établie"

**Problème :** La base de données MySQL n'est pas accessible.

**Solution :**

1. Vérifiez que MySQL est démarré
2. OU changez pour SQLite dans `.env` :
    ```env
    DB_CONNECTION=sqlite
    DB_DATABASE=database/database.sqlite
    ```
3. Créez le fichier SQLite si nécessaire :
    ```bash
    touch database/database.sqlite
    ```

### Erreur : "STRIPE_WEBHOOK_SECRET non configuré"

**Solution :** Ajoutez `STRIPE_WEBHOOK_SECRET=whsec_...` dans `.env`

### Erreur : "Metadata manquantes" dans les logs

**Problème :** Le PaymentIntent n'a pas les metadata `user_id` et `order_id`.

**Solution :** Voir la section [Important : Metadata dans PaymentIntent](#important--metadata-dans-paymentintent) dans `STRIPE_WEBHOOK_SETUP.md`

### Les emails ne sont pas envoyés

1. Vérifiez la configuration email dans `.env`
2. Testez avec `php artisan tinker` :
    ```php
    Mail::raw('Test', function($m) {
        $m->to('votre@email.com')->subject('Test');
    });
    ```
3. Vérifiez les logs : `storage/logs/laravel.log`

### Les factures ne sont pas générées

1. Vérifiez que le dossier existe : `storage/app/invoices/`
2. Vérifiez les permissions d'écriture
3. Vérifiez les logs pour les erreurs

---

## 📚 Commandes Utiles

```bash
# Lancer le serveur
php artisan serve

# Exécuter les migrations
php artisan migrate

# Voir l'état des migrations
php artisan migrate:status

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Voir les routes
php artisan route:list

# Tester le webhook localement
stripe listen --forward-to localhost:8000/stripe/webhook

# Voir les logs
tail -f storage/logs/laravel.log
```

---

## 🎯 Workflow Complet

1. **Démarrer le serveur** :

    ```bash
    php artisan serve
    ```

2. **Client effectue un paiement** → Stripe Checkout

3. **Stripe envoie un webhook** → `payment_intent.succeeded`

4. **Le webhook** :

    - ✅ Vérifie la signature
    - ✅ Récupère la commande via metadata
    - ✅ Met à jour le statut : `paid` + `paid_at`
    - ✅ Génère la facture PDF
    - ✅ Envoie l'email avec la facture

5. **Le client reçoit** :
    - ✅ Email de confirmation
    - ✅ Facture PDF en pièce jointe

---

## 📞 Support

Pour plus de détails sur la configuration Stripe, consultez :

-   `STRIPE_WEBHOOK_SETUP.md` - Guide détaillé du webhook Stripe

---

**✅ Tout est prêt ! Lancez le serveur et testez le système.**
