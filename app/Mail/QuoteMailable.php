<?php

namespace App\Mail;

use App\Models\Quote;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteMailable extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Quote $quote)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Devis {$this->quote->number} - WariFlow",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.quote_email',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $this->quote->load(['customer', 'items.product']);
        $pdf = Pdf::loadView('pdf.quote', ['quote' => $this->quote]);

        return [
            Attachment::fromData(fn () => $pdf->output(), "Devis_{$this->quote->number}.pdf")
                ->withMime('application/pdf'),
        ];
    }
}
