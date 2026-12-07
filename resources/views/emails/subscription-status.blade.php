<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Subscription Notice</title>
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
              <h1 style="margin:0;color:#ffffff;font-size:18px;font-weight:700;">
                {{ $type === 'warning' ? 'সাবস্ক্রিপশন রিনিউ সতর্কবার্তা' : 'সাবস্ক্রিপশন মেয়াদোত্তীর্ণ' }}
              </h1>
            </td>
          </tr>

          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 12px;font-size:15px;color:#0f172a;">
                হ্যালো <strong>{{ $subscription->user?->name ?? 'অ্যাডমিন' }}</strong>,
              </p>

              @if ($type === 'warning')
                <p style="margin:0 0 18px;font-size:14px;color:#475569;line-height:1.65;">
                  আপনার <strong>{{ $subscription->plan?->name ?? 'Plan' }}</strong> সাবস্ক্রিপশনটি আগামী <strong>৩ দিনের মধ্যে</strong> ({{ $subscription->ends_at?->format('d M Y') }}) শেষ হয়ে যাচ্ছে। নিরবচ্ছিন্ন সেবা পেতে অনুগ্রহ করে দ্রুত রিনিউ করুন।
                </p>
              @else
                <p style="margin:0 0 18px;font-size:14px;color:#475569;line-height:1.65;">
                  আপনার <strong>{{ $subscription->plan?->name ?? 'Plan' }}</strong> সাবস্ক্রিপশনটি আজ ({{ $subscription->ends_at?->format('d M Y') }}) <strong>এক্সপায়ার্ড (Expired)</strong> হয়ে গেছে। পুনরায় সেবা চালু করতে অনুগ্রহ করে প্যাকেজটি রিনিউ করুন।
                </p>
              @endif

              <div style="background-color:#f8fcf9;border:1px solid #d9ece0;border-radius:10px;padding:14px 16px;margin-bottom:22px;font-size:13px;">
                <p style="margin:0 0 6px;"><strong>Plan:</strong> {{ $subscription->plan?->name ?? 'N/A' }}</p>
                <p style="margin:0 0 6px;"><strong>Status:</strong> <span style="color:{{ $type === 'warning' ? '#d97706' : '#dc2626' }};font-weight:700;">{{ $type === 'warning' ? 'Expiring Soon' : 'Expired' }}</span></p>
                <p style="margin:0;"><strong>Expiry Date:</strong> {{ $subscription->ends_at?->format('d M Y') }}</p>
              </div>

              <div style="text-align:center;">
                <a href="{{ url('/school/pricing-plans') }}" style="display:inline-block;background-color:#005a2b;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:12px 28px;border-radius:999px;">
                  সাবস্ক্রিপশন রিনিউ করুন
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
