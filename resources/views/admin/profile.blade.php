@extends('admin.layouts.app')

@section('title', 'Profile')
@section('breadcrumb', 'Profile')

@section('content')
  <div class="max-w-2xl space-y-6">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Profile Settings</h1>
      <p class="text-sm text-[#707070] mt-0.5">Update your account name and email address.</p>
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
        <h2 class="text-sm font-medium text-[#171717]">Account Information</h2>
      </div>

      <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="flex items-center gap-4">
          <img
            id="profilePhotoPreview"
            src="{{ $user->photo ? asset($user->photo) : '' }}"
            alt="{{ $user->name }}"
            class="w-16 h-16 rounded-full object-cover border border-[#dfdfdf] {{ $user->photo ? '' : 'hidden' }}"
          />
          <div id="profilePhotoPlaceholder" class="w-16 h-16 rounded-full bg-[#171717] text-white flex items-center justify-center shrink-0 {{ $user->photo ? 'hidden' : '' }}">
            <i data-lucide="user" class="w-7 h-7"></i>
          </div>
          <div class="flex-1">
            <label for="photo" class="block text-xs font-medium text-[#171717] mb-1.5">Profile Photo</label>
            <input
              type="file"
              id="photo"
              name="photo"
              accept="image/*"
              data-preview="#profilePhotoPreview"
              data-placeholder="#profilePhotoPlaceholder"
              class="block w-full text-xs text-[#707070] file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#dfdfdf] file:text-xs file:font-medium file:bg-[#fafafa] file:text-[#171717] hover:file:bg-[#ededed] cursor-pointer"
            />
            <p class="text-[11px] text-[#9a9a9a] mt-1">JPG, PNG or WEBP. Max 2MB.</p>
          </div>
        </div>

        <div>
          <label for="name" class="block text-xs font-medium text-[#171717] mb-1.5">Full Name</label>
          <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $user->name) }}"
            required
            class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e] transition"
          />
        </div>

        <div>
          <label for="email" class="block text-xs font-medium text-[#171717] mb-1.5">Email Address</label>
          <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $user->email) }}"
            required
            class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e] transition"
          />
        </div>

        <div>
          <label for="phone" class="block text-xs font-medium text-[#171717] mb-1.5">Phone Number</label>
          <input
            type="tel"
            id="phone"
            name="phone"
            value="{{ old('phone', $user->phone) }}"
            maxlength="11"
            minlength="11"
            pattern="01[3-9][0-9]{8}"
            inputmode="numeric"
            title="Enter a valid 11-digit Bangladeshi phone number (e.g. 017XXXXXXXX)"
            placeholder="017XXXXXXXX"
            class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e] transition"
          />
          <p class="text-[11px] text-[#9a9a9a] mt-1">11-digit Bangladeshi number (e.g. 017XXXXXXXX).</p>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3 border-t border-[#ededed]">
          <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">
            Cancel
          </a>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
            <i data-lucide="save" class="w-4 h-4"></i>
            Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
