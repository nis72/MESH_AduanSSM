<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * SSM Service Desk email: to the requester (from a template in Settings > Templates) or to the SSM team (new ticket).
 * Sent by App\Support\SsmServiceDesk\Notifier. View: resources/views/mails/ssm-service-desk.blade.php (MESH's email format).
 */
class SsmServiceDeskMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param string      $subjectLine Final subject, placeholders already filled in
     * @param string      $body        Plain text, placeholders already filled in; line breaks are kept
     * @param string|null $ticketNo     The ticket this email is about (the Ticket ID itself is in the summary table of the body)
     * @param string|null $buttonUrl    Optional purple button (requester: check the status; team: open the Service Desk)
     * @param string|null $buttonText
     * @param string|null $greetingName Shown in bold under "Yang Mulia Pengiran / Tuan / Puan,"; null for team emails,
     *                                  which also leave out the requester's helpline paragraph
     */
    public function __construct(
        public string $subjectLine,
        public string $body,
        public ?string $ticketNo = null,
        public ?string $buttonUrl = null,
        public ?string $buttonText = null,
        public ?string $greetingName = null
    ) {
    }

    public function build()
    {
        return $this->subject($this->subjectLine)
            ->view('mails.ssm-service-desk')
            ->text('mails.ssm-service-desk-text');
    }
}
