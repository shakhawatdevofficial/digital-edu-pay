<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>School Registration — {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}</title>
  <link rel="icon" href="{{ asset($generalSetting?->favicon ?: 'assets/images/favicon.jfif') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <style>
    body { font-family: 'Hind Siliguri', 'Inter', system-ui, sans-serif; }
    h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
    .subtle-grid {
      background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
      background-size: 24px 24px;
    }
  </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased relative overflow-x-hidden">
  <div class="fixed inset-0 subtle-grid opacity-50 pointer-events-none"></div>

  <div class="relative max-w-2xl mx-auto px-4 py-10">
    <!-- Logo -->
    <div class="text-center mb-6">
      <a href="{{ route('homepage') }}" class="inline-flex items-center justify-center">
        <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-12 w-auto object-contain" />
      </a>
    </div>

    <!-- Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-200/50 p-6 sm:p-8 space-y-6">
      <div class="text-center space-y-1">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#eaf7ee] text-[#005a2b] text-xs font-semibold">
          প্রতিষ্ঠান নিবন্ধন
        </span>
        <h1 class="font-display text-2xl font-extrabold text-slate-900">আপনার প্রতিষ্ঠান রেজিস্ট্রেশন করুন</h1>
        <p class="text-xs sm:text-sm text-slate-500">শুরু করতে নিচের ২টি সহজ ধাপ সম্পন্ন করুন</p>
      </div>

      <!-- Stepper -->
      <div class="grid grid-cols-2 gap-2 pt-2">
        <div id="stepInd1" class="flex items-center gap-2 p-2.5 rounded-xl bg-[#eaf7ee] border border-[#007a33]/40 text-[#005a2b] text-xs font-semibold">
          <span class="w-6 h-6 rounded-full bg-[#005a2b] text-white flex items-center justify-center shrink-0">১</span>
          <span class="truncate">প্রতিষ্ঠানের তথ্য</span>
        </div>
        <div id="stepInd2" class="flex items-center gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-500 text-xs font-semibold">
          <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center shrink-0">২</span>
          <span class="truncate">অ্যাডমিনের তথ্য</span>
        </div>
      </div>

      @if ($errors->any())
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-start gap-2.5">
          <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <form id="registerForm" method="POST" action="{{ route('register.submit') }}" enctype="multipart/form-data" novalidate class="space-y-5">
        @csrf

        <!-- STEP 1: Institution Details -->
        <div id="step1" class="space-y-4">
          <div class="grid sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">প্রতিষ্ঠানের নাম *</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"><i data-lucide="building-2" class="w-4 h-4"></i></span>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="যেমন: আইডিয়াল স্কুল অ্যান্ড কলেজ" class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">প্রতিষ্ঠানের ধরন *</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"><i data-lucide="layers" class="w-4 h-4"></i></span>
                <select name="institution_category_id" required class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33] bg-white">
                  <option value="">ধরন নির্বাচন করুন...</option>
                  @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('institution_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>

          <div class="grid sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">EIIN / রেজিস্ট্রেশন নম্বর (ঐচ্ছিক)</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"><i data-lucide="hash" class="w-4 h-4"></i></span>
                <input type="text" name="eiin" value="{{ old('eiin') }}" placeholder="যেমন: 108234" class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">অফিসিয়াল ফোন (১১ ডিজিট) *</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"><i data-lucide="phone" class="w-4 h-4"></i></span>
                <input type="tel" name="phone" value="{{ old('phone') }}" maxlength="11" minlength="11" pattern="01[3-9][0-9]{8}" inputmode="numeric" required placeholder="017XXXXXXXX" class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
              </div>
            </div>
          </div>

          <div class="grid sm:grid-cols-2 gap-4 items-center">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">অফিসিয়াল ইমেইল *</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"><i data-lucide="mail" class="w-4 h-4"></i></span>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="info@school.edu.bd" class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
              </div>
            </div>
            <div class="flex items-center gap-3">
              <img id="schoolLogoPreview" src="" alt="Logo" class="hidden w-12 h-12 rounded-xl object-contain border border-slate-200 p-1" />
              <div class="flex-1">
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">প্রতিষ্ঠানের লোগো (ঐচ্ছিক)</label>
                <input type="file" name="logo" accept="image/*" data-preview="#schoolLogoPreview" class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 cursor-pointer" />
              </div>
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">সম্পূর্ণ ঠিকানা *</label>
            <div class="relative">
              <span class="absolute left-3.5 top-3 text-slate-400"><i data-lucide="map-pin" class="w-4 h-4"></i></span>
              <textarea name="address" rows="2" required placeholder="প্রতিষ্ঠানের সম্পূর্ণ ঠিকানা লিখুন..." class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]">{{ old('address') }}</textarea>
            </div>
          </div>

          <div class="flex justify-end pt-2">
            <button type="button" onclick="goToStep(2)" class="px-6 py-2.5 text-sm font-semibold text-white bg-[#005a2b] hover:bg-[#004420] rounded-full shadow-sm transition inline-flex items-center gap-2">
              পরবর্তী ধাপ
              <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
          </div>
        </div>

        <!-- STEP 2: Institute Admin Details -->
        <div id="step2" class="hidden space-y-4">
          <div class="grid sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">অ্যাডমিনের নাম *</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"><i data-lucide="user" class="w-4 h-4"></i></span>
                <input type="text" name="admin_name" value="{{ old('admin_name') }}" required placeholder="অ্যাডমিনের পুরো নাম লিখুন" class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">অ্যাডমিনের ইমেইল *</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"><i data-lucide="mail" class="w-4 h-4"></i></span>
                <input type="email" name="admin_email" value="{{ old('admin_email') }}" required placeholder="admin@school.edu.bd" class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
              </div>
            </div>
          </div>

          <div class="grid sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">অ্যাডমিনের ফোন (১১ ডিজিট) *</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"><i data-lucide="phone" class="w-4 h-4"></i></span>
                <input type="tel" name="admin_phone" value="{{ old('admin_phone') }}" maxlength="11" minlength="11" pattern="01[3-9][0-9]{8}" inputmode="numeric" required placeholder="017XXXXXXXX" class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">পাসওয়ার্ড *</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"><i data-lucide="lock" class="w-4 h-4"></i></span>
                <input type="password" name="password" minlength="8" required placeholder="কমপক্ষে ৮ অক্ষর" class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#007a33] focus:border-[#007a33]" />
              </div>
            </div>
          </div>

          <div class="flex items-center gap-3 pt-1">
            <img id="adminPhotoPreview" src="" alt="Admin" class="hidden w-12 h-12 rounded-full object-cover border border-slate-200" />
            <div class="flex-1">
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">অ্যাডমিনের ছবি (ঐচ্ছিক)</label>
              <input type="file" name="admin_photo" accept="image/*" data-preview="#adminPhotoPreview" class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 cursor-pointer" />
            </div>
          </div>

          <div class="flex items-center justify-between pt-2">
            <button type="button" onclick="goToStep(1)" class="px-5 py-2.5 text-sm font-semibold text-slate-700 border border-slate-300 hover:bg-slate-50 rounded-full transition inline-flex items-center gap-1.5">
              <i data-lucide="arrow-left" class="w-4 h-4"></i>
              পূর্ববর্তী ধাপ
            </button>
            <button type="submit" class="px-6 py-2.5 text-sm font-semibold text-white bg-[#005a2b] hover:bg-[#004420] rounded-full shadow-sm transition inline-flex items-center gap-2">
              রেজিস্ট্রেশন সম্পন্ন করুন
              <i data-lucide="check-circle-2" class="w-4 h-4"></i>
            </button>
          </div>
        </div>
      </form>
    </div>

    <div class="text-center mt-6 text-xs text-slate-600">
      ইতিমধ্যেই অ্যাকাউন্ট আছে?
      <a href="{{ route('login') }}" class="font-semibold text-[#005a2b] hover:underline">লগইন করুন</a>
    </div>
  </div>

  <script>
    lucide.createIcons();

    

    function goToStep(step) {
      if (step > 1) {
        const currentStepEl = document.getElementById('step' + (step - 1));
        const inputs = currentStepEl.querySelectorAll('input[required], select[required], textarea[required]');
        for (const inp of inputs) {
          if (!inp.checkValidity()) {
            inp.reportValidity();
            return;
          }
        }
      }

      [1, 2].forEach(s => {
        document.getElementById('step' + s).classList.toggle('hidden', s !== step);
        const ind = document.getElementById('stepInd' + s);
        const badge = ind.querySelector('span:first-child');
        if (s === step) {
          ind.className = 'flex items-center gap-2 p-2.5 rounded-xl bg-[#eaf7ee] border border-[#007a33]/40 text-[#005a2b] text-xs font-semibold';
          badge.className = 'w-6 h-6 rounded-full bg-[#005a2b] text-white flex items-center justify-center shrink-0';
        } else if (s < step) {
          ind.className = 'flex items-center gap-2 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold';
          badge.className = 'w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0';
        } else {
          ind.className = 'flex items-center gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-500 text-xs font-semibold';
          badge.className = 'w-6 h-6 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center shrink-0';
        }
      });
    }

    

    // 11-digit numeric enforcement for phone inputs
    document.addEventListener('input', (e) => {
      if (e.target.matches('input[type="tel"]')) {
        e.target.value = e.target.value.replace(/\D/g, '').slice(0, 11);
      }
    });

    // Live image preview
    document.addEventListener('change', (e) => {
      const input = e.target;
      if (!input.matches('input[type="file"][data-preview]')) return;
      const file = input.files && input.files[0];
      if (!file || !file.type.startsWith('image/')) return;
      const preview = document.querySelector(input.getAttribute('data-preview'));
      if (!preview) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        preview.src = ev.target.result;
        preview.classList.remove('hidden');
      };
      reader.readAsDataURL(file);
    });

    // Save & restore registration form draft + current step in localStorage
    (function () {
      const STORAGE_KEY = 'school_register_draft';
      const STEP_KEY = 'school_register_step';
      const form = document.getElementById('registerForm');
      if (!form) return;

      // Restore saved fields
      try {
        const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
        Object.entries(saved).forEach(([name, val]) => {
          const el = form.querySelector(`[name="${name}"]`);
          if (el && el.type !== 'password' && el.type !== 'file') {
            el.value = val;
          }
        });
        if (saved.plan_id) {
          updateRanges();
          if (saved.student_range) {
            const rangeEl = document.getElementById('regRangeSelect');
            if (rangeEl) rangeEl.value = saved.student_range;
            updateSummary();
          }
        }
        const savedStep = parseInt(localStorage.getItem(STEP_KEY) || '1', 10);
        if (savedStep >= 1 && savedStep <= 2) {
          // Restore step without re-triggering required validation
          [1, 2].forEach(s => {
            document.getElementById('step' + s).classList.toggle('hidden', s !== savedStep);
            const ind = document.getElementById('stepInd' + s);
            const badge = ind.querySelector('span:first-child');
            if (s === savedStep) {
              ind.className = 'flex items-center gap-2 p-2.5 rounded-xl bg-[#eaf7ee] border border-[#007a33]/40 text-[#005a2b] text-xs font-semibold';
              badge.className = 'w-6 h-6 rounded-full bg-[#005a2b] text-white flex items-center justify-center shrink-0';
            } else if (s < savedStep) {
              ind.className = 'flex items-center gap-2 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold';
              badge.className = 'w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0';
            } else {
              ind.className = 'flex items-center gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-500 text-xs font-semibold';
              badge.className = 'w-6 h-6 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center shrink-0';
            }
          });
        }
      } catch (e) {}

      // Save on input/change
      function saveDraft() {
        const data = {};
        form.querySelectorAll('input, select, textarea').forEach(el => {
          if (!el.name || el.name === '_token' || el.type === 'password' || el.type === 'file') return;
          data[el.name] = el.value;
        });
        localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
      }

      form.addEventListener('input', saveDraft);
      form.addEventListener('change', saveDraft);

      // Hook goToStep to also persist current step
      const origGoToStep = window.goToStep;
      window.goToStep = function (step) {
        origGoToStep(step);
        if (!document.getElementById('step' + step).classList.contains('hidden')) {
          localStorage.setItem(STEP_KEY, String(step));
        }
      };

      // Validate all steps on submit; jump to the first step with an invalid/missing field
      form.addEventListener('submit', (e) => {
        for (const s of [1, 2]) {
          const stepEl = document.getElementById('step' + s);
          const fields = stepEl.querySelectorAll('input, select, textarea');
          for (const field of fields) {
            if (!field.checkValidity()) {
              e.preventDefault();
              [1, 2].forEach(n => {
                document.getElementById('step' + n).classList.toggle('hidden', n !== s);
                const ind = document.getElementById('stepInd' + n);
                const badge = ind.querySelector('span:first-child');
                if (n === s) {
                  ind.className = 'flex items-center gap-2 p-2.5 rounded-xl bg-[#eaf7ee] border border-[#007a33]/40 text-[#005a2b] text-xs font-semibold';
                  badge.className = 'w-6 h-6 rounded-full bg-[#005a2b] text-white flex items-center justify-center shrink-0';
                } else if (n < s) {
                  ind.className = 'flex items-center gap-2 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold';
                  badge.className = 'w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0';
                } else {
                  ind.className = 'flex items-center gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-500 text-xs font-semibold';
                  badge.className = 'w-6 h-6 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center shrink-0';
                }
              });
              localStorage.setItem(STEP_KEY, String(s));
              field.focus();
              field.reportValidity();
              return;
            }
          }
        }

        localStorage.removeItem(STORAGE_KEY);
        localStorage.removeItem(STEP_KEY);
      });
    })();
  </script>
</body>
</html>
