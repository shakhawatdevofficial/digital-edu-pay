<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Support Ticket Reply</title>
</head>
<body style="margin:0;padding:0;background-color:#f4fbf6;font-family:'Segoe UI',Arial,sans-serif;color:#171717;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
    <tr>
      <td align="center">
        <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border:1px solid #d9ece0;border-radius:14px;overflow:hidden;">
          <!-- Header with Website Logo & Green Theme -->
          <tr>
            <td style="background-color:#005a2b;padding:24px 28px;text-align:center;">
              <div style="display:inline-block;background-color:#ffffff;padding:8px 16px;border-radius:10px;margin-bottom:10px;">
                <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" style="height:40px;width:auto;display:block;" />
              </div>
              <h1 style="margin:0;color:#ffffff;font-size:18px;font-weight:700;">Support Ticket Reply</h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 12px;font-size:14px;color:#334155;">
                Hello <strong>{{ $ticket->user?->name ?? 'User' }}</strong>,
              </p>
              <p style="margin:0 0 18px;font-size:14px;color:#475569;line-height:1.6;">
                Our support team has replied to your ticket <strong>#{{ $ticket->ticket_number }}</strong>.
              </p>

              <div style="background-color:#f8fcf9;border:1px solid #d9ece0;border-radius:10px;padding:16px;margin-bottom:18px;">
                <p style="margin:0 0 6px;font-size:12px;color:#005a2b;font-weight:700;text-transform:uppercase;">Subject</p>
                <p style="margin:0 0 14px;font-size:14px;color:#0f172a;font-weight:600;">{{ $ticket->subject }}</p>

                <p style="margin:0 0 6px;font-size:12px;color:#005a2b;font-weight:700;text-transform:uppercase;">Admin Reply</p>
                <p style="margin:0;font-size:14px;color:#1e293b;line-height:1.6;white-space:pre-line;">{{ $reply->message }}</p>
              </div>

              <p style="margin:0 0 20px;font-size:13px;color:#64748b;">
                Status: <strong style="color:#005a2b;">{{ ucfirst($ticket->status) }}</strong>
              </p>

              <div style="text-align:center;">
                <a href="{{ $ticket->role === 'parent' ? route('parent.tickets.index') : route('school.tickets.index') }}" style="display:inline-block;background-color:#005a2b;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:12px 26px;border-radius:999px;">
                  View Ticket in Portal
                </a>
              </div>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color:#f8fafc;padding:16px 28px;border-top:1px solid #e2e8f0;text-align:center;font-size:12px;color:#64748b;">
              &copy; {{ date('Y') }} {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}. All rights reserved.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
