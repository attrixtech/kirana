@extends('layouts.app', ['header' => 'Reports & Profit Analysis'])

@section('content')
<div class="space-y-4">
    <!-- Filter Date Range -->
    <div class="bg-white p-3 rounded border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-3 text-xs">
        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-center gap-2">
            <span class="font-bold text-slate-700">Date Range:</span>
            <input type="date" name="from_date" value="{{ $fromDate }}" class="px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            <span class="text-slate-400">to</span>
            <input type="date" name="to_date" value="{{ $toDate }}" class="px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded font-medium">Generate Report</button>
            <a href="{{ route('reports.export', ['type' => 'sales', 'from_date' => $fromDate, 'to_date' => $toDate]) }}"
               class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-medium">
                Export Sales CSV
            </a>
            <a href="{{ route('reports.export', ['type' => 'products', 'from_date' => $fromDate, 'to_date' => $toDate]) }}"
               class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded font-medium">
                Export Products CSV
            </a>
            <button type="button" onclick="window.print()" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-medium">
                🖨️ Print Report
            </button>
        </form>
        <div class="text-slate-400 text-[11px] font-mono">
            Period: {{ date('d M Y', strtotime($fromDate)) }} &ndash; {{ date('d M Y', strtotime($toDate)) }}
        </div>
    </div>

    <!-- Profit & Financial Summary Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Total Sales Revenue</span>
            <div class="text-lg font-bold font-mono text-emerald-800 mt-1">{{ $currency }}{{ number_format($totalSalesAmount, 2) }}</div>
            <span class="text-[10px] text-slate-400">{{ $totalSalesCount }} orders completed</span>
        </div>
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Cost of Goods Sold (COGS)</span>
            <div class="text-lg font-bold font-mono text-slate-700 mt-1">{{ $currency }}{{ number_format($totalCost, 2) }}</div>
            <span class="text-[10px] text-slate-400">Purchase cost of items sold</span>
        </div>
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Estimated Gross Profit</span>
            <div class="text-lg font-bold font-mono text-emerald-700 mt-1">{{ $currency }}{{ number_format($grossProfit, 2) }}</div>
            <span class="text-[10px] text-slate-400">
                Margin: {{ $totalRevenue > 0 ? round(($grossProfit / $totalRevenue) * 100, 1) : 0 }}%
            </span>
        </div>
        <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm">
            <span class="text-slate-500 text-xs font-medium">Operating Expenses</span>
            <div class="text-lg font-bold font-mono text-rose-700 mt-1">{{ $currency }}{{ number_format($totalExpenses, 2) }}</div>
            <span class="text-[10px] text-slate-400">Rent, electricity, wages, misc</span>
        </div>
    </div>

    <!-- Product-wise Sales & Profit Table -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-3 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
            <h4 class="text-xs font-bold text-slate-900 uppercase">Product-wise Sales & Gross Profit Margin</h4>
            <span class="text-xs text-slate-500 font-mono">{{ $productSales->count() }} Products Sold</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2 font-semibold">Product Name</th>
                        <th class="px-3 py-2 font-semibold text-center font-mono">Qty Sold</th>
                        <th class="px-3 py-2 font-semibold text-right font-mono">Total Revenue {{ $currency }}</th>
                        <th class="px-3 py-2 font-semibold text-right font-mono">Cost Value {{ $currency }}</th>
                        <th class="px-3 py-2 font-semibold text-right font-mono">Gross Profit {{ $currency }}</th>
                        <th class="px-3 py-2 font-semibold text-right font-mono">Margin %</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-mono text-[11px]">
                    @forelse($productSales as $ps)
                        @php
                            $profit = $ps->total_revenue - $ps->total_cost;
                            $margin = $ps->total_revenue > 0 ? round(($profit / $ps->total_revenue) * 100, 1) : 0;
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-3 py-2 font-sans font-bold text-slate-900">{{ $ps->product_name }}</td>
                            <td class="px-3 py-2 text-center text-slate-700">{{ (float)$ps->total_qty }}</td>
                            <td class="px-3 py-2 text-right font-bold text-slate-900">{{ $currency }}{{ number_format($ps->total_revenue, 2) }}</td>
                            <td class="px-3 py-2 text-right text-slate-500">{{ $currency }}{{ number_format($ps->total_cost, 2) }}</td>
                            <td class="px-3 py-2 text-right font-bold text-emerald-700">{{ $currency }}{{ number_format($profit, 2) }}</td>
                            <td class="px-3 py-2 text-right text-slate-700">{{ $margin }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400 font-sans">No product sales in this period.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Category Sales Breakdown -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-3 border-b border-slate-200 bg-slate-50">
            <h4 class="text-xs font-bold text-slate-900 uppercase">Category-wise Sales Contribution</h4>
        </div>
        <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($categorySales as $cName => $cData)
                <div class="p-2.5 rounded border border-slate-200 bg-slate-50/50 flex items-center justify-between text-xs">
                    <div>
                        <div class="font-bold text-slate-900">{{ $cName }}</div>
                        <div class="text-[10px] text-slate-400">{{ (float)$cData['qty'] }} units sold</div>
                    </div>
                    <div class="text-right font-mono font-bold text-emerald-800">
                        {{ $currency }}{{ number_format($cData['revenue'], 2) }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
