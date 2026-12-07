<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Institute Panel') — {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}</title>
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
      <div class="h-16 px-4 border-b border-[#ededed] flex items-center justify-center">
        <a href="{{ route('school.dashboard') }}" class="flex items-center justify-center">
          <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-11 w-auto object-contain" />
        </a>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 py-4 space-y-6 text-sm">
        <!-- Group 1: Overview -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Overview</p>
          <div class="space-y-0.5">
            <a href="{{ route('school.dashboard') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.dashboard') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="layout-dashboard" class="w-4 h-4 {{ request()->routeIs('school.dashboard') ? 'text-emerald-600' : '' }}"></i>
              <span>Dashboard</span>
            </a>
            <a href="{{ route('school.reports.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.reports*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="bar-chart-3" class="w-4 h-4 {{ request()->routeIs('school.reports*') ? 'text-emerald-600' : '' }}"></i>
              <span>Reports</span>
            </a>
          </div>
        </div>

        <!-- Group 2: Academic & People -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Academic &amp; People</p>
          <div class="space-y-0.5">
            <a href="{{ route('school.institution') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.institution*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="building-2" class="w-4 h-4 {{ request()->routeIs('school.institution*') ? 'text-emerald-600' : '' }}"></i>
              <span>My Institution</span>
            </a>
            <a href="{{ route('school.classes.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.classes*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="book-open" class="w-4 h-4 {{ request()->routeIs('school.classes*') ? 'text-emerald-600' : '' }}"></i>
              <span>My Classes</span>
            </a>
            <a href="{{ route('school.student-groups.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.student-groups*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="users" class="w-4 h-4 {{ request()->routeIs('school.student-groups*') ? 'text-emerald-600' : '' }}"></i>
              <span>Student Group</span>
            </a>
            <a href="{{ route('school.parents.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.parents*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="user-check" class="w-4 h-4 {{ request()->routeIs('school.parents*') ? 'text-emerald-600' : '' }}"></i>
              <span>Parents</span>
            </a>
            <a href="{{ route('school.students.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.students*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="graduation-cap" class="w-4 h-4 {{ request()->routeIs('school.students*') ? 'text-emerald-600' : '' }}"></i>
              <span>Students</span>
            </a>
          </div>
        </div>

        <!-- Group 3: Fee & Payments -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Fee &amp; Payments</p>
          <div class="space-y-0.5">
            <a href="{{ route('school.fees.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.fees*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="receipt" class="w-4 h-4 {{ request()->routeIs('school.fees*') ? 'text-emerald-600' : '' }}"></i>
              <span>Fee Management</span>
            </a>
            <a href="{{ route('school.cash-collection.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.cash-collection*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="banknote" class="w-4 h-4 {{ request()->routeIs('school.cash-collection*') ? 'text-emerald-600' : '' }}"></i>
              <span>Cash Collection</span>
            </a>
            <a href="{{ route('school.fee-payments.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.fee-payments*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="credit-card" class="w-4 h-4 {{ request()->routeIs('school.fee-payments*') ? 'text-emerald-600' : '' }}"></i>
              <span>Payments</span>
            </a>
            <a href="{{ route('school.payment-link') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.payment-link') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="link" class="w-4 h-4 {{ request()->routeIs('school.payment-link') ? 'text-emerald-600' : '' }}"></i>
              <span>Payment Link</span>
            </a>
          </div>
        </div>

        <!-- Group 4: Communication -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Communication</p>
          <div class="space-y-0.5">
            <a href="{{ route('school.messages.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.messages*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="send" class="w-4 h-4 {{ request()->routeIs('school.messages*') ? 'text-emerald-600' : '' }}"></i>
              <span>Send Message</span>
            </a>
          </div>
        </div>

        <!-- Group 2 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Billing &amp; Plans</p>
          <div class="space-y-0.5">
            <a href="{{ route('school.subscriptions') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.subscriptions') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="badge-check" class="w-4 h-4 {{ request()->routeIs('school.subscriptions') ? 'text-emerald-600' : '' }}"></i>
              <span>Subscription</span>
            </a>
            @php
              $hasActiveSub = \App\Models\Subscription::where('user_id', auth()->id())
                  ->where('status', 'active')
                  ->where('ends_at', '>', now())
                  ->exists();
            @endphp
            @unless($hasActiveSub)
              <a href="{{ route('school.pricing-plans') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.pricing-plans') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
                <i data-lucide="layers" class="w-4 h-4 {{ request()->routeIs('school.pricing-plans') ? 'text-emerald-600' : '' }}"></i>
                <span>Pricing Plan</span>
              </a>
            @endunless
          </div>
        </div>

        <!-- Group 4 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Account</p>
          <div class="space-y-0.5">
            <a href="{{ route('school.profile') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.profile') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="user" class="w-4 h-4 {{ request()->routeIs('school.profile') ? 'text-emerald-600' : '' }}"></i>
              <span>Profile</span>
            </a>
            <a href="{{ route('school.tickets.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.tickets.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="life-buoy" class="w-4 h-4 {{ request()->routeIs('school.tickets.*') ? 'text-emerald-600' : '' }}"></i>
              <span>Support Tickets</span>
            </a>
            <a href="{{ route('school.password') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('school.password') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="key-round" class="w-4 h-4 {{ request()->routeIs('school.password') ? 'text-emerald-600' : '' }}"></i>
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
            <a href="{{ route('school.dashboard') }}" class="text-[#707070] hover:text-[#171717]">Institute</a>
            <span class="text-[#b2b2b2]">/</span>
            @php
              $defaultBreadcrumb = trim(str_replace(['- Institute Panel', '— Institute Panel', '- School Panel', '— School Panel'], '', \Illuminate\Support\Facades\View::yieldContent('title', 'Dashboard')));
            @endphp
            <span class="font-medium text-[#171717]">@yield('breadcrumb', $defaultBreadcrumb ?: 'Dashboard')</span>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <!-- Notification Panel -->
          @php
            $schoolNotifs = \App\Models\SchoolNotification::where('user_id', auth()->id())->latest()->take(3)->get();
            $schoolUnreadCount = \App\Models\SchoolNotification::where('user_id', auth()->id())->where('is_read', false)->count();
          @endphp
          <div class="relative">
            <button type="button" id="notifBtn" class="relative p-2 rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#707070] hover:text-[#171717] transition" aria-label="Notifications">
              <i data-lucide="bell" class="w-4 h-4"></i>
              @if($schoolUnreadCount > 0)
                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-emerald-600"></span>
              @endif
            </button>

            <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white border border-[#dfdfdf] rounded-lg shadow-lg z-50 overflow-hidden">
              <div class="px-4 py-3 border-b border-[#ededed] flex items-center justify-between">
                <span class="text-xs font-medium text-[#171717]">Notifications ({{ $schoolUnreadCount }})</span>
                @if($schoolUnreadCount > 0)
                  <form action="{{ route('school.notifications.read-all') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-[11px] font-medium text-emerald-600 hover:underline cursor-pointer">Mark all read</button>
                  </form>
                @endif
              </div>
              <div class="divide-y divide-[#ededed] max-h-64 overflow-y-auto text-xs">
                @forelse($schoolNotifs as $sNotif)
                  <a href="{{ route('school.notifications.read', $sNotif) }}" class="px-4 py-3 hover:bg-[#fafafa] flex items-start gap-2.5 block">
                    <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ $sNotif->is_read ? 'bg-[#dfdfdf]' : 'bg-emerald-600' }}"></span>
                    <div>
                      <p class="font-medium text-[#171717]">{{ $sNotif->title }}</p>
                      <p class="text-[#707070] mt-0.5">{{ $sNotif->message }}</p>
                      <p class="text-[10px] text-[#9a9a9a] mt-1">{{ $sNotif->created_at->diffForHumans() }}</p>
                    </div>
                  </a>
                @empty
                  <div class="px-4 py-6 text-center text-xs text-[#707070]">No notifications yet.</div>
                @endforelse
              </div>
              <div class="px-4 py-2.5 border-t border-[#ededed] bg-[#fafafa] text-center">
                <a href="{{ route('school.notifications.index') }}" class="text-[11px] font-medium text-emerald-600 hover:underline">
                  View all notifications
                </a>
              </div>
            </div>
          </div>

          <!-- User Dropdown -->
          <div class="relative pl-2 border-l border-[#ededed]">
            <button type="button" id="userMenuBtn" class="flex items-center gap-2 p-1 rounded-md hover:bg-[#fafafa] transition" aria-label="User Menu">
              @if (auth()->user()?->photo)
                <img src="{{ asset(auth()->user()->photo) }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover border border-[#dfdfdf]" />
              @else
                <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs font-medium">
                  <i data-lucide="user" class="w-4 h-4"></i>
                </div>
              @endif
              <div class="hidden sm:block text-left leading-tight">
                <p class="text-xs font-medium text-[#171717]">{{ auth()->user()->name ?? 'Institute Admin' }}</p>
                <p class="text-[11px] text-[#707070]">{{ auth()->user()->email ?? '' }}</p>
              </div>
              <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#707070] hidden sm:block"></i>
            </button>

            <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-52 bg-white border border-[#dfdfdf] rounded-lg shadow-lg z-50 py-1.5 text-xs">
              <div class="px-3.5 py-2 border-b border-[#ededed] sm:hidden">
                <p class="font-medium text-[#171717]">{{ auth()->user()->name ?? 'Institute Admin' }}</p>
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
  <!-- Global Custom Confirmation Modal -->
  <div id="globalConfirmModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/40 p-4 !mt-0">
    <div class="bg-white border border-[#dfdfdf] rounded-lg w-full max-w-sm overflow-hidden shadow-lg p-5 space-y-4">
      <div class="flex items-start gap-3">
        <div class="w-9 h-9 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
          <i data-lucide="alert-triangle" class="w-4 h-4"></i>
        </div>
        <div>
          <h3 class="text-sm font-semibold text-[#171717]">Confirm Action</h3>
          <p id="globalConfirmMessage" class="text-xs text-[#707070] mt-1">Are you sure?</p>
        </div>
      </div>
      <div class="flex justify-end gap-2 pt-2 border-t border-[#ededed]">
        <button type="button" id="globalConfirmCancel" class="px-3.5 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] text-[#707070] hover:bg-[#fafafa] cursor-pointer">Cancel</button>
        <button type="button" id="globalConfirmOk" class="px-3.5 py-1.5 text-xs font-medium rounded-md bg-red-600 hover:bg-red-700 text-white cursor-pointer">Confirm</button>
      </div>
    </div>
  </div>
  <script>
    (function () {
      let pendingForm = null;
      const modal = document.getElementById('globalConfirmModal');
      const msgEl = document.getElementById('globalConfirmMessage');
      document.addEventListener('submit', function (e) {
        const form = e.target.closest('form[data-confirm]');
        if (form && !form.dataset.confirmed) {
          e.preventDefault();
          pendingForm = form;
          msgEl.textContent = form.getAttribute('data-confirm') || 'Are you sure?';
          modal.classList.remove('hidden');
          modal.classList.add('flex');
        }
      });
      document.getElementById('globalConfirmCancel')?.addEventListener('click', function () {
        pendingForm = null;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
      });
      document.getElementById('globalConfirmOk')?.addEventListener('click', function () {
        if (pendingForm) {
          pendingForm.dataset.confirmed = '1';
          pendingForm.submit();
        }
      });
    })();
  </script>
</body>
</html>
