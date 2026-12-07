<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Institution Account Created</title>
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
              <h1 style="margin:0;color:#ffffff;font-size:18px;font-weight:700;">Institution Account Created</h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 12px;font-size:15px;color:#0f172a;">
                হ্যালো <strong>{{ $adminUser->name }}</strong>,
              </p>
              <p style="margin:0 0 20px;font-size:14px;color:#475569;line-height:1.6;">
                {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}-এ আপনার শিক্ষা প্রতিষ্ঠান <strong>{{ $institution->name }}</strong> সফলভাবে নিবন্ধিত হয়েছে। নিচে প্রতিষ্ঠানের তথ্য ও আপনার লগইন ক্রেডেনশিয়াল দেওয়া হলো:
              </p>

              <!-- Institution Details -->
              <div style="background-color:#f8fcf9;border:1px solid #d9ece0;border-radius:10px;padding:16px;margin-bottom:18px;">
                <p style="margin:0 0 10px;font-size:12px;color:#005a2b;font-weight:700;text-transform:uppercase;">Institution Details</p>
                <table width="100%" cellpadding="4" cellspacing="0" style="font-size:13px;color:#1e293b;">
                  <tr>
                    <td width="140" style="color:#64748b;font-weight:600;">Institute Name:</td>
                    <td><strong>{{ $institution->name }}</strong></td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Category:</td>
                    <td>{{ $institution->category?->name ?? 'N/A' }}</td>
                  </tr>
                  @if (!empty($institution->eiin))
                    <tr>
                      <td style="color:#64748b;font-weight:600;">EIIN / Reg. No:</td>
                      <td>{{ $institution->eiin }}</td>
                    </tr>
                  @endif
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Official Phone:</td>
                    <td>{{ $institution->phone ?? 'N/A' }}</td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Official Email:</td>
                    <td>{{ $institution->email ?? 'N/A' }}</td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Address:</td>
                    <td>{{ $institution->address ?? 'N/A' }}</td>
                  </tr>
                </table>
              </div>

              <!-- Admin Login Credentials -->
              <div style="background-color:#f8fcf9;border:1px solid #d9ece0;border-radius:10px;padding:16px;margin-bottom:24px;">
                <p style="margin:0 0 10px;font-size:12px;color:#005a2b;font-weight:700;text-transform:uppercase;">School Admin Login Credentials</p>
                <table width="100%" cellpadding="4" cellspacing="0" style="font-size:13px;color:#1e293b;">
                  <tr>
                    <td width="140" style="color:#64748b;font-weight:600;">Admin Name:</td>
                    <td><strong>{{ $adminUser->name }}</strong></td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Admin Phone:</td>
                    <td>{{ $adminUser->phone ?? 'N/A' }}</td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Login Email:</td>
                    <td><strong>{{ $adminUser->email }}</strong></td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Password:</td>
                    <td><code style="background:#eaf7ee;color:#005a2b;padding:2px 8px;border-radius:4px;font-weight:700;">{{ $plainPassword }}</code></td>
                  </tr>
                </table>
              </div>

              <div style="text-align:center;">
                <a href="{{ route('login') }}" style="display:inline-block;background-color:#005a2b;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:12px 28px;border-radius:999px;">
                  স্কুল প্যানেলে লগইন করুন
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
