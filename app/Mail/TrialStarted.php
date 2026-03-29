<?php

namespace App\Mail;

use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TrialStarted extends Mailable
{
    use Queueable, SerializesModels;

    public int $trialDays;

    public function __construct(
        public Tenant $tenant
    ) {
        $this->trialDays = config('billing.trial_days', 14);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bienvenue sur WariFlow - Votre essai gratuit commence !',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trial_started_premium',
        );
    }
}
