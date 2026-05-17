<?php

namespace App\Mail;

use App\Models\Monitor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MonitorDownMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Monitor $monitor,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Monitor down: '.$this->monitor->url,
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'mail.monitor-down',
        );
    }
}
