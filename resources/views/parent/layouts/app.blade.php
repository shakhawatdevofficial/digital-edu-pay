<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Parent Panel') — {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}</title>
  <link rel="icon" href="{{ asset($generalSetting?->favicon ?: 'assets/images/favicon.jfif') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <style>
    :root {
      --pr-primary: #0284c7;
      --pr-primary-deep: #0369a1;
      --pr-ink: #171717;
      --pr-ink-mute: #707070;
      --pr-canvas: #ffffff;
      --pr-canvas-soft: #fafafa;
      --pr-hairline: #dfdfdf;
      --pr-hairline-cool: #ededed;
    }
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: var(--pr-canvas-soft);
      color: var(--pr-ink);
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
      background: #0284c7;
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
        <a href="{{ route('parent.dashboard') }}" class="flex items-center gap-2.5">
          <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-8 w-auto object-contain" />
        </a>
        <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-emerald-700">
          Parent
        </span>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 py-4 space-y-6 text-sm">
        <!-- Group 1 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Overview</p>
          <div class="space-y-0.5">
            <a href="{{ route('parent.dashboard') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('parent.dashboard') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="layout-dashboard" class="w-4 h-4 {{ request()->routeIs('parent.dashboard') ? 'text-emerald-600' : '' }}"></i>
              <span>Dashboard</span>
            </a>
            <a href="{{ route('parent.children.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('parent.children*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="users" class="w-4 h-4 {{ request()->routeIs('parent.children*') ? 'text-emerald-600' : '' }}"></i>
              <span>My Children</span>
            </a>
            <a href="{{ route('parent.fees.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('parent.fees*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="receipt" class="w-4 h-4 {{ request()->routeIs('parent.fees*') ? 'text-emerald-600' : '' }}"></i>
              <span>Student Fees</span>
            </a>
          </div>
        </div>

        <!-- Group 2 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Payments</p>
          <div class="space-y-0.5">
            <a href="{{ route('parent.fees.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md text-[#707070] hover:text-[#171717] hover:bg-[#fafafa] transition">
              <i data-lucide="credit-card" class="w-4 h-4"></i>
              <span>Pay Tuition Fee</span>
            </a>
            <a href="{{ route('parent.payments.history') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('parent.payments*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="receipt" class="w-4 h-4 {{ request()->routeIs('parent.payments*') ? 'text-emerald-600' : '' }}"></i>
              <span>Payment History</span>
            </a>
          </div>
        </div>

        <!-- Group 3 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Updates</p>
          <div class="space-y-0.5">
            <a href="#" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md text-[#707070] hover:text-[#171717] hover:bg-[#fafafa] transition">
              <i data-lucide="megaphone" class="w-4 h-4"></i>
              <span>School Notices</span>
            </a>
            <a href="{{ route('parent.notifications.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('parent.notifications*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="bell" class="w-4 h-4 {{ request()->routeIs('parent.notifications*') ? 'text-emerald-600' : '' }}"></i>
              <span>Notifications</span>
            </a>
          </div>
        </div>

        <!-- Group 4 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Account</p>
          <div class="space-y-0.5">
            <a href="{{ route('parent.profile') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('parent.profile') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="user" class="w-4 h-4 {{ request()->routeIs('parent.profile') ? 'text-emerald-600' : '' }}"></i>
              <span>Profile</span>
            </a>
            <a href="{{ route('parent.password') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('parent.password') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="key-round" class="w-4 h-4 {{ request()->routeIs('parent.password') ? 'text-emerald-600' : '' }}"></i>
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
            <a href="{{ route('parent.dashboard') }}" class="text-[#707070] hover:text-[#171717]">Parent</a>
            <span class="text-[#b2b2b2]">/</span>
            <span class="font-medium text-[#171717]">@yield('breadcrumb', 'Dashboard')</span>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <!-- Search -->
          <div class="hidden sm:flex items-center gap-2.5 px-3.5 py-2 rounded-md bg-[#fafafa] border border-[#dfdfdf] text-sm text-[#707070] w-72 md:w-80 lg:w-96">
            <i data-lucide="search" class="w-4 h-4 shrink-0"></i>
            <input type="text" placeholder="Search receipt or student..." class="bg-transparent focus:outline-none text-[#171717] w-full placeholder:text-[#9a9a9a]" />
          </div>

          <!-- Notification Panel -->
          @php
            $parentNotifs = \App\Models\ParentNotification::where('user_id', auth()->id())->latest()->take(3)->get();
            $parentUnreadCount = \App\Models\ParentNotification::where('user_id', auth()->id())->where('is_read', false)->count();
          @endphp
          <div class="relative">
            <button type="button" id="notifBtn" class="relative p-2 rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#707070] hover:text-[#171717] transition" aria-label="Notifications">
              <i data-lucide="bell" class="w-4 h-4"></i>
              @if($parentUnreadCount > 0)
                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-emerald-600"></span>
              @endif
            </button>

            <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white border border-[#dfdfdf] rounded-lg shadow-lg z-50 overflow-hidden">
              <div class="px-4 py-3 border-b border-[#ededed] flex items-center justify-between">
                <span class="text-xs font-medium text-[#171717]">Notifications ({{ $parentUnreadCount }})</span>
                @if($parentUnreadCount > 0)
                  <form action="{{ route('parent.notifications.read-all') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-[11px] font-medium text-emerald-600 hover:underline cursor-pointer">Mark all read</button>
                  </form>
                @endif
              </div>
              <div class="divide-y divide-[#ededed] max-h-64 overflow-y-auto text-xs">
                @forelse($parentNotifs as $pNotif)
                  <a href="{{ route('parent.notifications.read', $pNotif) }}" class="px-4 py-3 hover:bg-[#fafafa] flex items-start gap-2.5 block">
                    <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ $pNotif->is_read ? 'bg-[#dfdfdf]' : 'bg-emerald-600' }}"></span>
                    <div>
                      <p class="font-medium text-[#171717]">{{ $pNotif->title }}</p>
                      <p class="text-[#707070] mt-0.5">{{ $pNotif->message }}</p>
                      <p class="text-[10px] text-[#9a9a9a] mt-1">{{ $pNotif->created_at->diffForHumans() }}</p>
                    </div>
                  </a>
                @empty
                  <div class="px-4 py-6 text-center text-xs text-[#707070]">No notifications yet.</div>
                @endforelse
              </div>
              <div class="px-4 py-2.5 border-t border-[#ededed] bg-[#fafafa] text-center">
                <a href="{{ route('parent.notifications.index') }}" class="text-[11px] font-medium text-emerald-600 hover:underline">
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
                <p class="text-xs font-medium text-[#171717]">{{ auth()->user()->name ?? 'Parent' }}</p>
                <p class="text-[11px] text-[#707070]">{{ auth()->user()->email ?? '' }}</p>
              </div>
              <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#707070] hidden sm:block"></i>
            </button>

            <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-52 bg-white border border-[#dfdfdf] rounded-lg shadow-lg z-50 py-1.5 text-xs">
              <div class="px-3.5 py-2 border-b border-[#ededed] sm:hidden">
                <p class="font-medium text-[#171717]">{{ auth()->user()->name ?? 'Parent' }}</p>
                <p class="text-[11px] text-[#707070] truncate">{{ auth()->user()->email ?? '' }}</p>
              </div>
              <a href="{{ route('parent.profile') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-[#171717] hover:bg-[#fafafa] transition">
                <i data-lucide="user" class="w-3.5 h-3.5 text-[#707070]"></i>
                <span>Profile</span>
              </a>
              <a href="{{ route('parent.password') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-[#171717] hover:bg-[#fafafa] transition">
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
      const savedScroll = sessionStorage.getItem('parentSidebarScroll');
      if (savedScroll !== null) {
        sidebarNav.scrollTop = parseInt(savedScroll, 10);
      }
      sidebarNav.addEventListener('scroll', () => {
        sessionStorage.setItem('parentSidebarScroll', sidebarNav.scrollTop);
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
