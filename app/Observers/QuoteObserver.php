<?php

namespace App\Observers;

use App\Models\Quote;
use App\Mail\QuoteMailable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class QuoteObserver
{
    /**
     * Handle the Quote "created" event.
     */
    public function created(Quote $quote): void
    {
        if ($quote->status === 'sent') {
            $this->sendEmail($quote);
        }
    }

    /**
     * Handle the Quote "updated" event.
     */
    public function updated(Quote $quote): void
    {
        if ($quote->isDirty('status') && $quote->status === 'sent') {
            $this->sendEmail($quote);
        }
    }

    protected function sendEmail(Quote $quote): void
    {
        try {
            Mail::to($quote->customer->email)->send(new QuoteMailable($quote));
        } catch (\Exception $e) {
            Log::error("Erreur d'envoi automatique du devis {$quote->number}: " . $e->getMessage());
        }
    }

    /**
     * Handle the Quote "deleted" event.
     */
    public function deleted(Quote $quote): void
    {
        //
    }

    /**
     * Handle the Quote "restored" event.
     */
    public function restored(Quote $quote): void
    {
        //
    }

    /**
     * Handle the Quote "force deleted" event.
     */
    public function forceDeleted(Quote $quote): void
    {
        //
    }
}
