@extends('layouts.app', ['header' => 'Customers Management'])

@section('content')
<div class="space-y-4" x-data="{ addModal: false }">
    <!-- Top Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-3.5 border border-slate-200 rounded shadow-sm">
        <div class="flex items-center gap-4">
            <div>
                <span class="text-xs text-slate-500 font-medium">Total Customer Udhaar:</span>
                <span class="text-base font-bold font-mono text-red-600 ml-1">{{ $currency }}{{ number_format($totalUdhaar, 2) }}</span>
            </div>
            <div class="h-4 w-px bg-slate-200"></div>
            <div>
                <a href="{{ route('udhaar.index') }}" class="text-xs text-blue-700 hover:underline font-semibold flex items-center gap-1">
                    Open Khata / Udhaar Register &rarr;
                </a>
            </div>
        </div>

        <div>
            <button type="button" @click="addModal = true" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-semibold shadow-sm flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                + Add Customer
            </button>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-3 rounded border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('customers.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2 text-xs">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer name or phone..."
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded focus:ring-1 focus:ring-emerald-500">
            </div>
            <div>
                <select name="customer_type" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    <option value="">All Customer Types</option>
                    <option value="retail" {{ request('customer_type') === 'retail' ? 'selected' : '' }}>Retail</option>
                    <option value="regular" {{ request('customer_type') === 'regular' ? 'selected' : '' }}>Regular / Khata</option>
                    <option value="wholesale" {{ request('customer_type') === 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                </select>
            </div>
            <div>
                <select name="filter" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    <option value="">All Balances</option>
                    <option value="with_udhaar" {{ request('filter') === 'with_udhaar' ? 'selected' : '' }}>Pending Udhaar Only</option>
                </select>
            </div>
            <div class="flex items-center gap-1">
                <button type="submit" class="flex-1 py-1.5 px-3 bg-slate-800 hover:bg-slate-900 text-white rounded font-medium">Filter</button>
                <a href="{{ route('customers.index') }}" class="py-1.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-center">Reset</a>
            </div>
        </form>
    </div>

    <!-- Customers Table -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2.5 font-semibold">Customer Name</th>
                        <th class="px-3 py-2.5 font-semibold">Mobile Number</th>
                        <th class="px-3 py-2.5 font-semibold">Type</th>
                        <th class="px-3 py-2.5 font-semibold">Address</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Khata Balance (Udhaar)</th>
                        <th class="px-3 py-2.5 font-semibold text-center">Remind</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customers as $c)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-3 py-2.5 font-bold text-slate-900">
                                <a href="{{ route('customers.show', $c->id) }}" class="text-slate-900 hover:text-emerald-700">
                                    {{ $c->name }}
                                </a>
                            </td>
                            <td class="px-3 py-2.5 font-mono text-slate-700 text-[11px]">{{ $c->mobile }}</td>
                            <td class="px-3 py-2.5">
                                <span class="capitalize text-[10px] px-1.5 py-0.5 rounded font-semibold {{ $c->customer_type === 'wholesale' ? 'bg-purple-100 text-purple-800' : ($c->customer_type === 'regular' ? 'bg-blue-100 text-blue-800' : 'bg-slate-100 text-slate-800') }}">
                                    {{ $c->customer_type }}
                                </span>
                            </td>
                            <td class="px-3 py-2.5 text-slate-500 truncate max-w-xs">{{ $c->address ?: '-' }}</td>
                            <td class="px-3 py-2.5 text-right font-mono font-bold {{ $c->current_balance > 0 ? 'text-red-600' : 'text-slate-700' }}">
                                {{ $currency }}{{ number_format($c->current_balance, 2) }}
                            </td>
                            <td class="px-3 py-2.5 text-center">
                                @if($c->current_balance > 0 && $c->mobile && $c->mobile !== '0000000000')
                                    <a href="{{ route('udhaar.whatsapp', $c->id) }}" target="_blank"
                                       title="Send WhatsApp Reminder"
                                       class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 rounded font-medium text-[10px]">
                                        <span>💬 WhatsApp</span>
                                    </a>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 text-right space-x-1.5">
                                <a href="{{ route('customers.show', $c->id) }}" class="text-blue-700 hover:underline font-medium">View Khata</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No customers found.</td>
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

    <!-- Add Customer Modal -->
    <div x-show="addModal" x-cloak class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-4 border border-slate-200" @click.away="addModal = false">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h4 class="text-xs font-bold text-slate-900 uppercase">Add New Customer</h4>
                <button type="button" @click="addModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('customers.store') }}" method="POST" class="space-y-3 mt-3 text-xs">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Customer Full Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Ramesh Chandra"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded focus:ring-1 focus:ring-emerald-500">
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Mobile Number *</label>
                        <input type="tel" name="mobile" required placeholder="10-digit mobile"
                               class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Customer Type *</label>
                        <select name="customer_type" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                            <option value="regular">Regular / Khata</option>
                            <option value="retail">Retail Counter</option>
                            <option value="wholesale">Wholesale / Hotel</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" placeholder="customer@gmail.com"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Address / Landmark</label>
                    <input type="text" name="address" placeholder="Flat, house no, street..."
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Opening Udhaar Balance (if any) {{ $currency }}</label>
                    <input type="number" step="1" min="0" name="opening_balance" value="0"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono text-red-600 font-bold">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Notes</label>
                    <textarea name="notes" rows="2" placeholder="Credit limit, repayment day..."
                              class="w-full px-2.5 py-1.5 border border-slate-300 rounded"></textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="addModal = false" class="px-3 py-1.5 border border-slate-200 text-slate-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-bold shadow-sm">Save Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
