<?php

namespace App\Mail;

use App\Models\QuoteInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewQuoteInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public QuoteInquiry $inquiry)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New Inquiry ({$this->inquiry->reference_code}) — {$this->inquiry->company_name}",
            replyTo: [
                new Address($this->inquiry->email, $this->inquiry->full_name),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-quote-inquiry',
        );
    }
}
