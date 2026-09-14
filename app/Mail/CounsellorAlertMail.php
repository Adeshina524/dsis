<?php

namespace App\Mail;

use App\Models\RiskScore;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CounsellorAlertMail extends Mailable implements \Illuminate\Contracts\Queue\ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public RiskScore $riskScore) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New {$this->riskScore->risk_tier} risk flag — DSIS",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.counsellor-alert');
    }
}