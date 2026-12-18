<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * SSM Service Desk emails now use MESH's email format (resources/views/mails/ssm-service-desk.blade.php), which adds
 * "Yang Mulia Pengiran / Tuan / Puan," with the name, the helpline line and "Best Regards, SSM Secretariat ..." itself.
 * So the four default templates lose their own "Dear {{requester_name}}," line and the closing "Thank you." / notice /
 * signature, or the email would say them twice.
 * Only templates still exactly as first set up are changed: wording an admin has edited is left alone.
 */
return new class extends Migration
{
    private const OPENING = "Dear {{requester_name}},\n\n";

    private const CLOSING = "\n\nThank you.\n\n"
        . "This is an automated notification. Please do not reply to this email. For further enquiries, please contact +673 238 3098 and quote your Ticket ID.\n\n"
        . "SSM Secretariat\nUnit Sumber Digital dan Inovasi (APD)\nMinistry of Education";

    public function up(): void
    {
        foreach (DB::table('ssm_desk_templates')->get() as $t) {
            $body = str_replace("\r", '', $t->body);
            if (str_starts_with($body, self::OPENING) && str_ends_with($body, self::CLOSING)) {
                $trimmed = substr($body, strlen(self::OPENING), -strlen(self::CLOSING));
                DB::table('ssm_desk_templates')->where('id', $t->id)->update(['body' => $trimmed, 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        foreach (DB::table('ssm_desk_templates')->get() as $t) {
            $body = str_replace("\r", '', $t->body);
            if (!str_starts_with($body, 'Dear ')) {
                DB::table('ssm_desk_templates')->where('id', $t->id)->update(['body' => self::OPENING . $body . self::CLOSING, 'updated_at' => now()]);
            }
        }
    }
};
