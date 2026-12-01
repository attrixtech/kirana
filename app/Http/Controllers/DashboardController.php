<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Purchase;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Expense;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // 1. Today's total sales
        $todaySales = Sale::whereDate('sale_date', $today)->where('status', 'completed');
        $todaySalesAmount = (float) $todaySales->sum('grand_total');
        $todaySalesCount = (int) $todaySales->count();

        // 2. Today's total purchases
        $todayPurchasesAmount = (float) Purchase::whereDate('purchase_date', $today)->where('status', '!=', 'cancelled')->sum('grand_total');

        // 3. Today's estimated gross profit (Revenue - Cost of goods sold)
        $todayItems = SaleItem::whereHas('sale', function ($q) use ($today) {
            $q->whereDate('sale_date', $today)->where('status', 'completed');
        })->get();

        $cogs = $todayItems->sum(function ($item) {
            return (float) $item->purchase_cost * (float) $item->quantity;
        });
        $todayGrossProfit = $todaySalesAmount - $cogs;

        // 4. Total expenses
        $todayExpenses = (float) Expense::whereDate('expense_date', $today)->sum('amount');
        $monthExpenses = (float) Expense::whereMonth('expense_date', $today->month)->whereYear('expense_date', $today->year)->sum('amount');

        // 5. Cash collected today
        $todayCashCollected = (float) Payment::whereDate('payment_date', $today)
            ->where('payment_method', 'cash')
            ->whereIn('type', ['sale_direct', 'customer_collection'])
            ->sum('amount');

        // 6. UPI collected today
        $todayUpiCollected = (float) Payment::whereDate('payment_date', $today)
            ->where('payment_method', 'upi')
            ->whereIn('type', ['sale_direct', 'customer_collection'])
            ->sum('amount');

        // 7. Total customer outstanding (Udhaar)
        $totalCustomerOutstanding = (float) Customer::where('current_balance', '>', 0)->sum('current_balance');

        // 8. Total supplier outstanding
        $totalSupplierOutstanding = (float) Supplier::where('current_balance', '>', 0)->sum('current_balance');

        // 9. Total products
        $totalProducts = Product::where('is_active', true)->count();

        // 10. Low-stock products
        $lowStockProducts = Product::whereColumn('current_stock', '<=', 'min_stock_alert')
            ->where('is_active', true)
            ->count();

        // 11. Products nearing expiry (within 30 days)
        $nearingExpiryProducts = Product::whereNotNull('expiry_date')
            ->where('expiry_date', '>=', $today)
            ->where('expiry_date', '<=', $today->copy()->addDays(30))
            ->where('is_active', true)
            ->count();

        // 12. Total customers
        $totalCustomers = Customer::where('is_active', true)->count();

        // 13. Recent sales (latest 5)
        $recentSales = Sale::with('customer', 'user')
            ->latest('sale_date')
            ->take(5)
            ->get();

        // 14. Recent purchases (latest 5)
        $recentPurchases = Purchase::with('supplier', 'user')
            ->latest('purchase_date')
            ->take(5)
            ->get();

        // 15. Monthly Sales Chart Data (Last 7 days or last 6 months)
        $monthlySalesData = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $monthName = $monthDate->format('M Y');
            $salesTotal = (float) Sale::whereYear('sale_date', $monthDate->year)
                ->whereMonth('sale_date', $monthDate->month)
                ->where('status', 'completed')
                ->sum('grand_total');

            $monthlySalesData[] = [
                'month' => $monthName,
                'total' => $salesTotal,
            ];
        }

        // Daily trend for this week
        $weeklySalesData = [];
        for ($i = 6; $i >= 0; $i--) {
            $dayDate = Carbon::today()->subDays($i);
            $dayLabel = $dayDate->format('D, d M');
            $dayTotal = (float) Sale::whereDate('sale_date', $dayDate)
                ->where('status', 'completed')
                ->sum('grand_total');

            $weeklySalesData[] = [
                'day' => $dayLabel,
                'total' => $dayTotal,
            ];
        }

        return view('dashboard', compact(
            'todaySalesAmount',
            'todaySalesCount',
            'todayPurchasesAmount',
            'todayGrossProfit',
            'todayExpenses',
            'monthExpenses',
            'todayCashCollected',
            'todayUpiCollected',
            'totalCustomerOutstanding',
            'totalSupplierOutstanding',
            'totalProducts',
            'lowStockProducts',
            'nearingExpiryProducts',
            'totalCustomers',
            'recentSales',
            'recentPurchases',
            'monthlySalesData',
            'weeklySalesData'
        ));
    }
}
