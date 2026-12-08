@extends('layouts.app', ['header' => 'Udhaar / Khata Register'])

@section('content')
<div class="space-y-4">
    <!-- Top Stats -->
    <div class="bg-white p-4 rounded border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <h3 class="text-sm font-bold text-slate-900 uppercase">Customer Udhaar / Digital Khata</h3>
            <p class="text-xs text-slate-500">Track credit sales, outstanding balances, receive repayments and send WhatsApp reminders</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="px-4 py-2 bg-red-50 border border-red-200 rounded">
                <span class="text-[10px] text-red-600 font-bold uppercase block">Total Outstanding Udhaar</span>
                <span class="text-lg font-extrabold font-mono text-red-700">{{ $currency }}{{ number_format($totalUdhaar, 2) }}</span>
            </div>
            <div class="px-4 py-2 bg-slate-50 border border-slate-200 rounded">
                <span class="text-[10px] text-slate-500 font-bold uppercase block">Customers with Due</span>
                <span class="text-lg font-bold font-mono text-slate-900">{{ $customerCount }}</span>
            </div>
        </div>
    </div>

    <!-- Search -->
    <div class="bg-white p-3 rounded border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('udhaar.index') }}" class="flex items-center gap-2 max-w-md text-xs">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by customer name or phone..."
                   class="flex-1 px-2.5 py-1.5 border border-slate-300 rounded">
            <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded font-medium">Search</button>
            <a href="{{ route('udhaar.index') }}" class="px-2 py-1.5 bg-slate-100 text-slate-600 rounded">Reset</a>
        </form>
    </div>

    <!-- Khata Customers List -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2.5 font-semibold">Customer</th>
                        <th class="px-3 py-2.5 font-semibold font-mono">Mobile</th>
                        <th class="px-3 py-2.5 font-semibold">Type</th>
                        <th class="px-3 py-2.5 font-semibold text-right font-mono">Outstanding Balance {{ $currency }}</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customers as $c)
                        <tr class="hover:bg-slate-50">
                            <td class="px-3 py-2">
                                <a href="{{ route('customers.show', $c->id) }}" class="font-bold text-slate-900 hover:text-emerald-700">
                                    {{ $c->name }}
                                </a>
                                @if($c->notes)
                                    <div class="text-[10px] text-slate-400">{{ $c->notes }}</div>
                                @endif
                            </td>
                            <td class="px-3 py-2 font-mono text-slate-600">{{ $c->mobile }}</td>
                            <td class="px-3 py-2">
                                <span class="capitalize text-[10px] px-1.5 py-0.5 rounded font-medium bg-slate-100 text-slate-700">
                                    {{ $c->customer_type }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-right font-mono font-bold text-red-600 text-sm">
                                {{ $currency }}{{ number_format($c->current_balance, 2) }}
                            </td>
                            <td class="px-3 py-2 text-right space-x-1.5">
                                <a href="{{ route('customers.show', $c->id) }}" class="px-2 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded font-medium">
                                    Receive Payment
                                </a>
                                <a href="{{ route('udhaar.whatsapp', $c->id) }}" target="_blank" class="px-2 py-1 bg-green-50 text-green-700 hover:bg-green-100 rounded font-medium">
                                    💬 WhatsApp
                                </a>
                                <a href="{{ route('udhaar.statement', $c->id) }}" target="_blank" class="px-2 py-1 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded font-medium">
                                    Statement
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">All customer accounts are clear! No pending udhaar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
