<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $otp) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your M.I.A Verification Code');
    }

    public function content(): Content
    {
        return new Content(htmlString: '
            <div style="font-family:Inter,sans-serif;max-width:480px;margin:0 auto;background:#0d0e0d;border:1px solid rgba(34,197,94,0.3);border-radius:16px;padding:32px;">
                <h2 style="color:#22c55e;margin:0 0 8px;">M.I.A Hub</h2>
                <p style="color:#a1a1aa;margin:0 0 24px;font-size:14px;">Your verification code</p>
                <div style="background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.3);border-radius:12px;padding:20px;text-align:center;letter-spacing:12px;font-size:32px;font-weight:700;color:#fff;">
                    ' . $this->otp . '
                </div>
                <p style="color:#71717a;font-size:13px;margin-top:20px;">This code expires after one use. Do not share it with anyone.</p>
            </div>
        ');
    }
}
