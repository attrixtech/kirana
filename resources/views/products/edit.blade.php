@extends('layouts.app', ['header' => 'Edit Product: ' . $product->name])

@section('content')
<div class="max-w-3xl mx-auto bg-white p-5 rounded border border-slate-200 shadow-sm space-y-4">
    <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-900 uppercase">Edit Product Details</h3>
            <p class="text-xs text-slate-500">Update pricing, barcode or alert levels</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-xs text-slate-500 hover:text-slate-800">&larr; Back</a>
    </div>

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-4 text-xs">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="sm:col-span-2">
                <label class="block font-medium text-slate-700 mb-1">Product Name *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded focus:ring-1 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Barcode</label>
                <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}"
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">SKU / Code</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Category</label>
                <select name="category_id" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Brand</label>
                <select name="brand_id" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    <option value="">-- Select Brand --</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->id }}" {{ old('brand_id', $product->brand_id) == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Unit *</label>
                <select name="unit" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    @foreach(['pc' => 'Piece (pc)', 'pkt' => 'Packet (pkt)', 'kg' => 'Kilogram (kg)', 'g' => 'Gram (g)', 'l' => 'Litre (l)', 'ml' => 'Millilitre (ml)', 'box' => 'Box', 'dz' => 'Dozen'] as $val => $lbl)
                        <option value="{{ $val }}" {{ old('unit', $product->unit) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">GST Rate % *</label>
                <select name="gst_rate" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    @foreach([0, 5, 12, 18, 28] as $rate)
                        <option value="{{ $rate }}" {{ old('gst_rate', (int)$product->gst_rate) == $rate ? 'selected' : '' }}>{{ $rate }}%</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Purchase Cost Price ({{ $currency }}) *</label>
                <input type="number" step="0.5" min="0" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Selling Price ({{ $currency }}) *</label>
                <input type="number" step="0.5" min="0" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono font-bold text-emerald-700">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">MRP Printed ({{ $currency }}) *</label>
                <input type="number" step="0.5" min="0" name="mrp" value="{{ old('mrp', $product->mrp) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Minimum Alert Threshold *</label>
                <input type="number" step="1" min="0" name="min_stock_alert" value="{{ old('min_stock_alert', (int)$product->min_stock_alert) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Expiry Date</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date', $product->expiry_date ? $product->expiry_date->format('Y-m-d') : '') }}"
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div class="sm:col-span-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                           class="rounded text-emerald-600 focus:ring-emerald-500">
                    <span class="font-medium text-slate-800">Product is active and available in POS</span>
                </label>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
            <a href="{{ route('products.index') }}" class="px-3 py-1.5 border border-slate-300 text-slate-700 rounded font-medium">Cancel</a>
            <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-bold shadow-sm">
                Update Product
            </button>
        </div>
    </form>
</div>
@endsection
