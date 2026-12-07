<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>403 — Access Denied</title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <style>body { font-family: 'Hind Siliguri', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-b from-[#f4fbf6] to-white flex items-center justify-center p-6">
  <div class="max-w-lg w-full text-center space-y-6">
    <div class="mx-auto w-56 h-44">
      <svg viewBox="0 0 240 180" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
        <circle cx="120" cy="90" r="72" fill="#EAF7EE"/>
        <path d="M120 38L166 56V92C166 121 146 142 120 150C94 142 74 121 74 92V56L120 38Z" fill="#FFFFFF" stroke="#005A2B" stroke-width="5"/>
        <rect x="103" y="86" width="34" height="26" rx="5" fill="#007A33"/>
        <path d="M109 86V77C109 70.9 113.9 66 120 66C126.1 66 131 70.9 131 77V86" stroke="#005A2B" stroke-width="4" stroke-linecap="round"/>
      </svg>
    </div>
    <div class="space-y-2">
      <span class="inline-block px-3.5 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-bold">Error 403</span>
      <h1 class="text-3xl sm:text-4xl font-extrabold text-[#005a2b]">প্রবেশাধিকার সংরক্ষিত</h1>
      <p class="text-sm sm:text-base text-slate-600">দুঃখিত! আপনার এই পৃষ্ঠাটি দেখার অনুমতি নেই।</p>
    </div>
    <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
      <a href="{{ url('/') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-[#005a2b] hover:bg-[#004420] rounded-full transition">হোমপেজে ফিরে যান</a>
      <button type="button" onclick="history.back()" class="px-6 py-2.5 text-sm font-bold text-[#005a2b] bg-white border border-[#005a2b] hover:bg-[#eaf7ee] rounded-full transition">পিছনে যান</button>
    </div>
  </div>
</body>
</html>
