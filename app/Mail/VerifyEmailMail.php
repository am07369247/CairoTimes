<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerifyEmailMail extends Mailable
{
    use Queueable, SerializesModels;

    // construct(): When you create the email in your controller, you pass data (like an $order or $user model) into this constructor. Making it public means you don't have to manually pass variables to the view—Laravel shares them automatically.
    // envelope(): Handles the "outside of the envelope"—the subject line, custom sender address, or CC/BCC headers.
    // content(): Handles the "letter inside"—telling Laravel which Blade file to render as the email body.
    
    public function __construct(
        public User $user,
        public string $url
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('auth.verify_email_subject')
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.verify-email'
        );
    }
}
