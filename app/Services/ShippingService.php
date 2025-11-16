<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShippingService
{
    private $publicKey;
    private $secretKey;
    private $apiUrl;

    public function __construct()
    {
        // Récupérer les clés Sendcloud
        $this->publicKey = config('services.sendcloud.public_key');
        $this->secretKey = config('services.sendcloud.secret_key');

        // Nettoyer les clés API (enlever les espaces et caractères invisibles)
        if ($this->publicKey) {
            $this->publicKey = trim($this->publicKey);
        }
        if ($this->secretKey) {
            $this->secretKey = trim($this->secretKey);
        }

        // URL de base Sendcloud
        $baseUrl = config('services.sendcloud.api_url');
        if (!$baseUrl) {
            $baseUrl = 'https://panel.sendcloud.sc/api/v2';
        }
        $this->apiUrl = rtrim($baseUrl, '/');

        // Logger pour debug
        if (!$this->publicKey || !$this->secretKey) {
            Log::warning('Sendcloud: Clés API manquantes', [
                'public_key_exists' => !empty($this->publicKey),
                'secret_key_exists' => !empty($this->secretKey)
            ]);
        } else {
            Log::debug('Sendcloud: Clés API chargées', [
                'api_url' => $this->apiUrl,
                'public_key_preview' => substr($this->publicKey, 0, 10) . '...' . substr($this->publicKey, -4)
            ]);
        }
    }

    /**
     * Vérifier que les clés API sont configurées
     */
    private function ensureApiKeys()
    {
        if (!$this->publicKey || !$this->secretKey) {
            throw new \Exception('Sendcloud API keys non configurées. Ajoutez SENDCLOUD_PUBLIC_KEY et SENDCLOUD_SECRET_KEY dans votre .env');
        }
    }

    /**
     * Faire une requête à l'API Sendcloud
     */
    private function makeRequest($method, $endpoint, $data = [])
    {
        $this->ensureApiKeys();

        $url = $this->apiUrl . $endpoint;

        // Logger pour debug (sans exposer les clés complètes)
        Log::debug('Sendcloud API Request', [
            'method' => $method,
            'url' => $url,
            'endpoint' => $endpoint,
            'public_key_preview' => substr($this->publicKey, 0, 10) . '...' . substr($this->publicKey, -4),
            'data_keys' => array_keys($data)
        ]);

        // Sendcloud utilise Basic Auth avec Public Key et Secret Key
        $response = Http::withBasicAuth($this->publicKey, $this->secretKey)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->{strtolower($method)}($url, $data);

        if ($response->failed()) {
            $errorBody = $response->body();
            $statusCode = $response->status();
            $errorJson = json_decode($errorBody, true);

            Log::error('Erreur API Sendcloud', [
                'status' => $statusCode,
                'endpoint' => $endpoint,
                'url' => $url,
                'error' => $errorBody,
                'error_json' => $errorJson
            ]);

            // Messages d'erreur plus clairs
            if ($statusCode === 401 || $statusCode === 403) {
                $errorMessage = $errorJson['error']['message'] ?? $errorJson['error'] ?? $errorBody;

                if (str_contains(strtolower($errorBody), 'invalid') || str_contains(strtolower($errorBody), 'unauthorized')) {
                    $detailedError = 'Clés API Sendcloud invalides. ';
                    $detailedError .= 'Vérifications à faire : ';
                    $detailedError .= '1) Vérifiez que vos clés API dans le fichier .env sont correctes (sans espaces avant/après), ';
                    $detailedError .= '2) Vérifiez que les clés n\'ont pas expiré dans le dashboard Sendcloud, ';
                    $detailedError .= '3) Exécutez "php artisan config:clear" après avoir modifié le .env.';
                    throw new \Exception($detailedError);
                } else {
                    throw new \Exception('Erreur d\'autorisation Sendcloud: ' . $errorMessage);
                }
            }

            throw new \Exception('Erreur API Sendcloud (code ' . $statusCode . '): ' . $errorBody);
        }

        return $response->json();
    }

    /**
     * Créer une adresse Sendcloud depuis une commande
     */
    private function createAddressFromOrder(Order $order)
    {
        return [
            'name' => $order->shipping_name ?? $order->user->name,
            'company_name' => '',
            'address' => $order->shipping_address_line1,
            'address_2' => $order->shipping_address_line2 ?? '',
            'city' => $order->shipping_city,
            'postal_code' => $order->shipping_postal_code,
            'country' => $order->shipping_country,
            'telephone' => $order->shipping_phone ?? '',
            'email' => $order->shipping_email ?? $order->user->email,
        ];
    }

    /**
     * Créer l'adresse de l'expéditeur (votre entreprise)
     */
    private function getFromAddress()
    {
        return [
            'name' => config('app.name', 'Mon E-commerce'),
            'company_name' => env('SHIPPING_FROM_COMPANY', ''),
            'address' => env('SHIPPING_FROM_STREET1', '123 Rue Example'),
            'address_2' => env('SHIPPING_FROM_STREET2', ''),
            'city' => env('SHIPPING_FROM_CITY', 'Paris'),
            'postal_code' => env('SHIPPING_FROM_ZIP', '75001'),
            'country' => env('SHIPPING_FROM_COUNTRY', 'FR'),
            'telephone' => env('SHIPPING_FROM_PHONE', ''),
            'email' => env('SHIPPING_FROM_EMAIL', ''),
        ];
    }

    /**
     * Calculer les tarifs de livraison pour une commande
     */
    public function getRates(Order $order)
    {
        try {
            $this->ensureApiKeys();

            $fromAddress = $this->getFromAddress();
            $toAddress = $this->createAddressFromOrder($order);

            // Calculer le poids total (approximatif: 0.5kg par article)
            $totalWeight = 0;
            foreach ($order->items as $item) {
                $itemWeight = 0.5;
                $totalWeight += $item->quantity * $itemWeight;
            }
            $totalWeight = max(0.1, $totalWeight); // Minimum 0.1kg

            // Récupérer les méthodes de livraison disponibles
            // Sendcloud utilise /shipping_methods pour obtenir les tarifs
            $shippingMethods = $this->makeRequest('GET', '/shipping_methods', [
                'country' => $toAddress['country'],
                'weight' => $totalWeight,
            ]);

            // Convertir les méthodes de livraison Sendcloud en format de tarifs
            $rates = [];
            if (isset($shippingMethods['shipping_methods']) && is_array($shippingMethods['shipping_methods'])) {
                foreach ($shippingMethods['shipping_methods'] as $method) {
                    $rates[] = [
                        'id' => $method['id'] ?? null,
                        'name' => $method['name'] ?? 'Livraison',
                        'carrier' => $method['carrier'] ?? null,
                        'price' => $method['price'] ?? 0,
                        'currency' => $method['currency'] ?? 'EUR',
                        'min_weight' => $method['min_weight'] ?? 0,
                        'max_weight' => $method['max_weight'] ?? null,
                    ];
                }
            }

            // Logger pour debug
            if (empty($rates)) {
                Log::warning('Sendcloud: Aucun tarif retourné pour la commande', [
                    'order_id' => $order->id,
                    'response' => $shippingMethods
                ]);
            } else {
                Log::info('Sendcloud: ' . count($rates) . ' tarifs trouvés pour la commande ' . $order->id);
            }

            return $rates;
        } catch (\Exception $e) {
            Log::error('Erreur calcul tarifs Sendcloud: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Créer une expédition Sendcloud
     */
    public function createShipment(Order $order, $shippingMethodId = null)
    {
        try {
            $this->ensureApiKeys();

            $fromAddress = $this->getFromAddress();
            $toAddress = $this->createAddressFromOrder($order);

            // Calculer le poids total
            $totalWeight = 0;
            foreach ($order->items as $item) {
                $itemWeight = 0.5;
                $totalWeight += $item->quantity * $itemWeight;
            }
            $totalWeight = max(0.1, $totalWeight);

            // Créer le colis Sendcloud
            $parcelData = [
                'name' => $order->shipping_name ?? $order->user->name,
                'company_name' => '',
                'address' => $toAddress['address'],
                'address_2' => $toAddress['address_2'],
                'city' => $toAddress['city'],
                'postal_code' => $toAddress['postal_code'],
                'country' => $toAddress['country'],
                'telephone' => $toAddress['telephone'],
                'email' => $toAddress['email'],
                'weight' => $totalWeight,
                'order_number' => (string)$order->id,
            ];

            // Si une méthode de livraison est spécifiée, l'ajouter
            if ($shippingMethodId) {
                $parcelData['shipping_method'] = (int)$shippingMethodId;
            }

            // Créer le colis
            $response = $this->makeRequest('POST', '/parcels', ['parcel' => $parcelData]);

            return $response;
        } catch (\Exception $e) {
            Log::error('Erreur création expédition Sendcloud: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Récupérer un colis par ID
     */
    public function getShipment($parcelId)
    {
        try {
            $this->ensureApiKeys();
            return $this->makeRequest('GET', '/parcels/' . $parcelId);
        } catch (\Exception $e) {
            Log::error('Erreur récupération expédition Sendcloud: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Suivre un colis
     */
    public function trackShipment($trackingNumber)
    {
        try {
            $this->ensureApiKeys();
            return $this->makeRequest('GET', '/parcels', ['tracking_number' => $trackingNumber]);
        } catch (\Exception $e) {
            Log::error('Erreur suivi Sendcloud: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Récupérer l'URL de l'étiquette
     */
    public function getLabelUrl($parcel)
    {
        return $parcel['parcel']['label']['label_printer'] ?? $parcel['label']['label_printer'] ?? null;
    }

    /**
     * Récupérer le code de suivi
     */
    public function getTrackingCode($parcel)
    {
        return $parcel['parcel']['tracking_number'] ?? $parcel['tracking_number'] ?? null;
    }

    /**
     * Récupérer l'URL de suivi
     */
    public function getTrackingUrl($parcel)
    {
        return $parcel['parcel']['tracking_url'] ?? $parcel['tracking_url'] ?? null;
    }
}
