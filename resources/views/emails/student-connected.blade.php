<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Connected</title>
</head>
<body style="margin:0;padding:0;background-color:#f4fbf6;font-family:'Segoe UI',Arial,sans-serif;color:#171717;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
    <tr>
      <td align="center">
        <table width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;background-color:#ffffff;border:1px solid #d9ece0;border-radius:14px;overflow:hidden;">
          <tr>
            <td style="background-color:#005a2b;padding:24px 28px;text-align:center;">
              <div style="display:inline-block;background-color:#ffffff;padding:8px 16px;border-radius:10px;margin-bottom:10px;">
                <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" style="height:40px;width:auto;display:block;" />
              </div>
              <h1 style="margin:0;color:#ffffff;font-size:18px;font-weight:700;">শিক্ষার্থী সংযুক্তি বিজ্ঞপ্তি</h1>
            </td>
          </tr>

          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 12px;font-size:15px;color:#0f172a;">
                হ্যালো <strong>{{ $parent->name }}</strong>,
              </p>
              <p style="margin:0 0 20px;font-size:14px;color:#475569;line-height:1.65;">
                আপনার অভিভাবক অ্যাকাউন্টের সাথে নতুন শিক্ষার্থী <strong>{{ $student->name }}</strong>-কে সংযুক্ত করা হয়েছে। নিচে শিক্ষার্থীর বিস্তারিত তথ্য দেওয়া হলো:
              </p>

              <!-- Student Details -->
              <div style="background-color:#f8fcf9;border:1px solid #d9ece0;border-radius:10px;padding:16px;margin-bottom:20px;">
                <p style="margin:0 0 10px;font-size:12px;color:#005a2b;font-weight:700;text-transform:uppercase;">Student Details</p>
                <table width="100%" cellpadding="4" cellspacing="0" style="font-size:13px;color:#1e293b;">
                  <tr>
                    <td width="140" style="color:#64748b;font-weight:600;">Student Name:</td>
                    <td><strong>{{ $student->name }}</strong></td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Roll Number:</td>
                    <td>{{ $student->roll_number }}</td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Class &amp; Section:</td>
                    <td>{{ $student->schoolClass?->name ?? '-' }} {{ $student->schoolClass?->section ? '(' . $student->schoolClass->section . ')' : '' }}</td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Student Group:</td>
                    <td>{{ $student->studentGroup?->name ?? 'Regular' }}</td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Monthly Fee:</td>
                    <td><strong style="color:#005a2b;">&#2547;{{ number_format($student->schoolClass?->monthly_fee ?? 0, 2) }}</strong></td>
                  </tr>
                  <tr>
                    <td style="color:#64748b;font-weight:600;">Institution:</td>
                    <td>{{ $student->school?->institution?->name ?? ($student->school?->name ?? 'N/A') }}</td>
                  </tr>
                </table>
              </div>

              @if (!empty($plainPassword))
                <div style="background-color:#f8fcf9;border:1px solid #d9ece0;border-radius:10px;padding:16px;margin-bottom:22px;">
                  <p style="margin:0 0 10px;font-size:12px;color:#005a2b;font-weight:700;text-transform:uppercase;">Your Parent Portal Credentials</p>
                  <table width="100%" cellpadding="4" cellspacing="0" style="font-size:13px;color:#1e293b;">
                    <tr>
                      <td width="140" style="color:#64748b;font-weight:600;">Login Email:</td>
                      <td><strong>{{ $parent->email }}</strong></td>
                    </tr>
                    <tr>
                      <td style="color:#64748b;font-weight:600;">Password:</td>
                      <td><code style="background:#eaf7ee;color:#005a2b;padding:2px 8px;border-radius:4px;font-weight:700;">{{ $plainPassword }}</code></td>
                    </tr>
                  </table>
                </div>
              @endif

              <div style="text-align:center;">
                <a href="{{ route('login') }}" style="display:inline-block;background-color:#005a2b;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:12px 28px;border-radius:999px;">
                  প্যারেন্ট পোর্টালে লগইন করুন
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
