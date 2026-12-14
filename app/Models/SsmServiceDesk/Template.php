<?php

namespace App\Models\SsmServiceDesk;

use Illuminate\Database\Eloquent\Model;

// A requester notification (Settings › Templates). Placeholders: {{ticket_id}}, {{requester_name}},
// {{request_type}}, {{received_date}}. Sending is not built yet.
class Template extends Model
{
    protected $table = 'ssm_desk_templates';

    protected $fillable = ['event', 'name', 'subject', 'body', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
