<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Fees — {{ $institution->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f8f9fa] text-[#171717] antialiased min-h-screen py-8 px-4">
    <div class="max-w-2xl mx-auto space-y-6">
        <!-- School Header Card -->
        <div class="bg-white border border-[#dfdfdf] rounded-xl overflow-hidden shadow-xs">
            <div class="p-6 flex items-center gap-4">
                @if($institution->logo)
                    <img src="{{ asset($institution->logo) }}" alt="{{ $institution->name }}"
                         class="w-14 h-14 rounded-lg object-contain border border-[#dfdfdf] bg-white p-1 shrink-0">
                @endif
                <div>
                    <h1 class="text-lg font-bold text-[#171717]">{{ $institution->name }}</h1>
                    @if($institution->address)
                        <p class="text-xs text-[#707070]">{{ $institution->address }}</p>
                    @endif
                    <p class="text-[11px] text-emerald-600 font-medium mt-0.5">Online Tuition Fee Payment Portal</p>
                </div>
            </div>
        </div>

        @if(session('error'))
            <div class="p-3.5 rounded-md bg-red-50 border border-red-200 text-xs text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <!-- Step 1: Find Student -->
        <form method="GET" action="{{ route('public.pay.show', $institution->slug) }}" class="bg-white border border-[#dfdfdf] rounded-xl p-6 space-y-4 text-xs shadow-xs">
            <h2 class="text-sm font-semibold text-[#171717]">Find Student</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-[#171717] mb-1">Select Class <span class="text-red-500">*</span></label>
                    <select name="class_id" required class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md bg-white focus:outline-none focus:border-emerald-500">
                        <option value="">-- Select Class --</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}" {{ ($classId ?? '') == $cls->id ? 'selected' : '' }}>
                                {{ $cls->name }}{{ $cls->section ? ' (' . $cls->section . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-[#171717] mb-1">Roll Number <span class="text-red-500">*</span></label>
                    <input type="number" name="roll_number" value="{{ $rollNumber ?? '' }}" required min="1" placeholder="Enter Roll Number"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium transition cursor-pointer">
                    Find Student
                </button>
            </div>
        </form>

        <!-- Step 2: Student & Unpaid Months -->
        @if($searched)
            @if($student)
                <form id="publicPayForm" method="POST" action="{{ route('public.pay.initiate', $institution->slug) }}" class="bg-white border border-[#dfdfdf] rounded-xl overflow-hidden shadow-xs">
                    @csrf
                    <div class="px-6 py-4 border-b border-[#ededed] bg-[#fafafa] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex items-center gap-3">
                            @if($student->photo)
                                <img src="{{ asset($student->photo) }}" alt="{{ $student->name }}" class="w-10 h-10 rounded-full object-cover border border-[#dfdfdf]">
                            @else
                                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm">
                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="text-xs">
                                <p class="text-sm font-semibold text-[#171717]">{{ $student->name }}</p>
                                <p class="text-[#707070]">Class: {{ $student->schoolClass?->name }} | Roll: {{ $student->roll_number }}</p>
                            </div>
                        </div>
                        <div class="text-xs sm:text-right">
                            <span class="text-[#707070]">Total Payable: </span>
                            <span id="publicTotalText" class="text-base font-bold text-emerald-600">&#2547;0</span>
                        </div>
                    </div>

                    <div class="divide-y divide-[#ededed] text-xs">
                        @forelse($unpaidFees as $fee)
                            <label class="flex items-center justify-between px-6 py-3.5 hover:bg-[#fafafa] cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="fee_ids[]" value="{{ $fee->id }}" data-amount="{{ $fee->total_amount }}"
                                           class="pub-fee-cb rounded border-[#dfdfdf] text-emerald-600 focus:ring-emerald-500">
                                    <div>
                                        <p class="font-medium text-[#171717]">{{ date('F Y', mktime(0, 0, 0, $fee->month, 1, $fee->year)) }}</p>
                                        <p class="text-[11px] text-[#707070] font-mono">{{ $fee->invoice_number }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-[#171717]">&#2547;{{ number_format($fee->total_amount, 0) }}</p>
                                    @if($fee->discount_amount > 0)
                                        <p class="text-[10px] text-emerald-600">Discount: -&#2547;{{ number_format($fee->discount_amount, 0) }}</p>
                                    @endif
                                </div>
                            </label>
                        @empty
                            <div class="p-8 text-center text-xs text-emerald-700 bg-emerald-50/40">
                                No unpaid due fees found for {{ $student->name }}. All fees are paid!
                            </div>
                        @endforelse
                    </div>

                    @if($unpaidFees->isNotEmpty())
                        <div class="px-6 py-4 border-t border-[#ededed] bg-[#fafafa] flex justify-end">
                            <button type="submit" id="publicPayBtn"
                                    class="px-6 py-2.5 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition cursor-pointer">
                                Proceed to Payment
                            </button>
                        </div>
                    @endif
                </form>
            @else
                <div class="bg-white border border-[#dfdfdf] rounded-xl p-6 text-center text-xs text-red-600">
                    No student found with Roll Number <strong>{{ $rollNumber }}</strong> in the selected class.
                </div>
            @endif
        @endif
    </div>

    <script>
        document.querySelectorAll('.pub-fee-cb').forEach(cb => {
            cb.addEventListener('change', function () {
                let total = 0;
                document.querySelectorAll('.pub-fee-cb:checked').forEach(c => {
                    total += Number(c.dataset.amount || 0);
                });
                document.getElementById('publicTotalText').textContent = '৳' + total.toLocaleString();
            });
        });

        document.getElementById('publicPayForm')?.addEventListener('submit', function (e) {
            if (!document.querySelectorAll('.pub-fee-cb:checked').length) {
                e.preventDefault();
                alert('Please select at least one month to pay.');
                return;
            }
            const btn = document.getElementById('publicPayBtn');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Processing...';
                btn.classList.add('opacity-75', 'cursor-not-allowed');
            }
        });
    </script>
</body>
</html>
