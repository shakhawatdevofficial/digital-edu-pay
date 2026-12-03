<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $studentFee->invoice_number }} — {{ $studentFee->school?->institution?->name ?? ($generalSetting?->site_title ?: 'Digital Edu Pay') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: #ffffff !important; }
            .print\:hidden { display: none !important; }
            .invoice-card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-[#f8f9fa] text-[#171717] antialiased min-h-screen py-8 px-4">
    @php
        $institution = $studentFee->school?->institution;
        $logoPath = $institution?->logo ?: ($generalSetting?->logo ?: 'assets/images/logo.png');
        $instituteName = $institution?->name ?? $studentFee->school?->name ?? ($generalSetting?->site_title ?: 'Digital Edu Pay');
        $receiptUrl = url()->current();

        $stampColors = $studentFee->status === 'paid'
            ? 'border-emerald-600 text-emerald-600 bg-emerald-50/40'
            : 'border-amber-500 text-amber-600 bg-amber-50/40';
    @endphp

    <div class="max-w-3xl mx-auto space-y-4">
        @if(session('success'))
            <div class="print:hidden p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="invoice-card bg-white border border-[#dfdfdf] rounded-lg p-8 shadow-sm space-y-8">
            <!-- Top Header: Institute Logo & Name Left, QR Right -->
            <div class="flex items-start justify-between gap-6 border-b border-[#ededed] pb-6">
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <img src="{{ asset($logoPath) }}" alt="{{ $instituteName }}" class="h-11 w-auto object-contain">
                        <div>
                            <p class="text-sm font-bold text-[#171717]">{{ $instituteName }}</p>
                            @if($institution?->address)
                                <p class="text-[11px] text-[#707070]">{{ $institution->address }}</p>
                            @endif
                        </div>
                    </div>
                    <h1 class="text-xl font-bold text-[#171717]">INVOICE</h1>
                    <p class="text-xs text-[#707070] mt-0.5">Invoice No: <span class="font-mono font-semibold text-[#171717]">#{{ $studentFee->invoice_number }}</span></p>
                    <p class="text-xs text-[#707070]">Billing Month: <span class="font-medium text-[#171717]">{{ date('F', mktime(0, 0, 0, $studentFee->month, 1)) }} {{ $studentFee->year }}</span></p>
                    <p class="text-xs text-[#707070]">Date: {{ ($studentFee->paid_at ?? $studentFee->created_at)->format('d M Y, h:i A') }}</p>
                </div>

                <div class="text-right flex flex-col items-end">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=96x96&data={{ urlencode($receiptUrl) }}"
                         alt="Invoice QR Code"
                         class="w-24 h-24 border border-[#ededed] rounded p-1 bg-white">
                    <span class="text-[10px] text-[#707070] mt-1">Scan to verify invoice</span>
                </div>
            </div>

            <!-- Bill To & Payment Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-[#707070] mb-1.5">Student &amp; Parent</p>
                    <p class="text-sm font-semibold text-[#171717]">{{ $studentFee->student?->name ?? 'N/A' }}</p>
                    <p class="text-[#707070]">Class: {{ $studentFee->schoolClass?->name ?? 'N/A' }} | Roll: {{ $studentFee->student?->roll_number ?? 'N/A' }}</p>
                    @if($studentFee->paidByParent)
                        <p class="text-[#707070] mt-1">Paid By: {{ $studentFee->paidByParent->name }} ({{ $studentFee->paidByParent->phone ?: $studentFee->paidByParent->email }})</p>
                    @endif
                </div>
                <div class="sm:text-right">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-[#707070] mb-1.5">Payment Details</p>
                    <p class="text-[#171717]"><span class="text-[#707070]">Method:</span> <span class="font-medium">{{ $studentFee->payment_method ?? 'Pending' }}</span></p>
                    @if($studentFee->transaction_id)
                        <p class="text-[#171717]"><span class="text-[#707070]">Transaction ID:</span> <span class="font-mono">{{ $studentFee->transaction_id }}</span></p>
                    @endif
                    <p class="text-[#171717]"><span class="text-[#707070]">Group:</span> <span class="font-medium">{{ $studentFee->student?->studentGroup?->name ?? 'Regular' }}</span></p>
                </div>
            </div>

            <!-- Breakdown Table -->
            <div class="border border-[#ededed] rounded-md overflow-hidden">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#fafafa] border-b border-[#ededed] text-[11px] font-medium text-[#707070] uppercase">
                            <th class="py-3 px-4">Description</th>
                            <th class="py-3 px-4 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ededed]">
                        <tr>
                            <td class="py-3 px-4 text-[#171717]">
                                Monthly Tuition Fee ({{ $studentFee->schoolClass?->name ?? 'Class' }} &ndash; {{ date('F Y', mktime(0, 0, 0, $studentFee->month, 1, $studentFee->year)) }})
                            </td>
                            <td class="py-3 px-4 text-right font-medium text-[#171717]">&#2547;{{ number_format($studentFee->base_fee, 2) }}</td>
                        </tr>
                        @if($studentFee->discount_amount > 0)
                            <tr>
                                <td class="py-2.5 px-4 text-emerald-600 font-medium">
                                    Student Group Discount {{ $studentFee->student?->studentGroup ? '(' . $studentFee->student->studentGroup->name . ')' : '' }}
                                </td>
                                <td class="py-2.5 px-4 text-right text-emerald-600 font-medium">-&#2547;{{ number_format($studentFee->discount_amount, 2) }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Bottom Right: Status Stamp & Total Paid -->
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-6 pt-2">
                <div class="text-[11px] text-[#707070]">
                    <p>Thank you for choosing {{ $instituteName }}.</p>
                    <p>This is a computer-generated invoice.</p>
                </div>

                <div class="flex items-center gap-6 ml-auto">
                    <div class="border-2 rounded-md px-4 py-1.5 text-sm font-extrabold tracking-widest uppercase -rotate-6 select-none {{ $stampColors }}">
                        {{ strtoupper($studentFee->status) }}
                    </div>

                    <div class="text-right space-y-1 text-xs min-w-[160px]">
                        <div class="flex justify-between gap-4 text-[#707070]">
                            <span>Total:</span>
                            <span class="font-semibold text-[#171717]">&#2547;{{ number_format($studentFee->total_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between gap-4 text-sm font-bold text-emerald-600 border-t border-[#ededed] pt-1">
                            <span>Paid:</span>
                            <span>&#2547;{{ $studentFee->status === 'paid' ? number_format($studentFee->total_amount, 2) : '0.00' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions (Hidden on Print) -->
        <div class="print:hidden flex items-center justify-between pt-2">
            <a href="{{ route('parent.fees.index') }}" class="text-xs text-[#707070] hover:text-[#171717]">&larr; Back to Fees</a>
            <button type="button" onclick="window.print()"
                    class="px-4 py-2 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition cursor-pointer">
                Print Invoice
            </button>
        </div>
    </div>
</body>
</html>
