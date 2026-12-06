<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reset Password — {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}</title>
  <link rel="icon" href="{{ asset($generalSetting?->favicon ?: 'assets/images/favicon.jfif') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <style>
    body { font-family: 'Hind Siliguri', 'Inter', system-ui, sans-serif; }
  </style>
</head>
<body class="min-h-screen bg-slate-50 flex flex-col justify-center items-center p-4 selection:bg-[#005a2b] selection:text-white">
  <div class="w-full max-w-md space-y-6">
    <div class="text-center">
      <a href="{{ route('homepage') }}" class="inline-block">
        <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-12 w-auto mx-auto object-contain" />
      </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">
      <div class="text-center space-y-1">
        <span class="inline-block px-3 py-1 rounded-full bg-[#eaf7ee] text-[#005a2b] text-xs font-bold">নতুন পাসওয়ার্ড</span>
        <h1 class="text-xl font-extrabold text-slate-900">Reset Password</h1>
        <p class="text-xs text-slate-600">আপনার অ্যাকাউন্টের জন্য নতুন পাসওয়ার্ড সেট করুন।</p>
      </div>

      @if ($errors->any())
        <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}" />

        <div>
          <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">ইমেইল ঠিকানা</label>
          <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
        </div>

        <div>
          <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">নতুন পাসওয়ার্ড</label>
          <input type="password" id="password" name="password" required minlength="6" placeholder="কমপক্ষে ৬ অক্ষর" class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
        </div>

        <div>
          <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">পাসওয়ার্ড নিশ্চিত করুন</label>
          <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6" placeholder="পুনরায় পাসওয়ার্ড লিখুন" class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
        </div>

        <button type="submit" class="w-full py-2.5 px-4 text-sm font-bold text-white bg-[#005a2b] hover:bg-[#004420] rounded-full shadow-sm transition inline-flex items-center justify-center gap-2 cursor-pointer">
          <span>পাসওয়ার্ড আপডেট করুন</span>
          <i data-lucide="check" class="w-4 h-4"></i>
        </button>
      </form>
    </div>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>
