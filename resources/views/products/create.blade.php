@extends('layouts.app', ['header' => 'Add New Product'])

@section('content')
<div class="max-w-3xl mx-auto bg-white p-5 rounded border border-slate-200 shadow-sm space-y-4">
    <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-900 uppercase">Product Information</h3>
            <p class="text-xs text-slate-500">Enter grocery product details, barcodes, unit and pricing</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-xs text-slate-500 hover:text-slate-800">&larr; Back</a>
    </div>

    @if ($errors->any())
        <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded text-xs space-y-1">
            @foreach ($errors->all() as $err)
                <p>&bull; {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" class="space-y-4 text-xs">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="sm:col-span-2">
                <label class="block font-medium text-slate-700 mb-1">Product Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Aashirvaad Shudh Chakki Atta 5kg"
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded focus:ring-1 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Barcode</label>
                <input type="text" name="barcode" value="{{ old('barcode') }}" placeholder="Scan or enter barcode"
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">SKU / Code</label>
                <input type="text" name="sku" value="{{ old('sku') }}" placeholder="e.g. ATT-001"
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Category</label>
                <select name="category_id" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Brand</label>
                <select name="brand_id" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    <option value="">-- Select Brand --</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->id }}" {{ old('brand_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Unit of Measurement *</label>
                <select name="unit" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    <option value="pc" {{ old('unit') === 'pc' ? 'selected' : '' }}>Piece (pc)</option>
                    <option value="pkt" {{ old('unit') === 'pkt' ? 'selected' : '' }}>Packet (pkt)</option>
                    <option value="kg" {{ old('unit') === 'kg' ? 'selected' : '' }}>Kilogram (kg - weight)</option>
                    <option value="g" {{ old('unit') === 'g' ? 'selected' : '' }}>Gram (g)</option>
                    <option value="l" {{ old('unit') === 'l' ? 'selected' : '' }}>Litre (l)</option>
                    <option value="ml" {{ old('unit') === 'ml' ? 'selected' : '' }}>Millilitre (ml)</option>
                    <option value="box" {{ old('unit') === 'box' ? 'selected' : '' }}>Box (box)</option>
                    <option value="dz" {{ old('unit') === 'dz' ? 'selected' : '' }}>Dozen (dz)</option>
                    <option value="bdl" {{ old('unit') === 'bdl' ? 'selected' : '' }}>Bundle (bdl)</option>
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">GST Tax Rate % *</label>
                <select name="gst_rate" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                    <option value="0" {{ old('gst_rate') == 0 ? 'selected' : '' }}>0% (Exempt)</option>
                    <option value="5" {{ old('gst_rate') == 5 ? 'selected' : '' }}>5%</option>
                    <option value="12" {{ old('gst_rate') == 12 ? 'selected' : '' }}>12%</option>
                    <option value="18" {{ old('gst_rate') == 18 ? 'selected' : '' }}>18%</option>
                    <option value="28" {{ old('gst_rate') == 28 ? 'selected' : '' }}>28%</option>
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Purchase Cost Price ({{ $currency }}) *</label>
                <input type="number" step="0.5" min="0" name="purchase_price" value="{{ old('purchase_price', 0) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Selling Price ({{ $currency }}) *</label>
                <input type="number" step="0.5" min="0" name="selling_price" value="{{ old('selling_price', 0) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono font-bold text-emerald-700">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">MRP Printed on Pack ({{ $currency }}) *</label>
                <input type="number" step="0.5" min="0" name="mrp" value="{{ old('mrp', 0) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Opening Stock Quantity *</label>
                <input type="number" step="0.05" min="0" name="opening_stock" value="{{ old('opening_stock', 0) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Minimum Stock Alert Threshold *</label>
                <input type="number" step="1" min="0" name="min_stock_alert" value="{{ old('min_stock_alert', 5) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Expiry Date (optional)</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date') }}"
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>

            <div class="sm:col-span-2">
                <label class="block font-medium text-slate-700 mb-1">Description / Notes</label>
                <textarea name="description" rows="2" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
            <a href="{{ route('products.index') }}" class="px-3 py-1.5 border border-slate-300 text-slate-700 rounded font-medium">Cancel</a>
            <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-bold shadow-sm">
                Save Product
            </button>
        </div>
    </form>
</div>
@endsection
