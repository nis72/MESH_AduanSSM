{{-- SSM Service Desk email (App\Mail\SsmServiceDeskMail), in MESH's own email format: the same card as
     emails/notification/EmailAccountApproved, emails/support/user_submitted and emails/tpawse/layout. Grey page, white card
     with a purple border, the MESH wordmark, "Yang Mulia Pengiran / Tuan / Puan," and the name in bold, the message, a purple
     button, then "Best Regards". Inline styles and tables only: email programs drop <style> blocks.
     The message is the template text from Settings > Templates (or the team text from Notifier). Runs of two or more
     "Label: value" lines become MESH's summary table; other paragraphs keep their line breaks. --}}
@php
    $purple = '#4c00b0';
    $blocks = preg_split('/\n{2,}/', trim(str_replace("\r", '', $body))) ?: [];
    $kv = '/^([A-Za-z][A-Za-z \/()-]{1,28}):\s+(.+)$/';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectLine }}</title>
</head>
<body style="font-family: Tahoma, sans-serif; background-color: #f0f0f0; margin: 0;">
<table cellspacing="0" cellpadding="0" align="center" style="width: 100%; table-layout: fixed; padding: 0; margin: 0;">
    <tr>
        <td align="center" valign="top">
            <table cellspacing="0" cellpadding="0" align="center" style="overflow: hidden;">
                <tr>
                    <td style="background-color: #ffffff; padding: 30px; max-width: 500px; text-align: left; line-height: 1.5; border: 1px solid {{ $purple }};">

                        {{-- MESH logo --}}
                        <div style="display: block; text-align: center; padding: 0; margin: 0 0 3em 0;">
                            <p style="font-weight: 600; font-size: 51px; padding: 0; margin: 0; line-height: 1; color: {{ $purple }};">MESH</p>
                            <p style="font-size: 10px; padding: 0; margin: 0; line-height: 1.2;">MOE Employee and Services Hub</p>
                        </div>

                        {{-- Greeting, and the requester's name (team emails go to several people, so no name) --}}
                        <p style="padding: 0; margin: 0;">Yang Mulia Pengiran / Tuan / Puan,</p>
                        @if ($greetingName)
                            <p style="font-weight: 600; padding: 0; margin: 0; line-height: 1.5;">{{ $greetingName }}</p>
                        @endif

                        {{-- Message --}}
                        <div style="margin-top: 3em;">
                            @foreach ($blocks as $block)
                                @php($lines = explode("\n", $block))
                                @if (count($lines) >= 2 && count(preg_grep($kv, $lines)) === count($lines))
                                    <table cellpadding="5" style="border-collapse: collapse; color: #5c5c5c; text-align: left; margin: 2em 0; width: 100%;">
                                        @foreach ($lines as $line)
                                            @php(preg_match($kv, $line, $m))
                                            <tr>
                                                <td valign="top" style="width: 45%;"><p style="font-weight: 600; margin: 0; line-height: 1.3;">{{ $m[1] }}</p></td>
                                                <td valign="top"><p style="margin: 0; line-height: 1.3;">{{ trim($m[2]) }}</p></td>
                                            </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <p style="margin: 0 0 1em 0;">{!! nl2br(e($block)) !!}</p>
                                @endif
                            @endforeach

                            @if ($buttonUrl)
                                {{-- Button --}}
                                <div style="margin: 2em auto 0em auto;">
                                    <a href="{{ $buttonUrl }}" style="text-decoration: none;">
                                        <p style="display: block; padding: 12px 24px; margin: 0; background-color: {{ $purple }}; color: white; border: 2px solid {{ $purple }}; border-radius: 5px; text-decoration: none; text-align: center; font-weight: bold;">{{ $buttonText ?: 'OPEN' }}</p>
                                    </a>
                                </div>
                            @endif

                            @if ($greetingName)
                                <p style="margin-top: 3em;">If you have any questions or require further assistance, please contact <b>+673 238 3098</b> and quote your Ticket ID. To check your request status, use your Ticket ID and IC number.</p>
                            @endif
                        </div>

                        {{-- Regards --}}
                        <div style="margin-top: 3em;">
                            <p style="padding: 0; margin: 0; line-height: 1.5;">Best Regards,</p>
                            <p style="padding: 0; margin: 0; line-height: 1.5;">SSM Secretariat</p>
                            <p style="padding: 0; margin: 0; line-height: 1.5;">Unit Sumber Digital dan Inovasi (APD), Ministry of Education</p>
                            <p style="margin: 1em 0 0; line-height: 1.5; color: #666; font-size: 12px;">This email was generated automatically by Tiket Aduan SSM (SSM Helpdesk), MESH. Please do not reply to this email.</p>
                        </div>

                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
