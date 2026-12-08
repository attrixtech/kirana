@extends('layouts.app', ['header' => 'Payments & Cash Summary'])

@section('content')
<div class="space-y-4">
    <!-- Daily Cash Summary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Today's Cash Collected</span>
            <div class="text-lg font-bold font-mono text-emerald-800 mt-1">{{ $currency }}{{ number_format($todayCashIn, 2) }}</div>
            <span class="text-[10px] text-slate-400">Cash drawer in-flow</span>
        </div>
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Today's UPI Collected</span>
            <div class="text-lg font-bold font-mono text-indigo-700 mt-1">{{ $currency }}{{ number_format($todayUpiIn, 2) }}</div>
            <span class="text-[10px] text-slate-400">QR code / digital collections</span>
        </div>
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Today's Total Receipts (IN)</span>
            <div class="text-lg font-bold font-mono text-slate-900 mt-1">{{ $currency }}{{ number_format($todayTotalIn, 2) }}</div>
            <span class="text-[10px] text-slate-400">Sales + Khata repayments</span>
        </div>
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Today's Total Payouts (OUT)</span>
            <div class="text-lg font-bold font-mono text-rose-700 mt-1">{{ $currency }}{{ number_format($todayTotalOut, 2) }}</div>
            <span class="text-[10px] text-slate-400">Expenses + Supplier payments</span>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-3 rounded border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('payments.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2 text-xs">
            <div>
                <select name="type" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    <option value="">All Transaction Types</option>
                    <option value="sale_direct" {{ request('type') === 'sale_direct' ? 'selected' : '' }}>Counter Sale Collection</option>
                    <option value="customer_collection" {{ request('type') === 'customer_collection' ? 'selected' : '' }}>Customer Khata Repayment</option>
                    <option value="supplier_payout" {{ request('type') === 'supplier_payout' ? 'selected' : '' }}>Supplier Payment</option>
                    <option value="expense_payment" {{ request('type') === 'expense_payment' ? 'selected' : '' }}>Store Expense</option>
                </select>
            </div>
            <div>
                <select name="payment_method" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    <option value="">All Payment Modes</option>
                    <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="upi" {{ request('payment_method') === 'upi' ? 'selected' : '' }}>UPI</option>
                    <option value="card" {{ request('payment_method') === 'card' ? 'selected' : '' }}>Card</option>
                    <option value="bank" {{ request('payment_method') === 'bank' ? 'selected' : '' }}>Bank</option>
                </select>
            </div>
            <div>
                <input type="date" name="date" value="{{ request('date') }}" class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>
            <div class="flex items-center gap-1">
                <button type="submit" class="flex-1 py-1.5 px-3 bg-slate-800 text-white rounded font-medium">Filter</button>
                <a href="{{ route('payments.index') }}" class="py-1.5 px-2 bg-slate-100 text-slate-700 rounded text-center">Reset</a>
            </div>
        </form>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2.5 font-semibold">Payment #</th>
                        <th class="px-3 py-2.5 font-semibold">Date & Time</th>
                        <th class="px-3 py-2.5 font-semibold">Type</th>
                        <th class="px-3 py-2.5 font-semibold">Party / Description</th>
                        <th class="px-3 py-2.5 font-semibold">Mode</th>
                        <th class="px-3 py-2.5 font-semibold text-right font-mono">Amount {{ $currency }}</th>
                        <th class="px-3 py-2.5 font-semibold">Cashier</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-mono text-[11px]">
                    @forelse($payments as $p)
                        <tr class="hover:bg-slate-50">
                            <td class="px-3 py-2 font-bold text-slate-900">{{ $p->payment_no }}</td>
                            <td class="px-3 py-2 text-slate-600">{{ $p->payment_date->format('d/m/Y h:i A') }}</td>
                            <td class="px-3 py-2 font-sans">
                                <span class="uppercase text-[10px] px-1.5 py-0.5 rounded font-bold {{ in_array($p->type, ['sale_direct', 'customer_collection']) ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ in_array($p->type, ['sale_direct', 'customer_collection']) ? 'IN: ' : 'OUT: ' }}{{ str_replace('_', ' ', $p->type) }}
                                </span>
                            </td>
                            <td class="px-3 py-2 font-sans text-slate-800">
                                @if($p->customer)
                                    Customer: <strong>{{ $p->customer->name }}</strong>
                                @elseif($p->supplier)
                                    Supplier: <strong>{{ $p->supplier->name }}</strong>
                                @elseif($p->expense)
                                    Expense: <strong>{{ $p->expense->title }}</strong>
                                @else
                                    {{ $p->notes ?: '-' }}
                                @endif
                            </td>
                            <td class="px-3 py-2 uppercase font-semibold text-slate-700">{{ $p->payment_method }}</td>
                            <td class="px-3 py-2 text-right font-bold {{ in_array($p->type, ['sale_direct', 'customer_collection']) ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ in_array($p->type, ['sale_direct', 'customer_collection']) ? '+' : '-' }}{{ $currency }}{{ number_format($p->amount, 2) }}
                            </td>
                            <td class="px-3 py-2 font-sans text-slate-600">{{ $p->user ? $p->user->name : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 font-sans">No payment transactions recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
