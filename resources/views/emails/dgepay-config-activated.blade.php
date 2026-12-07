<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DGePay Configuration Done</title>
</head>
<body style="margin:0;padding:0;background-color:#f4fbf6;font-family:'Segoe UI',Arial,sans-serif;color:#171717;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
    <tr>
      <td align="center">
        <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border:1px solid #d9ece0;border-radius:14px;overflow:hidden;">
          <tr>
            <td style="background-color:#005a2b;padding:24px 28px;text-align:center;">
              <div style="display:inline-block;background-color:#ffffff;padding:8px 16px;border-radius:10px;margin-bottom:10px;">
                <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" style="height:40px;width:auto;display:block;" />
              </div>
              <h1 style="margin:0;color:#ffffff;font-size:18px;font-weight:700;">DGePay Configuration Done</h1>
            </td>
          </tr>

          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 12px;font-size:15px;color:#0f172a;">
                হ্যালো <strong>{{ $dgePaySetting->user?->name ?? 'অ্যাডমিন' }}</strong>,
              </p>
              <p style="margin:0 0 20px;font-size:14px;color:#475569;line-height:1.65;">
                আপনার প্রতিষ্ঠানের <strong>DGePay পেমেন্ট গেটওয়ে কনফিগারেশন</strong> সম্পন্ন হয়েছে। আপনি এখন থেকেই স্কুল প্যানেল থেকে অনলাইন পেমেন্ট গ্রহণ করতে পারবেন।
              </p>

              <div style="background-color:#f8fcf9;border:1px solid #d9ece0;border-radius:10px;padding:16px;margin-bottom:24px;">
                <p style="margin:0 0 10px;font-size:12px;color:#005a2b;font-weight:700;text-transform:uppercase;">DGePay Credentials</p>
                <table width="100%" cellpadding="4" cellspacing="0" style="font-size:13px;color:#1e293b;">
                  <tr>
                    <td width="145" style="color:#64748b;font-weight:600;">Base URL:</td>
                    <td>{{ $dgePaySetting->base_url }}</td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Client ID:</td>
                    <td><code style="background:#eaf7ee;color:#005a2b;padding:2px 8px;border-radius:4px;font-weight:700;">{{ $dgePaySetting->client_id }}</code></td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Client Secret Key:</td>
                    <td><code style="background:#eaf7ee;color:#005a2b;padding:2px 8px;border-radius:4px;font-weight:700;">{{ $dgePaySetting->client_secret_key }}</code></td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Client API Key:</td>
                    <td><code style="background:#eaf7ee;color:#005a2b;padding:2px 8px;border-radius:4px;font-weight:700;">{{ $dgePaySetting->client_api_key }}</code></td>
                  </tr>
                </table>
              </div>

              <div style="text-align:center;">
                <a href="{{ url('/school/settings/dgepay') }}" style="display:inline-block;background-color:#005a2b;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:12px 28px;border-radius:999px;">
                  DGePay সেটিংস দেখুন
                </a>
              </div>
            </td>
          </tr>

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
