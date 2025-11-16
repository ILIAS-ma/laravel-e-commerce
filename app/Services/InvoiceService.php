<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    /**
     * Génère une facture PDF pour une commande
     *
     * @param Order $order
     * @return string Chemin du fichier PDF généré
     */
    public function generateInvoicePDF(Order $order): string
    {
        // Charger les relations nécessaires
        $order->load(['user', 'items.product']);

        // Générer le PDF depuis la vue Blade
        $pdf = Pdf::loadView('pdf.invoice', [
            'order' => $order,
            'user' => $order->user,
        ]);

        // Options du PDF
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption('enable-local-file-access', true);

        // Nom du fichier
        $filename = 'invoice_' . $order->id . '_' . now()->format('Y-m-d') . '.pdf';

        // Créer le dossier invoices s'il n'existe pas
        $directory = 'invoices';
        if (!Storage::exists($directory)) {
            Storage::makeDirectory($directory);
        }

        // Chemin complet du fichier
        $filePath = $directory . '/' . $filename;

        // Sauvegarder le PDF
        Storage::put($filePath, $pdf->output());

        // Retourner le chemin complet
        return Storage::path($filePath);
    }
}
