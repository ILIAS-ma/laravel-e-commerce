<?php

namespace App\Http\Controllers;

use App\Mail\PaymentSuccessMail;
use App\Models\Order;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Stripe\Stripe;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class StripeWebhookController extends Controller
{
    protected $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Gère les webhooks Stripe
     */
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = config('services.stripe.webhook_secret');

        if (!$webhookSecret) {
            Log::error('STRIPE_WEBHOOK_SECRET non configuré dans .env');
            return response()->json(['error' => 'Webhook secret non configuré'], 500);
        }

        try {
            // Vérifier la signature du webhook
            $event = Webhook::constructEvent(
                $payload,
                $sigHeader,
                $webhookSecret
            );
        } catch (\UnexpectedValueException $e) {
            // Payload invalide
            Log::error('Webhook Stripe - Payload invalide: ' . $e->getMessage());
            return response()->json(['error' => 'Payload invalide'], 400);
        } catch (SignatureVerificationException $e) {
            // Signature invalide
            Log::error('Webhook Stripe - Signature invalide: ' . $e->getMessage());
            return response()->json(['error' => 'Signature invalide'], 400);
        }

        // Traiter l'événement
        switch ($event->type) {
            case 'payment_intent.succeeded':
                $this->handlePaymentIntentSucceeded($event->data->object);
                break;

            default:
                Log::info('Webhook Stripe - Événement non géré: ' . $event->type);
        }

        return response()->json(['received' => true]);
    }

    /**
     * Traite l'événement payment_intent.succeeded
     */
    protected function handlePaymentIntentSucceeded($paymentIntent)
    {
        try {
            // Récupérer l'ID de l'utilisateur depuis les metadata
            $userId = $paymentIntent->metadata->user_id ?? null;
            $orderId = $paymentIntent->metadata->order_id ?? null;

            if (!$userId || !$orderId) {
                Log::warning('Webhook Stripe - Metadata manquantes', [
                    'payment_intent_id' => $paymentIntent->id,
                    'metadata' => $paymentIntent->metadata->toArray(),
                ]);
                return;
            }

            // Charger la commande
            $order = Order::with(['user', 'items.product'])->find($orderId);

            if (!$order) {
                Log::error('Webhook Stripe - Commande introuvable', [
                    'order_id' => $orderId,
                    'payment_intent_id' => $paymentIntent->id,
                ]);
                return;
            }

            // Vérifier que la commande appartient bien à l'utilisateur
            if ($order->user_id != $userId) {
                Log::error('Webhook Stripe - Commande ne correspond pas à l\'utilisateur', [
                    'order_id' => $orderId,
                    'order_user_id' => $order->user_id,
                    'metadata_user_id' => $userId,
                ]);
                return;
            }

            // Traiter le paiement réussi
            $this->processSuccessfulPayment($order);

            Log::info('Webhook Stripe - Facture générée et email envoyé', [
                'order_id' => $order->id,
                'user_id' => $userId,
            ]);
        } catch (\Exception $e) {
            Log::error('Webhook Stripe - Erreur lors du traitement', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'payment_intent_id' => $paymentIntent->id ?? null,
            ]);
        }
    }

    /**
     * Traite un paiement réussi : met à jour la commande, génère la facture et envoie l'email
     *
     * @param Order $order
     * @return void
     */
    protected function processSuccessfulPayment(Order $order)
    {
        // Mettre à jour le statut de la commande si ce n'est pas déjà fait
        if ($order->status !== 'paid' || !$order->paid_at) {
            $order->status = 'paid';
            $order->paid_at = now();
            $order->save();
        }

        // Générer la facture PDF
        $invoicePath = $this->invoiceService->generateInvoicePDF($order);

        // Envoyer l'email avec la facture
        Mail::to($order->user->email)->send(
            new PaymentSuccessMail($order->user, $order, $invoicePath)
        );
    }
}
