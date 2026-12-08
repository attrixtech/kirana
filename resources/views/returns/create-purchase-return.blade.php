@extends('layouts.app', ['header' => 'Create Supplier Purchase Return'])

@section('content')
<div class="space-y-4 max-w-4xl mx-auto" x-data="purchaseReturnForm()">
    <form action="{{ route('returns.store.purchase') }}" method="POST">
        @csrf
        <div class="bg-white p-4 rounded border border-slate-200 shadow-sm space-y-4">
            <h4 class="font-bold text-slate-900 uppercase text-xs border-b border-slate-100 pb-2">Supplier Return Details</h4>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Select Supplier *</label>
                    <select name="supplier_id" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs bg-white">
                        <option value="">-- Choose Supplier --</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Reason for Return *</label>
                    <input type="text" name="reason" required placeholder="e.g. Expired goods returned, damaged delivery..."
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Refund / Settlement Method</label>
                    <select name="refund_method" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs bg-white">
                        <option value="deduct_balance">Deduct from Supplier Outstanding Balance</option>
                        <option value="cash">Cash Refund from Vendor</option>
                        <option value="bank">Bank Transfer</option>
                    </select>
                </div>
            </div>

            <!-- Items -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h5 class="font-bold text-slate-800 uppercase text-xs">Returned Items</h5>
                    <button type="button" @click="addRow()" class="px-2.5 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs font-semibold">
                        + Add Item
                    </button>
                </div>
                <div class="border border-slate-200 rounded overflow-hidden">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="px-2 py-2 font-semibold">Product *</th>
                                <th class="px-2 py-2 font-semibold w-28">Return Qty *</th>
                                <th class="px-2 py-2 font-semibold w-28">Unit Rate {{ $currency }} *</th>
                                <th class="px-2 py-2 font-semibold text-right w-24">Total</th>
                                <th class="px-2 py-2 text-center w-8"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="(row, idx) in rows" :key="idx">
                                <tr>
                                    <td class="px-2 py-1.5">
                                        <select :name="'items[' + idx + '][product_id]'" x-model="row.product_id" @change="onProductSelect(idx)" required
                                                class="w-full px-2 py-1 border border-slate-300 rounded text-xs bg-white">
                                            <option value="">-- Select Product --</option>
                                            @foreach($products as $p)
                                                <option value="{{ $p->id }}" data-rate="{{ $p->purchase_price }}">
                                                    {{ $p->name }} (Stock: {{ $p->current_stock }} {{ $p->unit }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-2 py-1.5">
                                        <input type="number" step="0.05" min="0.01" :name="'items[' + idx + '][quantity]'" x-model.number="row.quantity" required
                                               class="w-full px-2 py-1 border border-slate-300 rounded text-xs font-mono text-center">
                                    </td>
                                    <td class="px-2 py-1.5">
                                        <input type="number" step="0.5" min="0" :name="'items[' + idx + '][unit_price]'" x-model.number="row.unit_price" required
                                               class="w-full px-2 py-1 border border-slate-300 rounded text-xs font-mono text-right">
                                    </td>
                                    <td class="px-2 py-1.5 text-right font-mono font-bold text-slate-900" x-text="@js($currency) + ((row.quantity || 0) * (row.unit_price || 0)).toFixed(2)">
                                    </td>
                                    <td class="px-2 py-1.5 text-center">
                                        <button type="button" @click="removeRow(idx)" class="text-slate-300 hover:text-red-600">&times;</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                <div>
                    <span class="text-slate-500">Total Return Value:</span>
                    <strong class="font-mono text-blue-800 text-sm ml-1" x-text="@js($currency) + total().toFixed(2)"></strong>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-bold text-xs shadow-sm">
                    Confirm Purchase Return & Deduct Stock
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function purchaseReturnForm() {
    return {
        rows: [{ product_id: '', quantity: 1, unit_price: 0 }],
        addRow() {
            this.rows.push({ product_id: '', quantity: 1, unit_price: 0 });
        },
        removeRow(idx) {
            if (this.rows.length > 1) this.rows.splice(idx, 1);
        },
        onProductSelect(idx) {
            const sel = event.target;
            const opt = sel.options[sel.selectedIndex];
            if (opt) {
                this.rows[idx].unit_price = parseFloat(opt.getAttribute('data-rate') || 0);
            }
        },
        total() {
            return this.rows.reduce((sum, r) => sum + ((r.quantity || 0) * (r.unit_price || 0)), 0);
        }
    }
}
</script>
@endsection
