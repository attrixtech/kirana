@extends('layouts.app', ['header' => 'Inward New Purchase'])

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="purchaseForm()">
    <form action="{{ route('purchases.store') }}" method="POST">
        @csrf
        <!-- Top Supplier & Invoice Information -->
        <div class="bg-white p-4 rounded border border-slate-200 shadow-sm space-y-3">
            <h4 class="font-bold text-slate-900 uppercase text-xs border-b border-slate-100 pb-2">Supplier & Bill Info</h4>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Select Supplier *</label>
                    <select name="supplier_id" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="">-- Choose Supplier --</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} (Bal: {{ $currency }}{{ number_format($s->current_balance, 0) }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Supplier Invoice / Bill No</label>
                    <input type="text" name="supplier_invoice_no" placeholder="e.g. INV-9041"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Purchase Date *</label>
                    <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}" required
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Payment Method</label>
                    <select name="payment_method" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="bank">Bank Transfer / NEFT</option>
                        <option value="cash">Cash</option>
                        <option value="upi">UPI</option>
                        <option value="credit">Credit (Pay Later)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Products Inward Items Table -->
        <div class="bg-white p-4 rounded border border-slate-200 shadow-sm space-y-3 mt-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h4 class="font-bold text-slate-900 uppercase text-xs">Received Products & Quantities</h4>
                <button type="button" @click="addRow()" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-semibold">
                    + Add Product Row
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="px-2 py-2 font-semibold">Product *</th>
                            <th class="px-2 py-2 font-semibold w-24">Qty *</th>
                            <th class="px-2 py-2 font-semibold w-28">Buy Rate {{ $currency }}</th>
                            <th class="px-2 py-2 font-semibold w-20">GST %</th>
                            <th class="px-2 py-2 font-semibold w-28">Batch No</th>
                            <th class="px-2 py-2 font-semibold w-32">Expiry Date</th>
                            <th class="px-2 py-2 font-semibold text-right w-24">Line Total</th>
                            <th class="px-2 py-2 text-center w-8"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(row, index) in rows" :key="index">
                            <tr>
                                <td class="px-2 py-1.5">
                                    <select :name="'items[' + index + '][product_id]'" x-model="row.product_id" @change="onProductSelect(index)" required
                                            class="w-full px-2 py-1 border border-slate-300 rounded text-xs bg-white">
                                        <option value="">-- Select Product --</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p->id }}" data-rate="{{ $p->purchase_price }}" data-tax="{{ $p->gst_rate }}">
                                                {{ $p->name }} (Stock: {{ $p->current_stock }} {{ $p->unit }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-2 py-1.5">
                                    <input type="number" step="0.05" min="0.01" :name="'items[' + index + '][quantity]'" x-model.number="row.quantity" required
                                           class="w-full px-2 py-1 border border-slate-300 rounded text-xs font-mono text-center">
                                </td>
                                <td class="px-2 py-1.5">
                                    <input type="number" step="0.5" min="0" :name="'items[' + index + '][purchase_rate]'" x-model.number="row.purchase_rate" required
                                           class="w-full px-2 py-1 border border-slate-300 rounded text-xs font-mono text-right">
                                </td>
                                <td class="px-2 py-1.5">
                                    <input type="number" step="1" min="0" :name="'items[' + index + '][tax_rate]'" x-model.number="row.tax_rate"
                                           class="w-full px-2 py-1 border border-slate-300 rounded text-xs font-mono text-center">
                                </td>
                                <td class="px-2 py-1.5">
                                    <input type="text" :name="'items[' + index + '][batch_number]'" x-model="row.batch_number" placeholder="Batch"
                                           class="w-full px-2 py-1 border border-slate-300 rounded text-xs font-mono">
                                </td>
                                <td class="px-2 py-1.5">
                                    <input type="date" :name="'items[' + index + '][expiry_date]'" x-model="row.expiry_date"
                                           class="w-full px-2 py-1 border border-slate-300 rounded text-xs font-mono">
                                </td>
                                <td class="px-2 py-1.5 text-right font-mono font-bold text-slate-900" x-text="@js($currency) + lineTotal(row).toFixed(2)">
                                </td>
                                <td class="px-2 py-1.5 text-center">
                                    <button type="button" @click="removeRow(index)" class="text-slate-300 hover:text-red-600">&times;</button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Summary & Payment Submission -->
        <div class="bg-white p-4 rounded border border-slate-200 shadow-sm mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-slate-700 text-xs mb-1">Notes / Remarks</label>
                <textarea name="notes" rows="3" placeholder="Enter any consignment notes..."
                          class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs"></textarea>
            </div>

            <div class="space-y-2 text-xs">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal:</span>
                    <span class="font-mono font-semibold" x-text="@js($currency) + subtotal().toFixed(2)"></span>
                </div>
                <div class="flex justify-between items-center text-slate-600">
                    <span>Freight / Transport Charges:</span>
                    <input type="number" step="1" min="0" name="additional_charges" x-model.number="additional_charges"
                           class="w-24 text-right px-2 py-0.5 border border-slate-300 rounded font-mono">
                </div>
                <div class="flex justify-between items-center text-slate-600">
                    <span>Discount from Supplier:</span>
                    <input type="number" step="1" min="0" name="discount_amount" x-model.number="discount_amount"
                           class="w-24 text-right px-2 py-0.5 border border-slate-300 rounded font-mono">
                </div>
                <div class="flex justify-between text-sm font-bold text-slate-900 border-t border-slate-200 pt-1.5">
                    <span>Grand Total:</span>
                    <span class="font-mono text-blue-800" x-text="@js($currency) + grandTotal().toFixed(2)"></span>
                </div>
                <div class="flex justify-between items-center font-bold text-slate-800 border-t border-slate-100 pt-1.5">
                    <span>Amount Paid Now {{ $currency }}:</span>
                    <input type="number" step="1" min="0" name="paid_amount" x-model.number="paid_amount" required
                           class="w-28 text-right px-2 py-1 border border-slate-300 rounded font-mono text-emerald-700 font-bold">
                </div>
                <div class="pt-2">
                    <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded font-bold text-xs shadow-sm transition-colors">
                        Confirm Purchase & Update Stock
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function purchaseForm() {
    return {
        rows: [
            { product_id: '', quantity: 1, purchase_rate: 0, tax_rate: 0, batch_number: '', expiry_date: '' }
        ],
        additional_charges: 0,
        discount_amount: 0,
        paid_amount: 0,
        addRow() {
            this.rows.push({ product_id: '', quantity: 1, purchase_rate: 0, tax_rate: 0, batch_number: '', expiry_date: '' });
        },
        removeRow(idx) {
            if (this.rows.length > 1) {
                this.rows.splice(idx, 1);
            }
        },
        onProductSelect(idx) {
            // Read data-rate and data-tax from selected option
            const sel = event.target;
            const opt = sel.options[sel.selectedIndex];
            if (opt) {
                this.rows[idx].purchase_rate = parseFloat(opt.getAttribute('data-rate') || 0);
                this.rows[idx].tax_rate = parseFloat(opt.getAttribute('data-tax') || 0);
            }
            this.paid_amount = this.grandTotal();
        },
        lineTotal(row) {
            const base = (row.quantity || 0) * (row.purchase_rate || 0);
            const tax = (row.tax_rate > 0) ? (base * (row.tax_rate / 100)) : 0;
            return base + tax;
        },
        subtotal() {
            return this.rows.reduce((sum, r) => sum + this.lineTotal(r), 0);
        },
        grandTotal() {
            const total = (this.subtotal() + (parseFloat(this.additional_charges) || 0)) - (parseFloat(this.discount_amount) || 0);
            return Math.max(0, total);
        }
    }
}
</script>
@endsection
