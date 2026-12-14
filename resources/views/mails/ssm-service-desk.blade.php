{{-- SSM Service Desk email (App\Mail\SsmServiceDeskMail). Inline styles only: email clients drop <style> blocks. --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0;padding:0;background:#f1f0f8;font-family:Arial,Helvetica,sans-serif;color:#1c1934;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f0f8;padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e3e1f2;">
          <tr>
            {{-- MESH colours: indigo #1f1c55 / #312e81 and yellow #f2c245 (inc/home-greeting.blade.php). Solid colour first: Outlook ignores gradients. --}}
            <td bgcolor="#1f1c55" style="background:#1f1c55;background-image:linear-gradient(120deg,#1f1c55,#312e81);padding:18px 28px;color:#ffffff;">
              <div style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#f2c245;">Ministry of Education</div>
              <div style="font-size:18px;font-weight:bold;margin-top:2px;">SSM Secretariat</div>
            </td>
          </tr>
          <tr><td style="height:3px;background:#f2c245;line-height:3px;font-size:0;">&nbsp;</td></tr>
          @if ($ticketNo)
            <tr>
              <td style="padding:24px 28px 0;">
                <div style="font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.06em;">Ticket ID</div>
                <div style="font-size:26px;font-weight:bold;color:#312e81;margin-top:2px;">{{ $ticketNo }}</div>
              </td>
            </tr>
          @endif
          <tr>
            <td style="padding:20px 28px 8px;font-size:14.5px;line-height:1.6;">
              {!! nl2br(e($body)) !!}
            </td>
          </tr>
          @if ($buttonUrl)
            <tr>
              <td style="padding:8px 28px 24px;">
                <a href="{{ $buttonUrl }}" style="display:inline-block;background:#312e81;color:#ffffff;text-decoration:none;font-weight:bold;font-size:14px;padding:11px 20px;border-radius:8px;">{{ $buttonText ?: 'Open' }}</a>
              </td>
            </tr>
          @endif
          <tr>
            <td style="padding:14px 28px;border-top:1px solid #eeedf6;font-size:12px;color:#6b7280;">
              Automated message from the SSM Service Desk, MESH. Please do not reply to this email.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
