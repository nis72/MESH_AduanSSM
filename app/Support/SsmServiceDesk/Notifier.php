<?php

namespace App\Support\SsmServiceDesk;

use App\Mail\SsmServiceDeskMail;
use App\Models\SsmServiceDesk\Activity;
use App\Models\SsmServiceDesk\Member;
use App\Models\SsmServiceDesk\Setting;
use App\Models\SsmServiceDesk\Template;
use App\Models\SsmServiceDesk\Ticket;
use App\Support\SsmRequest\SsmRequestCatalog;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * SSM Service Desk notifications (DRF objective 1 and workflow, Rajah 4), by email and by WhatsApp through MNS:
 *  - to the requester: on receipt (with the Ticket ID) and when the status becomes In Progress, Escalated or
 *    Resolved. Email text from the templates in Settings > Templates; switching a template off stops both channels.
 *  - to the SSM team (active members) when a new ticket comes in: email to their address, WhatsApp to the mobile
 *    number of their linked MESH account.
 * WhatsApp needs the switch in Settings > Templates on, and MNS set up on the server (WhatsApp class).
 * Every message is recorded in the ticket's activity history, sent or not. A failure never stops the ticket being
 * saved: it is logged and shown in the history instead.
 */
class Notifier
{
    /** Ticket status => template event */
    private const STATUS_EVENTS = ['In Progress' => 'in_progress', 'Escalated' => 'escalated', 'Resolved' => 'resolved'];

    private const HELPLINE = '+673 238 3098';

    /** A new ticket: confirmation with the Ticket ID to the requester, and a heads-up to the team. */
    public static function ticketReceived(Ticket $ticket): void
    {
        self::toRequester($ticket, 'received');
        self::toTeam($ticket);
    }

    /** Status changed: the matching message to the requester (none for "Open"). */
    public static function statusChanged(Ticket $ticket, string $status): void
    {
        if (isset(self::STATUS_EVENTS[$status])) {
            self::toRequester($ticket, self::STATUS_EVENTS[$status]);
        }
    }

    /** Placeholders the email templates can use. */
    public static function placeholders(Ticket $ticket): array
    {
        $type = SsmRequestCatalog::types()[$ticket->request_type] ?? null;
        $sub = $type['subcategories'][$ticket->subcategory]['label'] ?? null;

        return [
            '{{ticket_id}}' => $ticket->ticket_no,
            '{{requester_name}}' => $ticket->requester_name,
            '{{request_type}}' => trim(($type['label'] ?? $ticket->request_type) . ($sub ? ' – ' . $sub : '')),
            '{{received_date}}' => optional($ticket->received_at)->format('j F Y, g:i A'),
            '{{tpor_deadline}}' => optional($ticket->tpor_deadline)->format('j F Y'),
            '{{status}}' => $ticket->status,
        ];
    }

    /**
     * The WhatsApp message for an event, as the parts of the MNS template after the department: [title, paragraph 1,
     * paragraph 2]. One line each (WhatsApp refuses line breaks in template parts).
     */
    public static function whatsappText(Ticket $ticket, string $event): array
    {
        $v = self::placeholders($ticket);
        $no = $ticket->ticket_no;
        $dear = 'Dear ' . $ticket->requester_name . ', your SSM request *' . $no . '* (' . $v['{{request_type}}'] . ')';
        $status = 'Check your request status any time at ' . route('ssm-service-desk.form') . ' using your Ticket ID and IC number.';
        $auto = 'This is an automated message. Please do not reply.';

        switch ($event) {
            case 'received':
                return ['SSM Request Received: ' . $no,
                    $dear . ' has been received on ' . optional($ticket->received_at)->format('j M Y, g:i A') . '. Status: Open. Our team will review it and update you.',
                    'Please quote your Ticket ID when following up. ' . $status . ' ' . $auto];
            case 'in_progress':
                return ['SSM Request In Progress: ' . $no,
                    $dear . ' is now being processed by our team. Status: In Progress.',
                    'We will message you again when there is an update. ' . $status . ' ' . $auto];
            case 'escalated':
                return ['SSM Request Escalated: ' . $no,
                    $dear . ' has been escalated for further assistance. Status: Escalated.',
                    'We will message you again when there is an update. ' . $status . ' ' . $auto];
            case 'resolved':
                return ['SSM Request Resolved: ' . $no,
                    $dear . ' has been resolved. Status: Resolved.',
                    'If you need further help, contact ' . self::HELPLINE . ' and quote your Ticket ID. ' . $auto];
            default: // team: new ticket
                return ['New SSM Request: ' . $no,
                    'Requester: ' . $ticket->requester_name . ' (' . $ticket->requester_unit . '). Type: ' . $v['{{request_type}}']
                        . '. Channel: ' . $ticket->channel . '. Priority: ' . $ticket->priority . '. TPOR deadline: *' . optional($ticket->tpor_deadline)->format('j M Y') . '*.',
                    'Please assign this ticket on Tiket Aduan SSM (SSM Helpdesk): ' . url('/ssm-service-desk') . '#tickets'];
        }
    }

