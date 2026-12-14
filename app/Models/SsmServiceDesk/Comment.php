<?php

namespace App\Models\SsmServiceDesk;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// An internal comment on a ticket. Officers only; never sent to the requester.
class Comment extends Model
{
    protected $table = 'ssm_desk_comments';

    protected $fillable = ['ticket_id', 'user_id', 'author_name', 'body'];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }
}
