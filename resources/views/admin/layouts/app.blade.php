<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Admin Panel') — {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}</title>
  <link rel="icon" href="{{ asset($generalSetting?->favicon ?: 'assets/images/favicon.jfif') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <style>
    :root {
      --sb-primary: #3ecf8e;
      --sb-primary-deep: #24b47e;
      --sb-ink: #171717;
      --sb-ink-mute: #707070;
      --sb-canvas: #ffffff;
      --sb-canvas-soft: #fafafa;
      --sb-hairline: #dfdfdf;
      --sb-hairline-cool: #ededed;
    }
    body {
      font-family: 'Inter', 'Hind Siliguri', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: var(--sb-canvas-soft);
      color: var(--sb-ink);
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
      background: #3ecf8e;
    }
    .sidebar-scroll {
      scrollbar-width: thin;
      scrollbar-color: #dfdfdf transparent;
    }
  </style>
  @include('partials.custom-scrollbar')
</head>
<body class="antialiased overflow-x-hidden">
  <div class="min-h-screen flex">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" class="hidden fixed inset-0 z-40 bg-black/30 lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-[#ededed] flex flex-col transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen shrink-0 transition-transform duration-200">
      <!-- Brand -->
      <div class="h-16 px-4 border-b border-[#ededed] flex items-center justify-center">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center">
          <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-11 w-auto object-contain" />
        </a>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 py-4 space-y-6 text-sm">
        <!-- Group 1 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Overview</p>
          <div class="space-y-0.5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.dashboard') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="layout-dashboard" class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.reports.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="bar-chart-2" class="w-4 h-4 {{ request()->routeIs('admin.reports.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Financial &amp; Reports</span>
            </a>
          </div>
        </div>

        <!-- Group 2 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Fee &amp; Accounts</p>
          <div class="space-y-0.5">
            <a href="{{ route('admin.students.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.students.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="users" class="w-4 h-4 {{ request()->routeIs('admin.students.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Students</span>
            </a>
            <a href="{{ route('admin.parents.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.parents.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="user-check" class="w-4 h-4 {{ request()->routeIs('admin.parents.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Parents</span>
            </a>
            <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.payments.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="credit-card" class="w-4 h-4 {{ request()->routeIs('admin.payments.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Payments</span>
            </a>
            <a href="{{ route('admin.coupons.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.coupons.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="ticket" class="w-4 h-4 {{ request()->routeIs('admin.coupons.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Coupons</span>
            </a>
          </div>
        </div>

        <!-- Institution Group -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Institution</p>
          <div class="space-y-0.5">
            <a href="{{ route('admin.institution-categories.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.institution-categories.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="folder-tree" class="w-4 h-4 {{ request()->routeIs('admin.institution-categories.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Category</span>
            </a>
            <a href="{{ route('admin.institutions.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.institutions.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="building-2" class="w-4 h-4 {{ request()->routeIs('admin.institutions.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Institutions</span>
            </a>
            <a href="{{ route('admin.subscriptions.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.subscriptions.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="badge-check" class="w-4 h-4 {{ request()->routeIs('admin.subscriptions.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Subscriptions</span>
            </a>
            <a href="{{ route('admin.school-sms.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.school-sms.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="message-square-code" class="w-4 h-4 {{ request()->routeIs('admin.school-sms.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Institute SMS Configure</span>
            </a>
            <a href="{{ route('admin.institute-dgepay.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.institute-dgepay.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="wallet" class="w-4 h-4 {{ request()->routeIs('admin.institute-dgepay.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Institute DGEPay Configure</span>
            </a>
          </div>
        </div>

        <!-- Group 3 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Communication</p>
          <div class="space-y-0.5">
            <a href="{{ route('admin.contacts.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.contacts.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="inbox" class="w-4 h-4 {{ request()->routeIs('admin.contacts.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Contacts</span>
            </a>
            <a href="{{ route('admin.tickets.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.tickets.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="life-buoy" class="w-4 h-4 {{ request()->routeIs('admin.tickets.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Support Tickets</span>
            </a>
            <a href="{{ route('admin.notifications.index') }}" class="flex items-center justify-between px-2.5 py-2 rounded-md {{ request()->routeIs('admin.notifications.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <span class="flex items-center gap-2.5">
                <i data-lucide="bell" class="w-4 h-4 {{ request()->routeIs('admin.notifications.*') ? 'text-[#24b47e]' : '' }}"></i>
                <span>Notifications</span>
              </span>
              @if (($adminUnreadCount ?? 0) > 0)
                <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-full bg-[#3ecf8e] text-[#171717]">{{ $adminUnreadCount }}</span>
              @endif
            </a>
          </div>
        </div>

        <!-- Group 4 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Settings</p>
          <div class="space-y-0.5">
            <a href="{{ route('admin.settings.general') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.settings.general') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="sliders-horizontal" class="w-4 h-4 {{ request()->routeIs('admin.settings.general') ? 'text-[#24b47e]' : '' }}"></i>
              <span>General Settings</span>
            </a>
            <a href="{{ route('admin.settings.email') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.settings.email') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="mail" class="w-4 h-4 {{ request()->routeIs('admin.settings.email') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Email Settings</span>
            </a>
            <a href="{{ route('admin.settings.sms') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.settings.sms') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="message-square" class="w-4 h-4 {{ request()->routeIs('admin.settings.sms') ? 'text-[#24b47e]' : '' }}"></i>
              <span>SMS Settings</span>
            </a>
            <a href="{{ route('admin.settings.dgepay') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.settings.dgepay') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="credit-card" class="w-4 h-4 {{ request()->routeIs('admin.settings.dgepay') ? 'text-[#24b47e]' : '' }}"></i>
              <span>DGEPay Settings</span>
            </a>
          </div>
        </div>

        <!-- Group 5 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Website Customization</p>
          <div class="space-y-0.5">
            <a href="{{ route('admin.navbar.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.navbar.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="menu" class="w-4 h-4 {{ request()->routeIs('admin.navbar.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Navbar</span>
            </a>
            <a href="{{ route('admin.banner.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.banner.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="image" class="w-4 h-4 {{ request()->routeIs('admin.banner.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Banner</span>
            </a>
            <a href="{{ route('admin.how-it-works.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.how-it-works.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="list-ordered" class="w-4 h-4 {{ request()->routeIs('admin.how-it-works.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>How It Works</span>
            </a>
            <a href="{{ route('admin.dashboard-preview.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.dashboard-preview.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="monitor" class="w-4 h-4 {{ request()->routeIs('admin.dashboard-preview.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Dashboard Preview</span>
            </a>
            <a href="{{ route('admin.footer.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.footer.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="panel-bottom" class="w-4 h-4 {{ request()->routeIs('admin.footer.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Footer</span>
            </a>
            <a href="{{ route('admin.pages.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.pages.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="file-text" class="w-4 h-4 {{ request()->routeIs('admin.pages.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Pages</span>
            </a>
            <a href="{{ route('admin.features.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.features.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="sparkles" class="w-4 h-4 {{ request()->routeIs('admin.features.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Features</span>
            </a>
            <a href="{{ route('admin.impact-stats.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.impact-stats.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="trending-up" class="w-4 h-4 {{ request()->routeIs('admin.impact-stats.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Our Impact</span>
            </a>
            <a href="{{ route('admin.institution-types.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.institution-types.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="building-2" class="w-4 h-4 {{ request()->routeIs('admin.institution-types.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Institution Types</span>
            </a>
            <a href="{{ route('admin.plans.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.plans.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="layers" class="w-4 h-4 {{ request()->routeIs('admin.plans.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Pricing Plan</span>
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.testimonials.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="message-square-quote" class="w-4 h-4 {{ request()->routeIs('admin.testimonials.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Customer Reviews</span>
            </a>
            <a href="{{ route('admin.faqs.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.faqs.*') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="help-circle" class="w-4 h-4 {{ request()->routeIs('admin.faqs.*') ? 'text-[#24b47e]' : '' }}"></i>
              <span>FAQ</span>
            </a>
          </div>
        </div>

        <!-- Group 6 -->
        <div>
          <p class="px-2.5 mb-2 text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Account</p>
          <div class="space-y-0.5">
            <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.profile') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="user" class="w-4 h-4 {{ request()->routeIs('admin.profile') ? 'text-[#24b47e]' : '' }}"></i>
              <span>Profile</span>
            </a>
            <a href="{{ route('admin.password') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md {{ request()->routeIs('admin.password') ? 'bg-[#3ecf8e]/15 text-[#171717] font-medium' : 'text-[#707070] hover:text-[#171717] hover:bg-[#fafafa]' }} transition">
              <i data-lucide="key-round" class="w-4 h-4 {{ request()->routeIs('admin.password') ? 'text-[#24b47e]' : '' }}"></i>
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
        <div class="flex items-center gap-2 sm:gap-3 min-w-0">
          <button type="button" id="sidebarToggle" class="lg:hidden shrink-0 p-1.5 rounded-md border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa]" aria-label="Toggle Sidebar">
            <i data-lucide="menu" class="w-4 h-4"></i>
          </button>
          <div class="flex items-center gap-1.5 sm:gap-2 text-sm min-w-0 truncate">
            <a href="{{ route('admin.dashboard') }}" class="text-[#707070] hover:text-[#171717] shrink-0">Admin</a>
            <span class="text-[#b2b2b2] shrink-0">/</span>
            <span class="font-medium text-[#171717]">@yield('breadcrumb', 'Dashboard')</span>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <!-- Search -->
          <div class="relative hidden sm:block w-72 md:w-80 lg:w-96">
            <div class="flex items-center gap-2.5 px-3.5 py-2 rounded-md bg-[#fafafa] border border-[#dfdfdf] text-sm text-[#707070] w-full focus-within:border-[#3ecf8e] focus-within:bg-white transition">
              <i data-lucide="search" class="w-4 h-4 shrink-0"></i>
              <input type="text" id="adminQuickSearch" autocomplete="off" placeholder="Quick jump (Ctrl+K)..." class="bg-transparent focus:outline-none text-[#171717] w-full placeholder:text-[#9a9a9a]" />
              <kbd class="px-1.5 py-0.5 text-[10px] font-mono-code bg-white border border-[#dfdfdf] rounded text-[#707070] shrink-0">Ctrl+K</kbd>
            </div>
            <div id="adminQuickSearchDropdown" class="hidden absolute left-0 right-0 mt-1.5 bg-white border border-[#dfdfdf] rounded-lg shadow-lg z-50 max-h-72 overflow-y-auto divide-y divide-[#ededed]"></div>
          </div>

          <!-- Clear Cache Refresh Button (AJAX) -->
          <button type="button" id="clearCacheBtn" title="Clear All Cache (Route, View, Config, Event)" class="p-2 rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#707070] hover:text-[#24b47e] transition cursor-pointer" aria-label="Clear Cache">
            <i data-lucide="refresh-cw" id="clearCacheIcon" class="w-4 h-4"></i>
          </button>

          <!-- Notification Panel -->
          <div class="relative">
            <button type="button" id="notifBtn" class="relative p-2 rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#707070] hover:text-[#171717] transition" aria-label="Notifications">
              <i data-lucide="bell" class="w-4 h-4"></i>
              @if (($adminUnreadCount ?? 0) > 0)
                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-[#3ecf8e]"></span>
              @endif
            </button>

            <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white border border-[#dfdfdf] rounded-lg shadow-lg z-50 overflow-hidden">
              <div class="px-4 py-3 border-b border-[#ededed] flex items-center justify-between">
                <span class="text-xs font-medium text-[#171717]">Notifications</span>
                @if (($adminUnreadCount ?? 0) > 0)
                  <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-[11px] font-medium text-[#24b47e] hover:underline">Mark all read</button>
                  </form>
                @endif
              </div>
              <div class="divide-y divide-[#ededed] max-h-64 overflow-y-auto text-xs">
                @forelse ($adminNotifications ?? [] as $notif)
                  <a href="{{ route('admin.notifications.read', $notif) }}" class="px-4 py-3 hover:bg-[#fafafa] flex items-start gap-2.5 block">
                    <span class="w-2 h-2 rounded-full {{ $notif->is_read ? 'bg-[#dfdfdf]' : 'bg-[#3ecf8e]' }} mt-1.5 shrink-0"></span>
                    <div>
                      <p class="font-medium text-[#171717]">{{ $notif->title }}</p>
                      <p class="text-[#707070] mt-0.5">{{ $notif->message }}</p>
                      <p class="text-[10px] text-[#9a9a9a] mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                  </a>
                @empty
                  <div class="px-4 py-6 text-center text-[#707070]">No notifications yet.</div>
                @endforelse
              </div>
              <div class="px-4 py-2.5 bg-[#fafafa] border-t border-[#ededed] text-center">
                <a href="{{ route('admin.notifications.index') }}" class="text-xs font-medium text-[#24b47e] hover:underline">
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
                <div class="w-8 h-8 rounded-full bg-[#171717] text-white flex items-center justify-center text-xs font-medium">
                  <i data-lucide="user" class="w-4 h-4"></i>
                </div>
              @endif
              <div class="hidden sm:block text-left leading-tight">
                <p class="text-xs font-medium text-[#171717]">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-[11px] text-[#707070]">{{ auth()->user()->email ?? '' }}</p>
              </div>
              <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#707070] hidden sm:block"></i>
            </button>

            <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-52 bg-white border border-[#dfdfdf] rounded-lg shadow-lg z-50 py-1.5 text-xs">
              <div class="px-3.5 py-2 border-b border-[#ededed] sm:hidden">
                <p class="font-medium text-[#171717]">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-[11px] text-[#707070] truncate">{{ auth()->user()->email ?? '' }}</p>
              </div>
              <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-[#171717] hover:bg-[#fafafa] transition">
                <i data-lucide="user" class="w-3.5 h-3.5 text-[#707070]"></i>
                <span>Profile</span>
              </a>
              <a href="{{ route('admin.password') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-[#171717] hover:bg-[#fafafa] transition">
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

  <!-- Global Custom Confirmation Modal -->
  <div id="globalConfirmModal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-sm w-full shadow-xl overflow-hidden">
      <div class="px-5 py-4 border-b border-[#ededed] flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-full bg-[#ff2201]/10 text-[#ff2201] flex items-center justify-center shrink-0">
          <i data-lucide="alert-triangle" class="w-4 h-4"></i>
        </div>
        <h3 class="text-sm font-medium text-[#171717]">Confirm Action</h3>
      </div>
      <div class="px-5 py-4">
        <p id="globalConfirmMessage" class="text-xs text-[#707070] leading-relaxed">Are you sure you want to proceed?</p>
      </div>
      <div class="px-5 py-3 bg-[#fafafa] border-t border-[#ededed] flex items-center justify-end gap-2">
        <button type="button" id="globalConfirmCancel" class="px-3.5 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#ededed] text-[#171717] transition">
          Cancel
        </button>
        <button type="button" id="globalConfirmOk" class="px-3.5 py-1.5 text-xs font-medium rounded-md bg-[#ff2201] hover:bg-[#d91d00] text-white transition">
          Confirm
        </button>
      </div>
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

    // Preserve and restore sidebar scroll position across page navigations
    const sidebarNav = document.querySelector('#sidebar nav');
    if (sidebarNav) {
      const savedScroll = sessionStorage.getItem('adminSidebarScroll');
      if (savedScroll !== null) {
        sidebarNav.scrollTop = parseInt(savedScroll, 10);
      }
      sidebarNav.addEventListener('scroll', () => {
        sessionStorage.setItem('adminSidebarScroll', sidebarNav.scrollTop);
      }, { passive: true });
    }

    const notifBtn = document.getElementById('notifBtn');
    const notifDropdown = document.getElementById('notifDropdown');

    // Admin Quick Search (Ctrl+K)
    const quickSearchInput = document.getElementById('adminQuickSearch');
    const quickSearchDropdown = document.getElementById('adminQuickSearchDropdown');
    const adminSearchItems = [
      { label: 'Dashboard', keywords: 'dashboard overview home', url: @json(route('admin.dashboard')) },
      { label: 'Financial & Reports', keywords: 'financial reports revenue vat', url: @json(route('admin.reports.index')) },
      { label: 'Students / Add Student', keywords: 'students add student edit', url: @json(route('admin.students.index')) },
      { label: 'Parents / Add Parent', keywords: 'parents add parent edit', url: @json(route('admin.parents.index')) },
      { label: 'Coupons', keywords: 'coupons discount', url: @json(route('admin.coupons.index')) },
      { label: 'Institution Categories', keywords: 'category categories', url: @json(route('admin.institution-categories.index')) },
      { label: 'Institutions', keywords: 'institutions schools', url: @json(route('admin.institutions.index')) },
      { label: 'Subscriptions', keywords: 'subscriptions plans', url: @json(route('admin.subscriptions.index')) },
      { label: 'Institute SMS Configure', keywords: 'sms configure', url: @json(route('admin.school-sms.index')) },
      { label: 'Institute DGEPay Configure', keywords: 'dgepay configure', url: @json(route('admin.institute-dgepay.index')) },
      { label: 'Contacts', keywords: 'contacts messages', url: @json(route('admin.contacts.index')) },
      { label: 'Support Tickets', keywords: 'support tickets reply', url: @json(route('admin.tickets.index')) },
      { label: 'Navbar Settings', keywords: 'navbar menu links', url: @json(route('admin.navbar.index')) },
      { label: 'Banner Settings', keywords: 'banner hero', url: @json(route('admin.banner.index')) },
      { label: 'How It Works', keywords: 'how it works steps', url: @json(route('admin.how-it-works.index')) },
      { label: 'Dashboard Preview', keywords: 'dashboard preview', url: @json(route('admin.dashboard-preview.index')) },
      { label: 'Footer Settings', keywords: 'footer social links', url: @json(route('admin.footer.index')) },
      { label: 'Features', keywords: 'features', url: @json(route('admin.features.index')) },
      { label: 'Our Impact', keywords: 'our impact stats', url: @json(route('admin.impact-stats.index')) },
      { label: 'Institution Types', keywords: 'institution types', url: @json(route('admin.institution-types.index')) },
      { label: 'Pricing Plans', keywords: 'pricing plan packages', url: @json(route('admin.plans.index')) },
      { label: 'Customer Reviews', keywords: 'customer reviews testimonials', url: @json(route('admin.testimonials.index')) },
      { label: 'FAQ', keywords: 'faq questions', url: @json(route('admin.faqs.index')) },
      { label: 'General Settings', keywords: 'general settings logo', url: @json(route('admin.settings.general')) },
      { label: 'Email Settings', keywords: 'email smtp', url: @json(route('admin.settings.email')) },
      { label: 'SMS Settings', keywords: 'sms settings', url: @json(route('admin.settings.sms')) },
      { label: 'DGEPay Settings', keywords: 'dgepay settings', url: @json(route('admin.settings.dgepay')) },
      { label: 'Profile', keywords: 'profile account', url: @json(route('admin.profile')) },
      { label: 'Change Password', keywords: 'change password', url: @json(route('admin.password')) }
    ];

    function renderQuickSearch(q) {
      if (!quickSearchDropdown) return;
      const term = (q || '').trim().toLowerCase();
      const matches = term
        ? adminSearchItems.filter(i => i.label.toLowerCase().includes(term) || i.keywords.includes(term))
        : adminSearchItems.slice(0, 8);

      if (matches.length === 0) {
        quickSearchDropdown.innerHTML = '<div class="px-3.5 py-3 text-xs text-[#707070]">No matching pages found.</div>';
      } else {
        quickSearchDropdown.innerHTML = matches.slice(0, 10).map(item => `
          <a href="${item.url}" class="block px-3.5 py-2 text-xs text-[#171717] hover:bg-[#3ecf8e]/15 hover:text-[#005a2b] font-medium transition">
            ${item.label}
          </a>
        `).join('');
      }
      quickSearchDropdown.classList.remove('hidden');
    }

    quickSearchInput?.addEventListener('focus', () => renderQuickSearch(quickSearchInput.value));
    quickSearchInput?.addEventListener('input', () => renderQuickSearch(quickSearchInput.value));
    quickSearchInput?.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        const firstLink = quickSearchDropdown?.querySelector('a');
        if (firstLink) {
          e.preventDefault();
          window.location.href = firstLink.href;
        }
      }
    });

    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        quickSearchInput?.focus();
        renderQuickSearch(quickSearchInput?.value);
      }
    });

    document.addEventListener('click', (e) => {
      if (quickSearchInput && !quickSearchInput.closest('.relative')?.contains(e.target)) {
        quickSearchDropdown?.classList.add('hidden');
      }
    });

    // AJAX Clear Cache with Spin Animation
    const clearCacheBtn = document.getElementById('clearCacheBtn');
    clearCacheBtn?.addEventListener('click', async () => {
      const icon = clearCacheBtn.querySelector('svg') || document.getElementById('clearCacheIcon');
      icon?.classList.add('animate-spin', 'text-[#24b47e]');
      clearCacheBtn.disabled = true;

      try {
        const res = await fetch(@json(route('admin.clear-cache')), {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': @json(csrf_token()),
            'Accept': 'application/json'
          }
        });
        const data = await res.json();
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-lg bg-[#005a2b] text-white text-xs font-medium shadow-lg';
        toast.textContent = data.message || 'All caches cleared!';
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
      } catch (err) {
        console.error(err);
      } finally {
        setTimeout(() => {
          icon?.classList.remove('animate-spin', 'text-[#24b47e]');
          clearCacheBtn.disabled = false;
        }, 400);
      }
    });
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

    // Global reusable image preview for any <input type="file" data-preview="#imgId">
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
        if (placeholder) {
          document.querySelector(placeholder)?.classList.add('hidden');
        }
      };
      reader.readAsDataURL(file);
    });

    // Global 11-digit numeric enforcement for phone inputs
    document.addEventListener('input', (e) => {
      const input = e.target;
      if (!input.matches('input[type="tel"], input[name="phone"]')) return;
      input.value = input.value.replace(/\D/g, '').slice(0, 11);
    });

    // Global Custom Confirmation Modal for any <form data-confirm="...">
    let pendingConfirmForm = null;
    const confirmModal = document.getElementById('globalConfirmModal');
    const confirmMsg = document.getElementById('globalConfirmMessage');
    const confirmCancel = document.getElementById('globalConfirmCancel');
    const confirmOk = document.getElementById('globalConfirmOk');

    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (!form.matches('form[data-confirm]') || form.dataset.confirmed === 'true') return;

      e.preventDefault();
      pendingConfirmForm = form;
      confirmMsg.textContent = form.getAttribute('data-confirm') || 'Are you sure you want to proceed?';
      confirmModal.classList.remove('hidden');
    });

    confirmCancel?.addEventListener('click', () => {
      confirmModal.classList.add('hidden');
      pendingConfirmForm = null;
    });

    confirmOk?.addEventListener('click', () => {
      if (pendingConfirmForm) {
        pendingConfirmForm.dataset.confirmed = 'true';
        pendingConfirmForm.submit();
      }
      confirmModal.classList.add('hidden');
    });
  </script>
  @include('partials.image-hover-popover')
</body>
</html>
