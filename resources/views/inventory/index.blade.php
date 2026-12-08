@extends('layouts.app', ['header' => 'Inventory & Stock Valuation'])

@section('content')
<div class="space-y-4" x-data="{ adjustModal: false, adjProduct: '', adjProductId: null }">
    <!-- Top KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Total Stock Valuation</span>
            <div class="text-lg font-bold font-mono text-emerald-800 mt-1">{{ $currency }}{{ number_format($totalValuation, 2) }}</div>
            <span class="text-[10px] text-slate-400">Inventory asset value (Cost)</span>
        </div>
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Low Stock Items</span>
            <div class="text-lg font-bold font-mono text-amber-700 mt-1">{{ $lowStockCount }}</div>
            <span class="text-[10px] text-slate-400">Below reorder alert limit</span>
        </div>
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Out of Stock</span>
            <div class="text-lg font-bold font-mono text-red-700 mt-1">{{ $outOfStockCount }}</div>
            <span class="text-[10px] text-slate-400">Zero inventory remaining</span>
        </div>
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Nearing Expiry (30 Days)</span>
            <div class="text-lg font-bold font-mono text-orange-700 mt-1">{{ $expiringCount }}</div>
            <span class="text-[10px] text-slate-400">Batch shelf life warning</span>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-3 rounded border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-2">
        <form method="GET" action="{{ route('inventory.index') }}" class="flex items-center gap-2 text-xs flex-1 max-w-xl">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search inventory item..."
                   class="flex-1 px-2.5 py-1.5 border border-slate-300 rounded">
            <select name="filter" class="px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                <option value="">All Stock</option>
                <option value="low_stock" {{ request('filter') === 'low_stock' ? 'selected' : '' }}>Low Stock Alerts</option>
                <option value="out_of_stock" {{ request('filter') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock (0)</option>
                <option value="nearing_expiry" {{ request('filter') === 'nearing_expiry' ? 'selected' : '' }}>Expiring Soon (30d)</option>
            </select>
            <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded font-medium">Filter</button>
            <a href="{{ route('inventory.index') }}" class="px-2 py-1.5 bg-slate-100 text-slate-600 rounded">Reset</a>
        </form>

        <div>
            <a href="{{ route('inventory.movements') }}" class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 rounded text-xs font-medium flex items-center gap-1">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                View Complete Stock Ledger
            </a>
        </div>
    </div>

    <!-- Inventory Stock Table -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2.5 font-semibold">Product Name</th>
                        <th class="px-3 py-2.5 font-semibold">Category</th>
                        <th class="px-3 py-2.5 font-semibold text-center">In Stock</th>
                        <th class="px-3 py-2.5 font-semibold text-center">Min Alert</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Cost Rate</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Stock Value</th>
                        <th class="px-3 py-2.5 font-semibold font-mono">Expiry</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $p)
                        <tr class="hover:bg-slate-50/80 {{ $p->isLowStock() ? 'bg-amber-50/30' : '' }}">
                            <td class="px-3 py-2">
                                <div class="font-bold text-slate-900">{{ $p->name }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $p->barcode ?: $p->sku }}</div>
                            </td>
                            <td class="px-3 py-2 text-slate-600">{{ $p->category ? $p->category->name : '-' }}</td>
                            <td class="px-3 py-2 text-center font-mono">
                                <span class="px-2 py-0.5 rounded font-bold {{ $p->current_stock <= 0 ? 'bg-red-100 text-red-700' : ($p->isLowStock() ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-800') }}">
                                    {{ (float)$p->current_stock }} {{ $p->unit }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-center font-mono text-slate-500">{{ (float)$p->min_stock_alert }} {{ $p->unit }}</td>
                            <td class="px-3 py-2 text-right font-mono text-slate-600">{{ $currency }}{{ number_format($p->purchase_price, 2) }}</td>
                            <td class="px-3 py-2 text-right font-mono font-bold text-slate-900">
                                {{ $currency }}{{ number_format($p->current_stock * $p->purchase_price, 2) }}
                            </td>
                            <td class="px-3 py-2 font-mono text-[11px] {{ $p->isExpired() ? 'text-red-600 font-bold' : ($p->isNearingExpiry() ? 'text-orange-600 font-semibold' : 'text-slate-500') }}">
                                {{ $p->expiry_date ? $p->expiry_date->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-3 py-2 text-right space-x-2">
                                <button type="button" @click="adjustModal = true; adjProductId = {{ $p->id }}; adjProduct = '{{ addslashes($p->name) }}';"
                                        class="text-amber-700 hover:underline font-medium">Adjust Stock</button>
                                <a href="{{ route('inventory.movements', ['product_id' => $p->id]) }}" class="text-blue-700 hover:underline font-medium">Ledger</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No inventory products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Stock Adjustment Modal -->
    <div x-show="adjustModal" x-cloak class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded shadow-xl max-w-md w-full p-4 border border-slate-200" @click.away="adjustModal = false">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h4 class="text-xs font-bold text-slate-900 uppercase">Stock Adjustment</h4>
                <button type="button" @click="adjustModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('inventory.adjust') }}" method="POST" class="space-y-3 mt-3 text-xs">
                @csrf
                <input type="hidden" name="product_id" :value="adjProductId">

                <div>
                    <label class="block font-medium text-slate-500 mb-1">Product</label>
                    <div class="font-bold text-slate-900" x-text="adjProduct"></div>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Adjustment Type *</label>
                    <select name="type" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="damaged">Damaged Goods (Deduct Stock)</option>
                        <option value="expired">Expired Goods (Deduct Stock)</option>
                        <option value="correction_sub">Physical Count Lower (Deduct Stock)</option>
                        <option value="correction_add">Physical Count Higher (Add Stock)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Quantity *</label>
                    <input type="number" step="0.05" min="0.01" name="quantity" required placeholder="Quantity to adjust"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Reason / Note *</label>
                    <input type="text" name="reason" required placeholder="e.g. Torn packet during handling"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="adjustModal = false" class="px-3 py-1.5 border border-slate-200 text-slate-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded font-bold shadow-sm">Save Adjustment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
