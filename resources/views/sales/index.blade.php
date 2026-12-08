@extends('layouts.app', ['header' => 'Sales Invoices History'])

@section('content')
<div class="space-y-4">
    <!-- Top Summary & Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-3.5 border border-slate-200 rounded shadow-sm">
        <div class="flex items-center gap-4">
            <div>
                <span class="text-xs text-slate-500 font-medium">Today's Sales:</span>
                <span class="text-base font-bold font-mono text-emerald-700 ml-1">{{ $currency }}{{ number_format($todayTotal, 2) }}</span>
            </div>
            <div class="h-4 w-px bg-slate-200"></div>
            <div>
                <span class="text-xs text-slate-500 font-medium">This Month:</span>
                <span class="text-base font-bold font-mono text-slate-900 ml-1">{{ $currency }}{{ number_format($monthTotal, 2) }}</span>
            </div>
        </div>

        <div>
            <a href="{{ route('pos') }}" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-semibold shadow-sm flex items-center gap-1.5 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                + New POS Sale (F2)
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-3 border border-slate-200 rounded shadow-sm">
        <form action="{{ route('sales.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-2 text-xs">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Invoice / Customer / Mobile..."
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-emerald-500">
            </div>

            <div>
                <select name="payment_method" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-emerald-500">
                    <option value="">All Payment Methods</option>
                    <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="upi" {{ request('payment_method') === 'upi' ? 'selected' : '' }}>UPI / QR</option>
                    <option value="credit" {{ request('payment_method') === 'credit' ? 'selected' : '' }}>Udhaar / Credit</option>
                    <option value="card" {{ request('payment_method') === 'card' ? 'selected' : '' }}>Card</option>
                    <option value="bank" {{ request('payment_method') === 'bank' ? 'selected' : '' }}>Bank</option>
                    <option value="split" {{ request('payment_method') === 'split' ? 'selected' : '' }}>Split</option>
                </select>
            </div>

            <div>
                <select name="payment_status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-emerald-500">
                    <option value="">All Payment Status</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="partial" {{ request('payment_status') === 'partial' ? 'selected' : '' }}>Partial</option>
                    <option value="due" {{ request('payment_status') === 'due' ? 'selected' : '' }}>Due (Udhaar)</option>
                </select>
            </div>

            <div class="flex items-center gap-1">
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="w-full px-2 py-1.5 border border-slate-300 rounded text-xs">
                <span class="text-slate-400">to</span>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="w-full px-2 py-1.5 border border-slate-300 rounded text-xs">
            </div>

            <div class="flex items-center gap-1">
                <button type="submit" class="flex-1 py-1.5 px-3 bg-slate-800 hover:bg-slate-900 text-white rounded text-xs font-semibold">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'payment_method', 'payment_status', 'from_date', 'to_date']))
                    <a href="{{ route('sales.index') }}" class="py-1.5 px-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded text-xs">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Sales Table -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2.5 font-semibold">Invoice No</th>
                        <th class="px-3 py-2.5 font-semibold">Date & Time</th>
                        <th class="px-3 py-2.5 font-semibold">Customer</th>
                        <th class="px-3 py-2.5 font-semibold text-center">Items</th>
                        <th class="px-3 py-2.5 font-semibold">Payment</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Grand Total</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Paid</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Due</th>
                        <th class="px-3 py-2.5 font-semibold text-center">Status</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sales as $sale)
                    <tr class="hover:bg-slate-50/70 {{ $sale->status === 'cancelled' ? 'bg-red-50/30 line-through text-slate-400' : '' }}">
                        <td class="px-3 py-2.5 font-mono font-bold">
                            <a href="{{ route('sales.show', $sale->id) }}" class="text-emerald-700 hover:underline">
                                {{ $sale->invoice_no }}
                            </a>
                        </td>
                        <td class="px-3 py-2.5 text-slate-500 font-mono text-[11px]">
                            {{ $sale->sale_date->format('d/m/Y h:i A') }}
                        </td>
                        <td class="px-3 py-2.5">
                            <span class="font-medium text-slate-800">{{ $sale->customer ? $sale->customer->name : 'Walk-in' }}</span>
                            @if($sale->customer && $sale->customer->mobile)
                                <span class="block text-[10px] text-slate-400 font-mono">{{ $sale->customer->mobile }}</span>
                            @endif
                        </td>
                        <td class="px-3 py-2.5 text-center font-mono">
                            {{ $sale->items->count() }}
                        </td>
                        <td class="px-3 py-2.5">
                            <span class="text-[10px] uppercase font-mono px-1.5 py-0.5 rounded font-semibold {{ $sale->payment_method === 'cash' ? 'bg-emerald-100 text-emerald-800' : ($sale->payment_method === 'upi' ? 'bg-indigo-100 text-indigo-800' : ($sale->payment_method === 'credit' ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-800')) }}">
                                {{ $sale->payment_method }}
                            </span>
                        </td>
                        <td class="px-3 py-2.5 text-right font-mono font-bold text-slate-900">
                            {{ $currency }}{{ number_format($sale->grand_total, 2) }}
                        </td>
                        <td class="px-3 py-2.5 text-right font-mono text-emerald-700">
                            {{ $currency }}{{ number_format($sale->paid_amount, 2) }}
                        </td>
                        <td class="px-3 py-2.5 text-right font-mono {{ $sale->due_amount > 0 ? 'text-red-600 font-bold' : 'text-slate-400' }}">
                            {{ $currency }}{{ number_format($sale->due_amount, 2) }}
                        </td>
                        <td class="px-3 py-2.5 text-center">
                            @if($sale->status === 'cancelled')
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700">Cancelled</span>
                            @else
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold capitalize {{ $sale->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $sale->payment_status }}
                                </span>
                            @endif
                        </td>
                        <td class="px-3 py-2.5 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('sales.show', $sale->id) }}" class="text-slate-600 hover:text-emerald-700 font-medium">
                                    View
                                </a>
                                <a href="{{ route('sales.receipt', ['id' => $sale->id, 'format' => 'thermal']) }}" target="_blank" title="80mm Thermal Print" class="text-slate-400 hover:text-slate-700">
                                    🖨️
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-3 py-8 text-center text-slate-400">
                            No sales invoices matching filter criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
        <div class="p-3 border-t border-slate-200 bg-slate-50">
            {{ $sales->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
