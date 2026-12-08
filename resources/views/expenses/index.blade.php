@extends('layouts.app', ['header' => 'Expense Management'])

@section('content')
<div class="space-y-4" x-data="{ addExpenseModal: false }">
    <!-- Top Action Bar -->
    <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-4">
            <div>
                <span class="text-xs text-slate-500 font-medium">Today's Expenses:</span>
                <span class="text-base font-bold font-mono text-rose-700 ml-1">{{ $currency }}{{ number_format($todayTotal, 2) }}</span>
            </div>
            <div class="h-4 w-px bg-slate-200"></div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Month Total:</span>
                <span class="text-base font-bold font-mono text-slate-900 ml-1">{{ $currency }}{{ number_format($monthTotal, 2) }}</span>
            </div>
        </div>

        <div>
            <button type="button" @click="addExpenseModal = true"
                    class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded text-xs font-semibold shadow-sm flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                + Record Daily Expense
            </button>
        </div>
    </div>

    <!-- Expenses Table -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2.5 font-semibold">Date</th>
                        <th class="px-3 py-2.5 font-semibold">Expense Title</th>
                        <th class="px-3 py-2.5 font-semibold">Category</th>
                        <th class="px-3 py-2.5 font-semibold">Method</th>
                        <th class="px-3 py-2.5 font-semibold text-right font-mono">Amount {{ $currency }}</th>
                        <th class="px-3 py-2.5 font-semibold">Recorded By</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($expenses as $e)
                        <tr class="hover:bg-slate-50">
                            <td class="px-3 py-2 font-mono text-slate-600">{{ $e->expense_date->format('d/m/Y') }}</td>
                            <td class="px-3 py-2">
                                <span class="font-bold text-slate-900 block">{{ $e->title }}</span>
                                @if($e->description)
                                    <span class="text-[10px] text-slate-400">{{ $e->description }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-slate-700">{{ $e->category ? $e->category->name : '-' }}</td>
                            <td class="px-3 py-2 uppercase text-[10px] font-mono text-slate-600">{{ $e->payment_method }}</td>
                            <td class="px-3 py-2 text-right font-mono font-bold text-rose-700">{{ $currency }}{{ number_format($e->amount, 2) }}</td>
                            <td class="px-3 py-2 text-slate-600">{{ $e->user ? $e->user->name : '-' }}</td>
                            <td class="px-3 py-2 text-right">
                                <form action="{{ route('expenses.destroy', $e->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Delete this expense entry?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No expenses recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($expenses->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50">
                {{ $expenses->links() }}
            </div>
        @endif
    </div>

    <!-- Add Expense Modal -->
    <div x-show="addExpenseModal" x-cloak class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded shadow-xl max-w-md w-full p-4 border border-slate-200 text-xs" @click.away="addExpenseModal = false">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h4 class="font-bold text-slate-900 uppercase">Add Expense</h4>
                <button type="button" @click="addExpenseModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('expenses.store') }}" method="POST" class="space-y-3 mt-3">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Expense Title / Item *</label>
                    <input type="text" name="title" required placeholder="e.g. Shop Electricity Bill - BESCOM"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Category *</label>
                        <select name="expense_category_id" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                            @foreach($categories as $ec)
                                <option value="{{ $ec->id }}">{{ $ec->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Expense Date *</label>
                        <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required
                               class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Amount {{ $currency }} *</label>
                        <input type="number" step="1" min="1" name="amount" required placeholder="0.00"
                               class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono font-bold text-rose-700">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                            <option value="cash">Cash in Drawer</option>
                            <option value="upi">UPI / GPay / PhonePe</option>
                            <option value="bank">Bank Transfer</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Description / Notes</label>
                    <textarea name="description" rows="2" placeholder="Optional notes..."
                              class="w-full px-2.5 py-1.5 border border-slate-300 rounded"></textarea>
                </div>
                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="addExpenseModal = false" class="px-3 py-1.5 border border-slate-200 text-slate-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded font-bold shadow-sm">Save Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
