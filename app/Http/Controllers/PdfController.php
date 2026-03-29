<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Quote;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/**
 * Controller charge de la generation et du streaming des documents PDF.
 * Utilise la library DomPDF pour le rendu des vues Blade en documents PDF A4.
 */
class PdfController extends Controller
{
    /**
     * Genere et affiche la facture au format PDF.
     * 
     * @param Invoice $invoice
     * @return Response
     */
    public function downloadInvoice(Invoice $invoice)
    {
        /**
         * Chargement explicite des relations pour optimiser les performances
         * et eviter le probleme du N+1 lors de l'affichage des produits dans le PDF.
         */
        $invoice->load(['customer', 'items.product']);

        $pdf = Pdf::loadView('pdf.invoice', ['invoice' => $invoice]);
        
        /**
         * On utilise stream() au lieu de download() pour permettre au client de 
         * visualiser le document directement dans le navigateur avant de l'enregistrer.
         */
        return $pdf->setPaper('a4', 'portrait')->stream("Facture-{$invoice->number}.pdf");
    }

    /**
     * Genere et affiche le devis au format PDF.
     * 
     * @param Quote $quote
     * @return Response
     */
    public function downloadQuote(Quote $quote)
    {
        // Eager loading des relations client et produits pour le rendu
        $quote->load(['customer', 'items.product']);

        $pdf = Pdf::loadView('pdf.quote', ['quote' => $quote]);
        
        return $pdf->setPaper('a4', 'portrait')->stream("Devis-{$quote->number}.pdf");
    }
}
