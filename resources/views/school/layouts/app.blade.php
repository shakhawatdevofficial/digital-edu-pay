<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'School Panel') — {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}</title>
  <link rel="icon" href="{{ asset($generalSetting?->favicon ?: 'assets/images/favicon.jfif') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <style>
    :root {
      --sc-primary: #6366f1;
      --sc-primary-deep: #4f46e5;
      --sc-ink: #171717;
      --sc-ink-mute: #707070;
      --sc-canvas: #ffffff;
      --sc-canvas-soft: #fafafa;
      --sc-hairline: #dfdfdf;
      --sc-hairline-cool: #ededed;
    }
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: var(--sc-canvas-soft);
      color: var(--sc-ink);
    }
    .font-mono-code {
      font-family: ui-monospace, Menlo, Monaco, Consolas, 'Liberation Mono', monospace;
    }
    .sidebar-scroll::-webkit-scrollbar {
      width: 5px;
    }
    .sidebar-scroll::-webkit-scrollbar-track {
      background: transparent;
    }
    .sidebar-scroll::-webkit-scrollbar-thumb {
      background: #dfdfdf;
      border-radius: 9999px;
    }
    .sidebar-scroll::-webkit-scrollbar-thumb:hover {
      background: #6366f1;
    }
    .sidebar-scroll {
      scrollbar-width: thin;
      scrollbar-color: #dfdfdf transparent;
    }
  </style>
