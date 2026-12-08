@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="{ payModal: false }">
    <!-- Top Action & Profile Header -->
    <div class="bg-white p-4 rounded border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('suppliers.index') }}" class="text-xs text-slate-400 hover:text-slate-700">&larr; Suppliers</a>
                <span class="text-slate-300">|</span>
                <h3 class="text-base font-bold text-slate-900">{{ $supplier->name }}</h3>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">
                Contact: {{ $supplier->contact_person ?: '-' }} &bull;
                Mobile: <span class="font-mono">{{ $supplier->mobile ?: '-' }}</span> &bull;
                {{ $taxIdLabel }}: <span class="font-mono">{{ $supplier->gstin ?: '-' }}</span>
            </p>
        </div>

        <div class="flex items-center gap-2">
            <div class="px-3 py-1.5 rounded bg-amber-50 border border-amber-200 text-center">
                <span class="text-[10px] text-amber-700 font-bold uppercase block">Outstanding Payable</span>
                <span class="text-base font-extrabold font-mono text-amber-800">{{ $currency }}{{ number_format($supplier->current_balance, 2) }}</span>
            </div>

            <button type="button" @click="payModal = true"
                    class="px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-bold shadow-sm">
                + Make Supplier Payment
            </button>
            <a href="{{ route('purchases.create') }}"
               class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs font-semibold shadow-sm">
                + New Purchase
            </a>
        </div>
    </div>

    <!-- Supplier Ledger -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-3 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
            <h4 class="text-xs font-bold text-slate-900 uppercase">Supplier Ledger Account</h4>
            <span class="text-xs text-slate-500">Chronological transaction history</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2 font-semibold">Date</th>
                        <th class="px-3 py-2 font-semibold">Description</th>
                        <th class="px-3 py-2 font-semibold">Method</th>
                        <th class="px-3 py-2 font-semibold text-right font-mono">Debit (-) [Paid/Return]</th>
                        <th class="px-3 py-2 font-semibold text-right font-mono">Credit (+) [Purchases]</th>
                        <th class="px-3 py-2 font-semibold text-right font-mono">Balance Payable {{ $currency }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-mono text-[11px]">
                    @forelse($supplier->ledgers as $ledger)
                        <tr class="hover:bg-slate-50">
                            <td class="px-3 py-2 text-slate-600">{{ $ledger->date->format('d/m/Y') }}</td>
                            <td class="px-3 py-2 font-sans text-slate-900 font-medium">
                                {{ $ledger->description }}
                            </td>
                            <td class="px-3 py-2 uppercase text-[10px] text-slate-500">{{ $ledger->payment_method ?: '-' }}</td>
                            <td class="px-3 py-2 text-right text-emerald-700 font-bold">
                                {{ $ledger->debit > 0 ? $currency . number_format($ledger->debit, 2) : '-' }}
                            </td>
                            <td class="px-3 py-2 text-right text-amber-700 font-bold">
                                {{ $ledger->credit > 0 ? $currency . number_format($ledger->credit, 2) : '-' }}
                            </td>
                            <td class="px-3 py-2 text-right font-bold text-slate-900">
                                {{ $currency }}{{ number_format($ledger->balance, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400 font-sans">No ledger entries recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pay Supplier Modal -->
    <div x-show="payModal" x-cloak class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded shadow-xl max-w-sm w-full p-4 border border-slate-200 text-xs" @click.away="payModal = false">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h4 class="font-bold text-slate-900 uppercase">Make Payment to Supplier</h4>
                <button type="button" @click="payModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('suppliers.payment', $supplier->id) }}" method="POST" class="space-y-3 mt-3">
                @csrf
                <div>
                    <label class="block font-medium text-slate-500 mb-1">Payable Balance</label>
                    <div class="text-base font-bold text-amber-700 font-mono">{{ $currency }}{{ number_format($supplier->current_balance, 2) }}</div>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Payment Date *</label>
                    <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Amount Paid {{ $currency }} *</label>
                    <input type="number" step="1" min="1" name="amount" value="{{ (float)$supplier->current_balance }}" required
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono font-bold text-emerald-800 text-sm">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Payment Method *</label>
                    <select name="payment_method" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="bank">Bank Transfer / NEFT</option>
                        <option value="upi">UPI / QR</option>
                        <option value="cash">Cash</option>
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Cheque / UTR / Reference No</label>
                    <input type="text" name="transaction_reference" placeholder="e.g. UTR-88192"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="payModal = false" class="px-3 py-1.5 border border-slate-200 text-slate-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-bold shadow-sm">
                        Confirm Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