    /** WhatsApp switched on in Settings > Templates (the column exists once its migration has run) */
    public static function whatsappEnabled(): bool
    {
        return (bool) (Setting::current()->whatsapp_enabled ?? true);
    }

    /* ------------------------------------------------------------------ requester */

    private static function toRequester(Ticket $ticket, string $event): void
    {
        $template = Template::query()->where('event', $event)->first();
        if (!$template || !$template->is_active) {
            return; // this event's messages are switched off in Settings > Templates
        }

        if ($ticket->requester_email) {
            $vars = self::placeholders($ticket);
            self::email($ticket, [$ticket->requester_email],
                new SsmServiceDeskMail(strtr($template->subject, $vars), strtr($template->body, $vars), $ticket->ticket_no,
                    // Opens the public form with the status check filled in with this Ticket ID (form.blade.php reads ?check=)
                    route('ssm-service-desk.form') . '?check=' . rawurlencode($ticket->ticket_no), 'CHECK REQUEST STATUS',
                    $ticket->requester_name),
                '"' . $template->name . '" email sent to the requester (' . $ticket->requester_email . ').',
                '"' . $template->name . '" email to the requester');
        }

        if (!self::whatsappEnabled()) {
            return;
        }
        $what = '"' . $template->name . '" WhatsApp to the requester';
        $phone = WhatsApp::phone($ticket->requester_phone);
        if (!$phone) {
            self::log($ticket, 'WhatsApp not sent', $what . ' was not sent: "' . $ticket->requester_phone . '" is not a Brunei mobile number.', []);

            return;
        }
        [$title, $p1, $p2] = self::whatsappText($ticket, $event);
        self::logWhatsApp($ticket, $what, '+' . $phone, WhatsApp::send($phone, $title, $p1, $p2));
    }

    /* ------------------------------------------------------------------ team */

