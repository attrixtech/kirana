@extends('layouts.app', ['header' => 'Create Sales Return'])

@section('content')
<div class="space-y-4 max-w-4xl mx-auto">
    <!-- Invoice Search Bar -->
    <div class="bg-white p-4 rounded border border-slate-200 shadow-sm">
        <h4 class="font-bold text-slate-900 uppercase text-xs mb-2">Step 1: Look Up Original Invoice</h4>
        <form method="GET" action="{{ route('returns.create.sale') }}" class="flex items-center gap-2">
            <input type="text" name="invoice_no" value="{{ request('invoice_no') }}" required
                   placeholder="Enter full invoice number (e.g. KIR-2026-0001)..."
                   class="flex-1 px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-emerald-500 font-mono">
            <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-semibold">
                Search Invoice
            </button>
        </form>
    </div>

    <!-- If Invoice Found: Show Item Return Form -->
    @if($sale)
        <form action="{{ route('returns.store.sale') }}" method="POST">
            @csrf
            <input type="hidden" name="sale_id" value="{{ $sale->id }}">

            <div class="bg-white p-4 rounded border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-xs text-slate-400">Invoice:</span>
                        <strong class="font-mono text-slate-900">{{ $sale->invoice_no }}</strong> &bull;
                        <span class="text-xs text-slate-400">Customer:</span>
                        <strong>{{ $sale->customer ? $sale->customer->name : 'Walk-in' }}</strong>
                    </div>
                    <div class="text-xs text-slate-500">
                        Date: {{ $sale->sale_date->format('d/m/Y h:i A') }}
                    </div>
                </div>

                <div>
                    <h5 class="text-xs font-bold text-slate-800 uppercase mb-2">Step 2: Select Items & Return Quantity</h5>
                    <div class="border border-slate-200 rounded overflow-hidden">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                                <tr>
                                    <th class="px-3 py-2 font-semibold">Item</th>
                                    <th class="px-3 py-2 font-semibold text-center w-24">Billed Qty</th>
                                    <th class="px-3 py-2 font-semibold text-right w-24">Price {{ $currency }}</th>
                                    <th class="px-3 py-2 font-semibold text-center w-28">Return Qty</th>
                                    <th class="px-3 py-2 font-semibold w-32">Condition</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($sale->items as $idx => $it)
                                    <tr>
                                        <td class="px-3 py-2 font-medium text-slate-900">
                                            {{ $it->product_name }}
                                            <input type="hidden" name="items[{{ $idx }}][sale_item_id]" value="{{ $it->id }}">
                                        </td>
                                        <td class="px-3 py-2 text-center font-mono">{{ (float)$it->quantity }} {{ $it->unit }}</td>
                                        <td class="px-3 py-2 text-right font-mono">{{ $currency }}{{ number_format($it->unit_price, 2) }}</td>
                                        <td class="px-3 py-2 text-center">
                                            <input type="number" step="0.05" min="0" max="{{ (float)$it->quantity }}"
                                                   name="items[{{ $idx }}][quantity]" value="0"
                                                   class="w-20 px-1.5 py-1 border border-slate-300 rounded text-center font-mono text-xs font-bold">
                                        </td>
                                        <td class="px-3 py-2">
                                            <select name="items[{{ $idx }}][condition]" class="w-full px-1.5 py-1 border border-slate-300 rounded text-xs bg-white">
                                                <option value="good">Good (Restock)</option>
                                                <option value="damaged">Damaged (Do Not Restock)</option>
                                                <option value="expired">Expired</option>
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Refund Options -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-100 pt-3 text-xs">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Reason for Return *</label>
                        <input type="text" name="reason" required placeholder="e.g. Defective pack, customer change of mind..."
                               class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Refund Method *</label>
                        <select name="refund_method" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs bg-white">
                            <option value="cash">Cash Refund</option>
                            <option value="upi">UPI Refund</option>
                            <option value="credit_note">Credit Note / Deduct Udhaar Balance</option>
                        </select>
                    </div>
                </div>

                <div class="pt-2 text-right">
                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-bold text-xs shadow-sm">
                        Process Return & Issue Refund
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection
