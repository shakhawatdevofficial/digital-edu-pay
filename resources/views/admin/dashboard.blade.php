@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Admin Dashboard</h1>
        <p class="text-sm text-[#707070] mt-0.5">Live overview of institutions, students, subscriptions, and fee collections.</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('admin.institutions.index') }}" class="px-3.5 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center gap-1.5">
          <i data-lucide="building-2" class="w-3.5 h-3.5 text-[#24b47e]"></i>
          Manage Institutions
        </a>
        <a href="{{ route('admin.plans.index') }}" class="px-3.5 py-2 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
          <i data-lucide="layers" class="w-3.5 h-3.5"></i>
          Pricing Plans
        </a>
      </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <a href="{{ route('admin.institutions.index') }}" class="block bg-white border border-[#dfdfdf] hover:border-[#3ecf8e] hover:shadow-sm rounded-lg p-5 space-y-2 transition group">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-[#707070] group-hover:text-[#171717]">Total Institutions</span>
          <span class="w-8 h-8 rounded-md bg-[#3ecf8e]/15 text-[#24b47e] flex items-center justify-center">
            <i data-lucide="building-2" class="w-4 h-4"></i>
          </span>
        </div>
        <p class="text-2xl font-semibold text-[#171717]">{{ number_format($totalInstitutions) }}</p>
        <p class="text-xs text-[#707070]">
          <span class="text-[#24b47e] font-medium">{{ $activeInstitutions }} Active</span> &middot;
          <span class="text-amber-600 font-medium">{{ $pendingInstitutions }} Pending</span>
        </p>
      </a>

      <a href="{{ route('admin.students.index') }}" class="block bg-white border border-[#dfdfdf] hover:border-[#3ecf8e] hover:shadow-sm rounded-lg p-5 space-y-2 transition group">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-[#707070] group-hover:text-[#171717]">Total Students</span>
          <span class="w-8 h-8 rounded-md bg-[#3ecf8e]/15 text-[#24b47e] flex items-center justify-center">
            <i data-lucide="users" class="w-4 h-4"></i>
          </span>
        </div>
        <p class="text-2xl font-semibold text-[#171717]">{{ number_format($totalStudents) }}</p>
        <p class="text-xs text-[#707070]">View all students &rarr;</p>
      </a>

      <a href="{{ route('admin.parents.index') }}" class="block bg-white border border-[#dfdfdf] hover:border-[#3ecf8e] hover:shadow-sm rounded-lg p-5 space-y-2 transition group">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-[#707070] group-hover:text-[#171717]">Total Parents</span>
          <span class="w-8 h-8 rounded-md bg-[#3ecf8e]/15 text-[#24b47e] flex items-center justify-center">
            <i data-lucide="user-check" class="w-4 h-4"></i>
          </span>
        </div>
        <p class="text-2xl font-semibold text-[#171717]">{{ number_format($totalParents) }}</p>
        <p class="text-xs text-[#707070]">View all parents &rarr;</p>
      </a>

      <a href="{{ route('admin.subscriptions.index') }}" class="block bg-white border border-[#dfdfdf] hover:border-[#3ecf8e] hover:shadow-sm rounded-lg p-5 space-y-2 transition group">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-[#707070] group-hover:text-[#171717]">Active Subscriptions</span>
          <span class="w-8 h-8 rounded-md bg-[#3ecf8e]/15 text-[#24b47e] flex items-center justify-center">
            <i data-lucide="credit-card" class="w-4 h-4"></i>
          </span>
        </div>
        <p class="text-2xl font-semibold text-[#171717]">{{ number_format($activeSubscriptions) }}</p>
        <p class="text-xs text-[#707070]">Revenue: <span class="font-medium text-[#171717]">&#2547;{{ number_format($subscriptionRevenue, 2) }}</span></p>
      </a>

      <a href="{{ route('admin.payments.index') }}" class="block bg-white border border-[#dfdfdf] hover:border-[#3ecf8e] hover:shadow-sm rounded-lg p-5 space-y-2 transition group">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-[#707070] group-hover:text-[#171717]">Total Fee Collected</span>
          <span class="w-8 h-8 rounded-md bg-[#3ecf8e]/15 text-[#24b47e] flex items-center justify-center">
            <i data-lucide="banknote" class="w-4 h-4"></i>
          </span>
        </div>
        <p class="text-2xl font-semibold text-[#171717]">&#2547;{{ number_format($totalFeeCollected, 2) }}</p>
        <p class="text-xs text-[#707070]">View all payments &rarr;</p>
      </a>

      <a href="{{ route('admin.tickets.index') }}" class="block bg-white border border-[#dfdfdf] hover:border-[#3ecf8e] hover:shadow-sm rounded-lg p-5 space-y-2 transition group">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-[#707070] group-hover:text-[#171717]">Open Support Tickets</span>
          <span class="w-8 h-8 rounded-md bg-amber-500/15 text-amber-600 flex items-center justify-center">
            <i data-lucide="life-buoy" class="w-4 h-4"></i>
          </span>
        </div>
        <p class="text-2xl font-semibold text-[#171717]">{{ number_format($openTickets) }}</p>
        <p class="text-xs text-[#707070]">Manage support tickets &rarr;</p>
      </a>

      <a href="{{ route('admin.plans.index') }}" class="block bg-white border border-[#dfdfdf] hover:border-[#3ecf8e] hover:shadow-sm rounded-lg p-5 space-y-2 transition group">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-[#707070] group-hover:text-[#171717]">Pricing Plans</span>
          <span class="w-8 h-8 rounded-md bg-[#3ecf8e]/15 text-[#24b47e] flex items-center justify-center">
            <i data-lucide="layers" class="w-4 h-4"></i>
          </span>
        </div>
        <p class="text-2xl font-semibold text-[#171717]">{{ number_format($totalPlans) }}</p>
        <p class="text-xs text-[#707070]">Configure plans &rarr;</p>
      </a>

      <a href="{{ route('admin.contacts.index') }}" class="block bg-white border border-[#dfdfdf] hover:border-[#3ecf8e] hover:shadow-sm rounded-lg p-5 space-y-2 transition group">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-[#707070] group-hover:text-[#171717]">Contact Messages</span>
          <span class="w-8 h-8 rounded-md bg-[#3ecf8e]/15 text-[#24b47e] flex items-center justify-center">
            <i data-lucide="mail" class="w-4 h-4"></i>
          </span>
        </div>
        <p class="text-2xl font-semibold text-[#171717]">{{ number_format($totalContacts) }}</p>
        <p class="text-xs text-[#707070]">View messages &rarr;</p>
      </a>
    </div>

    <!-- Charts Section -->
    <div class="grid lg:grid-cols-3 gap-6">
      <div class="lg:col-span-2 bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-4">
        <div class="flex items-center justify-between">
          <div>
            <h2 class="text-sm font-medium text-[#171717]">Monthly Revenue Overview</h2>
            <p class="text-xs text-[#707070]">Last 6 months paid transactions</p>
          </div>
          <a href="{{ route('admin.reports.index') }}" class="text-xs font-medium text-[#24b47e] hover:underline">Full Report &rarr;</a>
        </div>
        <div class="h-64">
          <canvas id="revenueBarChart"></canvas>
        </div>
      </div>

      <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-4">
        <div>
          <h2 class="text-sm font-medium text-[#171717]">Institution Status</h2>
          <p class="text-xs text-[#707070]">Active vs Pending ratio</p>
        </div>
        <div class="h-64 flex items-center justify-center">
          <canvas id="institutionPieChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Recent Tables -->
    <div class="grid lg:grid-cols-2 gap-6">
      <!-- Recent Institutions -->
      <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
          <h2 class="text-sm font-medium text-[#171717]">Recent Institutions</h2>
          <a href="{{ route('admin.institutions.index') }}" class="text-xs font-medium text-[#24b47e] hover:underline">View All</a>
        </div>
        <div class="divide-y divide-[#ededed]">
          @forelse ($recentInstitutions as $inst)
            <div class="px-5 py-3.5 flex items-center justify-between gap-3">
              <div class="min-w-0">
                <p class="text-sm font-medium text-[#171717] truncate">{{ $inst->name }}</p>
                <p class="text-xs text-[#707070] truncate">{{ $inst->email }} &middot; {{ $inst->phone }}</p>
              </div>
              <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium shrink-0 {{ $inst->status === 'active' ? 'bg-[#3ecf8e]/15 text-[#24b47e]' : 'bg-amber-50 text-amber-700' }}">
                {{ ucfirst($inst->status) }}
              </span>
            </div>
          @empty
            <div class="px-5 py-8 text-center text-xs text-[#707070]">No institutions registered yet.</div>
          @endforelse
        </div>
      </div>

      <!-- Recent Subscriptions -->
      <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
          <h2 class="text-sm font-medium text-[#171717]">Recent Subscriptions</h2>
          <a href="{{ route('admin.subscriptions.index') }}" class="text-xs font-medium text-[#24b47e] hover:underline">View All</a>
        </div>
        <div class="divide-y divide-[#ededed]">
          @forelse ($recentSubscriptions as $sub)
            <div class="px-5 py-3.5 flex items-center justify-between gap-3">
              <div class="min-w-0">
                <p class="text-sm font-medium text-[#171717] truncate">{{ $sub->user?->name ?? 'Institution' }}</p>
                <p class="text-xs text-[#707070] truncate">{{ $sub->plan?->name ?? 'Plan' }} &middot; &#2547;{{ number_format($sub->monthly_fee ?? 0, 2) }}</p>
              </div>
              <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium shrink-0 {{ $sub->status === 'active' ? 'bg-[#3ecf8e]/15 text-[#24b47e]' : 'bg-slate-100 text-slate-600' }}">
                {{ ucfirst($sub->status) }}
              </span>
            </div>
          @empty
            <div class="px-5 py-8 text-center text-xs text-[#707070]">No subscriptions found yet.</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script>
    new Chart(document.getElementById('revenueBarChart'), {
      type: 'bar',
      data: {
        labels: @json($monthlyLabels),
        datasets: [{
          label: 'Revenue (BDT)',
          data: @json($monthlyRevenue),
          backgroundColor: '#3ecf8e',
          borderRadius: 6,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
      }
    });

    new Chart(document.getElementById('institutionPieChart'), {
      type: 'doughnut',
      data: {
        labels: ['Active', 'Pending'],
        datasets: [{
          data: [{{ $activeInstitutions }}, {{ $pendingInstitutions }}],
          backgroundColor: ['#3ecf8e', '#f59e0b'],
          borderWidth: 0,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
      }
    });
  </script>
@endsection
