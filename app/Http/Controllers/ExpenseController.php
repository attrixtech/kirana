<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with('category', 'user');

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('expense_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('expense_date', '<=', $request->to_date);
        }

        $expenses = $query->latest('expense_date')->paginate(15)->withQueryString();
        $categories = ExpenseCategory::where('is_active', true)->orderBy('name')->get();

        $todayTotal = Expense::whereDate('expense_date', today())->sum('amount');
        $monthTotal = Expense::whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year)->sum('amount');

        return view('expenses.index', compact('expenses', 'categories', 'todayTotal', 'monthTotal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'title' => 'required|string|max:150',
            'expense_date' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string|in:cash,upi,bank',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id() ?? 1;
        $expense = Expense::create($validated);

        // Record unified payment transaction
        Payment::create([
            'payment_no' => 'PAY-EXP-' . rand(1000, 9999),
            'type' => 'expense_payment',
            'payment_date' => $expense->expense_date,
            'expense_id' => $expense->id,
            'user_id' => Auth::id() ?? 1,
            'amount' => $expense->amount,
            'payment_method' => $expense->payment_method,
            'notes' => $expense->title,
        ]);

        return back()->with('success', "Expense of " . \App\Models\Setting::currencySymbol() . number_format($expense->amount, 2) . " recorded.");
    }

    public function destroy(Expense $expense)
    {
        Payment::where('expense_id', $expense->id)->delete();
        $expense->delete();
        return back()->with('success', 'Expense record deleted.');
    }
}
