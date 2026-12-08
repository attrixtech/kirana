@extends('layouts.app', ['header' => 'Shop Settings'])

@section('content')
<div class="max-w-3xl mx-auto space-y-4">
    <div class="bg-white p-5 rounded border border-slate-200 shadow-sm text-xs">
        <div class="border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase">Kirana Store Configuration</h3>
            <p class="text-xs text-slate-500">Configure receipt headers, shop name, {{ $taxIdLabel }}, default receipt printer format, and invoice terms</p>
        </div>

        <form action="{{ route('settings.update') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block font-medium text-slate-700 mb-1">Shop / Store Name *</label>
                    <input type="text" name="shop_name" value="{{ $settings['shop_name'] }}" required
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-semibold text-slate-900">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Store Tagline</label>
                    <input type="text" name="shop_tagline" value="{{ $settings['shop_tagline'] }}"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">{{ $taxIdLabel }} ({{ $taxLabel }} Number)</label>
                    <input type="text" name="shop_gstin" value="{{ $settings['shop_gstin'] }}" placeholder="e.g. 29ABCDE1234F1Z5"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Store Mobile / WhatsApp</label>
                    <input type="text" name="shop_mobile" value="{{ $settings['shop_mobile'] }}"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Store Email</label>
                    <input type="email" name="shop_email" value="{{ $settings['shop_email'] }}"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-medium text-slate-700 mb-1">Store Address (Printed on Receipts)</label>
                    <textarea name="shop_address" rows="2" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">{{ $settings['shop_address'] }}</textarea>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Invoice Prefix</label>
                    <input type="text" name="invoice_prefix" value="{{ $settings['invoice_prefix'] }}"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Default Receipt Format</label>
                    <select name="receipt_format" class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="thermal" {{ $settings['receipt_format'] === 'thermal' ? 'selected' : '' }}>80mm Thermal Receipt (POS Roll)</option>
                        <option value="a4" {{ $settings['receipt_format'] === 'a4' ? 'selected' : '' }}>Standard A4 Tax Invoice</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-medium text-slate-700 mb-1">Receipt Footer Note</label>
                    <input type="text" name="invoice_footer" value="{{ $settings['invoice_footer'] }}"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-medium text-slate-700 mb-1">WhatsApp Udhaar Reminder Message Template</label>
                    <textarea name="whatsapp_template" rows="2" class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono text-[11px]">{{ $settings['whatsapp_template'] }}</textarea>
                    <p class="text-[10px] text-slate-400 mt-1">Available placeholders: {customer_name}, {shop_name}, {balance}</p>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-bold shadow-sm">
                    Save Shop Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
