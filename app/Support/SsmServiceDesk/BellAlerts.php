<?php

namespace App\Support\SsmServiceDesk;

use App\Models\SsmServiceDesk\Member;
use App\Models\SsmServiceDesk\Ticket;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

/**
 * SSM Service Desk tickets that need attention, for the "SSM Service Desk" section of the MESH header bell
 * (inc/announcement-bell, on every page). Same rule as the desk's own alerts used to be: active tickets that are
 * Escalated, Due Today or Overdue, plus Open tickets assigned to the reader.
 * Only for users who can open the desk (route ssm-service-desk.index: ROLE_SUPERADMIN).
 * These are standing alerts, not read/unread messages: a ticket leaves the list once it is dealt with.
 */
class BellAlerts
{
    public const LIMIT = 6;

    /** @return array{show: bool, count: int, items: Collection} */
    public static function for($user): array
    {
        $none = ['show' => false, 'count' => 0, 'items' => collect()];
        if (!$user || !method_exists($user, 'hasRole') || !$user->hasRole('ROLE_SUPERADMIN')) {
            return $none;
        }

        // The bell is on every MESH page: if the desk's tables are missing (not migrated here) or a query fails,
        // leave the section out instead of breaking the page.
        try {
            $member = Member::query()->where('user_id', $user->id)->where('is_active', true)->first();
            $calendar = TporCalendar::fromSettings();
            $alerts = Ticket::query()
                ->with('assignee:id,name')
                ->whereIn('status', Ticket::ACTIVE_STATUSES)
                ->orderBy('tpor_deadline')->orderBy('id')
                ->get()
                ->map(function (Ticket $t) use ($calendar) {
                    return ['t' => $t, 'tpor' => $calendar->evaluate($t)['tpor_status']];
                })
                ->filter(function ($r) use ($member) {
                    $mine = $member && (int) $r['t']->assigned_member_id === (int) $member->id;

                    return $r['t']->status === 'Escalated' || $r['tpor'] !== 'On Track' || ($mine && $r['t']->status === 'Open');
                })
                // Overdue first, then Due Today, Escalated, and new tickets of mine
                ->sortBy(function ($r) {
                    $rank = ['Overdue' => 0, 'Due Today' => 1][$r['tpor']] ?? ($r['t']->status === 'Escalated' ? 2 : 3);

                    return sprintf('%d-%s-%08d', $rank, optional($r['t']->tpor_deadline)->format('Ymd'), $r['t']->id);
                })
                ->values();
        } catch (\Throwable $e) {
            Log::warning('SSM Service Desk bell alerts skipped: ' . $e->getMessage());

            return $none;
        }

        $items = $alerts->take(self::LIMIT)->map(function ($r) {
            $t = $r['t'];
            $label = $r['tpor'] !== 'On Track' ? $r['tpor'] : $t->status;

            return [
                'ticket_no' => $t->ticket_no,
                'label' => $label,
                'tone' => $r['tpor'] === 'Overdue' || $t->status === 'Escalated' ? 'red' : ($r['tpor'] === 'Due Today' ? 'amber' : 'indigo'),
                'requester' => $t->requester_name,
                'officer' => optional($t->assignee)->name ?: 'Unassigned',
                'deadline' => optional($t->tpor_deadline)->format('j M Y'),
            ];
        });

        return ['show' => true, 'count' => $alerts->count(), 'items' => $items];
    }
}
