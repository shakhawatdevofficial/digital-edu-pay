<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>404 — Page Not Found</title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <style>body { font-family: 'Hind Siliguri', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-b from-[#f4fbf6] to-white flex items-center justify-center p-6">
  <div class="max-w-lg w-full text-center space-y-6">
    <div class="mx-auto w-56 h-44">
      <svg viewBox="0 0 240 180" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
        <circle cx="120" cy="90" r="72" fill="#EAF7EE"/>
        <circle cx="112" cy="82" r="36" stroke="#005A2B" stroke-width="6" fill="#FFFFFF"/>
        <line x1="138" y1="108" x2="168" y2="138" stroke="#005A2B" stroke-width="8" stroke-linecap="round"/>
        <path d="M98 76C101 70 108 67 114 69C120 71 123 78 119 83C116 87 112 88 112 93" stroke="#007A33" stroke-width="4" stroke-linecap="round"/>
        <circle cx="112" cy="102" r="2.5" fill="#007A33"/>
      </svg>
    </div>
    <div class="space-y-2">
      <span class="inline-block px-3.5 py-1 rounded-full bg-[#eaf7ee] text-[#005a2b] text-xs font-bold">Error 404</span>
      <h1 class="text-3xl sm:text-4xl font-extrabold text-[#005a2b]">পৃষ্ঠাটি খুঁজে পাওয়া যায়নি</h1>
      <p class="text-sm sm:text-base text-slate-600">আপনি যে পৃষ্ঠাটি খুঁজছেন তা সরানো হয়েছে অথবা বর্তমানে উপলব্ধ নয়।</p>
    </div>
    <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
      <a href="{{ url('/') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-[#005a2b] hover:bg-[#004420] rounded-full transition">হোমপেজে ফিরে যান</a>
      <button type="button" onclick="history.back()" class="px-6 py-2.5 text-sm font-bold text-[#005a2b] bg-white border border-[#005a2b] hover:bg-[#eaf7ee] rounded-full transition">পিছনে যান</button>
    </div>
  </div>
</body>
</html>
