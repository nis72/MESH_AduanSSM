<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SSM Service Desk: on/off switch for the WhatsApp messages sent through MNS (Settings > Templates).
 * Sending also needs the ONS gateway settings on the server (config/ssm_service_desk.php).
 */
class AddWhatsappToSsmDeskSettings extends Migration
{
    public function up()
    {
        Schema::table('ssm_desk_settings', function (Blueprint $table) {
            $table->boolean('whatsapp_enabled')->default(true);
        });
    }

    public function down()
    {
        Schema::table('ssm_desk_settings', function (Blueprint $table) {
            $table->dropColumn('whatsapp_enabled');
        });
    }
}
