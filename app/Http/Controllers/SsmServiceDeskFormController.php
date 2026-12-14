<?php

namespace App\Http\Controllers;

use App\Models\SsmServiceDesk\Ticket;
use App\Support\SsmRequest\SsmRequestCatalog;
use App\Support\SsmServiceDesk\MeshLists;
use App\Support\SsmServiceDesk\TicketIntake;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * SSM Request Form for requesters: the public page that creates SSM Service Desk tickets.
 * Looks like the Aduan SSM form (/borangaduanssm, view ssmrequest.blade.php); content from the "SSM Request UI" spec.
 * View: resources/views/ssm-service-desk/form.blade.php. Routes: routes/web.php, "SSM Request Form (public)".
 *
 * No login needed, like /borangaduanssm. Spam protection: the number captcha (answer kept in the session, not the
 * page) and a rate limit on the routes.
 */
class SsmServiceDeskFormController extends Controller
{
    private const CAPTCHA_KEY = 'ssm_desk_captcha';

    public function show(Request $request)
    {
        $answer = random_int(6, 10);
        $numbers = range(6, 10);
        shuffle($numbers);
        $request->session()->put(self::CAPTCHA_KEY, $answer);

        return view('ssm-service-desk.form', [
            'types' => TicketIntake::catalogWithKeys(),
            'channels' => SsmRequestCatalog::channels(),
            'positions' => MeshLists::positions(),
            'departments' => MeshLists::departments(),
            'captchaNumbers' => $numbers,
            'captchaAnswer' => $answer,
            // Opened from the Services page ("Ticket Aduan SSM" card) while logged in: start with the user's MESH details
            'prefill' => $this->prefill($request),
        ]);
    }

    /** Name, IC and email of the logged-in user, for the requester fields. Empty for visitors who are not logged in. */
    private function prefill(Request $request): array
    {
        $user = $request->user();
        if (!$user) {
            return [];
        }

        return array_filter([
            'requester_name' => $user->name ?? null,
            'requester_ic' => $user->ic_no ?? null,
            'requester_email' => $user->email ?? null,
        ]);
    }

    public function submit(Request $request)
    {
        $expected = $request->session()->pull(self::CAPTCHA_KEY);
        if (!$expected || (int) $request->input('captcha') !== (int) $expected) {
            throw ValidationException::withMessages(['captcha' => 'Please select the correct number.']);
        }

        $ticket = TicketIntake::create($request);

        return redirect()->route('ssm-service-desk.form')
            ->with('ssm_ticket_no', $ticket->ticket_no);
    }

    /** "Status Rujukan": ticket ID and the requester's IC number, so one person cannot look up another's request. */
    public function status(Request $request)
    {
        $data = $request->validate([
            'ticket_no' => 'required|string|max:20',
            'ic' => 'required|string|max:20',
        ], [], ['ticket_no' => 'ticket ID', 'ic' => 'IC number']);

        $no = strtoupper(trim($data['ticket_no']));
        if (ctype_digit($no)) {
            $no = 'SSM-' . $no;
        }
        $ic = preg_replace('/\D/', '', $data['ic']);

        $ticket = Ticket::query()->where('ticket_no', $no)->first();
        if (!$ticket || preg_replace('/\D/', '', $ticket->requester_ic) !== $ic) {
            return redirect()->route('ssm-service-desk.form')
                ->with('ssm_status_error', 'No request matches that Ticket ID and IC number.');
        }

        return redirect()->route('ssm-service-desk.form')->with('ssm_status', [
            'ticket_no' => $ticket->ticket_no,
            'status' => $ticket->status,
            'received' => $ticket->received_at->format('j M Y'),
        ]);
    }
}
