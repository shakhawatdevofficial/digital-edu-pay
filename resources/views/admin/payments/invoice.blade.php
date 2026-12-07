<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Invoice #{{ $payment->invoice_number }} — {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <style>
    @media print {
      .no-print { display: none !important; }
      body { background: #fff !important; }
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 py-10 px-4">
  <div class="max-w-3xl mx-auto space-y-5">
    <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-8 sm:p-10 space-y-7">
      <!-- Top Header: Logo + INVOICE + QR Code -->
      <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-6 border-b border-slate-200">
        <div class="space-y-2.5">
          <img src="{{ asset($generalSetting?->logo ?: 'assets/images/logo.png') }}" alt="{{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}" class="h-11 w-auto object-contain" />
          <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">INVOICE</h1>
          <div class="text-xs text-slate-600 space-y-0.5">
            <p>Invoice No: <strong class="text-slate-900">#{{ $payment->invoice_number }}</strong></p>
            <p>Date: {{ $payment->paid_at ? $payment->paid_at->format('d M Y, h:i A') : $payment->created_at->format('d M Y, h:i A') }}</p>
          </div>
        </div>

        <div class="text-center shrink-0">
          <img
            src="https://api.qrserver.com/v1/create-qr-code/?size=105x105&data={{ urlencode(route('admin.payments.invoice', $payment)) }}"
            alt="Verify Invoice QR"
            class="w-24 h-24 mx-auto border border-slate-200 rounded-lg p-1 bg-white"
          />
          <p class="text-[11px] text-slate-500 mt-1.5">Scan to verify invoice</p>
        </div>
      </div>

      <!-- Bill To & Payment Details -->
      <div class="grid sm:grid-cols-2 gap-6 text-xs">
        <div class="space-y-1">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Bill To</p>
          <p class="text-sm font-bold text-slate-900">{{ $payment->user?->institution?->name ?? ($payment->user?->name ?? 'N/A') }}</p>
          <p class="text-slate-600">{{ $payment->user?->email ?? '' }}</p>
        </div>

        <div class="sm:text-right space-y-1">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Payment Details</p>
          <p class="text-slate-600">Method: <strong class="text-slate-900">{{ $payment->payment_method ?? 'N/A' }}</strong></p>
          <p class="text-slate-600">Transaction ID: <strong class="text-slate-900 font-mono">{{ $payment->transaction_id ?? '-' }}</strong></p>
          <p class="text-slate-600">Plan: <strong class="text-slate-900">{{ $payment->plan?->name ?? 'N/A' }}</strong> ({{ $payment->student_range ?? '-' }})</p>
        </div>
      </div>

      <!-- Description Table -->
      <div class="border border-slate-200 rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse text-xs sm:text-sm">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500">
              <th class="px-4 py-3 font-semibold">Description</th>
              <th class="px-4 py-3 font-semibold text-right">Amount</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr>
              <td class="px-4 py-3 text-slate-800">{{ ucfirst($payment->billing_cycle ?? 'monthly') }} Plan Fee ({{ $payment->plan?->name ?? 'Plan' }} — {{ $payment->student_range ?? '-' }})</td>
              <td class="px-4 py-3 text-right font-medium text-slate-900">&#2547;{{ number_format($payment->subtotal, 2) }}</td>
            </tr>
            <tr>
              <td class="px-4 py-3 text-slate-800">One-Time Setup Charge</td>
              <td class="px-4 py-3 text-right font-medium text-slate-900">&#2547;{{ number_format($payment->subscription?->setup_charge ?? 0, 2) }}</td>
            </tr>
            <tr>
              <td class="px-4 py-3 text-slate-800">Subtotal</td>
              <td class="px-4 py-3 text-right font-medium text-slate-900">&#2547;{{ number_format($payment->subtotal, 2) }}</td>
            </tr>
            <tr>
              <td class="px-4 py-3 text-slate-800">VAT</td>
              <td class="px-4 py-3 text-right font-medium text-slate-900">&#2547;{{ number_format($payment->vat_amount, 2) }}</td>
            </tr>
            @if ($payment->discount_amount > 0)
              <tr>
                <td class="px-4 py-3 text-rose-600">Discount</td>
                <td class="px-4 py-3 text-right font-medium text-rose-600">-&#2547;{{ number_format($payment->discount_amount, 2) }}</td>
              </tr>
            @endif
          </tbody>
        </table>
      </div>

      <!-- Footer: Note + PAID Stamp + Total -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 pt-2">
        <div class="text-xs text-slate-500 space-y-0.5">
          <p>Thank you for choosing {{ $generalSetting?->site_title ?: 'Digital Edu Pay' }}.</p>
          <p>This is a computer-generated invoice.</p>
        </div>

        <div class="flex items-center gap-6">
          @if ($payment->status === 'paid')
            <span class="px-4 py-1 border-2 border-emerald-600 text-emerald-700 font-extrabold text-sm tracking-widest rounded-md -rotate-6 select-none">
              PAID
            </span>
          @endif

          <div class="w-44 space-y-1 text-xs sm:text-sm">
            <div class="flex justify-between text-slate-600">
              <span>Total:</span>
              <span class="font-semibold text-slate-900">&#2547;{{ number_format($payment->total_amount, 2) }}</span>
            </div>
            <div class="flex justify-between font-bold text-emerald-600">
              <span>Paid:</span>
              <span>&#2547;{{ number_format($payment->status === 'paid' ? $payment->total_amount : 0, 2) }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Actions -->
    <div class="no-print flex items-center justify-between">
      <a href="{{ route('admin.payments.index') }}" class="text-xs font-medium text-slate-600 hover:text-slate-900">&larr; Back to Payments</a>
      <button type="button" onclick="window.print()" class="px-5 py-2 text-xs font-bold rounded-md bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs cursor-pointer">
        Print Invoice
      </button>
    </div>
  </div>
</body>
</html>
