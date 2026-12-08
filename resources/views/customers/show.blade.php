@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="{ payModal: false, editModal: false }">
    <!-- Top Action Bar -->
    <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('customers.index') }}" class="text-xs text-slate-500 hover:text-slate-800">&larr; Back to Customers</a>
            <span class="text-slate-300">|</span>
            <h3 class="text-sm font-bold text-slate-900">{{ $customer->name }}</h3>
            <span class="capitalize text-[10px] px-1.5 py-0.5 rounded font-bold bg-blue-100 text-blue-800">{{ $customer->customer_type }}</span>
        </div>
        <div class="flex items-center gap-2">
            @if($customer->current_balance > 0 && $customer->mobile && $customer->mobile !== '0000000000')
                <a href="{{ route('udhaar.whatsapp', $customer->id) }}" target="_blank"
                   class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 border border-emerald-300 text-emerald-800 rounded text-xs font-semibold flex items-center gap-1">
                    <span>💬 WhatsApp Reminder</span>
                </a>
            @endif
            <a href="{{ route('udhaar.statement', $customer->id) }}" target="_blank"
               class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 rounded text-xs font-semibold">
                Print Statement
            </a>
            <button type="button" @click="payModal = true"
                    class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-semibold shadow-sm flex items-center gap-1">
                + Receive Khata Payment
            </button>
        </div>
    </div>

    <!-- Customer Overview Card -->
    <div class="bg-white p-4 rounded border border-slate-200 shadow-sm grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
        <div>
            <span class="text-slate-400 block text-[11px]">Outstanding Udhaar</span>
            <span class="text-xl font-bold font-mono {{ $customer->current_balance > 0 ? 'text-red-600' : 'text-slate-900' }}">
                {{ $currency }}{{ number_format($customer->current_balance, 2) }}
            </span>
        </div>
        <div>
            <span class="text-slate-400 block text-[11px]">Mobile Number</span>
            <span class="font-mono font-semibold text-slate-800">{{ $customer->mobile }}</span>
        </div>
        <div>
            <span class="text-slate-400 block text-[11px]">Address</span>
            <span class="text-slate-700">{{ $customer->address ?: 'Not provided' }}</span>
        </div>
        <div>
            <span class="text-slate-400 block text-[11px]">Opening Balance</span>
            <span class="font-mono text-slate-700">{{ $currency }}{{ number_format($customer->opening_balance, 2) }}</span>
        </div>
    </div>

    <!-- Customer Ledger (Khata Double-Entry History) -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-3 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
            <h4 class="font-bold text-slate-900 uppercase text-xs">Khata Ledger (Debit / Credit Statement)</h4>
            <span class="text-[11px] text-slate-500">Chronological transaction record</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 font-semibold">
                    <tr>
                        <th class="px-3 py-2 font-mono">Date</th>
                        <th class="px-3 py-2">Transaction Details</th>
                        <th class="px-3 py-2">Method</th>
                        <th class="px-3 py-2 text-right text-red-700 font-mono">Debit (Udhaar {{ $currency }})</th>
                        <th class="px-3 py-2 text-right text-emerald-700 font-mono">Credit (Paid {{ $currency }})</th>
                        <th class="px-3 py-2 text-right font-mono font-bold">Balance {{ $currency }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-mono text-[11px]">
                    @forelse($customer->ledgers as $ledger)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-3 py-2 text-slate-600">{{ $ledger->date->format('d/m/Y') }}</td>
                            <td class="px-3 py-2 font-sans font-medium text-slate-800">{{ $ledger->description }}</td>
                            <td class="px-3 py-2 font-sans uppercase text-[10px]">{{ $ledger->payment_method ?: '-' }}</td>
                            <td class="px-3 py-2 text-right text-red-600 font-bold">
                                {{ $ledger->debit > 0 ? $currency . number_format($ledger->debit, 2) : '-' }}
                            </td>
                            <td class="px-3 py-2 text-right text-emerald-700 font-bold">
                                {{ $ledger->credit > 0 ? $currency . number_format($ledger->credit, 2) : '-' }}
                            </td>
                            <td class="px-3 py-2 text-right font-bold {{ $ledger->balance > 0 ? 'text-red-700' : 'text-slate-800' }}">
                                {{ $currency }}{{ number_format($ledger->balance, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 font-sans">No transactions recorded in this customer's khata yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Receive Payment Modal -->
    <div x-show="payModal" x-cloak class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-sm w-full p-4 border border-slate-200" @click.away="payModal = false">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h4 class="text-xs font-bold text-slate-900 uppercase">Receive Udhaar Payment</h4>
                <button type="button" @click="payModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('customers.payment', $customer->id) }}" method="POST" class="space-y-3 mt-3 text-xs">
                @csrf
                <div class="bg-slate-50 p-2.5 rounded border border-slate-200 flex justify-between items-center">
                    <span class="text-slate-500">Current Outstanding:</span>
                    <strong class="text-red-600 font-mono text-sm">{{ $currency }}{{ number_format($customer->current_balance, 2) }}</strong>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Amount Received {{ $currency }} *</label>
                    <input type="number" step="1" min="1" max="{{ $customer->current_balance ?: 999999 }}"
                           name="amount" value="{{ $customer->current_balance }}" required
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono font-bold text-emerald-700 text-sm">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Payment Date *</label>
                    <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Payment Method *</label>
                    <select name="payment_method" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="cash">Cash In Drawer</option>
                        <option value="upi">UPI / GPay / PhonePe</option>
                        <option value="bank">Bank Transfer</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Transaction Ref (Optional)</label>
                    <input type="text" name="transaction_reference" placeholder="UPI ref / UTR number"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Notes</label>
                    <input type="text" name="notes" placeholder="e.g. Month end payment"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="payModal = false" class="px-3 py-1.5 border border-slate-200 text-slate-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-bold shadow-sm">
                        Record Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
