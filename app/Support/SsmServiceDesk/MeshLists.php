<?php

namespace App\Support\SsmServiceDesk;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * The MESH lists behind the requester fields of the SSM Request forms, so a ticket names a position and a
 * department the same way a MESH account does:
 *  - departments(): the "Jabatan" dropdown of the MESH registration form (table departments, view register.blade.php).
 *  - positions(): MESH's position list (table designations, the Jawatan list of the staff biodata). The registration
 *    form itself has no position field.
 * Tickets keep the label as text (requester_position, requester_unit), not the id.
 */
class MeshLists
{
    private const TTL = 600; // seconds

    public static function departments(): array
    {
        return self::labels('departments');
    }

    public static function positions(): array
    {
        return self::labels('designations');
    }

    private static function labels(string $table): array
    {
        return Cache::remember('ssm_desk_mesh_' . $table, self::TTL, function () use ($table) {
            return DB::table($table)->pluck('label')
                ->map(function ($label) {
                    return trim((string) $label);
                })
                ->filter()
                ->unique()
                ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                ->values()
                ->all();
        });
    }
}
