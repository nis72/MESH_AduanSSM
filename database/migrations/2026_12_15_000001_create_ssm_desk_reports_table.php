<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SSM Service Desk, Report Builder tab: the reports each officer saves ("My saved reports").
 * definition holds the report as JSON: its period and its items (charts, key figures, text, page breaks).
 * The numbers are not stored: the page works them out from the tickets each time the report is opened.
 */
class CreateSsmDeskReportsTable extends Migration
{
    public function up()
    {
        Schema::create('ssm_desk_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('name', 150);
            $table->longText('definition');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ssm_desk_reports');
    }
}
