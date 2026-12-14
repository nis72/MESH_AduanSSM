<?php

namespace App\Models\SsmServiceDesk;

use Illuminate\Database\Eloquent\Model;

// The single row of settings: TPOR duration in working days, which weekdays are working days (0 Sun ... 6 Sat),
// and whether WhatsApp messages go out through MNS.
class Setting extends Model
{
    protected $table = 'ssm_desk_settings';

    protected $fillable = ['tpor_duration', 'working_days', 'whatsapp_enabled', 'updated_by'];

    protected $casts = ['tpor_duration' => 'integer', 'working_days' => 'array', 'whatsapp_enabled' => 'boolean'];

    public static function current(): self
    {
        return static::query()->orderBy('id')->first()
            ?? static::create(['tpor_duration' => 3, 'working_days' => [1, 2, 3, 4, 6]]);
    }
}