    private static function toTeam(Ticket $ticket): void
    {
        $members = Member::query()->where('is_active', true)->get();

        $emails = $members->pluck('email')->filter()->unique()->values()->all();
        if ($emails) {
            $vars = self::placeholders($ticket);
            $body = "A new SSM request has been received.\n\n"
                . 'Ticket ID: ' . $ticket->ticket_no . "\n"
                . 'Requester: ' . $ticket->requester_name . ' (' . $ticket->requester_unit . ")\n"
                . 'Request Type: ' . $vars['{{request_type}}'] . "\n"
                . 'Channel: ' . $ticket->channel . "\n"
                . 'Priority: ' . $ticket->priority . "\n"
                . 'Received: ' . $vars['{{received_date}}'] . "\n"
                . 'TPOR deadline: ' . $vars['{{tpor_deadline}}'] . "\n\n"
                . 'Please assign this ticket on Tiket Aduan SSM (SSM Helpdesk).';

            self::email($ticket, $emails,
                new SsmServiceDeskMail('[' . $ticket->ticket_no . '] New SSM request', $body, $ticket->ticket_no,
                    url('/ssm-service-desk') . '#tickets', 'OPEN TIKET ADUAN SSM'),
                'New-ticket email sent to the SSM team (' . count($emails) . ' member' . (count($emails) === 1 ? '' : 's') . ').',
                'New-ticket email to the SSM team');
        }

        if (!self::whatsappEnabled()) {
            return;
        }
        // Mobile numbers from the members' linked MESH accounts (Settings > Members & Roles links them by email)
        $phones = User::query()->whereIn('id', $members->pluck('user_id')->filter()->all())->pluck('telephone_mobile')
            ->map(function ($raw) { return WhatsApp::phone($raw); })->filter()->unique()->values();
        if ($phones->isEmpty()) {
            return;
        }
        [$title, $p1, $p2] = self::whatsappText($ticket, 'team');
        $results = $phones->map(function ($phone) use ($title, $p1, $p2) { return WhatsApp::send($phone, $title, $p1, $p2); });
        $n = $results->count();
        $sent = $results->filter(function ($r) { return $r === WhatsApp::SENT; })->count();
        $plural = function ($k) { return $k . ' member' . ($k === 1 ? '' : 's'); };

        if ($results->contains(WhatsApp::LOGGED)) {
            self::log($ticket, 'WhatsApp test mode', 'New-ticket WhatsApp to the SSM team (' . $plural($n) . ') was written to the log, not sent: this is not the live server.', []);
        } elseif ($results->contains(WhatsApp::NOT_SET_UP)) {
            self::log($ticket, 'WhatsApp not sent', 'New-ticket WhatsApp to the SSM team was not sent: MNS is not set up on this server.', []);
        } elseif ($sent === $n) {
            self::log($ticket, 'WhatsApp sent', 'New-ticket WhatsApp sent to the SSM team (' . $plural($n) . ').', []);
        } else {
            self::log($ticket, 'WhatsApp not sent', 'New-ticket WhatsApp reached ' . $sent . ' of ' . $plural($n) . ' of the SSM team; MNS did not accept the rest. See the application log.', []);
        }
    }

    /* ------------------------------------------------------------------ helpers */

    /** Send one email (team: one message, members in BCC) and record the result in the ticket history. */
    private static function email(Ticket $ticket, array $to, SsmServiceDeskMail $mail, string $sentText, string $what): void
    {
        try {
            // One retry after a short pause: a new ticket sends two emails back to back, and some mail servers
            // (the Mailtrap sandbox used locally, for one) refuse several messages in the same second
            retry(2, function () use ($to, $mail) {
                if (count($to) === 1) {
                    Mail::to($to[0])->send($mail);
                } else {
                    Mail::to(config('mail.from.address'))->bcc($to)->send($mail);
                }
            }, 1500);
            self::log($ticket, 'Email sent', $sentText, ['to' => $to, 'subject' => $mail->subjectLine]);
        } catch (\Throwable $e) {
            Log::warning('SSM Service Desk email failed', ['ticket' => $ticket->ticket_no, 'what' => $what, 'error' => $e->getMessage()]);
            self::log($ticket, 'Email not sent', $what . ' could not be sent. The mail server did not accept it; see the application log.',
                ['to' => $to, 'subject' => $mail->subjectLine]);
        }
    }

    private static function logWhatsApp(Ticket $ticket, string $what, string $phone, string $result): void
    {
        switch ($result) {
            case WhatsApp::SENT:
                self::log($ticket, 'WhatsApp sent', $what . ' sent through MNS (' . $phone . ').', ['to' => $phone]);
                break;
            case WhatsApp::LOGGED:
                self::log($ticket, 'WhatsApp test mode', $what . ' (' . $phone . ') was written to the log, not sent: this is not the live server.', ['to' => $phone]);
                break;
            case WhatsApp::NOT_SET_UP:
                self::log($ticket, 'WhatsApp not sent', $what . ' was not sent: MNS is not set up on this server.', ['to' => $phone]);
                break;
            default:
                self::log($ticket, 'WhatsApp not sent', $what . ' (' . $phone . ') could not be sent: MNS did not accept it. See the application log.', ['to' => $phone]);
        }
    }

    private static function log(Ticket $ticket, string $event, string $description, array $meta): void
    {
        Activity::create([
            'ticket_id' => $ticket->id,
            'event' => $event,
            'description' => $description,
            'user_id' => Auth::id(),
            'actor_name' => 'System',
            'meta' => $meta,
        ]);
    }
}
