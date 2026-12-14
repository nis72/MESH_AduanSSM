<?php

namespace App\Models\SsmServiceDesk;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// One SSM request. Created from the SSM Request Form; worked on from All Tickets and Ticket Details.
class Ticket extends Model
{
    public const STATUSES = ['Open', 'In Progress', 'Escalated', 'Resolved'];
    public const PRIORITIES = ['Low', 'Normal', 'High', 'Urgent'];
    public const ACTIVE_STATUSES = ['Open', 'In Progress', 'Escalated'];

    protected $table = 'ssm_desk_tickets';

    protected $fillable = [
        'ticket_no', 'request_type', 'subcategory', 'audience',
        'requester_name', 'requester_ic', 'requester_position', 'requester_unit', 'requester_email', 'requester_phone', 'channel',
        'details', 'priority', 'status', 'assigned_member_id',
        'received_at', 'tpor_deadline', 'tpor_duration', 'resolved_at', 'resolution_notes', 'created_by',
    ];

    protected $casts = [
        'details' => 'array',
        'received_at' => 'datetime',
        'resolved_at' => 'datetime',
        'tpor_deadline' => 'date',
        'tpor_duration' => 'integer',
    ];

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'assigned_member_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'ticket_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'ticket_id')->orderBy('created_at');
    }

    public function activity(): HasMany
    {
        return $this->hasMany(Activity::class, 'ticket_id')->orderBy('created_at')->orderBy('id');
    }

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true);
    }
}
