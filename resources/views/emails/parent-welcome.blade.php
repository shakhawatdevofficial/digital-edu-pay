<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Parent Portal Credentials</title>
</head>
<body style="margin:0;padding:0;background-color:#f4fbf6;font-family:'Segoe UI',Arial,sans-serif;color:#171717;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
    <tr>
      <td align="center">
        <table width="100%" cellpadding="0" cellspacing="0" style="max-width:650px;background-color:#ffffff;border:1px solid #d9ece0;border-radius:14px;overflow:hidden;">
          <!-- Header -->
          <tr>
            <td style="background-color:#005a2b;padding:24px 28px;text-align:center;">
              <div style="display:inline-block;background-color:#ffffff;padding:8px 16px;border-radius:10px;margin-bottom:10px;">
                <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" style="height:40px;width:auto;display:block;" />
              </div>
              <h1 style="margin:0;color:#ffffff;font-size:18px;font-weight:700;">Parent Portal Account Created</h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 12px;font-size:15px;color:#0f172a;">
                হ্যালো <strong>{{ $parent->name }}</strong>,
              </p>
              <p style="margin:0 0 20px;font-size:14px;color:#475569;line-height:1.6;">
                {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}-এ আপনার অভিভাবক অ্যাকাউন্ট তৈরি করা হয়েছে। নিচে আপনার লগইন তথ্য দেওয়া হলো:
              </p>

              <!-- Credentials Box -->
              <div style="background-color:#f8fcf9;border:1px solid #d9ece0;border-radius:10px;padding:16px;margin-bottom:22px;">
                <p style="margin:0 0 10px;font-size:12px;color:#005a2b;font-weight:700;text-transform:uppercase;">Your Login Credentials</p>
                <table width="100%" cellpadding="4" cellspacing="0" style="font-size:13px;color:#1e293b;">
                  <tr>
                    <td width="130" style="color:#64748b;font-weight:600;">Name:</td>
                    <td><strong>{{ $parent->name }}</strong></td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Phone:</td>
                    <td>{{ $parent->phone ?? 'N/A' }}</td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Email:</td>
                    <td><strong>{{ $parent->email }}</strong></td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Password:</td>
                    <td><code style="background:#eaf7ee;color:#005a2b;padding:2px 8px;border-radius:4px;font-weight:700;">{{ $plainPassword }}</code></td>
                  </tr>
                </table>
              </div>

              <!-- Connected Students Table -->
              @if ($students->isNotEmpty())
                <p style="margin:0 0 10px;font-size:13px;color:#005a2b;font-weight:700;text-transform:uppercase;">Connected Students</p>
                <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;border:1px solid #e2e8f0;font-size:12px;margin-bottom:24px;">
                  <thead>
                    <tr style="background-color:#eaf7ee;color:#005a2b;text-align:left;">
                      <th style="border-bottom:1px solid #d9ece0;">Photo</th>
                      <th style="border-bottom:1px solid #d9ece0;">Student Name</th>
                      <th style="border-bottom:1px solid #d9ece0;">Roll</th>
                      <th style="border-bottom:1px solid #d9ece0;">Class</th>
                      <th style="border-bottom:1px solid #d9ece0;">Institution</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($students as $st)
                      <tr style="border-bottom:1px solid #f1f5f9;">
                        <td>
                          @if (!empty($st->photo))
                            <img src="{{ asset($st->photo) }}" alt="{{ $st->name }}" style="width:32px;height:32px;border-radius:999px;object-fit:cover;display:block;" />
                          @else
                            <div style="width:32px;height:32px;border-radius:999px;background-color:#005a2b;color:#ffffff;font-weight:700;font-size:12px;line-height:32px;text-align:center;">
                              {{ strtoupper(substr($st->name, 0, 1)) }}
                            </div>
                          @endif
                        </td>
                        <td style="font-weight:600;color:#0f172a;">{{ $st->name }}</td>
                        <td style="color:#475569;">{{ $st->roll_number }}</td>
                        <td style="color:#475569;">{{ $st->schoolClass?->name ?? '-' }} {{ $st->schoolClass?->section ? '(' . $st->schoolClass->section . ')' : '' }}</td>
                        <td style="color:#475569;">{{ $st->school?->institution?->name ?? ($st->school?->name ?? 'N/A') }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              @endif

              <div style="text-align:center;">
                <a href="{{ route('login') }}" style="display:inline-block;background-color:#005a2b;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:12px 28px;border-radius:999px;">
                  পোর্টালে লগইন করুন
                </a>
              </div>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color:#f8fafc;padding:16px 28px;border-top:1px solid #e2e8f0;text-align:center;font-size:12px;color:#64748b;">
              &copy; {{ date('Y') }} {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}. সর্বস্বত্ব সংরক্ষিত।
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
