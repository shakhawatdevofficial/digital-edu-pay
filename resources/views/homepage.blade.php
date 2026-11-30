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
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'system-ui', 'sans-serif'],
            display: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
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
    body { font-family: 'Inter', system-ui, sans-serif; color: #0f172a; background-color: #ffffff; }
    h1, h2, h3, h4, .font-display { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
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
</head>
<body class="antialiased selection:bg-purple-100 selection:text-purple-900">

  <!-- Sticky Navigation -->
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        <!-- Brand -->
        <a href="#top" class="flex items-center group shrink-0">
          <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-11 w-auto object-contain" />
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold text-slate-700">
          <a href="#top" class="px-4 py-2 text-sm rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-sm transition">
            Home
          </a>
          <div class="relative group">
            <a href="#features" class="inline-flex items-center gap-1 py-2 hover:text-purple-600 transition">
              Features
              <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 group-hover:text-purple-600 transition"></i>
            </a>
            <div class="hidden group-hover:block absolute left-0 top-full pt-2 w-48 z-50">
              <div class="bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 text-xs font-medium text-slate-700">
                <a href="#features" class="block px-4 py-2 hover:bg-purple-50 hover:text-purple-700">Core Features</a>
                <a href="#portals" class="block px-4 py-2 hover:bg-purple-50 hover:text-purple-700">Live Portal Preview</a>
                <a href="#how-it-works" class="block px-4 py-2 hover:bg-purple-50 hover:text-purple-700">How It Works</a>
              </div>
            </div>
          </div>
          <a href="#packages" class="py-2 hover:text-purple-600 transition">Pricing</a>
          <a href="#faq" class="py-2 hover:text-purple-600 transition">FAQ</a>
          <a href="#how-it-works" class="py-2 hover:text-purple-600 transition">About</a>
          <a href="#contact" class="py-2 hover:text-purple-600 transition">Contact</a>
        </nav>

        <!-- Actions -->
        <div class="hidden lg:flex items-center gap-3 shrink-0">
          <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-800 border border-purple-300 hover:border-purple-500 hover:bg-purple-50/60 rounded-full transition inline-flex items-center gap-1.5">
            Login
            <i data-lucide="arrow-right" class="w-4 h-4 text-slate-700"></i>
          </a>
          <a href="#packages" class="px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-full shadow-sm transition inline-flex items-center gap-1.5">
            Get Started Free
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>

        <!-- Mobile Menu Toggle -->
        <button type="button" id="mobileMenuBtn" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Toggle Menu">
          <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Drawer -->
    <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-2">
      <a href="#top" class="block px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full w-fit">Home</a>
      <a href="#features" class="block py-2 text-sm font-medium text-slate-700 hover:text-purple-600">Features</a>
      <a href="#packages" class="block py-2 text-sm font-medium text-slate-700 hover:text-purple-600">Pricing</a>
      <a href="#faq" class="block py-2 text-sm font-medium text-slate-700 hover:text-purple-600">FAQ</a>
      <a href="#how-it-works" class="block py-2 text-sm font-medium text-slate-700 hover:text-purple-600">About</a>
      <a href="#contact" class="block py-2 text-sm font-medium text-slate-700 hover:text-purple-600">Contact</a>
      <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
        <a href="{{ route('login') }}" class="w-full py-2.5 text-sm font-semibold text-slate-800 border border-purple-300 rounded-full inline-flex items-center justify-center gap-1.5">
          Login <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
        <a href="#packages" class="w-full py-2.5 text-sm font-semibold text-center text-white bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full inline-flex items-center justify-center gap-1.5">
          Get Started Free <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section id="top" class="relative overflow-hidden bg-slate-950 text-white">
    <img src="{{ asset('assets/images/banner.png') }}" alt="Digital Edu Pay Banner" class="absolute inset-0 w-full h-full object-cover object-center" />
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/80 to-slate-950/20"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
      <div class="max-w-2xl space-y-5">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-xs text-slate-100 text-xs font-medium">
          <i data-lucide="star" class="w-3.5 h-3.5 text-amber-400 fill-amber-400"></i>
          Bangladesh's Trusted School Payment Solution
        </div>

        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.1]">
          Digital Edu <span class="text-purple-400">Pay</span>
        </h1>

        <h2 class="font-display text-xl sm:text-2xl font-bold text-slate-100 leading-snug">
          Simplify School Fee Collection &amp; Accounts Management
        </h2>

        <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-xl">
          A modern Laravel-based Multi-Tenant SaaS platform for schools, colleges and educational institutions in Bangladesh.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 pt-1 text-sm text-slate-200">
          <div class="flex items-center gap-2.5">
            <span class="w-5 h-5 rounded-full bg-purple-600/30 text-purple-300 flex items-center justify-center shrink-0">
              <i data-lucide="check" class="w-3.5 h-3.5"></i>
            </span>
            <span>Online Fee Payment</span>
          </div>
          <div class="flex items-center gap-2.5">
            <span class="w-5 h-5 rounded-full bg-purple-600/30 text-purple-300 flex items-center justify-center shrink-0">
              <i data-lucide="check" class="w-3.5 h-3.5"></i>
            </span>
            <span>Payment Gateway Integration</span>
          </div>
          <div class="flex items-center gap-2.5">
            <span class="w-5 h-5 rounded-full bg-purple-600/30 text-purple-300 flex items-center justify-center shrink-0">
              <i data-lucide="check" class="w-3.5 h-3.5"></i>
            </span>
            <span>Income-Expense Management</span>
          </div>
          <div class="flex items-center gap-2.5">
            <span class="w-5 h-5 rounded-full bg-purple-600/30 text-purple-300 flex items-center justify-center shrink-0">
              <i data-lucide="check" class="w-3.5 h-3.5"></i>
            </span>
            <span>Instant SMS Notification</span>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-3.5 pt-2">
          <a href="#packages" class="px-6 py-3 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-full shadow-md transition inline-flex items-center gap-2">
            Get Started Free
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
          <a href="#portals" class="px-6 py-3 text-sm font-semibold text-white bg-white/10 hover:bg-white/20 border border-white/25 rounded-full backdrop-blur-xs transition inline-flex items-center gap-2">
            <i data-lucide="play-circle" class="w-4 h-4"></i>
            Watch Demo
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Trust & Payment Methods Strip -->
  <section class="border-y border-slate-200 bg-slate-50/70 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Supported Gateways -->
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs px-6 py-4">
        <div class="flex flex-wrap items-center justify-around gap-6 md:gap-4">
          <img src="{{ asset('assets/images/mfs/images-removebg-preview.png') }}" alt="Bangla QR" class="h-9 w-auto object-contain" />
          <span class="hidden md:block h-7 w-px bg-slate-200"></span>
          <img src="{{ asset('assets/images/mfs/bkash.svg') }}" alt="bKash" class="h-9 w-auto object-contain" />
          <span class="hidden md:block h-7 w-px bg-slate-200"></span>
          <img src="{{ asset('assets/images/mfs/nagad-1.svg') }}" alt="Nagad" class="h-9 w-auto object-contain" />
          <span class="hidden md:block h-7 w-px bg-slate-200"></span>
          <img src="{{ asset('assets/images/mfs/rocket-color-logo-mobile-banking-icon-free-png.webp') }}" alt="Rocket" class="h-9 w-auto object-contain" />
          <span class="hidden md:block h-7 w-px bg-slate-200"></span>
          <img src="{{ asset('assets/images/mfs/visa-10.svg') }}" alt="VISA" class="h-7 w-auto object-contain" />
          <span class="hidden md:block h-7 w-px bg-slate-200"></span>
          <img src="{{ asset('assets/images/mfs/mastercard-modern-design-.svg') }}" alt="Mastercard" class="h-9 w-auto object-contain" />
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works -->
  <section id="how-it-works" class="py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-bold uppercase tracking-widest text-purple-600">Simple Onboarding</span>
        <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mt-2">How Digital Edu Pay Works</h2>
        <p class="text-slate-600 text-sm sm:text-base mt-2">Get your school's payment &amp; accounts portal live in minutes—no complex software installation required.</p>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="relative p-6 rounded-2xl border border-slate-200 bg-white hover:border-purple-300 transition">
          <div class="w-10 h-10 rounded-xl bg-purple-600 text-white font-display font-bold flex items-center justify-center mb-4">1</div>
          <h3 class="font-display font-bold text-lg text-slate-900">Pick Your Package</h3>
          <p class="text-sm text-slate-600 mt-2 leading-relaxed">Select a monthly plan based on your student count. Pay securely via DigiPay.</p>
        </div>
        <div class="relative p-6 rounded-2xl border border-slate-200 bg-white hover:border-purple-300 transition">
          <div class="w-10 h-10 rounded-xl bg-purple-600 text-white font-display font-bold flex items-center justify-center mb-4">2</div>
          <h3 class="font-display font-bold text-lg text-slate-900">API &amp; Fee Setup</h3>
          <p class="text-sm text-slate-600 mt-2 leading-relaxed">Your dedicated DigiPay &amp; MyBD SMS APIs are linked. Configure classes, sections, and monthly fees.</p>
        </div>
        <div class="relative p-6 rounded-2xl border border-slate-200 bg-white hover:border-purple-300 transition">
          <div class="w-10 h-10 rounded-xl bg-purple-600 text-white font-display font-bold flex items-center justify-center mb-4">3</div>
          <h3 class="font-display font-bold text-lg text-slate-900">Share Payment Link</h3>
          <p class="text-sm text-slate-600 mt-2 leading-relaxed">Share your school's unique payment link or invite parents to register on the Parent Portal.</p>
        </div>
        <div class="relative p-6 rounded-2xl border border-slate-200 bg-white hover:border-purple-300 transition">
          <div class="w-10 h-10 rounded-xl bg-purple-600 text-white font-display font-bold flex items-center justify-center mb-4">4</div>
          <h3 class="font-display font-bold text-lg text-slate-900">Collect &amp; Track</h3>
          <p class="text-sm text-slate-600 mt-2 leading-relaxed">Track Paid/Unpaid status, record offline cash, manage expenses, and export monthly reports.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Features -->
  <section id="features" class="py-16 lg:py-20 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-12 space-y-3">
        <span class="inline-block px-4 py-1 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-xs font-bold tracking-wide shadow-xs">
          Powerful Features
        </span>
        <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900">
          Everything You Need in One Platform
        </h2>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
          Digital Edu Pay brings modern fintech solutions to educational institutions, making fee collection and accounts management simple, secure and efficient.
        </p>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-4">
            <i data-lucide="zap" class="w-6 h-6"></i>
          </div>
          <h3 class="font-display font-bold text-lg text-slate-900">Online Fee Collection</h3>
          <p class="text-sm text-slate-600 mt-1.5">Accept payments via multiple methods</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-4">
            <i data-lucide="shield-check" class="w-6 h-6"></i>
          </div>
          <h3 class="font-display font-bold text-lg text-slate-900">Secure &amp; Reliable</h3>
          <p class="text-sm text-slate-600 mt-1.5">Bank-grade security &amp; data protection</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center mx-auto mb-4">
            <i data-lucide="bell" class="w-6 h-6"></i>
          </div>
          <h3 class="font-display font-bold text-lg text-slate-900">Instant SMS Notification</h3>
          <p class="text-sm text-slate-600 mt-1.5">Auto confirm &amp; remind parents</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4">
            <i data-lucide="bar-chart-3" class="w-6 h-6"></i>
          </div>
          <h3 class="font-display font-bold text-lg text-slate-900">Detailed Reports</h3>
          <p class="text-sm text-slate-600 mt-1.5">Income, expense &amp; payment reports</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-4">
            <i data-lucide="link-2" class="w-6 h-6"></i>
          </div>
          <h3 class="font-display font-bold text-lg text-slate-900">Unique Payment Link</h3>
          <p class="text-sm text-slate-600 mt-1.5">Share link for direct fee payment</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-4">
            <i data-lucide="wallet" class="w-6 h-6"></i>
          </div>
          <h3 class="font-display font-bold text-lg text-slate-900">Expense Management</h3>
          <p class="text-sm text-slate-600 mt-1.5">Track all school expenses</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Our Impact -->
  <section class="py-14 lg:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-xl mx-auto mb-10">
        <span class="inline-block px-4 py-1 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-xs font-bold tracking-wide">
          Our Impact
        </span>
        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">
          Trusted by Institutions Nationwide
        </h2>
      </div>

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-slate-50/70 p-6 rounded-2xl border border-slate-200/80 text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="school" class="w-6 h-6"></i>
          </div>
          <p class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900">100+</p>
          <p class="text-sm font-medium text-slate-600 mt-1">Happy Schools</p>
        </div>

        <div class="bg-slate-50/70 p-6 rounded-2xl border border-slate-200/80 text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="users" class="w-6 h-6"></i>
          </div>
          <p class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900">50,000+</p>
          <p class="text-sm font-medium text-slate-600 mt-1">Students &amp; Parents</p>
        </div>

        <div class="bg-slate-50/70 p-6 rounded-2xl border border-slate-200/80 text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="shield-check" class="w-6 h-6"></i>
          </div>
          <p class="font-display text-2xl sm:text-3xl font-extrabold text-purple-600">99.9%</p>
          <p class="text-sm font-medium text-slate-600 mt-1">Secure &amp; Reliable</p>
        </div>

        <div class="bg-slate-50/70 p-6 rounded-2xl border border-slate-200/80 text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="badge-check" class="w-6 h-6"></i>
          </div>
          <p class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900">1M+</p>
          <p class="text-sm font-medium text-slate-600 mt-1">Transactions Processed</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Built for Every Educational Institution (Edufy-inspired) -->
  <section class="py-14 lg:py-16 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
        <span class="inline-block px-4 py-1 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-xs font-bold tracking-wide">
          Who It's For
        </span>
        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900">
          Built for Every Educational Institution in Bangladesh
        </h2>
        <p class="text-sm sm:text-base text-slate-600">
          Whether you manage 100 or 5,000+ students, our cloud-based fee &amp; accounts platform adapts to your institution's workflow.
        </p>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="building-2" class="w-6 h-6"></i>
          </div>
          <h3 class="font-display font-bold text-base text-slate-900">Schools</h3>
          <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Class &amp; section-wise monthly tuition, exam fees, and instant parent SMS receipts.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="book-open" class="w-6 h-6"></i>
          </div>
          <h3 class="font-display font-bold text-base text-slate-900">Colleges</h3>
          <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Streamlined admission fees, department-wise ledgers, and automated due reminders.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="sparkles" class="w-6 h-6"></i>
          </div>
          <h3 class="font-display font-bold text-base text-slate-900">Kindergartens</h3>
          <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Simple Bangla QR &amp; MFS fee collection for busy parents with zero paperwork.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center hover:shadow-md transition">
          <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="landmark" class="w-6 h-6"></i>
          </div>
          <h3 class="font-display font-bold text-base text-slate-900">Madrasas</h3>
          <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Transparent income-expense tracking, offline cash entry, and monthly audit reports.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Dynamic Pricing & Packages (Edufy-style Student Range Selector) -->
  <section id="packages" class="py-16 lg:py-20 bg-slate-50 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-bold uppercase tracking-widest text-purple-600">Transparent SaaS Pricing</span>
        <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mt-2">Choose Your School Package</h2>
        <p class="text-slate-600 text-sm sm:text-base mt-2">Select your student range inside any plan to see exact monthly billing.</p>
      </div>

      <div id="pricingGrid" class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
        <!-- Rendered dynamically via JS -->
      </div>

      <!-- Mandatory VAT & Add-on Notes -->
      <div class="mt-8 bg-white border border-slate-200 rounded-xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs sm:text-sm text-slate-600">
        <div class="space-y-1">
          <p class="font-semibold text-slate-800">* 5% VAT will be applicable on all fees and charges</p>
          <p>* Each Add-on has a charge</p>
        </div>
        <span class="text-xs font-medium text-purple-700 bg-purple-50 px-3 py-1.5 rounded-lg self-start sm:self-center">
          Billed Monthly via DigiPay
        </span>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
          <span class="inline-block px-4 py-1 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-xs font-bold tracking-wide">Trusted Feedback</span>
          <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">What Schools &amp; Parents Say</h2>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" id="prevTestimonial" aria-label="Previous" class="w-10 h-10 rounded-full border border-purple-200 bg-white hover:bg-purple-50 text-slate-700 hover:text-purple-600 flex items-center justify-center transition shadow-xs">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
          </button>
          <button type="button" id="nextTestimonial" aria-label="Next" class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white flex items-center justify-center transition shadow-xs">
            <i data-lucide="chevron-right" class="w-5 h-5"></i>
          </button>
        </div>
      </div>

      <div class="overflow-hidden cursor-grab active:cursor-grabbing select-none" id="testimonialCarousel">
        <div id="testimonialTrack" class="flex gap-6 transition-transform duration-500 ease-out">
          <!-- Card 1 -->
          <div class="w-full md:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] shrink-0 p-6 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-4">
            <div class="flex text-amber-400 gap-0.5">
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
            </div>
            <p class="text-sm text-slate-700 leading-relaxed">"Digital Edu Pay streamlined our entire fee collection. Recording offline cash alongside bKash payments saves hours every week."</p>
            <div class="flex items-center gap-3 pt-1">
              <img src="https://i.pravatar.cc/100?img=47" alt="Fatima Begum" class="w-11 h-11 rounded-full object-cover border-2 border-purple-200" />
              <div>
                <p class="font-semibold text-sm text-slate-900">Fatima Begum</p>
                <p class="text-xs text-slate-500">School Admin, Dhaka</p>
              </div>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="w-full md:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] shrink-0 p-6 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-4">
            <div class="flex text-amber-400 gap-0.5">
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
            </div>
            <p class="text-sm text-slate-700 leading-relaxed">"Paying my child's tuition from home takes less than a minute, and I immediately receive an SMS confirmation receipt."</p>
            <div class="flex items-center gap-3 pt-1">
              <img src="https://i.pravatar.cc/100?img=12" alt="Rahim Uddin" class="w-11 h-11 rounded-full object-cover border-2 border-purple-200" />
              <div>
                <p class="font-semibold text-sm text-slate-900">Rahim Uddin</p>
                <p class="text-xs text-slate-500">Parent, Chattogram</p>
              </div>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="w-full md:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] shrink-0 p-6 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-4">
            <div class="flex text-amber-400 gap-0.5">
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
            </div>
            <p class="text-sm text-slate-700 leading-relaxed">"Having both income reports and expenditure categories in one place keeps our monthly accounts crystal clear."</p>
            <div class="flex items-center gap-3 pt-1">
              <img src="https://i.pravatar.cc/100?img=33" alt="Karim Ahmed" class="w-11 h-11 rounded-full object-cover border-2 border-purple-200" />
              <div>
                <p class="font-semibold text-sm text-slate-900">Karim Ahmed</p>
                <p class="text-xs text-slate-500">Principal, Rajshahi</p>
              </div>
            </div>
          </div>

          <!-- Card 4 -->
          <div class="w-full md:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] shrink-0 p-6 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-4">
            <div class="flex text-amber-400 gap-0.5">
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
              <i data-lucide="star" class="w-4 h-4 fill-current"></i>
            </div>
            <p class="text-sm text-slate-700 leading-relaxed">"The unique payment link makes it effortless for parents to pay fees via Bangla QR or Nagad without any login hassle."</p>
            <div class="flex items-center gap-3 pt-1">
              <img src="https://i.pravatar.cc/100?img=25" alt="Nusrat Sultana" class="w-11 h-11 rounded-full object-cover border-2 border-purple-200" />
              <div>
                <p class="font-semibold text-sm text-slate-900">Nusrat Sultana</p>
                <p class="text-xs text-slate-500">Accountant, Sylhet</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      (function () {
        const track = document.getElementById('testimonialTrack');
        const prevBtn = document.getElementById('prevTestimonial');
        const nextBtn = document.getElementById('nextTestimonial');
        const carousel = document.getElementById('testimonialCarousel');
        if (!track || !prevBtn || !nextBtn) return;

        let index = 0;
        function getVisibleCount() {
          if (window.innerWidth >= 1024) return 3;
          if (window.innerWidth >= 768) return 2;
          return 1;
        }
        function updateCarousel() {
          const cards = track.children;
          if (!cards.length) return;
          const maxIndex = Math.max(0, cards.length - getVisibleCount());
          if (index > maxIndex) index = 0;
          if (index < 0) index = maxIndex;
          const cardWidth = cards[0].getBoundingClientRect().width + 24;
          track.style.transform = `translateX(-${index * cardWidth}px)`;
        }
        nextBtn.addEventListener('click', () => { index++; updateCarousel(); });
        prevBtn.addEventListener('click', () => { index--; updateCarousel(); });
        window.addEventListener('resize', updateCarousel);

        let autoTimer = setInterval(() => { index++; updateCarousel(); }, 4000);
        carousel.addEventListener('mouseenter', () => clearInterval(autoTimer));
        carousel.addEventListener('mouseleave', () => {
          autoTimer = setInterval(() => { index++; updateCarousel(); }, 4000);
        });

        // Touch & Mouse Drag Support
        let startX = 0;
        let isDragging = false;

        carousel.addEventListener('touchstart', (e) => {
          startX = e.touches[0].clientX;
          isDragging = true;
          clearInterval(autoTimer);
        }, { passive: true });

        carousel.addEventListener('touchend', (e) => {
          if (!isDragging) return;
          const diff = startX - e.changedTouches[0].clientX;
          if (Math.abs(diff) > 40) {
            index += diff > 0 ? 1 : -1;
            updateCarousel();
          }
          isDragging = false;
        });

        carousel.addEventListener('mousedown', (e) => {
          startX = e.clientX;
          isDragging = true;
          clearInterval(autoTimer);
        });

        window.addEventListener('mouseup', (e) => {
          if (!isDragging) return;
          const diff = startX - e.clientX;
          if (Math.abs(diff) > 40) {
            index += diff > 0 ? 1 : -1;
            updateCarousel();
          }
          isDragging = false;
        });
      })();
    </script>
  </section>

  <!-- FAQ Section -->
  <section id="faq" class="py-16 bg-slate-50 border-t border-slate-200">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-10">
        <span class="text-xs font-bold uppercase tracking-widest text-purple-600">Questions &amp; Answers</span>
        <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mt-2">Frequently Asked Questions</h2>
      </div>

      <div class="space-y-3" id="faqList">
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
          <button type="button" class="faq-btn w-full px-5 py-4 text-left flex items-center justify-between font-semibold text-sm sm:text-base text-slate-900">
            <span>Do we need our own payment gateway or SMS API?</span>
            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform"></i>
          </button>
          <div class="faq-body hidden px-5 pb-4 text-sm text-slate-600 leading-relaxed">
            No. Once your school registers, our Super Admin team configures dedicated DigiPay Live API credentials and MyBD SMS gateway access directly for your school panel.
          </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
          <button type="button" class="faq-btn w-full px-5 py-4 text-left flex items-center justify-between font-semibold text-sm sm:text-base text-slate-900">
            <span>What if a parent pays in cash at the school office?</span>
            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform"></i>
          </button>
          <div class="faq-body hidden px-5 pb-4 text-sm text-slate-600 leading-relaxed">
            Your School Admin can mark any student's fee as "Paid (Offline)" from the dashboard so your monthly collection reports and Paid/Unpaid lists stay 100% accurate.
          </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
          <button type="button" class="faq-btn w-full px-5 py-4 text-left flex items-center justify-between font-semibold text-sm sm:text-base text-slate-900">
            <span>Can students pay without logging into a dashboard?</span>
            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform"></i>
          </button>
          <div class="faq-body hidden px-5 pb-4 text-sm text-slate-600 leading-relaxed">
            Yes. Each school receives a unique payment link that can be shared via SMS. Students or parents simply select Class, Section, Month, and Student ID to complete payment.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Final CTA Banner -->
  <section class="py-14 bg-slate-900 text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
      <h2 class="font-display text-2xl sm:text-3xl font-bold">Ready to Modernize Your School's Fee Collection?</h2>
      <p class="text-slate-300 text-sm sm:text-base max-w-xl mx-auto">Join institutions simplifying monthly tuition tracking, SMS reminders, and expense ledgers.</p>
      <div class="flex flex-wrap justify-center gap-3.5 pt-2">
        <a href="#packages" class="px-6 py-3 text-sm font-semibold bg-purple-600 hover:bg-purple-500 text-white rounded-xl transition">Choose Package</a>
        <button type="button" onclick="openModal('registerModal')" class="px-6 py-3 text-sm font-semibold bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-xl transition">Create Parent Account</button>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer id="contact" class="bg-slate-950 text-slate-400 py-12 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
      <div class="space-y-3">
        <a href="#top" class="inline-block bg-white px-3 py-1.5 rounded-xl">
          <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-9 w-auto object-contain" />
        </a>
        <p class="text-xs leading-relaxed">Transforming school fee management with secure, efficient, and user-friendly digital payment and accounts solutions.</p>
      </div>

      <div>
        <h4 class="text-white font-semibold mb-3">Quick Links</h4>
        <ul class="space-y-2 text-xs">
          <li><button type="button" onclick="openModal('loginModal', 'parent')" class="hover:text-purple-400">Parent Login</button></li>
          <li><button type="button" onclick="openModal('registerModal')" class="hover:text-purple-400">Parent Register</button></li>
          <li><button type="button" onclick="openModal('loginModal', 'school')" class="hover:text-purple-400">School Admin Login</button></li>
          <li><a href="#packages" class="hover:text-purple-400">View Packages</a></li>
        </ul>
      </div>

      <div>
        <h4 class="text-white font-semibold mb-3">Platform</h4>
        <ul class="space-y-2 text-xs">
          <li><a href="#how-it-works" class="hover:text-purple-400">How It Works</a></li>
          <li><a href="#features" class="hover:text-purple-400">Core Features</a></li>
          <li><a href="#portals" class="hover:text-purple-400">Portal Preview</a></li>
          <li><a href="#faq" class="hover:text-purple-400">FAQ</a></li>
        </ul>
      </div>

      <div>
        <h4 class="text-white font-semibold mb-3">Contact Us</h4>
        <ul class="space-y-2 text-xs">
          <li class="flex items-center gap-2"><i data-lucide="mail" class="w-3.5 h-3.5 text-purple-500"></i> info@digitaledupay.com</li>
          <li class="flex items-center gap-2"><i data-lucide="phone" class="w-3.5 h-3.5 text-purple-500"></i> +88 09649-00123</li>
          <li class="flex items-start gap-2"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-purple-500 shrink-0 mt-0.5"></i> Wakil Tower (8th Floor), Ta-131, Gulshan-Badda Link Road, Dhaka-1212.</li>
        </ul>
      </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 pt-6 border-t border-slate-800/80 text-xs text-center text-slate-500">
      &copy; 2026 Digital Edu Pay. All rights reserved.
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
      <div class="grid grid-cols-2 gap-2 bg-slate-100 p-1 rounded-lg text-xs font-semibold">
        <button type="button" id="loginTabParent" onclick="setLoginRole('parent')" class="py-2 rounded-md bg-white text-slate-900 shadow-xs">Parent / Student</button>
        <button type="button" id="loginTabSchool" onclick="setLoginRole('school')" class="py-2 rounded-md text-slate-600">School Admin</button>
      </div>
      <form id="loginForm" class="space-y-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Email or Phone</label>
          <input type="text" required placeholder="admin@school.edu.bd" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
          <input type="password" required placeholder="••••••••" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" />
        </div>
        <button type="submit" class="w-full py-2.5 text-sm font-semibold text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition">Sign In</button>
      </form>
    </div>
  </div>

  <!-- Parent Registration Modal -->
  <div id="registerModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="font-display font-bold text-lg text-slate-900">Parent Registration</h3>
          <p class="text-xs text-slate-500">Select your institution to create a parent account.</p>
        </div>
        <button type="button" onclick="closeModal('registerModal')" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="registerForm" class="space-y-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Select School</label>
          <select required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            <option value="">Choose a school...</option>
            <option value="abc">ABC High School</option>
            <option value="model">Dhaka Model College</option>
            <option value="green">Greenfield Academy</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Parent Full Name</label>
          <input type="text" required placeholder="Enter full name" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Phone Number</label>
            <input type="tel" required placeholder="017XXXXXXXX" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
            <input type="email" required placeholder="parent@mail.com" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" />
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
          <input type="password" required placeholder="Create password" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" />
        </div>
        <button type="submit" class="w-full py-2.5 text-sm font-semibold text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition">Create Account</button>
      </form>
    </div>
  </div>

  <!-- Package Order Modal -->
  <div id="orderModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="font-display font-bold text-lg text-slate-900">School Onboarding</h3>
          <p class="text-xs text-purple-700 font-semibold" id="orderSummaryText"></p>
        </div>
        <button type="button" onclick="closeModal('orderModal')" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="orderForm" class="space-y-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Institution Name</label>
          <input type="text" required placeholder="e.g. Ideal School & College" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Admin Email</label>
          <input type="email" required placeholder="principal@school.edu.bd" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Contact Phone</label>
          <input type="tel" required placeholder="018XXXXXXXX" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" />
        </div>
        <button type="submit" class="w-full py-2.5 text-sm font-semibold text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition">Proceed to DigiPay Checkout</button>
      </form>
    </div>
  </div>

  <!-- Toast Notification -->
  <div id="toast" class="hidden fixed bottom-5 right-5 z-50 bg-slate-900 text-white text-sm px-4 py-3 rounded-xl shadow-lg border border-slate-700 flex items-center gap-2.5">
    <i data-lucide="check-circle-2" class="w-4 h-4 text-purple-400 shrink-0"></i>
    <span id="toastMsg">Done</span>
  </div>

  <script>
    // Initialize icons
    lucide.createIcons();

    // Mobile menu
    document.getElementById('mobileMenuBtn').addEventListener('click', () => {
      document.getElementById('mobileMenu').classList.toggle('hidden');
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

    // Dynamic Pricing Data (Edufy-style student ranges)
    const plans = [
      {
        key: 'basic',
        name: 'Basic Plan',
        setup: '2,000 BDT',
        popular: false,
        selectedIdx: 0,
        ranges: [
          { label: '0–300 Students', price: 2000 },
          { label: '301–500 Students', price: 3000 },
          { label: '501–1000 Students', price: 4500 },
          { label: '1001–1500 Students', price: 6000 },
          { label: '1501–2000 Students', price: 7000 }
        ],
        features: ['DigiPay Gateway', 'MyBD SMS Integration', 'Unique Payment Link', 'Notice Board']
      },
      {
        key: 'standard',
        name: 'Standard Plan',
        setup: '3,000 BDT',
        popular: true,
        selectedIdx: 0,
        ranges: [
          { label: '0–300 Students', price: 2500 },
          { label: '301–500 Students', price: 3500 },
          { label: '501–1000 Students', price: 5000 },
          { label: '1001–1500 Students', price: 6500 },
          { label: '1501–2000 Students', price: 8000 }
        ],
        features: ['Everything in Basic', 'Expenditure & Ledger', 'Parent & Student Portal', 'Email Reminders']
      },
      {
        key: 'pro',
        name: 'Pro Plan',
        setup: '5,000 BDT',
        popular: false,
        selectedIdx: 0,
        ranges: [
          { label: '0–300 Students', price: 4000 },
          { label: '301–500 Students', price: 5000 },
          { label: '501–1000 Students', price: 7000 },
          { label: '1001–1500 Students', price: 9000 },
          { label: '1501–2000 Students', price: 11000 }
        ],
        features: ['Everything in Standard', 'Advanced Analytics', 'Custom School Mini-Site', 'Priority Support']
      }
    ];

    function renderPricing() {
      const grid = document.getElementById('pricingGrid');
      const cardsHtml = plans.map((plan, pIdx) => {
        const current = plan.ranges[plan.selectedIdx];
        return `
          <div class="flex flex-col bg-white rounded-2xl border ${plan.popular ? 'border-purple-500 ring-2 ring-purple-500/20' : 'border-slate-200'} p-6 shadow-xs relative">
            ${plan.popular ? '<span class="absolute -top-3 right-5 px-3 py-0.5 bg-purple-600 text-white text-[11px] font-bold uppercase tracking-wider rounded-full">Popular</span>' : ''}
            <div>
              <h3 class="font-display font-bold text-lg text-slate-900">${plan.name}</h3>
              <div class="mt-3 flex items-baseline gap-1">
                <span class="font-display font-extrabold text-3xl text-slate-900" id="price-${plan.key}">${current.price.toLocaleString()} BDT</span>
                <span class="text-xs font-semibold text-slate-500">/MONTH</span>
              </div>
              <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-medium text-purple-700 bg-purple-50 px-2.5 py-1 rounded-md">
                One Time Charge: ${plan.setup}
              </p>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 space-y-2 flex-1">
              <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Select Student Range</p>
              ${plan.ranges.map((r, rIdx) => `
                <label class="flex items-center justify-between px-3 py-2 rounded-lg border text-xs cursor-pointer transition ${rIdx === plan.selectedIdx ? 'border-purple-500 bg-purple-50/70 text-purple-900 font-semibold' : 'border-slate-200 hover:bg-slate-50 text-slate-700'}">
                  <span class="flex items-center gap-2">
                    <input type="radio" name="range-${plan.key}" ${rIdx === plan.selectedIdx ? 'checked' : ''} onchange="selectRange(${pIdx}, ${rIdx})" class="accent-purple-600" />
                    ${r.label}
                  </span>
                  <span>৳${r.price.toLocaleString()}</span>
                </label>
              `).join('')}

              <ul class="pt-3 space-y-1.5 text-xs text-slate-600">
                ${plan.features.map(f => `<li class="flex items-center gap-2"><span class="text-purple-600 font-bold">✓</span> ${f}</li>`).join('')}
              </ul>
            </div>

            <button type="button" onclick="openOrderModal(${pIdx})" class="mt-6 w-full py-2.5 text-sm font-semibold rounded-xl transition ${plan.popular ? 'bg-purple-600 hover:bg-purple-700 text-white' : 'bg-slate-900 hover:bg-purple-600 text-white'}">
              Order Now
            </button>
          </div>
        `;
      }).join('');

      const customCard = `
        <div class="flex flex-col bg-slate-900 text-white rounded-2xl border border-slate-800 p-6 shadow-xs justify-between">
          <div>
            <span class="text-xs font-semibold text-purple-400 uppercase tracking-wider">Enterprise</span>
            <h3 class="font-display font-bold text-2xl mt-1">Custom Plan</h3>
            <p class="text-xs text-slate-400 mt-1">Unlimited Students &amp; Branches</p>
            <p class="mt-3 inline-block text-xs font-medium text-slate-300 bg-slate-800 px-2.5 py-1 rounded-md">
              One Time Charge: Custom
            </p>
            <ul class="mt-6 space-y-2.5 text-xs text-slate-300">
              <li class="flex items-center gap-2"><span class="text-purple-400 font-bold">✓</span> Everything from Pro Plan</li>
              <li class="flex items-center gap-2"><span class="text-purple-400 font-bold">✓</span> Multi-Campus Consolidation</li>
              <li class="flex items-center gap-2"><span class="text-purple-400 font-bold">✓</span> Custom Domain School Portal</li>
              <li class="flex items-center gap-2"><span class="text-purple-400 font-bold">✓</span> Dedicated Account Manager</li>
              <li class="flex items-center gap-2"><span class="text-purple-400 font-bold">✓</span> 1 Copy White-Label Option</li>
            </ul>
          </div>
          <button type="button" onclick="openCustomQuote()" class="mt-6 w-full py-2.5 text-sm font-semibold rounded-xl bg-purple-600 hover:bg-purple-500 text-white transition">
            Request a Quote
          </button>
        </div>
      `;

      grid.innerHTML = cardsHtml + customCard;
    }

    function selectRange(pIdx, rIdx) {
      plans[pIdx].selectedIdx = rIdx;
      renderPricing();
    }

    function openOrderModal(pIdx) {
      const plan = plans[pIdx];
      const range = plan.ranges[plan.selectedIdx];
      document.getElementById('orderSummaryText').textContent = `${plan.name} • ${range.label} • ${range.price.toLocaleString()} BDT/mo (+5% VAT)`;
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
