<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt — {{ $institution->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: #ffffff !important; }
            .print\:hidden { display: none !important; }
        }
    </style>
</head>
<body class="bg-[#f8f9fa] text-[#171717] antialiased min-h-screen py-8 px-4">
    <div class="max-w-2xl mx-auto space-y-4">
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-8 shadow-sm space-y-6">
            <div class="flex items-start justify-between border-b border-[#ededed] pb-5">
                <div>
                    <p class="text-base font-bold text-[#171717]">{{ $institution->name }}</p>
                    <h1 class="text-lg font-bold text-emerald-600 mt-1">PAYMENT RECEIPT</h1>
                    <p class="text-xs text-[#707070] font-mono">Txn: {{ $txnId }}</p>
                    <p class="text-xs text-[#707070]">Method: {{ $methodLabel }}</p>
                </div>
                <span class="px-3 py-1 rounded border-2 border-emerald-600 text-emerald-600 font-bold text-xs uppercase -rotate-6">
                    PAID
                </span>
            </div>

            <div class="border border-[#ededed] rounded-md overflow-hidden">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#fafafa] border-b border-[#ededed] text-[11px] font-medium text-[#707070] uppercase">
                            <th class="py-2.5 px-4">Month</th>
                            <th class="py-2.5 px-4">Invoice</th>
                            <th class="py-2.5 px-4 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ededed]">
                        @foreach($fees as $fee)
                            <tr>
                                <td class="py-2.5 px-4 font-medium text-[#171717]">{{ date('F Y', mktime(0, 0, 0, $fee->month, 1, $fee->year)) }}</td>
                                <td class="py-2.5 px-4 font-mono text-[#707070]">{{ $fee->invoice_number }}</td>
                                <td class="py-2.5 px-4 text-right font-medium text-[#171717]">&#2547;{{ number_format($fee->total_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-between items-center pt-2 text-sm font-bold">
                <span>Total Paid</span>
                <span class="text-emerald-600">&#2547;{{ number_format($totalPaid, 2) }}</span>
            </div>
        </div>

        <div class="print:hidden flex justify-between">
            <a href="{{ route('public.pay.show', $institution->slug) }}" class="text-xs text-[#707070] hover:text-[#171717]">&larr; Back to Payment Portal</a>
            <button type="button" onclick="window.print()" class="px-4 py-2 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer">
                Print Receipt
            </button>
        </div>
    </div>
</body>
</html>
