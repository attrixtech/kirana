@extends('layouts.app', ['header' => 'Suppliers Management'])

@section('content')
<div class="space-y-4" x-data="{ newSupplierModal: false }">
    <!-- Top Action Bar -->
    <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-4">
            <div>
                <span class="text-xs text-slate-500 font-medium">Total Suppliers:</span>
                <span class="text-base font-bold font-mono text-slate-900 ml-1">{{ $suppliers->total() }}</span>
            </div>
            <div class="h-4 w-px bg-slate-200"></div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Total Payable Outstanding:</span>
                <span class="text-base font-bold font-mono text-amber-700 ml-1">{{ $currency }}{{ number_format($totalPayable, 2) }}</span>
            </div>
        </div>

        <div>
            <button type="button" @click="newSupplierModal = true"
                    class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs font-semibold shadow-sm flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                + Add New Supplier
            </button>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-white p-3 rounded border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('suppliers.index') }}" class="flex items-center gap-2 max-w-md text-xs">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search supplier name, mobile, {{ $taxIdLabel }}..."
                   class="flex-1 px-2.5 py-1.5 border border-slate-300 rounded">
            <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded font-medium">Search</button>
            <a href="{{ route('suppliers.index') }}" class="px-2 py-1.5 bg-slate-100 text-slate-600 rounded">Reset</a>
        </form>
    </div>

    <!-- Suppliers Table -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2.5 font-semibold">Supplier Name</th>
                        <th class="px-3 py-2.5 font-semibold">Contact Person</th>
                        <th class="px-3 py-2.5 font-semibold font-mono">Mobile</th>
                        <th class="px-3 py-2.5 font-semibold font-mono">{{ $taxIdLabel }}</th>
                        <th class="px-3 py-2.5 font-semibold text-right font-mono">Outstanding Payable {{ $currency }}</th>
                        <th class="px-3 py-2.5 font-semibold text-center">Status</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suppliers as $s)
                        <tr class="hover:bg-slate-50">
                            <td class="px-3 py-2">
                                <a href="{{ route('suppliers.show', $s->id) }}" class="font-bold text-slate-900 hover:text-blue-700">
                                    {{ $s->name }}
                                </a>
                                @if($s->address)
                                    <div class="text-[10px] text-slate-400 truncate max-w-xs">{{ $s->address }}</div>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-slate-700">{{ $s->contact_person ?: '-' }}</td>
                            <td class="px-3 py-2 font-mono text-slate-600">{{ $s->mobile ?: '-' }}</td>
                            <td class="px-3 py-2 font-mono text-slate-500 text-[11px]">{{ $s->gstin ?: '-' }}</td>
                            <td class="px-3 py-2 text-right font-mono font-bold {{ $s->current_balance > 0 ? 'text-amber-700' : 'text-slate-700' }}">
                                {{ $currency }}{{ number_format($s->current_balance, 2) }}
                            </td>
                            <td class="px-3 py-2 text-center">
                                <span class="text-[10px] px-1.5 py-0.5 rounded font-semibold {{ $s->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $s->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-right space-x-2">
                                <a href="{{ route('suppliers.show', $s->id) }}" class="text-blue-700 hover:underline font-medium">View Ledger</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No suppliers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suppliers->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>

    <!-- Add Supplier Modal -->
    <div x-show="newSupplierModal" x-cloak class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded shadow-xl max-w-md w-full p-4 border border-slate-200 text-xs" @click.away="newSupplierModal = false">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h4 class="font-bold text-slate-900 uppercase">Add Supplier</h4>
                <button type="button" @click="newSupplierModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('suppliers.store') }}" method="POST" class="space-y-3 mt-3">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Company / Supplier Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Om Sai FMCG Distributors" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Contact Person</label>
                        <input type="text" name="contact_person" placeholder="Manager / Sales rep" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Mobile Number</label>
                        <input type="tel" name="mobile" placeholder="Mobile / Phone" class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">{{ $taxIdLabel }}</label>
                        <input type="text" name="gstin" placeholder="GST Number" class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Opening Payable {{ $currency }}</label>
                        <input type="number" step="1" min="0" name="opening_balance" value="0" class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                    </div>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Address</label>
                    <textarea name="address" rows="2" placeholder="Warehouse / Market yard address" class="w-full px-2.5 py-1.5 border border-slate-300 rounded"></textarea>
                </div>
                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="newSupplierModal = false" class="px-3 py-1.5 border border-slate-200 text-slate-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded font-bold shadow-sm">Save Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
