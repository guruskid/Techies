<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class YearWrapped extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, mixed>  $report
     */
    public function __construct(
        public User $member,
        public array $report,
        public ?string $shareUrl = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your '.$this->report['year'].' Wrapped is here',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.wrapped',
            text: 'emails.wrapped-text',
        );
    }
}
