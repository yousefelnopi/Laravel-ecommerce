<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;
use App\Models\User;

class VerifyEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $verificationCode;

    public function __construct(User $user, $verificationCode)
    {
        $this->user = $user;
        $this->verificationCode = $verificationCode;
    }

    public function build()
    {
        return $this->subject('Verify Your Email')
                    ->view('mails.verify-email')
                    ->with(['verificationCode' => $this->verificationCode, 'user' => $this->user]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Verify Your Email',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mails.verify-email',
            with: [
                'verificationCode' => $this->verificationCode,
                'user' => $this->user
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
