<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $generalSetting?->meta_title ?: ($generalSetting?->site_title ?: 'Digital Edu Pay — Smart School Fee & Accounts Management Platform') }}</title>
  @if (!empty($generalSetting?->meta_description))
    <meta name="description" content="{{ $generalSetting->meta_description }}" />
  @endif
  @if (!empty($generalSetting?->meta_keywords))
    <meta name="keywords" content="{{ $generalSetting->meta_keywords }}" />
  @endif
  <link rel="icon" href="{{ asset($generalSetting?->favicon ?: 'assets/images/favicon.jfif') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Hind Siliguri', 'Inter', 'system-ui', 'sans-serif'],
            display: ['Hind Siliguri', 'Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
          },
          colors: {
            brand: {
              50: '#ecfdf5',
              100: '#d1fae5',
              500: '#10b981',
              600: '#7c3aed',
              700: '#047857',
              900: '#064e3b',
            }
          }
        }
      }
    };
  </script>
  <style>
    body { font-family: 'Hind Siliguri', 'Inter', system-ui, sans-serif; color: #0f172a; background-color: #ffffff; }
    h1, h2, h3, h4, .font-display { font-family: 'Hind Siliguri', 'Plus Jakarta Sans', 'Inter', sans-serif; }
    .subtle-grid {
      background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
      background-size: 24px 24px;
    }
    .tab-active {
      background-color: #7c3aed;
      color: #ffffff;
      border-color: #7c3aed;
    }
  </style>
  @include('partials.custom-scrollbar')
</head>
<body class="antialiased selection:bg-[#005a2b] selection:text-white">

  <!-- Sticky Navigation -->
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20 lg:h-[84px]">
        <!-- Brand -->
        <a href="#top" class="flex items-center group shrink-0">
          <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-14 lg:h-16 w-auto object-contain" />
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden lg:flex items-center gap-6 text-base font-semibold text-slate-800">
          @foreach ($navbarItems as $nav)
            @if ($nav->is_active_pill)
              <a href="{{ $nav->url }}" class="py-1.5 text-[#005a2b] font-bold border-b-2 border-[#005a2b] transition">
                {{ $nav->label }}
              </a>
            @else
              <a href="{{ $nav->url }}" class="py-1.5 text-slate-800 hover:text-[#005a2b] transition">{{ $nav->label }}</a>
            @endif
          @endforeach
        </nav>

        <!-- Actions -->
        <div class="hidden lg:flex items-center gap-3 shrink-0">
          @auth
            @php
              $authUser = auth()->user();
              $rolePrefix = match ($authUser->role) {
                  'admin' => 'admin',
                  'school' => 'school',
                  'parent' => 'parent',
                  default => 'admin',
              };
            @endphp
            <div class="relative" id="homeUserMenuWrap">
              <button type="button" onclick="document.getElementById('homeUserDropdown').classList.toggle('hidden')"
                      class="flex items-center gap-2.5 pl-1.5 pr-3 py-1.5 rounded-full border border-slate-200 bg-white hover:border-[#005a2b] transition cursor-pointer">
                @if ($authUser->photo)
                  <img src="{{ asset($authUser->photo) }}" alt="{{ $authUser->name }}" class="w-9 h-9 rounded-full object-cover border border-slate-200" />
                @else
                  <div class="w-9 h-9 rounded-full bg-[#e6f7ef] text-[#005a2b] flex items-center justify-center text-sm font-bold border border-[#b7ebd0]">
                    {{ strtoupper(substr($authUser->name, 0, 1)) }}
                  </div>
                @endif
                <span class="text-sm font-semibold text-slate-800 max-w-[140px] truncate">{{ $authUser->name }}</span>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500"></i>
              </button>

              <div id="homeUserDropdown" class="hidden absolute right-0 mt-2 w-52 bg-white border border-slate-200 rounded-xl shadow-lg py-1.5 z-50 text-sm">
                <a href="{{ route($rolePrefix . '.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-slate-700 hover:bg-emerald-50 hover:text-[#005a2b] transition">
                  <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                  <span>Dashboard</span>
                </a>
                <a href="{{ route($rolePrefix . '.profile') }}" class="flex items-center gap-2.5 px-4 py-2 text-slate-700 hover:bg-emerald-50 hover:text-[#005a2b] transition">
                  <i data-lucide="user" class="w-4 h-4"></i>
                  <span>Profile</span>
                </a>
                <a href="{{ route($rolePrefix . '.password') }}" class="flex items-center gap-2.5 px-4 py-2 text-slate-700 hover:bg-emerald-50 hover:text-[#005a2b] transition">
                  <i data-lucide="lock" class="w-4 h-4"></i>
                  <span>Change Password</span>
                </a>
                <div class="border-t border-slate-100 my-1"></div>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-red-600 hover:bg-red-50 transition text-left cursor-pointer">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    <span>Logout</span>
                  </button>
                </form>
              </div>
            </div>
            <script>
              document.addEventListener('click', function (e) {
                const wrap = document.getElementById('homeUserMenuWrap');
                const dd = document.getElementById('homeUserDropdown');
                if (wrap && dd && !wrap.contains(e.target)) {
                  dd.classList.add('hidden');
                }
              });
            </script>
          @else
            <a href="{{ route('register') }}" class="px-5 py-2.5 text-base font-bold text-[#005a2b] bg-white border border-[#005a2b] hover:bg-emerald-50 rounded-xl transition inline-flex items-center justify-center">
              স্কুল রেজিস্ট্রেশন
            </a>
            <a href="{{ route('login') }}" class="px-5 py-2.5 text-base font-bold text-white bg-[#005a2b] hover:bg-[#004420] rounded-xl shadow-sm transition inline-flex items-center justify-center gap-2">
              লগইন
              <i data-lucide="log-in" class="w-4 h-4"></i>
            </a>
          @endauth
        </div>

        <!-- Mobile Menu Toggle -->
        <button type="button" id="mobileMenuBtn" class="lg:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100" aria-label="Toggle Menu">
          <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Drawer -->
    <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-2">
      @foreach ($navbarItems as $nav)
        @if ($nav->is_active_pill)
          <a href="{{ $nav->url }}" class="block py-2 text-base font-bold text-[#005a2b] border-l-4 border-[#005a2b] pl-3">{{ $nav->label }}</a>
        @else
          <a href="{{ $nav->url }}" class="block py-2 text-base font-semibold text-slate-800 hover:text-[#005a2b] pl-3">{{ $nav->label }}</a>
        @endif
      @endforeach
      <div class="pt-3 border-t border-slate-100 flex flex-col gap-2.5">
        @auth
          @php
            $rolePrefix = match (auth()->user()->role) {
                'admin' => 'admin',
                'school' => 'school',
                'parent' => 'parent',
                default => 'admin',
            };
          @endphp
          <a href="{{ route($rolePrefix . '.dashboard') }}" class="w-full py-2.5 text-[15px] font-bold text-center text-white bg-[#005a2b] rounded-xl">Dashboard</a>
          <a href="{{ route($rolePrefix . '.profile') }}" class="w-full py-2.5 text-[15px] font-bold text-center text-[#005a2b] bg-white border border-[#005a2b] rounded-xl">Profile</a>
          <a href="{{ route($rolePrefix . '.password') }}" class="w-full py-2.5 text-[15px] font-bold text-center text-slate-700 bg-slate-50 border border-slate-200 rounded-xl">Change Password</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-2.5 text-[15px] font-bold text-center text-red-600 bg-red-50 border border-red-200 rounded-xl">Logout</button>
          </form>
        @else
          <a href="{{ route('register') }}" class="w-full py-2.5 text-[15px] font-bold text-[#005a2b] bg-white border border-[#005a2b] rounded-xl inline-flex items-center justify-center">
            স্কুল রেজিস্ট্রেশন
          </a>
          <a href="{{ route('login') }}" class="w-full py-2.5 text-[15px] font-bold text-center text-white bg-[#005a2b] rounded-xl inline-flex items-center justify-center gap-2">
            লগইন <i data-lucide="log-in" class="w-4 h-4"></i>
          </a>
        @endauth
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section id="top" class="relative w-full overflow-hidden bg-[#eaf9ef]">
    <img src="{{ asset($banner?->banner_image ?: 'assets/images/banner.png') }}" alt="{{ $banner?->title_prefix ?? 'Digital Edu Pay' }} Banner" class="hidden lg:block w-full h-auto" />

    <div class="lg:absolute lg:inset-0 flex items-center py-8 lg:py-0">
      <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-md xl:max-w-[460px] space-y-3 lg:space-y-3.5">
          @if (!empty($banner?->badge_text))
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/85 border border-[#005a2b]/25 text-[#005a2b] text-[15px] sm:text-[15px] font-semibold shadow-xs">
              <i data-lucide="check-circle-2" class="w-4 h-4 text-[#005a2b] shrink-0"></i>
              <span>{{ $banner->badge_text }}</span>
            </div>
          @endif

          <h1 class="font-display text-3xl sm:text-4xl lg:text-[36px] xl:text-[42px] font-extrabold tracking-tight leading-[1.15] text-slate-900">
            {{ $banner?->title_prefix ?? 'Digital Edu' }}
            @if (!empty($banner?->title_highlight))
              <span class="text-[#005a2b]">{{ $banner->title_highlight }}</span>
            @endif
          </h1>

          @if (!empty($banner?->subtitle))
            <h2 class="font-display text-lg sm:text-xl font-bold text-[#005a2b] leading-snug">
              {{ $banner->subtitle }}
            </h2>
          @endif

          @if (!empty($banner?->description))
            <p class="text-[15px] sm:text-base text-slate-700 leading-relaxed font-medium">
              {{ $banner->description }}
            </p>
          @endif

          <div class="flex flex-wrap items-center gap-3 pt-1">
            <a href="{{ $banner?->primary_btn_url ?? '#packages' }}" class="px-6 py-2.5 sm:py-3 text-[15px] sm:text-base font-bold text-white bg-[#005a2b] hover:bg-[#004420] rounded-full shadow-md transition inline-flex items-center gap-2">
              {{ $banner?->primary_btn_text ?? 'এখনই প্রতিষ্ঠান যুক্ত করুন' }}
              <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
            @if (!empty($banner?->secondary_btn_text))
              <a href="{{ $banner->secondary_btn_url ?: '#how-it-works' }}" class="px-6 py-2.5 sm:py-3 text-[15px] sm:text-base font-bold text-[#005a2b] bg-white/85 hover:bg-white border border-[#005a2b] rounded-full transition inline-flex items-center gap-2">
                {{ $banner->secondary_btn_text }}
                <i data-lucide="play" class="w-4 h-4 fill-[#005a2b]"></i>
              </a>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Trust & Payment Methods Strip -->
  <section class="border-y border-slate-200 bg-slate-50/70 py-0 md:py-8">
    <div class="max-w-7xl mx-auto px-0 md:px-6 lg:px-8">
      <!-- Supported Gateways -->
      <div class="py-0 md:py-2">
        <div class="grid grid-cols-3 gap-0 divide-x divide-y divide-slate-200/70 md:divide-x-0 md:divide-y-0 md:flex md:flex-wrap md:items-center md:justify-around md:gap-6">
          <div class="bg-white p-3 flex items-center justify-center md:bg-transparent md:p-0">
            <img src="{{ asset('assets/images/mfs/images-removebg-preview.png') }}" alt="Bangla QR" class="h-7 md:h-12 w-auto object-contain mix-blend-multiply" />
          </div>
          <span class="hidden md:block h-8 w-px bg-slate-300/80"></span>
          <div class="bg-white p-3 flex items-center justify-center md:bg-transparent md:p-0">
            <img src="{{ asset('assets/images/mfs/bkash.svg') }}" alt="bKash" class="h-7 md:h-12 w-auto object-contain mix-blend-multiply" />
          </div>
          <span class="hidden md:block h-8 w-px bg-slate-300/80"></span>
          <div class="bg-white p-3 flex items-center justify-center md:bg-transparent md:p-0">
            <img src="{{ asset('assets/images/mfs/nagad-1.svg') }}" alt="Nagad" class="h-7 md:h-12 w-auto object-contain mix-blend-multiply" />
          </div>
          <span class="hidden md:block h-8 w-px bg-slate-300/80"></span>
          <div class="bg-white p-3 flex items-center justify-center md:bg-transparent md:p-0">
            <img src="{{ asset('assets/images/mfs/rocket-color-logo-mobile-banking-icon-free-png.webp') }}" alt="Rocket" class="h-7 md:h-12 w-auto object-contain mix-blend-multiply" />
          </div>
          <span class="hidden md:block h-8 w-px bg-slate-300/80"></span>
          <div class="bg-white p-3 flex items-center justify-center md:bg-transparent md:p-0">
            <img src="{{ asset('assets/images/mfs/visa-10.svg') }}" alt="VISA" class="h-5 md:h-9 w-auto object-contain mix-blend-multiply" />
          </div>
          <span class="hidden md:block h-8 w-px bg-slate-300/80"></span>
          <div class="bg-white p-3 flex items-center justify-center md:bg-transparent md:p-0">
            <img src="{{ asset('assets/images/mfs/mastercard-modern-design-.svg') }}" alt="Mastercard" class="h-7 md:h-11 w-auto object-contain mix-blend-multiply" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works -->
  <section id="how-it-works" class="py-14 lg:py-16 bg-gradient-to-b from-[#f4fbf6] to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-10">
        <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#005a2b]">কীভাবে কাজ করে</h2>
        <p class="text-slate-700 text-[15px] sm:text-base mt-2">মাত্র ৫টি সহজ ধাপে আপনার প্রতিষ্ঠানকে ডিজিটাল ফি ম্যানেজমেন্ট নিয়ে আসুন</p>
      </div>

      @php
        $stepIcons = ['monitor', 'users', 'calendar-days', 'credit-card', 'trending-up'];
      @endphp

      <div class="flex flex-col lg:flex-row items-stretch justify-between gap-4 lg:gap-2">
        @foreach ($howItWorks as $step)
          <div class="relative flex-1 bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-[#007a33]/40 transition p-5 pt-6 flex flex-col justify-between">
            <span class="absolute top-2.5 left-2.5 w-7 h-7 rounded-full bg-[#007a33] text-white font-display text-[15px] font-bold flex items-center justify-center shadow-xs">
              {{ str_pad($step->step_number, 2, '0', STR_PAD_LEFT) }}
            </span>

            <div class="flex items-center gap-3 mt-3 mb-3 pl-2">
              <div class="w-9 h-9 text-[#007a33] flex items-center justify-center shrink-0">
                <i data-lucide="{{ $step->icon ?? $stepIcons[$loop->index % count($stepIcons)] }}" class="w-8 h-8 stroke-[1.75]"></i>
              </div>
              <h3 class="font-display font-bold text-base text-slate-900 leading-snug">{{ $step->title }}</h3>
            </div>

            <p class="text-[15px] sm:text-base text-slate-600 leading-relaxed text-center">{{ $step->description }}</p>
          </div>

          @if (!$loop->last)
            <div class="hidden lg:flex items-center justify-center shrink-0 text-[#007a33] px-0.5">
              <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </div>
          @endif
        @endforeach
      </div>
    </div>
  </section>

  <!-- Core Features -->
  <section id="features" class="py-14 lg:py-16 bg-gradient-to-b from-white to-[#f4fbf6] border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
        <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#005a2b]">
          এক প্ল্যাটফর্মে সম্পূর্ণ ফি ম্যানেজমেন্ট
        </h2>
        <p class="text-slate-700 text-[15px] sm:text-base leading-relaxed">
          শিক্ষা প্রতিষ্ঠানের দৈনন্দিন ফি ব্যবস্থাপনার জন্য প্রয়োজনীয় সবকিছু—একই প্ল্যাটফর্মে।
        </p>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ($features as $feature)
          <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-[#007a33]/40 transition flex items-start gap-4">
            <div class="w-12 h-12 rounded-full bg-[#eaf7ee] text-[#007a33] flex items-center justify-center shrink-0 mt-0.5">
              <i data-lucide="{{ $feature->icon }}" class="w-6 h-6"></i>
            </div>
            <div>
              <h3 class="font-display font-bold text-base text-slate-900 leading-snug">{{ $feature->title }}</h3>
              <p class="text-[15px] sm:text-base text-slate-600 mt-1.5 leading-relaxed">{{ $feature->description }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Dashboard Preview Section -->
  <section class="py-14 lg:py-16 bg-gradient-to-b from-[#f4fbf6] to-white border-b border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-12 gap-10 items-center">
        <!-- Left Info -->
        <div class="lg:col-span-5 space-y-4">
          <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#005a2b] leading-snug">
            {{ $dashboardPreview?->title ?: 'এক নজরে আপনার প্রতিষ্ঠানের হিসাব' }}
          </h2>
          @if (!empty($dashboardPreview?->description))
            <p class="text-[15px] sm:text-base text-slate-700 leading-relaxed">
              {{ $dashboardPreview->description }}
            </p>
          @endif
          @if (!empty($dashboardPreview?->highlights))
            <ul class="space-y-2.5 pt-2 text-[15px] font-semibold text-slate-800">
              @foreach ($dashboardPreview->highlights as $hl)
                <li class="flex items-center gap-2.5">
                  <i data-lucide="check" class="w-4 h-4 text-[#007a33] shrink-0"></i>
                  <span>{{ $hl }}</span>
                </li>
              @endforeach
            </ul>
          @endif
        </div>

        <!-- Right Laptop/Dashboard Image -->
        <div class="lg:col-span-7">
          <img src="{{ asset($dashboardPreview?->image ?: 'assets/images/take a look.png') }}" alt="{{ $dashboardPreview?->title ?: 'Dashboard Preview' }}" class="w-full h-auto" />
        </div>
      </div>
    </div>
  </section>

  <!-- Our Impact -->
  <section class="py-14 lg:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-xl mx-auto mb-10">
        <span class="inline-block px-4 py-1 rounded-full bg-[#005a2b] text-white text-[15px] font-bold tracking-wide">
          আমাদের অর্জন
        </span>
        <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#005a2b] mt-3">
          দেশজুড়ে শিক্ষা প্রতিষ্ঠানের আস্থা
        </h2>
      </div>

      @php
        $statColors = [
          'indigo' => 'bg-emerald-50 text-[#007a33]',
          'blue' => 'bg-emerald-50 text-[#007a33]',
          'purple' => 'bg-[#eaf7ee] text-[#005a2b]',
          'emerald' => 'bg-emerald-50 text-[#007a33]',
          'orange' => 'bg-emerald-50 text-[#007a33]',
        ];
      @endphp

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($impactStats as $stat)
          <div class="bg-[#f8fcf9] p-6 rounded-2xl border border-slate-200/80 text-center hover:shadow-md hover:border-[#007a33]/40 transition">
            <div class="w-12 h-12 rounded-full {{ $statColors[$stat->color] ?? $statColors['indigo'] }} flex items-center justify-center mx-auto mb-3">
              <i data-lucide="{{ $stat->icon }}" class="w-6 h-6"></i>
            </div>
            <p class="font-display text-2xl sm:text-3xl font-extrabold {{ $stat->color === 'purple' ? 'text-[#005a2b]' : 'text-slate-900' }}">{{ $stat->value }}</p>
            <p class="text-[15px] font-medium text-slate-600 mt-1">{{ $stat->label }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Built for Every Educational Institution -->
  <section class="py-14 lg:py-16 bg-gradient-to-b from-[#f4fbf6] to-white border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
        <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#005a2b]">
          প্রতিষ্ঠানের জন্য তৈরি
        </h2>
        <p class="text-[15px] sm:text-base text-slate-700">
          দেশের বিভিন্ন ধরনের শিক্ষা প্রতিষ্ঠানের জন্য উপযোগী ও নমনীয় সমাধান
        </p>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($institutionTypes as $inst)
          <div class="relative rounded-2xl overflow-hidden bg-white border border-slate-200/80 shadow-sm hover:shadow-md hover:border-[#007a33]/40 transition group">
            @if (!empty($inst->image))
              <img src="{{ asset($inst->image) }}" alt="{{ $inst->title }}" class="w-full h-44 object-cover group-hover:scale-105 transition duration-300" />
            @else
              <div class="w-full h-44 bg-gradient-to-br from-[#eaf7ee] to-[#d4f0dd] flex items-center justify-center">
                <i data-lucide="{{ $inst->icon }}" class="w-16 h-16 text-[#007a33]/25"></i>
              </div>
            @endif

            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-r from-white/95 via-white/80 to-transparent px-4 py-3 flex items-center gap-3">
              <div class="w-9 h-9 rounded-lg bg-[#eaf7ee] text-[#007a33] flex items-center justify-center shrink-0">
                <i data-lucide="{{ $inst->icon }}" class="w-5 h-5"></i>
              </div>
              <h3 class="font-display font-bold text-base text-slate-900 truncate">{{ $inst->title }}</h3>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Parent Portal Section -->
  <section id="portals" class="py-14 lg:py-16 bg-gradient-to-r from-[#eaf7ee] via-[#f4fbf6] to-white border-b border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-12 gap-10 items-center">
        <!-- Left Image with Soft Edge Masking -->
        <div class="lg:col-span-5 flex justify-center">
          <img
            src="{{ asset('assets/images/parent.png') }}"
            alt="Parent Portal"
            class="w-full max-w-md h-auto object-contain"
            style="-webkit-mask-image: linear-gradient(to right, transparent 0%, black 12%, black 88%, transparent 100%), linear-gradient(to bottom, transparent 0%, black 12%, black 88%, transparent 100%); -webkit-mask-composite: source-in; mask-image: linear-gradient(to right, transparent 0%, black 12%, black 88%, transparent 100%), linear-gradient(to bottom, transparent 0%, black 12%, black 88%, transparent 100%); mask-composite: intersect;"
          />
        </div>

        <!-- Content -->
        <div class="lg:col-span-7 space-y-5">
          <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#005a2b]">
            অভিভাবকদের জন্য আলাদা পোর্টাল
          </h2>
          <p class="text-[15px] sm:text-base text-slate-700 leading-relaxed max-w-2xl">
            অভিভাবকরা তাদের লিংক করা সকল সন্তানের ফি, বকেয়া ও পেমেন্ট ইতিহাস দেখতে এবং নিরাপদভাবে অনলাইন পেমেন্ট করতে পারবেন।
          </p>

          @php
            $portalItems = [
              ['icon' => 'users', 'label' => 'একাধিক সন্তানের তথ্য'],
              ['icon' => 'credit-card', 'label' => 'বকেয়া ফি দেখুন'],
              ['icon' => 'shield-check', 'label' => 'নিরাপদ পেমেন্ট'],
              ['icon' => 'qr-code', 'label' => 'পেমেন্ট ইতিহাস ও QR রিসিট'],
            ];
          @endphp

          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 pt-2">
            @foreach ($portalItems as $pItem)
              <div class="bg-white border border-slate-200/80 rounded-xl p-3.5 shadow-xs hover:shadow-sm hover:border-[#007a33]/40 transition flex items-center gap-2.5">
                <i data-lucide="{{ $pItem['icon'] }}" class="w-6 h-6 text-[#007a33] shrink-0"></i>
                <span class="text-[15px] font-bold text-slate-800 leading-snug">{{ $pItem['label'] }}</span>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Safe Payment & Transparent Accounting Section -->
  <section class="py-14 bg-white border-b border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-10">
        <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#005a2b]">
          নিরাপদ পেমেন্ট, স্বচ্ছ হিসাব
        </h2>
        <p class="text-[15px] sm:text-base text-slate-700 mt-2">
          আপনার প্রতিষ্ঠানের অর্থ লেনদেনকে আরও নিরাপদ, স্বচ্ছ ও নিয়ন্ত্রিত করতে আমাদের রয়েছে আধুনিক ব্যবস্থা।
        </p>
      </div>

      @php
        $securityItems = [
          [
            'icon' => 'shield-check',
            'title' => 'প্রতিষ্ঠানভিত্তিক DGePay কনফিগারেশন',
            'desc' => 'প্রতিটি প্রতিষ্ঠানের জন্য আলাদা পেমেন্ট ক্রেডেনশিয়াল।',
          ],
          [
            'icon' => 'qr-code',
            'title' => 'ডিজিটাল ও QR রিসিট',
            'desc' => 'অনলাইন ও ক্যাশ—উভয় পেমেন্টের জন্য QR কোডসহ ডিজিটাল রিসিট।',
          ],
          [
            'icon' => 'layers',
            'title' => 'রোল-ভিত্তিক ডেটা সুরক্ষা',
            'desc' => 'প্রতিষ্ঠানভিত্তিক (Multi-Tenant) ডেটা আইসোলেশন ও নিরাপদ সংরক্ষণ।',
          ],
        ];
      @endphp

      <div class="grid md:grid-cols-3 gap-8 md:gap-0 md:divide-x md:divide-slate-200">
        @foreach ($securityItems as $sItem)
          <div class="flex items-start gap-4 md:px-8 first:md:pl-0 last:md:pr-0">
            <div class="w-12 h-12 rounded-full bg-[#eaf7ee] text-[#007a33] flex items-center justify-center shrink-0">
              <i data-lucide="{{ $sItem['icon'] }}" class="w-6 h-6"></i>
            </div>
            <div>
              <h3 class="font-display font-bold text-base text-slate-900">{{ $sItem['title'] }}</h3>
              <p class="text-[15px] sm:text-base text-slate-600 mt-1 leading-relaxed">{{ $sItem['desc'] }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Dynamic Pricing & Packages -->
  <section id="packages" class="py-14 lg:py-16 bg-gradient-to-b from-white to-[#f4fbf6] border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
        <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#005a2b]">আপনার প্রতিষ্ঠানের জন্য সঠিক প্যাকেজ বেছে নিন</h2>
        <p class="text-slate-700 text-[15px] sm:text-base">স্বচ্ছ মাসিক ও বার্ষিক মূল্য—কোনো লুকানো চার্জ নেই</p>
      </div>

      <div id="pricingGrid" class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
        <!-- Rendered dynamically via JS -->
      </div>

      <!-- Mandatory VAT & Add-on Notes -->
      <div class="mt-8 bg-white border border-slate-200 rounded-xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[15px] sm:text-[15px] text-slate-600">
        <div class="space-y-1">
          <p class="font-semibold text-slate-800">* সকল ফি ও চার্জের উপর {{ (float) ($generalSetting?->vat_percentage ?? 5) }}% ভ্যাট প্রযোজ্য</p>
          <p>* প্রতিটি অ্যাড-অনের জন্য আলাদা চার্জ প্রযোজ্য</p>
        </div>
        <span class="text-[15px] font-semibold text-[#005a2b] bg-[#eaf7ee] px-3 py-1.5 rounded-lg self-start sm:self-center">
          DigiPay-এর মাধ্যমে মাসিক বিলিং
        </span>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="py-14 lg:py-16 bg-gradient-to-b from-[#f4fbf6] to-white border-t border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-10">
        <span class="inline-block px-4 py-1 rounded-full bg-[#005a2b] text-white text-[15px] font-bold tracking-wide">গ্রাহকের মতামত</span>
        <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#005a2b] mt-3">প্রতিষ্ঠান ও অভিভাবকদের মতামত</h2>
        <p class="text-[15px] sm:text-base text-slate-700 mt-2">আমাদের প্ল্যাটফর্ম ব্যবহার করে দেশের বিভিন্ন শিক্ষা প্রতিষ্ঠান ও অভিভাবকদের অভিজ্ঞতা</p>
      </div>

      <div class="relative px-2 sm:px-6">
        <button type="button" id="prevTestimonial" aria-label="Previous" class="absolute top-1/2 -left-2 sm:-left-4 -translate-y-1/2 z-10 w-10 h-10 rounded-full border border-[#007a33]/30 bg-white hover:bg-[#005a2b] text-[#005a2b] hover:text-white hover:border-[#005a2b] flex items-center justify-center transition shadow-md cursor-pointer">
          <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </button>

        <div id="testimonialOwl" class="owl-carousel owl-theme">
          @foreach ($testimonials as $item)
            <div class="p-5 rounded-2xl border border-slate-200/80 bg-white shadow-xs flex items-start gap-4 h-full">
              @if ($item->photo)
                <img src="{{ str_starts_with($item->photo, 'http') ? $item->photo : asset($item->photo) }}" alt="{{ $item->name }}" class="!w-14 !h-14 rounded-full object-cover border-2 border-[#eaf7ee] shrink-0" />
              @else
                <div class="w-14 h-14 rounded-full bg-[#005a2b] text-white flex items-center justify-center text-base font-bold border-2 border-[#eaf7ee] shrink-0">
                  {{ strtoupper(substr($item->name, 0, 1)) }}
                </div>
              @endif
              <div class="min-w-0">
                <div class="flex text-amber-400 gap-0.5">
                  @for ($i = 1; $i <= 5; $i++)
                    <i data-lucide="star" class="w-3.5 h-3.5 {{ $i <= $item->rating ? 'fill-current' : 'text-slate-300' }}"></i>
                  @endfor
                </div>
                <p class="text-[15px] sm:text-base text-slate-700 leading-relaxed mt-1.5">"{{ $item->message }}"</p>
                <p class="font-bold text-[15px] text-slate-900 mt-2.5">{{ $item->name }}</p>
                <p class="text-[15px] text-slate-500">{{ $item->designation }}</p>
              </div>
            </div>
          @endforeach
        </div>

        <button type="button" id="nextTestimonial" aria-label="Next" class="absolute top-1/2 -right-2 sm:-right-4 -translate-y-1/2 z-10 w-10 h-10 rounded-full border border-[#007a33]/30 bg-white hover:bg-[#005a2b] text-[#005a2b] hover:text-white hover:border-[#005a2b] flex items-center justify-center transition shadow-md cursor-pointer">
          <i data-lucide="chevron-right" class="w-5 h-5"></i>
        </button>
      </div>
    </div>

    <style>
      #testimonialOwl .owl-dots { margin-top: 20px; text-align: center; }
      #testimonialOwl .owl-dots .owl-dot span { width: 10px; height: 10px; background: #cbd5e1; transition: all 0.2s; }
      #testimonialOwl .owl-dots .owl-dot.active span { width: 24px; background: #005a2b; }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
      $(document).ready(function () {
        var owl = $('#testimonialOwl').owlCarousel({
          loop: true,
          margin: 20,
          nav: false,
          dots: true,
          autoplay: true,
          autoplayTimeout: 4000,
          autoplayHoverPause: true,
          responsive: {
            0: { items: 1 },
            768: { items: 2 },
            1024: { items: 3 }
          }
        });
        $('#prevTestimonial').click(function () { owl.trigger('prev.owl.carousel'); });
        $('#nextTestimonial').click(function () { owl.trigger('next.owl.carousel'); });
      });
    </script>
  </section>

  <!-- FAQ Section -->
  <section id="faq" class="py-14 lg:py-16 bg-gradient-to-b from-white to-[#f4fbf6] border-t border-slate-200/70">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-10">
        <span class="inline-block px-4 py-1 rounded-full bg-[#005a2b] text-white text-[15px] font-bold tracking-wide">প্রশ্ন ও উত্তর</span>
        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#005a2b] mt-3">সচরাচর জিজ্ঞাসিত প্রশ্ন (FAQ)</h2>
      </div>

      @php
        $bnDigits = ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯'];
      @endphp

      <div class="space-y-3" id="faqList">
        @foreach ($faqs as $faq)
          <div class="bg-white border border-slate-200/80 rounded-xl overflow-hidden shadow-xs hover:border-[#007a33]/40 transition">
            <button type="button" class="faq-btn w-full px-5 py-4 text-left flex items-center justify-between gap-4 font-bold text-[15px] sm:text-base text-slate-900 cursor-pointer">
              <span class="flex items-center gap-3">
                <span class="text-[#005a2b] font-extrabold shrink-0">{{ strtr((string) $loop->iteration, $bnDigits) }}.</span>
                <span>{{ $faq->question }}</span>
              </span>
              <i data-lucide="plus" class="w-5 h-5 text-[#007a33] shrink-0 transition-transform duration-200"></i>
            </button>
            <div class="faq-body hidden px-5 pb-4 pl-11 text-[15px] text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              {{ $faq->answer }}
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

    <!-- Contact Us Section -->
  <section id="contact-us" class="py-14 lg:py-16 bg-white border-t border-slate-200/70">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-10 space-y-2">
        <span class="inline-block px-4 py-1 rounded-full bg-[#005a2b] text-white text-[15px] font-bold tracking-wide">
          যোগাযোগ করুন
        </span>
        <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#005a2b]">আমাদের সাথে যোগাযোগ করুন</h2>
        <p class="text-[15px] sm:text-base text-slate-700">Digital Edu Pay সম্পর্কে কোনো প্রশ্ন থাকলে আমাদের বার্তা পাঠান, আমাদের টিম দ্রুত উত্তর দেবে।</p>
      </div>

      <div class="bg-[#f8fcf9] border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-xs">
        <div id="contactAlert" class="hidden mb-5 px-4 py-3 rounded-xl text-[15px] font-medium"></div>

        <form id="contactForm" class="space-y-4">
          @csrf
          <div class="grid sm:grid-cols-2 gap-4">
            <div>
              <label for="contactName" class="block text-[15px] font-bold text-slate-700 mb-1.5">আপনার নাম</label>
              <input type="text" id="contactName" name="name" required placeholder="আপনার পুরো নাম লিখুন" class="w-full px-3.5 py-2.5 text-[15px] bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
            </div>
            <div>
              <label for="contactEmail" class="block text-[15px] font-bold text-slate-700 mb-1.5">ইমেইল ঠিকানা</label>
              <input type="email" id="contactEmail" name="email" required placeholder="you@school.edu.bd" class="w-full px-3.5 py-2.5 text-[15px] bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
            </div>
          </div>

          <div class="grid sm:grid-cols-2 gap-4">
            <div>
              <label for="contactPhone" class="block text-[15px] font-bold text-slate-700 mb-1.5">মোবাইল নম্বর (১১ ডিজিট)</label>
              <input type="tel" id="contactPhone" name="phone" maxlength="11" minlength="11" pattern="01[3-9][0-9]{8}" inputmode="numeric" required placeholder="017XXXXXXXX" class="w-full px-3.5 py-2.5 text-[15px] bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
            </div>
            <div>
              <label for="contactSubject" class="block text-[15px] font-bold text-slate-700 mb-1.5">বিষয়</label>
              <input type="text" id="contactSubject" name="subject" required placeholder="যেমন: প্যাকেজ সম্পর্কে জানতে চাই" class="w-full px-3.5 py-2.5 text-[15px] bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
            </div>
          </div>

          <div>
            <label for="contactMessage" class="block text-[15px] font-bold text-slate-700 mb-1.5">বার্তা</label>
            <textarea id="contactMessage" name="message" rows="4" required placeholder="আপনার বার্তা লিখুন..." class="w-full px-3.5 py-2.5 text-[15px] bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]"></textarea>
          </div>

          <div class="flex justify-end pt-1">
            <button type="submit" id="contactSubmitBtn" class="px-7 py-3 text-[15px] font-bold text-white bg-[#005a2b] hover:bg-[#004420] rounded-full shadow-sm transition inline-flex items-center gap-2 cursor-pointer">
              <span>বার্তা পাঠান</span>
              <i data-lucide="send" class="w-4 h-4"></i>
            </button>
          </div>
        </form>
      </div>
    </div>

    <script>
      (function () {
        const form = document.getElementById('contactForm');
        const phoneInput = document.getElementById('contactPhone');
        const alertBox = document.getElementById('contactAlert');
        const submitBtn = document.getElementById('contactSubmitBtn');
        if (!form) return;

        phoneInput?.addEventListener('input', () => {
          phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 11);
        });

        form.addEventListener('submit', async (e) => {
          e.preventDefault();
          submitBtn.disabled = true;
          submitBtn.classList.add('opacity-60');
          alertBox.classList.add('hidden');

          try {
            const res = await fetch(@json(route('contact.store')), {
              method: 'POST',
              headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
              },
              body: new FormData(form)
            });

            const data = await res.json();

            if (res.ok) {
              alertBox.className = 'mb-5 px-4 py-3 rounded-xl text-[15px] font-medium bg-emerald-50 border border-emerald-200 text-emerald-800';
              alertBox.textContent = data.message || 'Message sent successfully!';
              alertBox.classList.remove('hidden');
              form.reset();
              if (typeof showToast === 'function') showToast(data.message);
            } else {
              const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Something went wrong.');
              alertBox.className = 'mb-5 px-4 py-3 rounded-xl text-[15px] font-medium bg-rose-50 border border-rose-200 text-rose-700';
              alertBox.textContent = firstErr;
              alertBox.classList.remove('hidden');
            }
          } catch (err) {
            alertBox.className = 'mb-5 px-4 py-3 rounded-xl text-[15px] font-medium bg-rose-50 border border-rose-200 text-rose-700';
            alertBox.textContent = 'Network error. Please try again.';
            alertBox.classList.remove('hidden');
          } finally {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-60');
          }
        });
      })();
    </script>
  </section>

  <!-- CTA Banner Section -->
  <section class="py-14 lg:py-16 bg-gradient-to-r from-[#004420] via-[#005a2b] to-[#007a33] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5 text-center sm:text-left">
          <div class="w-16 h-16 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center shrink-0">
            <i data-lucide="graduation-cap" class="w-9 h-9 text-emerald-200"></i>
          </div>
          <div>
            <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white leading-tight">
              আপনার প্রতিষ্ঠানের ফি ব্যবস্থাপনাকে ডিজিটাল করুন
            </h2>
            <p class="text-[15px] sm:text-base text-emerald-100 mt-2 max-w-2xl">
              আজই Digital Edu Pay-এ আপনার শিক্ষা প্রতিষ্ঠান যুক্ত করুন এবং উপভোগ করুন সহজ, নিরাপদ ও স্মার্ট ফি ম্যানেজমেন্ট।
            </p>
          </div>
        </div>

        <a href="{{ route('register') }}" class="px-8 py-4 text-base sm:text-lg font-extrabold text-[#005a2b] bg-white hover:bg-emerald-50 rounded-full shadow-lg transition inline-flex items-center gap-2.5 shrink-0">
          এখনই রেজিস্ট্রেশন করুন
          <i data-lucide="arrow-right" class="w-5 h-5"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer id="contact" class="bg-white text-slate-700 pt-14 pb-8 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid sm:grid-cols-2 lg:grid-cols-5 gap-8 text-[15px]">
      <div class="space-y-3 lg:col-span-1">
        <a href="#top" class="inline-block">
          <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-14 w-auto object-contain" />
        </a>
        <p class="text-[15px] sm:text-base text-slate-600 leading-relaxed">{{ $footerSetting?->description ?: 'স্কুল, কলেজ, মাদ্রাসা ও কোচিং সেন্টারের জন্য সমন্বিত ফি কালেকশন ও বিলিং ম্যানেজমেন্ট প্ল্যাটফর্ম।' }}</p>
      </div>

      <div>
        <h4 class="text-[#005a2b] font-bold text-base mb-3.5">দ্রুত লিংক</h4>
        <ul class="space-y-2.5 text-[15px] sm:text-base text-slate-600">
          @foreach ($footerSetting?->quick_links ?? [] as $qLink)
            <li><a href="{{ $qLink['url'] ?? '#' }}" class="hover:text-[#005a2b] transition flex items-center gap-1.5"><span class="text-[#007a33]">&bull;</span> {{ $qLink['label'] ?? '' }}</a></li>
          @endforeach
        </ul>
      </div>

      <div>
        <h4 class="text-[#005a2b] font-bold text-base mb-3.5">প্ল্যাটফর্ম</h4>
        <ul class="space-y-2.5 text-[15px] sm:text-base text-slate-600">
          @foreach ($footerSetting?->platform_links ?? [] as $pLink)
            <li><a href="{{ $pLink['url'] ?? '#' }}" class="hover:text-[#005a2b] transition flex items-center gap-1.5"><span class="text-[#007a33]">&bull;</span> {{ $pLink['label'] ?? '' }}</a></li>
          @endforeach
        </ul>
      </div>

      <div>
        <h4 class="text-[#005a2b] font-bold text-base mb-3.5">যোগাযোগ</h4>
        <ul class="space-y-2.5 text-[15px] sm:text-base text-slate-600">
          @if (!empty($footerSetting?->phone))
            <li class="flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4 text-[#007a33] shrink-0"></i> {{ $footerSetting->phone }}</li>
          @endif
          @if (!empty($footerSetting?->email))
            <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4 text-[#007a33] shrink-0"></i> {{ $footerSetting->email }}</li>
          @endif
          @if (!empty($footerSetting?->address))
            <li class="flex items-start gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-[#007a33] shrink-0 mt-0.5"></i> {{ $footerSetting->address }}</li>
          @endif
        </ul>
      </div>

      <div>
        <h4 class="text-[#005a2b] font-bold text-base mb-3.5">আমাদের সাথে থাকুন</h4>
        <div class="flex flex-wrap items-center gap-3">
          @foreach ($footerSetting?->social_links ?? [] as $sLink)
            @if (!empty($sLink['status']))
              <a href="{{ $sLink['url'] ?? '#' }}" target="_blank" aria-label="{{ $sLink['icon'] ?? 'Social' }}" class="w-10 h-10 rounded-full bg-[#007a33] hover:bg-[#005a2b] text-white flex items-center justify-center transition shadow-xs">
                <i data-lucide="{{ $sLink['icon'] ?? 'globe' }}" class="w-5 h-5"></i>
              </a>
            @endif
          @endforeach
        </div>
      </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-6 border-t border-slate-200 text-[15px] text-center text-slate-500">
      {{ $footerSetting?->copyright_text ?: '© 2026 Digital Edu Pay. সর্বস্বত্ব সংরক্ষিত।' }}
    </div>
  </footer>

  <!-- Login Modal -->
  <div id="loginModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
      <div class="flex items-center justify-between">
        <h3 class="font-display font-bold text-lg text-slate-900">Portal Login</h3>
        <button type="button" onclick="closeModal('loginModal')" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <div class="grid grid-cols-2 gap-2 bg-slate-100 p-1 rounded-lg text-[15px] font-semibold">
        <button type="button" id="loginTabParent" onclick="setLoginRole('parent')" class="py-2 rounded-md bg-white text-slate-900 shadow-xs">Parent / Student</button>
        <button type="button" id="loginTabSchool" onclick="setLoginRole('school')" class="py-2 rounded-md text-slate-600">School Admin</button>
      </div>
      <form id="loginForm" class="space-y-3">
        <div>
          <label class="block text-[15px] font-semibold text-slate-700 mb-1">Email or Phone</label>
          <input type="text" required placeholder="admin@school.edu.bd" class="w-full px-3 py-2 text-[15px] border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#007a33]" />
        </div>
        <div>
          <label class="block text-[15px] font-semibold text-slate-700 mb-1">Password</label>
          <input type="password" required placeholder="••••••••" class="w-full px-3 py-2 text-[15px] border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#007a33]" />
        </div>
        <button type="submit" class="w-full py-2.5 text-[15px] font-semibold text-white bg-[#005a2b] hover:bg-[#004420] rounded-lg transition">Sign In</button>
      </form>
    </div>
  </div>

  <!-- Parent Registration Modal -->
  <div id="registerModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="font-display font-bold text-lg text-slate-900">Parent Registration</h3>
          <p class="text-[15px] text-slate-500">Select your institution to create a parent account.</p>
        </div>
        <button type="button" onclick="closeModal('registerModal')" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="registerForm" class="space-y-3">
        <div>
          <label class="block text-[15px] font-semibold text-slate-700 mb-1">Select School</label>
          <select required class="w-full px-3 py-2 text-[15px] border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#007a33]">
            <option value="">Choose a school...</option>
            <option value="abc">ABC High School</option>
            <option value="model">Dhaka Model College</option>
            <option value="green">Greenfield Academy</option>
          </select>
        </div>
        <div>
          <label class="block text-[15px] font-semibold text-slate-700 mb-1">Parent Full Name</label>
          <input type="text" required placeholder="Enter full name" class="w-full px-3 py-2 text-[15px] border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#007a33]" />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-[15px] font-semibold text-slate-700 mb-1">Phone Number</label>
            <input type="tel" required placeholder="017XXXXXXXX" class="w-full px-3 py-2 text-[15px] border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#007a33]" />
          </div>
          <div>
            <label class="block text-[15px] font-semibold text-slate-700 mb-1">Email</label>
            <input type="email" required placeholder="parent@mail.com" class="w-full px-3 py-2 text-[15px] border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#007a33]" />
          </div>
        </div>
        <div>
          <label class="block text-[15px] font-semibold text-slate-700 mb-1">Password</label>
          <input type="password" required placeholder="Create password" class="w-full px-3 py-2 text-[15px] border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#007a33]" />
        </div>
        <button type="submit" class="w-full py-2.5 text-[15px] font-semibold text-white bg-[#005a2b] hover:bg-[#004420] rounded-lg transition">Create Account</button>
      </form>
    </div>
  </div>

  <!-- Package Order Modal -->
  <div id="orderModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="font-display font-bold text-lg text-slate-900">School Onboarding</h3>
          <p class="text-[15px] text-[#005a2b] font-semibold" id="orderSummaryText"></p>
        </div>
        <button type="button" onclick="closeModal('orderModal')" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="orderForm" class="space-y-3">
        <div>
          <label class="block text-[15px] font-semibold text-slate-700 mb-1">Institution Name</label>
          <input type="text" required placeholder="e.g. Ideal School & College" class="w-full px-3 py-2 text-[15px] border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#007a33]" />
        </div>
        <div>
          <label class="block text-[15px] font-semibold text-slate-700 mb-1">Admin Email</label>
          <input type="email" required placeholder="principal@school.edu.bd" class="w-full px-3 py-2 text-[15px] border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#007a33]" />
        </div>
        <div>
          <label class="block text-[15px] font-semibold text-slate-700 mb-1">Contact Phone</label>
          <input type="tel" required placeholder="018XXXXXXXX" class="w-full px-3 py-2 text-[15px] border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#007a33]" />
        </div>
        <button type="submit" class="w-full py-2.5 text-[15px] font-semibold text-white bg-[#005a2b] hover:bg-[#004420] rounded-lg transition">Proceed to DigiPay Checkout</button>
      </form>
    </div>
  </div>

  <!-- Toast Notification -->
  <div id="toast" class="hidden fixed bottom-5 right-5 z-50 bg-slate-900 text-white text-[15px] px-4 py-3 rounded-xl shadow-lg border border-slate-700 flex items-center gap-2.5">
    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 shrink-0"></i>
    <span id="toastMsg">Done</span>
  </div>

  <script>
    // Initialize icons
    lucide.createIcons();

    // Mobile menu
    const mobileMenu = document.getElementById('mobileMenu');
    document.getElementById('mobileMenuBtn').addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
    mobileMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
      });
    });

    // Toast helper
    let toastTimer;
    function showToast(msg) {
      const el = document.getElementById('toast');
      document.getElementById('toastMsg').textContent = msg;
      el.classList.remove('hidden');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => el.classList.add('hidden'), 3200);
    }

    // Modal helpers
    function openModal(id, role) {
      document.getElementById(id).classList.remove('hidden');
      if (id === 'loginModal' && role) setLoginRole(role);
    }
    function closeModal(id) {
      document.getElementById(id).classList.add('hidden');
    }
    function setLoginRole(role) {
      const pBtn = document.getElementById('loginTabParent');
      const sBtn = document.getElementById('loginTabSchool');
      if (role === 'parent') {
        pBtn.className = 'py-2 rounded-md bg-white text-slate-900 shadow-xs';
        sBtn.className = 'py-2 rounded-md text-slate-600';
      } else {
        sBtn.className = 'py-2 rounded-md bg-white text-slate-900 shadow-xs';
        pBtn.className = 'py-2 rounded-md text-slate-600';
      }
    }

    // Dynamic Pricing Data from Database
    const dbPlans = @json($plans ?? []);
    const plans = dbPlans.filter(p => !p.is_custom).map(p => ({
      key: 'plan-' + p.id,
      name: p.name,
      setup: p.setup_charge,
      popular: !!p.is_popular,
      selectedIdx: 0,
      ranges: p.ranges || [],
      features: p.features || []
    }));
    const customPlans = dbPlans.filter(p => p.is_custom);

    let homeBillingCycle = 'monthly';

    function setHomeBillingCycle(cycle) {
      homeBillingCycle = cycle;
      const mBtn = document.getElementById('homeTabMonthly');
      const yBtn = document.getElementById('homeTabYearly');
      if (mBtn && yBtn) {
        if (cycle === 'monthly') {
          mBtn.className = 'px-5 py-2 text-[15px] font-bold rounded-lg bg-[#005a2b] text-white shadow-xs transition cursor-pointer';
          yBtn.className = 'px-5 py-2 text-[15px] font-bold rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer';
        } else {
          yBtn.className = 'px-5 py-2 text-[15px] font-bold rounded-lg bg-[#005a2b] text-white shadow-xs transition cursor-pointer';
          mBtn.className = 'px-5 py-2 text-[15px] font-bold rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer';
        }
      }
      renderPricing();
    }

    function getHomeRangePrice(r) {
      return homeBillingCycle === 'yearly' ? Number(r.yearly_price ?? (r.price * 12)) : Number(r.price ?? 0);
    }

    function renderPricing() {
      const grid = document.getElementById('pricingGrid');
      if (grid && !document.getElementById('homeBillingTabs')) {
        const tabs = document.createElement('div');
        tabs.id = 'homeBillingTabs';
        tabs.className = 'flex justify-center mb-8';
        tabs.innerHTML = `
          <div class="inline-flex p-1 bg-slate-100 rounded-xl border border-slate-200">
            <button type="button" id="homeTabMonthly" onclick="setHomeBillingCycle('monthly')" class="px-5 py-2 text-[15px] font-bold rounded-lg bg-[#005a2b] text-white shadow-xs transition cursor-pointer">মাসিক</button>
            <button type="button" id="homeTabYearly" onclick="setHomeBillingCycle('yearly')" class="px-5 py-2 text-[15px] font-bold rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer">বার্ষিক</button>
          </div>
        `;
        grid.parentNode.insertBefore(tabs, grid);
      }
      const planIcons = ['graduation-cap', 'layers', 'crown', 'building-2'];
      const cardsHtml = plans.map((plan, pIdx) => {
        const current = plan.ranges[plan.selectedIdx] || { label: '', price: 0 };
        const iconName = planIcons[pIdx % planIcons.length];
        return `
          <div class="flex flex-col ${plan.popular ? 'bg-[#eaf7ee] border-[#007a33] ring-2 ring-[#007a33]/20' : 'bg-white border-slate-200'} rounded-2xl border p-6 shadow-xs relative">
            ${plan.popular ? '<span class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 bg-[#007a33] text-white text-[15px] font-bold rounded-full shadow-xs whitespace-nowrap">সর্বাধিক জনপ্রিয়</span>' : ''}
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-xl ${plan.popular ? 'bg-white text-[#007a33]' : 'bg-[#eaf7ee] text-[#007a33]'} flex items-center justify-center shrink-0 mt-0.5">
                <i data-lucide="${iconName}" class="w-5 h-5"></i>
              </div>
              <div>
                <h3 class="font-display font-bold text-lg text-slate-900">${plan.name}</h3>
                <div class="mt-0.5 flex items-baseline gap-1">
                  <span class="font-display font-extrabold text-2xl text-slate-900" id="price-${plan.key}">&#2547;${getHomeRangePrice(current).toLocaleString()}</span>
                  <span class="text-[15px] font-semibold text-slate-600">/ ${homeBillingCycle === 'yearly' ? 'বছর' : 'মাস'}</span>
                </div>
              </div>
            </div>

            <div class="mt-4 pt-4 border-t ${plan.popular ? 'border-[#007a33]/15' : 'border-slate-100'} space-y-2 flex-1">
              ${plan.ranges.length > 1 ? `
                <p class="text-base font-bold text-slate-500 uppercase tracking-wider mb-1.5">শিক্ষার্থী সংখ্যা নির্বাচন করুন</p>
                ${plan.ranges.map((r, rIdx) => `
                  <label class="flex items-center justify-between px-3 py-1.5 rounded-lg border text-[15px] cursor-pointer transition ${rIdx === plan.selectedIdx ? 'border-[#007a33] bg-white text-[#005a2b] font-semibold' : 'border-slate-200 bg-white/70 hover:bg-white text-slate-700'}">
                    <span class="flex items-center gap-2">
                      <input type="radio" name="range-${plan.key}" ${rIdx === plan.selectedIdx ? 'checked' : ''} onchange="selectRange(${pIdx}, ${rIdx})" class="accent-[#007a33]" />
                      ${r.label}
                    </span>
                    <span>&#2547;${getHomeRangePrice(r).toLocaleString()}</span>
                  </label>
                `).join('')}
              ` : ''}

              <ul class="pt-2 space-y-2 text-[15px] sm:text-base text-slate-700">
                ${plan.features.map(f => `<li class="flex items-center gap-2"><span class="text-[#007a33] font-bold">&#10003;</span> ${f}</li>`).join('')}
              </ul>
            </div>

            <a href="{{ url('/school') }}" class="mt-6 w-full py-2.5 text-[15px] font-bold rounded-full transition bg-[#005a2b] hover:bg-[#004420] text-white inline-flex items-center justify-center gap-2 shadow-xs">
              প্যাকেজটি নিন <span>&rarr;</span>
            </a>
          </div>
        `;
      }).join('');

      const customCardsHtml = customPlans.map(cp => `
        <div class="flex flex-col bg-white text-slate-900 rounded-2xl border border-slate-200 p-6 shadow-xs justify-between">
          <div>
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-xl bg-[#eaf7ee] text-[#007a33] flex items-center justify-center shrink-0 mt-0.5">
                <i data-lucide="building-2" class="w-5 h-5"></i>
              </div>
              <div>
                <h3 class="font-display font-bold text-lg text-slate-900">${cp.name}</h3>
                <p class="font-display font-extrabold text-xl text-slate-900 mt-0.5">${cp.subtitle || 'কাস্টম মূল্য'}</p>
              </div>
            </div>
            <ul class="mt-5 pt-4 border-t border-slate-100 space-y-2 text-[15px] sm:text-base text-slate-700">
              ${(cp.features || []).map(f => `<li class="flex items-center gap-2"><span class="text-[#007a33] font-bold">&#10003;</span> ${f}</li>`).join('')}
            </ul>
          </div>
          <a href="#contact-us" class="mt-6 w-full py-2.5 text-[15px] font-bold rounded-full bg-[#005a2b] hover:bg-[#004420] text-white transition inline-flex items-center justify-center gap-2 shadow-xs">
            যোগাযোগ করুন <span>&rarr;</span>
          </a>
        </div>
      `).join('');

      grid.innerHTML = cardsHtml + customCardsHtml;
      if (window.lucide) lucide.createIcons();
    }

    function selectRange(pIdx, rIdx) {
      plans[pIdx].selectedIdx = rIdx;
      renderPricing();
    }

    function openOrderModal(pIdx) {
      const plan = plans[pIdx];
      const range = plan.ranges[plan.selectedIdx];
      document.getElementById('orderSummaryText').textContent = `${plan.name} • ${range.label} • ${range.price.toLocaleString()} BDT/mo (+{{ (float) ($generalSetting?->vat_percentage ?? 5) }}% VAT)`;
      openModal('orderModal');
    }

    function openCustomQuote() {
      document.getElementById('orderSummaryText').textContent = 'Enterprise Custom Plan • Unlimited Students';
      openModal('orderModal');
    }

    renderPricing();

    // FAQ Accordion
    document.querySelectorAll('.faq-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const body = btn.nextElementSibling;
        const icon = btn.querySelector('i');
        body.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
      });
    });

    // Modal Form Submissions
    document.getElementById('loginForm').addEventListener('submit', (e) => {
      e.preventDefault();
      closeModal('loginModal');
      showToast('Login successful! Redirecting to dashboard...');
    });
    document.getElementById('registerForm').addEventListener('submit', (e) => {
      e.preventDefault();
      closeModal('registerModal');
      showToast('Parent account created! You can now log in.');
    });
    document.getElementById('orderForm').addEventListener('submit', (e) => {
      e.preventDefault();
      closeModal('orderModal');
      showToast('School onboarding submitted! Opening DigiPay checkout...');
    });
  </script>
</body>
</html>
