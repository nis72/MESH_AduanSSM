<?php

namespace App\Models\SsmServiceDesk;

use Illuminate\Database\Eloquent\Model;

// A report an officer saved in the Report Builder tab: its name, period and items (see the migration). One owner each.
class Report extends Model
{
    protected $table = 'ssm_desk_reports';

    protected $fillable = ['user_id', 'name', 'definition'];

    protected $casts = ['definition' => 'array'];
}
