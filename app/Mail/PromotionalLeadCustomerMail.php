<?php

namespace App\Mail;

use App\Models\PromotionalLead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PromotionalLeadCustomerMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PromotionalLead $lead)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Exclusive ZYRA Atelier Offer — ' . $this->lead->coupon_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.promo-lead-customer',
        );
    }
}
