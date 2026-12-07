<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Monthly Fee Generated</title>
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
              <h1 style="margin:0;color:#ffffff;font-size:18px;font-weight:700;">মাসিক ফি ইনভয়েস (UNPAID)</h1>
              @if ($fee->school?->name)
                <p style="margin:4px 0 0;color:#d9ece0;font-size:13px;">{{ $fee->school->name }}</p>
              @endif
            </td>
          </tr>

          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 12px;font-size:15px;color:#0f172a;">
                হ্যালো <strong>{{ $parent->name }}</strong>,
              </p>
              <p style="margin:0 0 20px;font-size:14px;color:#475569;line-height:1.65;">
                আপনার সন্তান <strong>{{ $fee->student?->name ?? 'শিক্ষার্থী' }}</strong>-এর <strong>{{ \Carbon\Carbon::create()->month((int) $fee->month)->format('F') }} {{ $fee->year }}</strong> মাসের বকেয়া টিউশন ফি-এর ইনভয়েস তৈরি করা হয়েছে। নিচে বিস্তারিত বিবরণ দেওয়া হলো:
              </p>

              <div style="background-color:#f8fcf9;border:1px solid #d9ece0;border-radius:10px;padding:16px;margin-bottom:24px;">
                <table width="100%" cellpadding="5" cellspacing="0" style="font-size:13px;color:#1e293b;">
                  <tr>
                    <td width="140" style="color:#64748b;font-weight:600;">Invoice No:</td>
                    <td><strong>#{{ $fee->invoice_number }}</strong></td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Status:</td>
                    <td>
                      <span style="display:inline-block;background-color:#fef3c7;color:#b45309;font-size:11px;font-weight:700;padding:2px 10px;border-radius:999px;border:1px solid #fde68a;">
                        UNPAID
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Billing Month:</td>
                    <td>{{ \Carbon\Carbon::create()->month((int) $fee->month)->format('F') }} {{ $fee->year }}</td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Issue Date:</td>
                    <td>{{ ($fee->created_at ?? now())->format('d M Y') }}</td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Student:</td>
                    <td>{{ $fee->student?->name ?? '-' }} (Roll: {{ $fee->student?->roll_number ?? '-' }})</td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Class:</td>
                    <td>{{ $fee->schoolClass?->name ?? '-' }} {{ $fee->schoolClass?->section ? '(' . $fee->schoolClass->section . ')' : '' }}</td>
                  </tr>
                  @if ($fee->student?->group?->name)
                    <tr>
                      <td style="color:#64748b;font-weight:600;">Group:</td>
                      <td>{{ $fee->student->group->name }}</td>
                    </tr>
                  @endif
                  <tr>
                    <td colspan="2" style="padding:8px 0 4px;"><hr style="border:none;border-top:1px solid #d9ece0;margin:0;" /></td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Base Fee:</td>
                    <td>&#2547;{{ number_format($fee->base_fee, 2) }}</td>
                  </tr>
                  @if (($fee->discount_amount ?? 0) > 0)
                    <tr>
                      <td style="color:#64748b;font-weight:600;">Discount:</td>
                      <td style="color:#dc2626;">-&#2547;{{ number_format($fee->discount_amount, 2) }}</td>
                    </tr>
                  @endif
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Net Payable:</td>
                    <td><strong style="color:#005a2b;font-size:15px;">&#2547;{{ number_format($fee->total_amount, 2) }}</strong></td>
                  </tr>
                </table>
              </div>

              <div style="text-align:center;">
                <a href="{{ route('login') }}" style="display:inline-block;background-color:#005a2b;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:12px 28px;border-radius:999px;">
                  এখনই পেমেন্ট করুন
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
