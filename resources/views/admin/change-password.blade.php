@extends('admin.layouts.app')

@section('title', 'Change Password')
@section('breadcrumb', 'Change Password')

@section('content')
  <div class="max-w-2xl space-y-6">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Change Password</h1>
      <p class="text-sm text-[#707070] mt-0.5">Ensure your account is using a strong, secure password.</p>
    </div>

    @if (session('success'))
      <div class="px-4 py-3 rounded-md bg-[#3ecf8e]/15 border border-[#3ecf8e]/40 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#24b47e] shrink-0"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if ($errors->any())
      <div class="px-4 py-3 rounded-md bg-[#ff2201]/10 border border-[#ff2201]/30 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-4 h-4 text-[#ff2201] shrink-0"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed]">
        <h2 class="text-sm font-medium text-[#171717]">Update Password</h2>
      </div>

      <form method="POST" action="{{ route('admin.password.update') }}" class="p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
          <label for="current_password" class="block text-xs font-medium text-[#171717] mb-1.5">Current Password</label>
          <input
            type="password"
            id="current_password"
            name="current_password"
            required
            placeholder="••••••••"
            class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e] transition"
          />
        </div>

        <div>
          <label for="password" class="block text-xs font-medium text-[#171717] mb-1.5">New Password</label>
          <input
            type="password"
            id="password"
            name="password"
            required
            placeholder="Minimum 8 characters"
            class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e] transition"
          />
        </div>

        <div>
          <label for="password_confirmation" class="block text-xs font-medium text-[#171717] mb-1.5">Confirm New Password</label>
          <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            required
            placeholder="Re-enter new password"
            class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e] transition"
          />
        </div>

        <div class="pt-2 flex items-center justify-end gap-3 border-t border-[#ededed]">
          <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">
            Cancel
          </a>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
            <i data-lucide="key-round" class="w-4 h-4"></i>
            Update Password
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
