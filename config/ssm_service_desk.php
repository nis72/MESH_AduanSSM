<?php

return [

    // WhatsApp messages through MESH's Online Notification Service (MNS/ONS), with its approved "ons_utility"
    // template: four parts (department, title, two paragraphs of up to 400 characters). Sent by
    // App\Support\SsmServiceDesk\WhatsApp. Uses the same ONS account as TPA's reminders unless SSM_ONS_* are set.
    // No secrets live in the code: MESH DevOps sets instance, token and namespace in the server's .env.
    // 'live': really send. Off anywhere but the live server, where each message is only written to the log, so a
    // copy of the production data (like a developer's local database) can't message real people.
    'whatsapp' => [
        'gateway' => env('SSM_ONS_GATEWAY', env('TPAWSE_ONS_GATEWAY', 'http://moe.proxy.mesh')),
        'instance' => env('SSM_ONS_INSTANCE', env('TPAWSE_ONS_INSTANCE')),
        'token' => env('SSM_ONS_TOKEN', env('TPAWSE_ONS_TOKEN')),
        'namespace' => env('SSM_ONS_NAMESPACE', env('TPAWSE_ONS_NAMESPACE')),
        'template' => env('SSM_ONS_TEMPLATE', 'ons_utility'),
        'language' => env('SSM_ONS_LANGUAGE', 'en'),
        // The template's "Jabatan" (department) part
        'department' => env('SSM_ONS_DEPARTMENT', 'SSM Secretariat, Unit Sumber Digital dan Inovasi (APD)'),
        'live' => (bool) env('SSM_WHATSAPP_LIVE', env('APP_ENV') === 'production'),
    ],

];
