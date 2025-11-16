<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Afficher la page de checkout avec les options de livraison
     */
    public function show()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide');
        }

        // Calculer le total
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Les tarifs de livraison seront calculés en AJAX après que l'utilisateur entre son adresse
        $shippingRates = [];

        return view('checkout.show', compact('cart', 'subtotal', 'shippingRates'));
    }

    /**
     * Calculer les tarifs de livraison en AJAX
     */
    public function calculateShipping(Request $request)
    {
        try {
            $request->validate([
                'address_line1' => 'required|string',
                'city' => 'required|string',
                'postal_code' => 'required|string',
                'country' => 'required|string|max:2',
            ]);

            $cart = session()->get('cart', []);
            if (empty($cart)) {
                return response()->json(['success' => false, 'message' => 'Panier vide']);
            }

            // Créer une commande temporaire pour calculer les tarifs
            $tempOrder = new Order();
            $tempOrder->user_id = Auth::id();
            $tempOrder->shipping_name = Auth::user()->name;
            $tempOrder->shipping_email = Auth::user()->email;
            $tempOrder->shipping_address_line1 = $request->address_line1;
            $tempOrder->shipping_address_line2 = $request->address_line2 ?? '';
            $tempOrder->shipping_city = $request->city;
            $tempOrder->shipping_postal_code = $request->postal_code;
            $tempOrder->shipping_state = $request->state ?? '';
            $tempOrder->shipping_country = $request->country;
            $tempOrder->items = collect($cart)->map(function ($item, $id) {
                $orderItem = new \App\Models\OrderItem();
                $orderItem->product_id = $id;
                $orderItem->quantity = $item['quantity'];
                $orderItem->price = $item['price'];
                $orderItem->product = Product::find($id);
                return $orderItem;
            });

            $shippingService = new ShippingService();
            $rates = $shippingService->getRates($tempOrder);

            return response()->json([
                'success' => true,
                'rates' => $rates
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur calcul livraison: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du calcul des tarifs'
            ], 500);
        }
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide');
        }

        // Valider les données de livraison
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:255',
            'shipping_address_line1' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:255',
            'shipping_postal_code' => 'required|string|max:255',
            'shipping_country' => 'required|string|max:2',
            'payment_method' => 'required|string|in:stripe',
        ]);

        // Stocker les informations de livraison en session pour les récupérer après le paiement
        session([
            'checkout_shipping' => [
                'name' => $request->shipping_name,
                'email' => $request->shipping_email,
                'phone' => $request->shipping_phone,
                'address_line1' => $request->shipping_address_line1,
                'address_line2' => $request->shipping_address_line2,
                'city' => $request->shipping_city,
                'postal_code' => $request->shipping_postal_code,
                'state' => $request->shipping_state,
                'country' => $request->shipping_country,
                'shipping_rate_id' => $request->shipping_rate_id,
                'shipping_cost' => $request->shipping_cost ?? 0,
            ]
        ]);

        $lineItems = [];
        foreach ($cart as $id => $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => $item['name'],
                    ],
                    'unit_amount' => $item['price'] * 100, // Stripe utilise les centimes
                ],
                'quantity' => $item['quantity'],
            ];
        }

        // Ajouter les frais de livraison si sélectionnés
        $shippingCost = floatval($request->shipping_cost ?? 0);
        if ($shippingCost > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => 'Frais de livraison',
                    ],
                    'unit_amount' => $shippingCost * 100, // Stripe utilise les centimes
                ],
                'quantity' => 1,
            ];
        }

        // Pré-remplir les informations de livraison dans Stripe pour éviter la double saisie
        $shippingAddress = [
            'line1' => $request->shipping_address_line1,
            'line2' => $request->shipping_address_line2 ?? '',
            'city' => $request->shipping_city,
            'postal_code' => $request->shipping_postal_code,
            'state' => $request->shipping_state ?? '',
            'country' => $request->shipping_country,
        ];

        $sessionParams = [
            'payment_method_types' => ['card', 'link'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.show'),
            'customer_email' => $request->shipping_email,
            // Apple Pay est automatiquement disponible avec 'card' sur les appareils compatibles (Safari iOS/macOS)
            // Google Pay est également disponible automatiquement
            'allow_promotion_codes' => true,
            // Pré-remplir l'adresse pour éviter la double saisie
            'shipping_address_collection' => [
                'allowed_countries' => ['FR', 'BE', 'CH', 'CA', 'US', 'GB', 'DE', 'ES', 'IT', 'NL', 'PT', 'AT', 'IE', 'DK', 'SE', 'NO', 'FI', 'PL', 'CZ', 'GR', 'HU', 'RO', 'BG', 'HR', 'SK', 'SI', 'LT', 'LV', 'EE', 'LU', 'MT', 'CY'],
            ],
            // Ne pas demander le téléphone car on l'a déjà
            'phone_number_collection' => [
                'enabled' => false,
            ],
        ];

        $session = Session::create($sessionParams);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');

        try {
            $session = Session::retrieve($sessionId);

            if ($session->payment_status === 'paid') {
                $cart = session()->get('cart', []);

                // Récupérer les informations de livraison depuis la session Stripe
                $shippingDetails = $session->shipping_details ?? null;
                $customerDetails = $session->customer_details ?? null;

                // Créer la commande avec les informations de livraison
                $orderData = [
                    'user_id' => Auth::id(),
                    'total' => $session->amount_total / 100, // Convertir de centimes en euros
                    'status' => 'paid',
                ];

                // Récupérer les informations de livraison depuis la session (si disponibles)
                $checkoutShipping = session('checkout_shipping');

                // Ajouter les informations de livraison si disponibles
                if ($shippingDetails) {
                    $orderData['shipping_name'] = $shippingDetails->name ?? $checkoutShipping['name'] ?? null;
                    $orderData['shipping_address_line1'] = $shippingDetails->address->line1 ?? $checkoutShipping['address_line1'] ?? null;
                    $orderData['shipping_address_line2'] = $shippingDetails->address->line2 ?? $checkoutShipping['address_line2'] ?? null;
                    $orderData['shipping_city'] = $shippingDetails->address->city ?? $checkoutShipping['city'] ?? null;
                    $orderData['shipping_postal_code'] = $shippingDetails->address->postal_code ?? $checkoutShipping['postal_code'] ?? null;
                    $orderData['shipping_state'] = $shippingDetails->address->state ?? $checkoutShipping['state'] ?? null;
                    $orderData['shipping_country'] = $shippingDetails->address->country ?? $checkoutShipping['country'] ?? null;
                } elseif ($checkoutShipping) {
                    // Utiliser les données de la session si Stripe n'a pas fourni d'adresse
                    $orderData['shipping_name'] = $checkoutShipping['name'] ?? null;
                    $orderData['shipping_address_line1'] = $checkoutShipping['address_line1'] ?? null;
                    $orderData['shipping_address_line2'] = $checkoutShipping['address_line2'] ?? null;
                    $orderData['shipping_city'] = $checkoutShipping['city'] ?? null;
                    $orderData['shipping_postal_code'] = $checkoutShipping['postal_code'] ?? null;
                    $orderData['shipping_state'] = $checkoutShipping['state'] ?? null;
                    $orderData['shipping_country'] = $checkoutShipping['country'] ?? null;
                }

                if ($customerDetails) {
                    $orderData['shipping_email'] = $customerDetails->email ?? $checkoutShipping['email'] ?? Auth::user()->email;
                    $orderData['shipping_phone'] = $customerDetails->phone ?? $checkoutShipping['phone'] ?? null;
                } elseif ($checkoutShipping) {
                    $orderData['shipping_email'] = $checkoutShipping['email'] ?? Auth::user()->email;
                    $orderData['shipping_phone'] = $checkoutShipping['phone'] ?? null;
                }

                // Sauvegarder l'ID du tarif de livraison sélectionné (pour Sendcloud)
                if ($checkoutShipping && isset($checkoutShipping['shipping_rate_id'])) {
                    // On stockera cela dans un champ personnalisé ou en session pour l'admin
                    session(['order_shipping_rate_id' => $checkoutShipping['shipping_rate_id']]);
                }

                $order = Order::create($orderData);

                // Créer les articles de commande
                foreach ($cart as $id => $item) {
                    $product = Product::find($id);
                    if ($product) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $id,
                            'quantity' => $item['quantity'],
                            'price' => $item['price'],
                        ]);
                    }
                }

                // Vider le panier
                session()->forget('cart');

                return redirect()->route('orders.show', $order->id)
                    ->with('success', 'Paiement réussi ! Merci pour votre achat.');
            }
        } catch (\Exception $e) {
            return redirect()->route('cart.index')
                ->with('error', 'Erreur lors du traitement du paiement.');
        }

        return redirect()->route('cart.index');
    }

    public function cancel()
    {
        return redirect()->route('cart.index')
            ->with('error', 'Paiement annulé.');
    }
}
