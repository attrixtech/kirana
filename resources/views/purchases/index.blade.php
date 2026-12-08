@extends('layouts.app', ['header' => 'Purchases Inward Register'])

@section('content')
<div class="space-y-4">
    <!-- Top Stats & Action -->
    <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-3.5 border border-slate-200 rounded shadow-sm">
        <div class="flex items-center gap-4">
            <div>
                <span class="text-xs text-slate-500 font-medium">Total Inward:</span>
                <span class="text-base font-bold font-mono text-slate-900 ml-1">{{ $currency }}{{ number_format($totalPurchasesAmount, 2) }}</span>
            </div>
            <div class="h-4 w-px bg-slate-200"></div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Payable to Suppliers:</span>
                <span class="text-base font-bold font-mono text-amber-700 ml-1">{{ $currency }}{{ number_format($totalPurchasesDue, 2) }}</span>
            </div>
        </div>

        <div>
            <a href="{{ route('purchases.create') }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs font-semibold shadow-sm flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                + Inward New Purchase
            </a>
        </div>
    </div>

    <!-- Purchases Table -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2.5 font-semibold">Purchase No</th>
                        <th class="px-3 py-2.5 font-semibold">Date</th>
                        <th class="px-3 py-2.5 font-semibold">Supplier</th>
                        <th class="px-3 py-2.5 font-semibold">Supplier Bill #</th>
                        <th class="px-3 py-2.5 font-semibold text-center">Items</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Grand Total</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Paid</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Due</th>
                        <th class="px-3 py-2.5 font-semibold text-center">Payment</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($purchases as $purch)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-3 py-2 font-mono font-bold text-slate-900">
                                <a href="{{ route('purchases.show', $purch->id) }}" class="text-blue-700 hover:underline">
                                    {{ $purch->purchase_no }}
                                </a>
                            </td>
                            <td class="px-3 py-2 text-slate-600 font-mono text-[11px]">
                                {{ $purch->purchase_date->format('d/m/Y') }}
                            </td>
                            <td class="px-3 py-2 text-slate-900 font-medium">
                                {{ $purch->supplier->name }}
                            </td>
                            <td class="px-3 py-2 font-mono text-slate-500">
                                {{ $purch->supplier_invoice_no ?: '-' }}
                            </td>
                            <td class="px-3 py-2 text-center font-mono">
                                {{ $purch->items->count() }}
                            </td>
                            <td class="px-3 py-2 text-right font-mono font-bold text-slate-900">
                                {{ $currency }}{{ number_format($purch->grand_total, 2) }}
                            </td>
                            <td class="px-3 py-2 text-right font-mono text-emerald-700">
                                {{ $currency }}{{ number_format($purch->paid_amount, 2) }}
                            </td>
                            <td class="px-3 py-2 text-right font-mono {{ $purch->due_amount > 0 ? 'text-amber-700 font-bold' : 'text-slate-400' }}">
                                {{ $currency }}{{ number_format($purch->due_amount, 2) }}
                            </td>
                            <td class="px-3 py-2 text-center">
                                <span class="text-[10px] px-1.5 py-0.5 rounded font-semibold capitalize {{ $purch->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $purch->payment_status }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-right">
                                <a href="{{ route('purchases.show', $purch->id) }}" class="text-blue-700 hover:underline font-medium">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-8 text-center text-slate-400">No purchases found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($purchases->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $purchases->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
