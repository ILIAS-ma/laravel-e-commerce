<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminOrderController extends Controller
{
    /**
     * Vérifier que l'utilisateur est administrateur
     */
    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Accès non autorisé');
        }
    }

    public function index()
    {
        $this->checkAdmin();

        $orders = Order::with('user', 'items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $this->checkAdmin();

        $order = Order::with('user', 'items.product')
            ->findOrFail($id);

        // Récupérer les tarifs de livraison si pas encore expédié
        $shippingRates = [];
        $shippingError = null;
        $shippingService = new ShippingService();

        if ($order->status !== 'shipped' && $order->status !== 'delivered' && $order->shipping_address_line1) {
            try {
                $shippingRates = $shippingService->getRates($order);

                // Si aucun tarif n'est retourné, vérifier la configuration
                if (empty($shippingRates)) {
                    if (!config('services.sendcloud.public_key') || !config('services.sendcloud.secret_key')) {
                        $shippingError = 'Sendcloud n\'est pas configuré. Ajoutez SENDCLOUD_PUBLIC_KEY et SENDCLOUD_SECRET_KEY dans votre .env';
                    } else {
                        $shippingError = 'Aucun tarif de livraison disponible pour cette adresse.';
                    }
                }
            } catch (\Exception $e) {
                Log::error('Erreur calcul tarifs Sendcloud: ' . $e->getMessage());
                $shippingError = 'Erreur lors du calcul des tarifs: ' . $e->getMessage();
            }
        } elseif (!$order->shipping_address_line1) {
            $shippingError = 'Cette commande n\'a pas d\'adresse de livraison.';
        }

        return view('admin.orders.show', compact('order', 'shippingRates', 'shippingError'));
    }

    public function updateStatus(Request $request, $id)
    {
        $this->checkAdmin();

        $request->validate([
            'status' => 'required|in:pending,paid,processing,shipped,delivered,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return redirect()->route('admin.orders.show', $id)
            ->with('success', 'Statut de la commande mis à jour avec succès.');
    }

    public function downloadShippingLabel($id)
    {
        $this->checkAdmin();

        $order = Order::with('user', 'items.product')
            ->findOrFail($id);

        if (!$order->shipping_address_line1) {
            return redirect()->route('admin.orders.show', $id)
                ->with('error', 'Cette commande n\'a pas d\'adresse de livraison.');
        }

        $pdf = Pdf::loadView('admin.orders.shipping-label', compact('order'));

        return $pdf->download('bon-envoi-commande-' . $order->id . '.pdf');
    }

    /**
     * Créer une expédition Sendcloud (achat automatique de l'étiquette)
     */
    public function createShipment(Request $request, $id)
    {
        $this->checkAdmin();

        $request->validate([
            'rate_id' => 'required|string',
        ]);

        $order = Order::findOrFail($id);

        if (!$order->shipping_address_line1) {
            return redirect()->route('admin.orders.show', $id)
                ->with('error', 'Cette commande n\'a pas d\'adresse de livraison.');
        }

        try {
            $shippingService = new ShippingService();

            // Créer l'expédition avec la méthode de livraison sélectionnée
            $parcel = $shippingService->createShipment($order, $request->rate_id);

            // Récupérer les informations de l'expédition
            $parcelData = $parcel['parcel'] ?? $parcel;

            $trackingCode = $shippingService->getTrackingCode($parcel);
            $trackingUrl = $shippingService->getTrackingUrl($parcel);
            $labelUrl = $shippingService->getLabelUrl($parcel);

            // Mettre à jour la commande avec les informations d'expédition
            $order->update([
                'tracking_number' => $trackingCode,
                'tracking_url' => $trackingUrl,
                'shipping_carrier' => $parcelData['carrier']['name'] ?? $parcel['carrier']['name'] ?? null,
                'shipping_service' => $parcelData['shipping_method']['name'] ?? $parcel['shipping_method']['name'] ?? null,
                'shipping_cost' => $parcelData['shipping_method']['price'] ?? $parcel['shipping_method']['price'] ?? null,
                'easypost_shipment_id' => $parcelData['id'] ?? $parcel['id'] ?? null,
                'status' => 'shipped',
            ]);

            $message = 'Expédition créée et étiquette achetée avec succès !';
            if ($trackingCode) {
                $message .= ' Numéro de suivi: ' . $trackingCode;
            }

            // Si l'étiquette est disponible, proposer de la télécharger
            if ($labelUrl) {
                return redirect()->route('admin.orders.show', $id)
                    ->with('success', $message)
                    ->with('label_url', $labelUrl);
            }

            return redirect()->route('admin.orders.show', $id)
                ->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Erreur création expédition Sendcloud: ' . $e->getMessage());
            return redirect()->route('admin.orders.show', $id)
                ->with('error', 'Erreur lors de la création de l\'expédition: ' . $e->getMessage());
        }
    }

    /**
     * Télécharger l'étiquette Sendcloud
     */
    public function downloadEasyPostLabel($id)
    {
        $this->checkAdmin();

        $order = Order::findOrFail($id);

        if (!$order->easypost_shipment_id) {
            return redirect()->route('admin.orders.show', $id)
                ->with('error', 'Aucune expédition Sendcloud trouvée pour cette commande.');
        }

        try {
            $shippingService = new ShippingService();
            $parcel = $shippingService->getShipment($order->easypost_shipment_id);
            $labelUrl = $shippingService->getLabelUrl($parcel);

            if ($labelUrl) {
                return redirect($labelUrl);
            }

            return redirect()->route('admin.orders.show', $id)
                ->with('error', 'URL de l\'étiquette non disponible.');
        } catch (\Exception $e) {
            return redirect()->route('admin.orders.show', $id)
                ->with('error', 'Erreur lors du téléchargement de l\'étiquette Sendcloud: ' . $e->getMessage());
        }
    }
}