</head>
<body class="antialiased">
  <div class="min-h-screen flex">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" class="hidden fixed inset-0 z-40 bg-black/30 lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-[#ededed] flex flex-col transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen shrink-0 transition-transform duration-200">
      <!-- Brand -->
      <div class="h-14 px-4 border-b border-[#ededed] flex items-center justify-between">
        <a href="{{ route('school.dashboard') }}" class="flex items-center gap-2.5">
          <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-8 w-auto object-contain" />
        </a>
        <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-indigo-50 border border-indigo-200 text-indigo-700">
          School
        </span>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 py-4 space-y-6 text-sm">
        <!-- Group 1 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Overview</p>
          <div class="space-y-0.5">
            <a href="{{ route('school.dashboard') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.dashboard') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="layout-dashboard" class="w-4 h-4 {{ request()->routeIs('school.dashboard') ? 'text-indigo-600' : '' }}"></i>
              <span>Dashboard</span>
            </a>
            <a href="{{ route('school.institution') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.institution*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="building-2" class="w-4 h-4 {{ request()->routeIs('school.institution*') ? 'text-indigo-600' : '' }}"></i>
              <span>My Institution</span>
            </a>
            <a href="{{ route('school.classes.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.classes*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="book-open" class="w-4 h-4 {{ request()->routeIs('school.classes*') ? 'text-indigo-600' : '' }}"></i>
              <span>My Classes</span>
            </a>
            <a href="{{ route('school.student-groups.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.student-groups*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="users" class="w-4 h-4 {{ request()->routeIs('school.student-groups*') ? 'text-indigo-600' : '' }}"></i>
              <span>Student Group</span>
            </a>
            <a href="{{ route('school.parents.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.parents*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="user-check" class="w-4 h-4 {{ request()->routeIs('school.parents*') ? 'text-indigo-600' : '' }}"></i>
              <span>Parents</span>
            </a>
            <a href="{{ route('school.students.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.students*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="graduation-cap" class="w-4 h-4 {{ request()->routeIs('school.students*') ? 'text-indigo-600' : '' }}"></i>
              <span>Students</span>
            </a>
          </div>
        </div>

        <!-- Group 2 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Billing &amp; Plans</p>
          <div class="space-y-0.5">
            <a href="{{ route('school.subscriptions') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.subscriptions') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="badge-check" class="w-4 h-4 {{ request()->routeIs('school.subscriptions') ? 'text-indigo-600' : '' }}"></i>
              <span>Subscription</span>
            </a>
            @php
              $hasActiveSub = \App\Models\Subscription::where('user_id', auth()->id())
                  ->where('status', 'active')
                  ->where('ends_at', '>', now())
                  ->exists();
            @endphp
            @unless($hasActiveSub)
              <a href="{{ route('school.pricing-plans') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.pricing-plans') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
                <i data-lucide="layers" class="w-4 h-4 {{ request()->routeIs('school.pricing-plans') ? 'text-indigo-600' : '' }}"></i>
                <span>Pricing Plan</span>
              </a>
            @endunless
            <a href="{{ route('school.payments') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.payments*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="credit-card" class="w-4 h-4 {{ request()->routeIs('school.payments*') ? 'text-indigo-600' : '' }}"></i>
              <span>Payments</span>
            </a>
          </div>
        </div>

        <!-- Settings -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Settings</p>
          <div class="space-y-0.5">
            <a href="{{ route('school.settings.email') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.settings.email*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="mail" class="w-4 h-4 {{ request()->routeIs('school.settings.email*') ? 'text-indigo-600' : '' }}"></i>
              <span>Email Settings</span>
            </a>
            <a href="{{ route('school.settings.sms') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.settings.sms*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="message-square" class="w-4 h-4 {{ request()->routeIs('school.settings.sms*') ? 'text-indigo-600' : '' }}"></i>
              <span>SMS Settings</span>
            </a>
            <a href="{{ route('school.settings.dgepay') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.settings.dgepay*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="wallet" class="w-4 h-4 {{ request()->routeIs('school.settings.dgepay*') ? 'text-indigo-600' : '' }}"></i>
              <span>DGEPay Settings</span>
            </a>
          </div>
        </div>

        <!-- Group 4 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Account</p>
          <div class="space-y-0.5">
            <a href="{{ route('school.profile') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.profile') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="user" class="w-4 h-4 {{ request()->routeIs('school.profile') ? 'text-indigo-600' : '' }}"></i>
              <span>Profile</span>
            </a>
            <a href="{{ route('school.password') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.password') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="key-round" class="w-4 h-4 {{ request()->routeIs('school.password') ? 'text-indigo-600' : '' }}"></i>
              <span>Change Password</span>
            </a>
          </div>
        </div>
      </nav>

      <!-- Sidebar Footer -->
      <div class="p-3 border-t border-[#ededed]">
        <a href="{{ route('homepage') }}" class="flex items-center gap-2 px-2.5 py-2 rounded-md text-xs font-medium text-[#707070] hover:text-[#171717] hover:bg-[#fafafa] transition">
          <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
          <span>View Public Homepage</span>
        </a>
      </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- Top Navbar -->
      <header class="h-14 bg-white border-b border-[#dfdfdf] px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30">
        <div class="flex items-center gap-3">
          <button type="button" id="sidebarToggle" class="lg:hidden p-1.5 rounded-md border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa]" aria-label="Toggle Sidebar">
            <i data-lucide="menu" class="w-4 h-4"></i>
          </button>
          <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('school.dashboard') }}" class="text-[#707070] hover:text-[#171717]">School</a>
            <span class="text-[#b2b2b2]">/</span>
            <span class="font-medium text-[#171717]">@yield('breadcrumb', 'Dashboard')</span>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <!-- Search -->
          <div class="hidden sm:flex items-center gap-2.5 px-3.5 py-2 rounded-md bg-[#fafafa] border border-[#dfdfdf] text-sm text-[#707070] w-72 md:w-80 lg:w-96">
            <i data-lucide="search" class="w-4 h-4 shrink-0"></i>
            <input type="text" placeholder="Search student or ID..." class="bg-transparent focus:outline-none text-[#171717] w-full placeholder:text-[#9a9a9a]" />
          </div>

          <!-- Notification Panel -->
          <div class="relative">
            <button type="button" id="notifBtn" class="relative p-2 rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#707070] hover:text-[#171717] transition" aria-label="Notifications">
              <i data-lucide="bell" class="w-4 h-4"></i>
              <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-indigo-600"></span>
            </button>

            <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white border border-[#dfdfdf] rounded-lg shadow-lg z-50 overflow-hidden">
              <div class="px-4 py-3 border-b border-[#ededed] flex items-center justify-between">
                <span class="text-xs font-medium text-[#171717]">Notifications</span>
                <button type="button" class="text-[11px] font-medium text-indigo-600 hover:underline">Mark all read</button>
              </div>
              <div class="divide-y divide-[#ededed] max-h-64 overflow-y-auto text-xs">
                <div class="px-4 py-3 hover:bg-[#fafafa] flex items-start gap-2.5">
                  <span class="w-2 h-2 rounded-full bg-indigo-600 mt-1.5 shrink-0"></span>
                  <div>
                    <p class="font-medium text-[#171717]">Fee Payment Received</p>
                    <p class="text-[#707070] mt-0.5">Student #1042 paid ৳1,500 via bKash.</p>
                    <p class="text-[10px] text-[#9a9a9a] mt-1">5 mins ago</p>
                  </div>
                </div>
                <div class="px-4 py-3 hover:bg-[#fafafa] flex items-start gap-2.5">
                  <span class="w-2 h-2 rounded-full bg-[#dfdfdf] mt-1.5 shrink-0"></span>
                  <div>
                    <p class="font-medium text-[#171717]">Monthly Due Reminder</p>
                    <p class="text-[#707070] mt-0.5">25 students have pending tuition fees.</p>
                    <p class="text-[10px] text-[#9a9a9a] mt-1">Today</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- User Dropdown -->
          <div class="relative pl-2 border-l border-[#ededed]">
            <button type="button" id="userMenuBtn" class="flex items-center gap-2 p-1 rounded-md hover:bg-[#fafafa] transition" aria-label="User Menu">
              @if (auth()->user()?->photo)
                <img src="{{ asset(auth()->user()->photo) }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover border border-[#dfdfdf]" />
              @else
                <div class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center text-xs font-medium">
                  <i data-lucide="user" class="w-4 h-4"></i>
                </div>
              @endif
              <div class="hidden sm:block text-left leading-tight">
                <p class="text-xs font-medium text-[#171717]">{{ auth()->user()->name ?? 'School Admin' }}</p>
                <p class="text-[11px] text-[#707070]">{{ auth()->user()->email ?? '' }}</p>
              </div>
              <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#707070] hidden sm:block"></i>
            </button>

            <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-52 bg-white border border-[#dfdfdf] rounded-lg shadow-lg z-50 py-1.5 text-xs">
              <div class="px-3.5 py-2 border-b border-[#ededed] sm:hidden">
                <p class="font-medium text-[#171717]">{{ auth()->user()->name ?? 'School Admin' }}</p>
                <p class="text-[11px] text-[#707070] truncate">{{ auth()->user()->email ?? '' }}</p>
              </div>
              <a href="{{ route('school.profile') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-[#171717] hover:bg-[#fafafa] transition">
                <i data-lucide="user" class="w-3.5 h-3.5 text-[#707070]"></i>
                <span>Profile</span>
              </a>
              <a href="{{ route('school.password') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-[#171717] hover:bg-[#fafafa] transition">
                <i data-lucide="key-round" class="w-3.5 h-3.5 text-[#707070]"></i>
                <span>Change Password</span>
              </a>
              <div class="my-1 border-t border-[#ededed]"></div>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2 text-[#171717] hover:bg-[#fafafa] transition text-left">
                  <i data-lucide="log-out" class="w-3.5 h-3.5 text-[#707070]"></i>
                  <span>Logout</span>
                </button>
              </form>
            </div>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
        @yield('content')
      </main>
    </div>
  </div>

  <script>
    lucide.createIcons();
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggle = document.getElementById('sidebarToggle');

    function toggleSidebar() {
      sidebar.classList.toggle('-translate-x-full');
      backdrop.classList.toggle('hidden');
    }

    toggle?.addEventListener('click', toggleSidebar);
    backdrop?.addEventListener('click', toggleSidebar);

    const sidebarNav = document.querySelector('#sidebar nav');
    if (sidebarNav) {
      const savedScroll = sessionStorage.getItem('schoolSidebarScroll');
      if (savedScroll !== null) {
        sidebarNav.scrollTop = parseInt(savedScroll, 10);
      }
      sidebarNav.addEventListener('scroll', () => {
        sessionStorage.setItem('schoolSidebarScroll', sidebarNav.scrollTop);
      }, { passive: true });
    }

    const notifBtn = document.getElementById('notifBtn');
    const notifDropdown = document.getElementById('notifDropdown');
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userMenuDropdown = document.getElementById('userMenuDropdown');

    notifBtn?.addEventListener('click', (e) => {
      e.stopPropagation();
      userMenuDropdown?.classList.add('hidden');
      notifDropdown?.classList.toggle('hidden');
    });

    userMenuBtn?.addEventListener('click', (e) => {
      e.stopPropagation();
      notifDropdown?.classList.add('hidden');
      userMenuDropdown?.classList.toggle('hidden');
    });

    document.addEventListener('click', () => {
      notifDropdown?.classList.add('hidden');
      userMenuDropdown?.classList.add('hidden');
    });

    // Global image preview
    document.addEventListener('change', (e) => {
      const input = e.target;
      if (!input.matches('input[type="file"][data-preview]')) return;
      const file = input.files && input.files[0];
      if (!file || !file.type.startsWith('image/')) return;
      const previewEl = document.querySelector(input.getAttribute('data-preview'));
      if (!previewEl) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        previewEl.src = ev.target.result;
        previewEl.classList.remove('hidden');
        const placeholder = input.getAttribute('data-placeholder');
        if (placeholder) document.querySelector(placeholder)?.classList.add('hidden');
      };
      reader.readAsDataURL(file);
    });

    // 11-digit numeric enforcement
    document.addEventListener('input', (e) => {
      const input = e.target;
      if (!input.matches('input[type="tel"], input[name="phone"]')) return;
      input.value = input.value.replace(/\D/g, '').slice(0, 11);
    });
  </script>
</body>
</html>
