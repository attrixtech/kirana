@php
    $currency = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Khata Statement - {{ $customer->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; font-size: 12px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="bg-white p-6 text-slate-800" onload="window.print()">
    <div class="no-print mb-4 text-center">
        <button onclick="window.print()" class="px-4 py-1.5 bg-emerald-600 text-white rounded text-xs font-semibold">Print Statement</button>
        <button onclick="window.close()" class="px-4 py-1.5 bg-slate-500 text-white rounded text-xs ml-2">Close</button>
    </div>

    <div class="max-w-3xl mx-auto border border-slate-300 p-6 rounded">
        <!-- Shop Header -->
        <div class="flex items-start justify-between border-b border-slate-200 pb-3">
            <div>
                <h1 class="text-lg font-bold text-slate-900">{{ \App\Models\Setting::get('shop_name', config('branding.name')) }}</h1>
                <p class="text-xs text-slate-500">{{ \App\Models\Setting::get('shop_address', \App\Support\CountryProfile::fullAddress()) }}</p>
                <p class="text-xs text-slate-500">Mob: {{ \App\Models\Setting::get('shop_mobile', \App\Support\CountryProfile::phone()) }}</p>
            </div>
            <div class="text-right">
                <span class="px-2 py-0.5 bg-slate-100 rounded text-xs font-bold uppercase">CUSTOMER KHATA STATEMENT</span>
                <p class="text-xs text-slate-500 mt-1">Generated: {{ now()->format('d/m/Y h:i A') }}</p>
            </div>
        </div>

        <!-- Customer Summary -->
        <div class="grid grid-cols-2 gap-4 py-3 border-b border-slate-200 text-xs">
            <div>
                <p class="text-[10px] text-slate-400 uppercase font-bold">Account Holder</p>
                <p class="font-bold text-slate-900 text-sm">{{ $customer->name }}</p>
                <p class="text-slate-600 font-mono">Mobile: {{ $customer->mobile }}</p>
                @if($customer->address) <p class="text-slate-500">{{ $customer->address }}</p> @endif
            </div>
            <div class="text-right">
                <p class="text-[10px] text-slate-400 uppercase font-bold">Current Outstanding Balance</p>
                <p class="text-xl font-bold font-mono text-red-600">{{ $currency }}{{ number_format($customer->current_balance, 2) }}</p>
            </div>
        </div>

        <!-- Ledger Entries Table -->
        <table class="w-full text-left text-xs my-4 border-collapse">
            <thead class="bg-slate-50 text-slate-700 border-y border-slate-300">
                <tr>
                    <th class="py-2 px-2 font-semibold">Date</th>
                    <th class="py-2 px-2 font-semibold">Description</th>
                    <th class="py-2 px-2 font-semibold">Method</th>
                    <th class="py-2 px-2 font-semibold text-right">Debit (+)</th>
                    <th class="py-2 px-2 font-semibold text-right">Credit (-)</th>
                    <th class="py-2 px-2 font-semibold text-right">Balance ({{ trim($currency) }})</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 font-mono text-[11px]">
                @foreach($customer->ledgers as $l)
                    <tr>
                        <td class="py-2 px-2 text-slate-600">{{ $l->date->format('d/m/Y') }}</td>
                        <td class="py-2 px-2 font-sans font-medium text-slate-900">{{ $l->description }}</td>
                        <td class="py-2 px-2 uppercase text-[10px] text-slate-500">{{ $l->payment_method ?: '-' }}</td>
                        <td class="py-2 px-2 text-right text-red-600 font-bold">{{ $l->debit > 0 ? $currency . number_format($l->debit, 2) : '-' }}</td>
                        <td class="py-2 px-2 text-right text-emerald-700 font-bold">{{ $l->credit > 0 ? $currency . number_format($l->credit, 2) : '-' }}</td>
                        <td class="py-2 px-2 text-right font-bold text-slate-900">{{ $currency }}{{ number_format($l->balance, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-t border-slate-200 pt-3 text-center text-xs text-slate-500">
            <p>Please clear the pending balance at your earliest convenience. Thank you!</p>
            @if(filled(config('branding.powered_by')))
                <p class="text-[10px] text-slate-400 mt-1">{{ config('branding.powered_by') }}</p>
            @endif
        </div>
    </div>
</body>
</html>
