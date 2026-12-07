<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reset Password</title>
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
              <h1 style="margin:0;color:#ffffff;font-size:18px;font-weight:700;">পাসওয়ার্ড রিসেট অনুরোধ</h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 12px;font-size:15px;color:#0f172a;">
                হ্যালো <strong>{{ $user->name ?? 'ব্যবহারকারী' }}</strong>,
              </p>
              <p style="margin:0 0 22px;font-size:14px;color:#475569;line-height:1.65;">
                আপনার অ্যাকাউন্টের পাসওয়ার্ড রিসেট করার জন্য একটি অনুরোধ পাওয়া গেছে। নতুন পাসওয়ার্ড সেট করতে নিচের বাটনে ক্লিক করুন:
              </p>

              <div style="text-align:center;margin:26px 0;">
                <a href="{{ $url }}" style="display:inline-block;background-color:#005a2b;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 30px;border-radius:999px;">
                  পাসওয়ার্ড রিসেট করুন
                </a>
              </div>

              <div style="background-color:#f8fcf9;border:1px solid #d9ece0;border-radius:10px;padding:14px 16px;margin-bottom:18px;">
                <p style="margin:0;font-size:13px;color:#005a2b;font-weight:600;">
                  এই লিংকটি আগামী {{ $expireMinutes }} মিনিটের মধ্যে মেয়াদোত্তীর্ণ হবে।
                </p>
              </div>

              <p style="margin:0;font-size:13px;color:#64748b;line-height:1.6;">
                আপনি যদি পাসওয়ার্ড রিসেটের অনুরোধ না করে থাকেন, তাহলে এই ইমেইলটি উপেক্ষা করুন—আপনার অ্যাকাউন্ট নিরাপদ আছে।
              </p>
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
