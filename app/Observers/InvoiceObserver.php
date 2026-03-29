<?php

namespace App\Observers;

use App\Models\Invoice;
use App\Mail\InvoiceMailable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class InvoiceObserver
{
    /**
     * Handle the Invoice "created" event.
     */
    public function created(Invoice $invoice): void
    {
        if ($invoice->status === 'sent') {
            $this->sendEmail($invoice);
        }
    }

    /**
     * Handle the Invoice "updated" event.
     */
    public function updated(Invoice $invoice): void
    {
        if ($invoice->isDirty('status') && $invoice->status === 'sent') {
            $this->sendEmail($invoice);
        }
    }

    protected function sendEmail(Invoice $invoice): void
    {
        try {
            Mail::to($invoice->customer->email)->send(new InvoiceMailable($invoice));
        } catch (\Exception $e) {
            Log::error("Erreur d'envoi automatique de la facture {$invoice->number}: " . $e->getMessage());
        }
    }

    /**
     * Handle the Invoice "deleted" event.
     */
    public function deleted(Invoice $invoice): void
    {
        //
    }

    /**
     * Handle the Invoice "restored" event.
     */
    public function restored(Invoice $invoice): void
    {
        //
    }

    /**
     * Handle the Invoice "force deleted" event.
     */
    public function forceDeleted(Invoice $invoice): void
    {
        //
    }
}
