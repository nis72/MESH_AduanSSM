<?php

namespace App\Models\SsmServiceDesk;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// A file uploaded with a ticket. Stored on the private "local" disk and downloaded through the controller.
class Attachment extends Model
{
    protected $table = 'ssm_desk_attachments';

    protected $fillable = ['ticket_id', 'kind', 'original_name', 'path', 'mime', 'size', 'uploaded_by'];

    protected $hidden = ['path'];

    protected $casts = ['size' => 'integer'];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }
}
