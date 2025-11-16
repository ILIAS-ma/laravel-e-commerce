# 🚀 Commandes de Lancement du Serveur

## 📋 Commandes Rapides

### Lancer le serveur de développement

```bash
php artisan serve
```

**Résultat :** Serveur accessible sur http://localhost:8000

---

### Lancer avec Vite (Frontend + Backend)

```bash
# Terminal 1 : Serveur Laravel
php artisan serve

# Terminal 2 : Vite (compilation des assets)
npm run dev
# ou
pnpm dev
```

---

### Lancer tout en une commande (Recommandé)

```bash
composer run dev
```

Cette commande lance automatiquement :

-   ✅ Serveur Laravel (port 8000)
-   ✅ Queue worker (pour les emails en arrière-plan)
-   ✅ Pail (logs en temps réel)
-   ✅ Vite (compilation des assets)

**Note :** Pour Windows, utilisez PowerShell ou Git Bash.

---

## 🗄️ Commandes Base de Données

### Exécuter les migrations

```bash
php artisan migrate
```

### Vérifier l'état des migrations

```bash
php artisan migrate:status
```

### Rollback de la dernière migration

```bash
php artisan migrate:rollback
```

---

## 🧹 Commandes de Nettoyage

### Vider tous les caches

```bash
php artisan optimize:clear
```

### Vider chaque cache individuellement

```bash
php artisan cache:clear      # Cache applicatif
php artisan config:clear     # Cache de configuration
php artisan route:clear      # Cache des routes
php artisan view:clear       # Cache des vues
php artisan event:clear      # Cache des événements
```

---

## 🔍 Commandes de Vérification

### Voir toutes les routes

```bash
php artisan route:list
```

### Voir les logs en temps réel

```bash
# Avec tail (Linux/Mac)
tail -f storage/logs/laravel.log

# Avec Pail (Laravel)
php artisan pail
```

### Tester la configuration

```bash
php artisan config:show services.stripe
```

---

## 📧 Commandes Email

### Tester l'envoi d'email

```bash
php artisan tinker
```

Puis dans Tinker :

```php
Mail::raw('Test email', function($m) {
    $m->to('votre@email.com')->subject('Test');
});
```

---

## 💳 Commandes Stripe

### Tester le webhook localement avec Stripe CLI

```bash
# Installer Stripe CLI d'abord
# Windows : choco install stripe
# Ou télécharger : https://github.com/stripe/stripe-cli/releases

# Lancer le forwarding
stripe listen --forward-to localhost:8000/stripe/webhook

# Tester un événement
stripe trigger payment_intent.succeeded
```

---

## 🧪 Commandes de Test

### Lancer les tests

```bash
php artisan test
```

### Tester la génération de facture

```bash
php artisan tinker
```

Puis :

```php
$order = App\Models\Order::with(['user', 'items.product'])->first();
$service = new App\Services\InvoiceService();
$path = $service->generateInvoicePDF($order);
echo "Facture générée : " . $path;
```

### Tester l'envoi d'email avec facture

```php
$order = App\Models\Order::with(['user', 'items.product'])->first();
$service = new App\Services\InvoiceService();
$path = $service->generateInvoicePDF($order);
Mail::to($order->user->email)->send(
    new App\Mail\PaymentSuccessMail($order->user, $order, $path)
);
echo "Email envoyé !";
```

---

## 🐳 Commandes Docker (si vous utilisez Sail)

### Démarrer les containers

```bash
./vendor/bin/sail up -d
```

### Exécuter les migrations

```bash
./vendor/bin/sail artisan migrate
```

### Arrêter les containers

```bash
./vendor/bin/sail down
```

---

## 📦 Commandes NPM/PNPM

### Installer les dépendances

```bash
npm install
# ou
pnpm install
```

### Compiler les assets pour la production

```bash
npm run build
# ou
pnpm build
```

### Compiler les assets en mode développement

```bash
npm run dev
# ou
pnpm dev
```

---

## 🔧 Commandes Composer

### Installer les dépendances PHP

```bash
composer install
```

### Mettre à jour les dépendances

```bash
composer update
```

### Voir les scripts disponibles

```bash
composer run
```

---

## ⚡ Workflow Complet de Démarrage

### 1. Première fois (installation)

```bash
# Installer les dépendances PHP
composer install

# Installer les dépendances Node
npm install
# ou
pnpm install

# Copier le fichier .env
cp .env.example .env

# Générer la clé d'application
php artisan key:generate

# Créer la base de données SQLite (si vous l'utilisez)
touch database/database.sqlite

# Exécuter les migrations
php artisan migrate

# Compiler les assets
npm run build
```

### 2. Démarrage quotidien

```bash
# Option 1 : Simple
php artisan serve

# Option 2 : Avec Vite
php artisan serve
# Dans un autre terminal :
npm run dev

# Option 3 : Tout en un
composer run dev
```

---

## 🛑 Arrêter le Serveur

### Arrêter le serveur Laravel

Appuyez sur `Ctrl + C` dans le terminal

### Arrêter tous les processus

```bash
# Windows PowerShell
Get-Process | Where-Object {$_.ProcessName -like "*php*"} | Stop-Process

# Linux/Mac
pkill -f "php artisan serve"
```

---

## 📝 Notes Importantes

1. **Port par défaut :** Le serveur Laravel utilise le port 8000 par défaut

    - Si le port est occupé, utilisez : `php artisan serve --port=8001`

2. **Base de données :** Vérifiez votre configuration dans `.env`

    - SQLite : `DB_CONNECTION=sqlite`
    - MySQL : Configurez `DB_HOST`, `DB_DATABASE`, etc.

3. **Variables d'environnement :** Assurez-vous que `.env` contient :

    - `STRIPE_SECRET`
    - `STRIPE_WEBHOOK_SECRET`
    - Configuration email (MAIL\_\*)

4. **Permissions :** Assurez-vous que les dossiers ont les bonnes permissions :
    - `storage/` : doit être accessible en écriture
    - `bootstrap/cache/` : doit être accessible en écriture

---

## 🆘 En cas de Problème

### Erreur : "Port already in use"

```bash
# Utiliser un autre port
php artisan serve --port=8001
```

### Erreur : "Class not found"

```bash
# Vider le cache et réinstaller
composer dump-autoload
php artisan optimize:clear
```

### Erreur : "Database connection"

-   Vérifiez votre `.env`
-   Vérifiez que MySQL est démarré (si vous l'utilisez)
-   Ou passez à SQLite : `DB_CONNECTION=sqlite`

---

**Pour plus de détails, consultez :**

-   `GUIDE_COMPLET.md` - Guide complet
-   `MODIFICATIONS_APPORTEES.md` - Toutes les modifications
