<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// SSM Service Desk (Figma "SSM Request UI" spec): the tables behind resources/views/ssm-service-desk.
// Tickets, their files, internal comments and activity history; the officers who work on them; one row of
// TPOR settings; public holidays; and the requester email templates (copy from section 6 of the spec).
return new class extends Migration
{
    public function up(): void
    {
        // Officers who can be assigned tickets. Admin: full module access and Settings. Member: own tickets.
        Schema::create('ssm_desk_members', function (Blueprint $table) {
            $table->id();
            // mesh.users.id, for "Me" and sign-in. Not a unique index: SQL Server allows only one NULL in one, and most
            // members may have no linked account. Uniqueness is checked in SsmServiceDeskController@storeMember.
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('name', 150);
            $table->string('email', 150)->nullable();
            $table->string('role', 10)->default('member'); // admin | member
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ssm_desk_tickets', function (Blueprint $table) {
            $table->id();
            // SSM-1001, set right after insert from the id (so unique by construction). A plain index, not a unique one:
            // the row is NULL for a moment, and SQL Server would refuse two such rows at once.
            $table->string('ticket_no', 20)->nullable()->index();

            // 01 Request information: keys from App\Support\SsmRequest\SsmRequestCatalog::types()
            $table->string('request_type', 40);
            $table->string('subcategory', 60);
            $table->string('audience', 10)->nullable(); // myself | team (Performance Appraisal only)

            // 02 Requester information
            $table->string('requester_name', 150);
            $table->string('requester_ic', 20);
            $table->string('requester_position', 150);
            $table->string('requester_unit', 200);
            $table->string('requester_email', 150);
            $table->string('requester_phone', 30);
            $table->string('channel', 30);

            // 03 Request details: the subcategory's own fields, as [{key, label, value}]
            $table->json('details');

            $table->string('priority', 10)->default('Normal'); // Low | Normal | High | Urgent
            $table->string('status', 15)->default('Open');     // Open | In Progress | Escalated | Resolved
            $table->unsignedBigInteger('assigned_member_id')->nullable();

            $table->dateTime('received_at');
            $table->date('tpor_deadline');                // worked out once, when received (see TporCalendar)
            $table->unsignedSmallInteger('tpor_duration'); // the TPOR duration used for that deadline
            $table->dateTime('resolved_at')->nullable();
            $table->text('resolution_notes')->nullable();

            $table->unsignedBigInteger('created_by')->nullable(); // mesh.users.id of whoever submitted the form
            $table->timestamps();

            $table->index('status');
            $table->index('assigned_member_id');
            $table->index('received_at');
            $table->index(['request_type', 'subcategory']);
        });

        Schema::create('ssm_desk_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id');
            $table->string('kind', 15)->default('supporting'); // supporting | excel (team template)
            $table->string('original_name', 255);
            $table->string('path', 500); // on the "local" disk, so files are only served through the controller
            $table->string('mime', 100)->nullable();
            $table->unsignedInteger('size')->default(0);
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamps();
            $table->index('ticket_id');
        });

        Schema::create('ssm_desk_comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('author_name', 150);
            $table->text('body');
            $table->timestamps();
            $table->index('ticket_id');
        });

        // "Complete activity history": every change, in order. Never updated or deleted.
        Schema::create('ssm_desk_activity', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id');
            $table->string('event', 60);  // Ticket received | Ticket assigned | Status updated | Internal comment added | ...
            $table->string('description', 1000)->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('actor_name', 150)->nullable();
            $table->json('meta')->nullable(); // e.g. {"from":"Open","to":"In Progress"}
            $table->timestamp('created_at')->useCurrent();
            $table->index(['ticket_id', 'created_at']);
        });

        // One row. Working days use PHP/Carbon day numbers: 0 Sun, 1 Mon ... 6 Sat.
        Schema::create('ssm_desk_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tpor_duration')->default(3);
            $table->json('working_days');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('ssm_desk_holidays', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->string('name', 150);
            $table->timestamps();
        });

        Schema::create('ssm_desk_templates', function (Blueprint $table) {
            $table->id();
            $table->string('event', 20)->unique(); // received | in_progress | escalated | resolved
            $table->string('name', 60);
            $table->string('subject', 255);
            $table->text('body');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();

        // Spec sample values: TPOR 3 working days; Mon, Tue, Wed, Thu and Sat are working days.
        DB::table('ssm_desk_settings')->insert([
            'tpor_duration' => 3,
            'working_days' => json_encode([1, 2, 3, 4, 6]),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $footer = "Thank you.\n\n"
            . "This is an automated notification. Please do not reply to this email. For further enquiries, please contact +673 238 3098 and quote your Ticket ID.\n\n"
            . "SSM Secretariat\nUnit Sumber Digital dan Inovasi (APD)\nMinistry of Education";

        $templates = [
            ['received', 'Request received', '[{{ticket_id}}] Request Received',
                "Your SSM request has been successfully received.\n\nTicket ID: {{ticket_id}}\nRequest Type: {{request_type}}\nReceived Date: {{received_date}}\nStatus: Open\n\nOur team will review your request and notify you of any further updates."],
            ['in_progress', 'In Progress', '[{{ticket_id}}] Request In Progress',
                "Your SSM request is currently being processed by our team.\n\nTicket ID: {{ticket_id}}\nRequest Type: {{request_type}}\nStatus: In Progress\n\nYou will be notified once there is a further update on your request."],
            ['escalated', 'Escalated', '[{{ticket_id}}] Request Escalated',
                "Your SSM request has been escalated for further assistance.\n\nTicket ID: {{ticket_id}}\nRequest Type: {{request_type}}\nStatus: Escalated\n\nYou will be notified once there is a further update on your request."],
            ['resolved', 'Resolved', '[{{ticket_id}}] Request Resolved',
                "Your SSM request has been resolved.\n\nTicket ID: {{ticket_id}}\nRequest Type: {{request_type}}\nStatus: Resolved"],
        ];

        foreach ($templates as [$event, $name, $subject, $text]) {
            DB::table('ssm_desk_templates')->insert([
                'event' => $event,
                'name' => $name,
                'subject' => $subject,
                'body' => "Dear {{requester_name}},\n\n" . $text . "\n\n" . $footer,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ssm_desk_templates');
        Schema::dropIfExists('ssm_desk_holidays');
        Schema::dropIfExists('ssm_desk_settings');
        Schema::dropIfExists('ssm_desk_activity');
        Schema::dropIfExists('ssm_desk_comments');
        Schema::dropIfExists('ssm_desk_attachments');
        Schema::dropIfExists('ssm_desk_tickets');
        Schema::dropIfExists('ssm_desk_members');
    }
};
