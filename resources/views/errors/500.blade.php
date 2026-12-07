<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>500 — Server Error</title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <style>body { font-family: 'Hind Siliguri', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-b from-[#f4fbf6] to-white flex items-center justify-center p-6">
  <div class="max-w-lg w-full text-center space-y-6">
    <div class="mx-auto w-56 h-44">
      <svg viewBox="0 0 240 180" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
        <circle cx="120" cy="90" r="72" fill="#EAF7EE"/>
        <rect x="64" y="48" width="112" height="32" rx="8" fill="#FFFFFF" stroke="#005A2B" stroke-width="4"/>
        <rect x="64" y="92" width="112" height="32" rx="8" fill="#FFFFFF" stroke="#005A2B" stroke-width="4"/>
        <circle cx="82" cy="64" r="4" fill="#007A33"/>
        <circle cx="82" cy="108" r="4" fill="#EF4444"/>
        <line x1="100" y1="64" x2="156" y2="64" stroke="#CBD5E1" stroke-width="4" stroke-linecap="round"/>
        <line x1="100" y1="108" x2="156" y2="108" stroke="#CBD5E1" stroke-width="4" stroke-linecap="round"/>
      </svg>
    </div>
    <div class="space-y-2">
      <span class="inline-block px-3.5 py-1 rounded-full bg-rose-50 text-rose-700 text-xs font-bold">Error 500</span>
      <h1 class="text-3xl sm:text-4xl font-extrabold text-[#005a2b]">সার্ভারে সাময়িক সমস্যা হয়েছে</h1>
      <p class="text-sm sm:text-base text-slate-600">দুঃখিত! আমাদের সার্ভারে একটি অপ্রত্যাশিত ত্রুটি ঘটেছে। অনুগ্রহ করে কিছুক্ষণ পর আবার চেষ্টা করুন।</p>
    </div>
    <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
      <a href="{{ url('/') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-[#005a2b] hover:bg-[#004420] rounded-full transition">হোমপেজে ফিরে যান</a>
      <button type="button" onclick="location.reload()" class="px-6 py-2.5 text-sm font-bold text-[#005a2b] bg-white border border-[#005a2b] hover:bg-[#eaf7ee] rounded-full transition">আবার চেষ্টা করুন</button>
    </div>
  </div>
</body>
</html>
