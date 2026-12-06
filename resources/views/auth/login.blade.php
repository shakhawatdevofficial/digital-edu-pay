<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}</title>
  <link rel="icon" href="{{ asset($generalSetting?->favicon ?: 'assets/images/favicon.jfif') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <style>
    body { font-family: 'Hind Siliguri', 'Inter', system-ui, sans-serif; }
    h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
    .subtle-grid {
      background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
      background-size: 24px 24px;
    }
  </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex flex-col justify-center relative overflow-x-hidden">
  <div class="absolute inset-0 subtle-grid opacity-50 pointer-events-none"></div>

  <div class="relative w-full max-w-md mx-auto px-4 py-10">
    <!-- Logo -->
    <div class="text-center mb-6">
      <a href="{{ route('homepage') }}" class="inline-flex items-center justify-center">
        <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-12 w-auto object-contain" />
      </a>
    </div>

    <!-- Login Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-200/50 p-6 sm:p-8 space-y-6">
      <div class="text-center space-y-1.5">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#eaf7ee] text-[#005a2b] text-xs font-semibold">
          পোর্টাল অ্যাক্সেস
        </span>
        <h1 class="font-display text-2xl font-extrabold text-slate-900">স্বাগতম</h1>
        <p class="text-sm text-slate-500">স্কুল ফি, হিসাব ও পেমেন্ট পরিচালনা করতে লগইন করুন</p>
      </div>

      @if ($errors->any())
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-start gap-2.5">
          <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
        @csrf

        <div>
          <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">ইমেইল ঠিকানা</label>
          <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
              <i data-lucide="mail" class="w-4 h-4"></i>
            </span>
            <input
              type="email"
              id="email"
              name="email"
              value="{{ old('email') }}"
              required
              autofocus
              placeholder="admin@digitaledupay.com"
              class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33] focus:border-[#007a33]/40 transition"
            />
          </div>
        </div>

        <div>
          <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">পাসওয়ার্ড</label>
          <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
              <i data-lucide="lock" class="w-4 h-4"></i>
            </span>
            <input
              type="password"
              id="password"
              name="password"
              required
              placeholder="••••••••"
              class="w-full pl-10 pr-10 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33] focus:border-[#007a33]/40 transition"
            />
            <button type="button" id="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" aria-label="Toggle Password">
              <i data-lucide="eye" class="w-4 h-4"></i>
            </button>
          </div>
        </div>

        <div class="flex items-center justify-between text-xs">
          <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer select-none">
            <input type="checkbox" name="remember" class="rounded border-slate-300 accent-[#007a33]" />
            <span>মনে রাখুন</span>
          </label>
          <a href="{{ route('password.request') }}" class="font-semibold text-[#005a2b] hover:underline">পাসওয়ার্ড ভুলে গেছেন?</a>
        </div>

        <button type="submit" class="w-full py-2.5 px-4 text-sm font-semibold text-white bg-[#005a2b] hover:bg-[#004420] rounded-full shadow-sm transition inline-flex items-center justify-center gap-2">
          লগইন করুন
          <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>
      </form>
    </div>

    <div class="text-center mt-6">
      <a href="{{ route('homepage') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-[#005a2b] transition">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
        হোমপেজে ফিরে যান
      </a>
    </div>
  </div>

  <script>
    lucide.createIcons();
    const toggleBtn = document.getElementById('togglePassword');
    const pwdInput = document.getElementById('password');
    toggleBtn.addEventListener('click', () => {
      const isPwd = pwdInput.type === 'password';
      pwdInput.type = isPwd ? 'text' : 'password';
    });
  </script>
</body>
</html>
