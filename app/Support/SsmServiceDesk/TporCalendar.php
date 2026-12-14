<?php

namespace App\Support\SsmServiceDesk;

use App\Models\SsmServiceDesk\Holiday;
use App\Models\SsmServiceDesk\Setting;
use App\Models\SsmServiceDesk\Ticket;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * TPOR (turnaround) arithmetic, as written in the "SSM Request UI" spec, sections 3 and 5:
 *
 *   TPOR Deadline = ADD_WORKING_DAYS(Received Date − 1 calendar day, TPOR Duration, Working Days)
 *                   (the received date is Day 1 if it is a working day)
 *   Days Taken    = COUNT_WORKING_DAYS(Received Date, Resolved Date, Working Days), both dates included
 *   Elapsed Days  = the same, up to the current date, for tickets not yet resolved
 *   Within TPOR   = Resolved Date ≤ Deadline     Beyond TPOR = Resolved Date > Deadline
 *   On Track      = Today < Deadline   Due Today = Today = Deadline   Overdue = Today > Deadline
 *
 * A working day is a weekday ticked in Settings that is not in ssm_desk_holidays.
 */
class TporCalendar
{
    /** @var int[] Carbon day numbers, 0 Sun ... 6 Sat */
    private $workingDays;

    /** @var array<string, true> Y-m-d => true */
    private $holidays;

    private $duration;

    public function __construct(array $workingDays, int $duration, array $holidayDates = [])
    {
        $this->workingDays = array_map('intval', $workingDays);
        $this->duration = max(1, $duration);
        $this->holidays = array_fill_keys($holidayDates, true);
    }

    /** The calendar as configured in Settings now. */
    public static function fromSettings(): self
    {
        $setting = Setting::current();
        $holidays = Holiday::query()->pluck('date')->map(function ($d) { return Carbon::parse($d)->toDateString(); })->all();

        return new self($setting->working_days ?: [1, 2, 3, 4, 6], $setting->tpor_duration, $holidays);
    }

    public function duration(): int
    {
        return $this->duration;
    }

    public function isWorkingDay(CarbonInterface $day): bool
    {
        return in_array($day->dayOfWeek, $this->workingDays, true) && !isset($this->holidays[$day->toDateString()]);
    }

    public function deadline(CarbonInterface $received, ?int $duration = null): Carbon
    {
        $remaining = $duration ?? $this->duration;
        $day = Carbon::parse($received)->startOfDay()->subDay();

        // Guard: if no weekday is a working day, stop after a year rather than loop forever
        for ($i = 0; $remaining > 0 && $i < 366; $i++) {
            $day->addDay();
            if ($this->isWorkingDay($day)) {
                $remaining--;
            }
        }

        return $day;
    }

    /** Working days from $from to $to, both included; 0 when $to is before $from. */
    public function countWorkingDays(CarbonInterface $from, CarbonInterface $to): int
    {
        $day = Carbon::parse($from)->startOfDay();
        $end = Carbon::parse($to)->startOfDay();
        $count = 0;

        while ($day->lte($end)) {
            if ($this->isWorkingDay($day)) {
                $count++;
            }
            $day->addDay();
        }

        return $count;
    }

    /**
     * The TPOR figures the pages show for one ticket.
     *
     * @return array{deadline: string, days: int, days_label: string, tpor_status: string}
     */
    public function evaluate(Ticket $ticket, ?CarbonInterface $today = null): array
    {
        $today = Carbon::parse($today ?? now())->startOfDay();
        $deadline = Carbon::parse($ticket->tpor_deadline)->startOfDay();

        if ($ticket->resolved_at) {
            $resolved = Carbon::parse($ticket->resolved_at)->startOfDay();
            $days = $this->countWorkingDays($ticket->received_at, $resolved);

            return [
                'deadline' => $deadline->toDateString(),
                'days' => $days,
                'days_label' => (string) $days,
                'tpor_status' => $resolved->lte($deadline) ? 'Within TPOR' : 'Beyond TPOR',
            ];
        }

        $days = $this->countWorkingDays($ticket->received_at, $today);
        if ($today->lt($deadline)) {
            $status = 'On Track';
        } elseif ($today->eq($deadline)) {
            $status = 'Due Today';
        } else {
            $status = 'Overdue';
        }

        return [
            'deadline' => $deadline->toDateString(),
            'days' => $days,
            'days_label' => $days . ' elapsed',
            'tpor_status' => $status,
        ];
    }
}
