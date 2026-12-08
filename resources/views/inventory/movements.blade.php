@extends('layouts.app', ['header' => 'Auditable Stock Movement Ledger'])

@section('content')
<div class="space-y-4">
    <!-- Top Filter Bar -->
    <div class="bg-white p-3 rounded border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-3 text-xs">
        <form method="GET" action="{{ route('inventory.movements') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <select name="product_id" class="px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                <option value="">All Products</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>

            <select name="type" class="px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                <option value="">All Movement Types</option>
                <option value="sale" {{ request('type') === 'sale' ? 'selected' : '' }}>Sale Out (-)</option>
                <option value="purchase" {{ request('type') === 'purchase' ? 'selected' : '' }}>Purchase In (+)</option>
                <option value="sale_return" {{ request('type') === 'sale_return' ? 'selected' : '' }}>Sale Return (+)</option>
                <option value="purchase_return" {{ request('type') === 'purchase_return' ? 'selected' : '' }}>Purchase Return (-)</option>
                <option value="damaged" {{ request('type') === 'damaged' ? 'selected' : '' }}>Damaged (-)</option>
                <option value="expired" {{ request('type') === 'expired' ? 'selected' : '' }}>Expired (-)</option>
                <option value="opening" {{ request('type') === 'opening' ? 'selected' : '' }}>Opening Stock (+)</option>
            </select>

            <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded font-medium">Filter Ledger</button>
            <a href="{{ route('inventory.movements') }}" class="px-2 py-1.5 bg-slate-100 text-slate-600 rounded">Reset</a>
        </form>

        <a href="{{ route('inventory.index') }}" class="text-xs text-blue-700 hover:underline font-medium">
            &larr; Back to Inventory
        </a>
    </div>

    <!-- Movement Ledger Table -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2.5 font-semibold">Date & Time</th>
                        <th class="px-3 py-2.5 font-semibold">Product</th>
                        <th class="px-3 py-2.5 font-semibold">Type</th>
                        <th class="px-3 py-2.5 font-semibold text-center font-mono">Before</th>
                        <th class="px-3 py-2.5 font-semibold text-center font-mono">Change</th>
                        <th class="px-3 py-2.5 font-semibold text-center font-mono">After</th>
                        <th class="px-3 py-2.5 font-semibold text-right font-mono">Value {{ $currency }}</th>
                        <th class="px-3 py-2.5 font-semibold">User</th>
                        <th class="px-3 py-2.5 font-semibold">Notes / Reference</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-mono text-[11px]">
                    @forelse($movements as $m)
                        <tr class="hover:bg-slate-50">
                            <td class="px-3 py-2 text-slate-600 font-mono">{{ $m->movement_date->format('d/m/Y h:i A') }}</td>
                            <td class="px-3 py-2 font-sans font-bold text-slate-900">{{ $m->product ? $m->product->name : '-' }}</td>
                            <td class="px-3 py-2 font-sans">
                                <span class="uppercase text-[10px] px-1.5 py-0.5 rounded font-bold {{ in_array($m->type, ['purchase', 'opening', 'sale_return', 'correction_add']) ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ str_replace('_', ' ', $m->type) }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-center text-slate-600">{{ (float)$m->quantity_before }}</td>
                            <td class="px-3 py-2 text-center font-bold {{ $m->quantity_change > 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                {{ $m->quantity_change > 0 ? '+' : '' }}{{ (float)$m->quantity_change }}
                            </td>
                            <td class="px-3 py-2 text-center font-bold text-slate-900">{{ (float)$m->quantity_after }}</td>
                            <td class="px-3 py-2 text-right text-slate-700">{{ $currency }}{{ number_format($m->total_value, 2) }}</td>
                            <td class="px-3 py-2 font-sans text-slate-600">{{ $m->user ? $m->user->name : 'System' }}</td>
                            <td class="px-3 py-2 font-sans text-slate-500 truncate max-w-xs">{{ $m->notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400 font-sans">No stock movements found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($movements->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $movements->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
