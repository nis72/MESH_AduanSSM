<?php

namespace App\Models\SsmServiceDesk;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// One line of a ticket's "Complete activity history". Written once, never changed.
class Activity extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'ssm_desk_activity';

    protected $fillable = ['ticket_id', 'event', 'description', 'user_id', 'actor_name', 'meta'];

    protected $casts = ['meta' => 'array'];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }
}
