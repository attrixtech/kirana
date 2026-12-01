<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('customer', 'supplier', 'sale', 'expense', 'user');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date')) {
            $query->whereDate('payment_date', $request->date);
        }

        $payments = $query->latest('payment_date')->paginate(20)->withQueryString();

        // Today's summary
        $today = Carbon::today();
        $todayCashIn = Payment::whereDate('payment_date', $today)
            ->where('payment_method', 'cash')
            ->whereIn('type', ['sale_direct', 'customer_collection'])
            ->sum('amount');

        $todayUpiIn = Payment::whereDate('payment_date', $today)
            ->where('payment_method', 'upi')
            ->whereIn('type', ['sale_direct', 'customer_collection'])
            ->sum('amount');

        $todayTotalIn = Payment::whereDate('payment_date', $today)
            ->whereIn('type', ['sale_direct', 'customer_collection'])
            ->sum('amount');

        $todayTotalOut = Payment::whereDate('payment_date', $today)
            ->whereIn('type', ['supplier_payout', 'purchase_direct', 'expense_payment', 'sale_refund'])
            ->sum('amount');

        return view('payments.index', compact(
            'payments',
            'todayCashIn',
            'todayUpiIn',
            'todayTotalIn',
            'todayTotalOut'
        ));
    }
}
