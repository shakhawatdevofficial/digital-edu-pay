<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $page->title }} — {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}</title>
  <link rel="icon" href="{{ asset($generalSetting?->favicon ?: 'assets/images/favicon.jfif') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <style>
    body { font-family: 'Hind Siliguri', 'Inter', system-ui, sans-serif; color: #0f172a; background-color: #ffffff; }
    .page-content h1, .page-content h2, .page-content h3 { font-weight: 700; color: #005a2b; margin-top: 1.25rem; margin-bottom: 0.5rem; }
    .page-content p { margin-bottom: 0.9rem; line-height: 1.75; color: #334155; }
    .page-content ul, .page-content ol { margin-left: 1.5rem; margin-bottom: 1rem; list-style: disc; }
    .page-content a { color: #005a2b; text-decoration: underline; }
  </style>
</head>
<body class="antialiased selection:bg-[#005a2b] selection:text-white min-h-screen flex flex-col">
  <!-- Header -->
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      <a href="{{ route('homepage') }}" class="flex items-center shrink-0">
        <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-14 w-auto object-contain" />
      </a>
      <nav class="hidden lg:flex items-center gap-6 text-[15px] font-semibold text-slate-800">
        @foreach ($navbarItems as $nav)
          <a href="{{ str_starts_with($nav->url, '#') ? route('homepage') . $nav->url : $nav->url }}" class="py-1.5 hover:text-[#005a2b] transition">{{ $nav->label }}</a>
        @endforeach
      </nav>
      <a href="{{ route('homepage') }}" class="px-5 py-2 text-sm font-bold text-[#005a2b] border border-[#005a2b] hover:bg-emerald-50 rounded-xl transition">
        হোমপেজ
      </a>
    </div>
  </header>

  <!-- Main Content -->
  <main class="flex-1 py-12 lg:py-16 bg-gradient-to-b from-[#f4fbf6] to-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs p-6 sm:p-10">
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#005a2b] pb-4 mb-6 border-b border-slate-100">
          {{ $page->title }}
        </h1>
        <div class="page-content text-sm sm:text-base">
          {!! $page->content !!}
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
    {{ $footerSetting?->copyright_text ?: '© 2026 Digital Edu Pay. সর্বস্বত্ব সংরক্ষিত।' }}
  </footer>

  <script>lucide.createIcons();</script>
</body>
</html>
