<?php

namespace App\Models\SsmServiceDesk;

use Illuminate\Database\Eloquent\Model;

// A public holiday: not a working day for TPOR, even when it falls on a working weekday.
class Holiday extends Model
{
    protected $table = 'ssm_desk_holidays';

    protected $fillable = ['date', 'name'];

    // Y-m-d in JSON: a plain date, so the UTC conversion can't move it to the day before (app timezone is Asia/Brunei)
    protected $casts = ['date' => 'date:Y-m-d'];
}
