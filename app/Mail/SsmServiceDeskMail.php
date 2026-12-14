<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * SSM Service Desk email: to the requester (from a template in Settings > Templates) or to the SSM team (new ticket).
 * Sent by App\Support\SsmServiceDesk\Notifier. View: resources/views/mails/ssm-service-desk.blade.php.
 */
class SsmServiceDeskMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param string      $subjectLine Final subject, placeholders already filled in
     * @param string      $body        Plain text, placeholders already filled in; line breaks are kept
     * @param string|null $ticketNo    Shown large at the top, like the reference in the spec's sample email
     * @param string|null $buttonUrl   Optional button (team emails: open the ticket on the Service Desk)
     * @param string|null $buttonText
     */
    public function __construct(
        public string $subjectLine,
        public string $body,
        public ?string $ticketNo = null,
        public ?string $buttonUrl = null,
        public ?string $buttonText = null
    ) {
    }

    public function build()
    {
        return $this->subject($this->subjectLine)
            ->view('mails.ssm-service-desk')
            ->text('mails.ssm-service-desk-text');
    }
}
