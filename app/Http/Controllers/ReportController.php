<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Expense;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'sales');
        $fromDate = $request->get('from_date', Carbon::today()->startOfMonth()->toDateString());
        $toDate = $request->get('to_date', Carbon::today()->toDateString());

        // 1. Sales Report
        $sales = Sale::with('customer', 'user')
            ->whereDate('sale_date', '>=', $fromDate)
            ->whereDate('sale_date', '<=', $toDate)
            ->where('status', 'completed')
            ->latest('sale_date')
            ->get();

        $totalSalesAmount = $sales->sum('grand_total');
        $totalSalesCount = $sales->count();

        // 2. Product-wise sales & Gross profit
        $productSales = SaleItem::with('product.category')
            ->whereHas('sale', function ($q) use ($fromDate, $toDate) {
                $q->whereDate('sale_date', '>=', $fromDate)
                  ->whereDate('sale_date', '<=', $toDate)
                  ->where('status', 'completed');
            })
            ->select('product_name', 'product_id',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(total_price) as total_revenue'),
                DB::raw('SUM(purchase_cost * quantity) as total_cost')
            )
            ->groupBy('product_name', 'product_id')
            ->orderByDesc('total_revenue')
            ->get();

        $totalRevenue = $productSales->sum('total_revenue');
        $totalCost = $productSales->sum('total_cost');
        $grossProfit = $totalRevenue - $totalCost;

        // 3. Category-wise sales
        $categorySales = [];
        foreach ($productSales as $ps) {
            $catName = $ps->product && $ps->product->category ? $ps->product->category->name : 'Uncategorized';
            if (!isset($categorySales[$catName])) {
                $categorySales[$catName] = ['revenue' => 0, 'qty' => 0];
            }
            $categorySales[$catName]['revenue'] += $ps->total_revenue;
            $categorySales[$catName]['qty'] += $ps->total_qty;
        }

        // 4. Purchases report
        $purchases = Purchase::with('supplier')
            ->whereDate('purchase_date', '>=', $fromDate)
            ->whereDate('purchase_date', '<=', $toDate)
            ->where('status', '!=', 'cancelled')
            ->latest('purchase_date')
            ->get();
        $totalPurchases = $purchases->sum('grand_total');

        // 5. Expenses report
        $expenses = Expense::with('category')
            ->whereDate('expense_date', '>=', $fromDate)
            ->whereDate('expense_date', '<=', $toDate)
            ->get();
        $totalExpenses = $expenses->sum('amount');

        // 6. Net Profit Estimate
        $estimatedNetProfit = $grossProfit - $totalExpenses;

        // 7. Outstanding summary
        $totalUdhaar = Customer::where('current_balance', '>', 0)->sum('current_balance');
        $totalSupplierPayable = Supplier::where('current_balance', '>', 0)->sum('current_balance');

        return view('reports.index', compact(
            'tab',
            'fromDate',
            'toDate',
            'sales',
            'totalSalesAmount',
            'totalSalesCount',
            'productSales',
            'totalRevenue',
            'totalCost',
            'grossProfit',
            'categorySales',
            'purchases',
            'totalPurchases',
            'expenses',
            'totalExpenses',
            'estimatedNetProfit',
            'totalUdhaar',
            'totalSupplierPayable'
        ));
    }

    public function exportCsv(Request $request)
    {
        $type = $request->get('type', 'sales');
        $fromDate = $request->get('from_date', Carbon::today()->startOfMonth()->toDateString());
        $toDate = $request->get('to_date', Carbon::today()->toDateString());

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"report_{$type}_{$fromDate}_to_{$toDate}.csv\"",
        ];

        $callback = function () use ($type, $fromDate, $toDate) {
            $file = fopen('php://output', 'w');

            if ($type === 'sales') {
                fputcsv($file, ['Invoice No', 'Date', 'Customer', 'Payment Method', 'Grand Total', 'Paid', 'Due', 'Status']);
                $sales = Sale::with('customer')
                    ->whereDate('sale_date', '>=', $fromDate)
                    ->whereDate('sale_date', '<=', $toDate)
                    ->get();
                foreach ($sales as $s) {
                    fputcsv($file, [
                        $s->invoice_no,
                        $s->sale_date->format('Y-m-d H:i'),
                        $s->customer ? $s->customer->name : 'Walk-in',
                        $s->payment_method,
                        $s->grand_total,
                        $s->paid_amount,
                        $s->due_amount,
                        $s->status,
                    ]);
                }
            } elseif ($type === 'products') {
                fputcsv($file, ['Product Name', 'Sold Qty', 'Revenue', 'Est Cost', 'Gross Profit']);
                $items = SaleItem::whereHas('sale', function ($q) use ($fromDate, $toDate) {
                    $q->whereDate('sale_date', '>=', $fromDate)->whereDate('sale_date', '<=', $toDate)->where('status', 'completed');
                })->select('product_name',
                    DB::raw('SUM(quantity) as total_qty'),
                    DB::raw('SUM(total_price) as total_revenue'),
                    DB::raw('SUM(purchase_cost * quantity) as total_cost')
                )->groupBy('product_name')->get();

                foreach ($items as $it) {
                    $profit = $it->total_revenue - $it->total_cost;
                    fputcsv($file, [$it->product_name, $it->total_qty, $it->total_revenue, $it->total_cost, $profit]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
