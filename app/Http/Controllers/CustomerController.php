<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\CustomerLedger;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('customer_type')) {
            $query->where('customer_type', $request->customer_type);
        }

        if ($request->get('filter') === 'with_udhaar') {
            $query->where('current_balance', '>', 0);
        }

        $customers = $query->orderBy('name')->paginate(15)->withQueryString();
        $totalUdhaar = Customer::where('current_balance', '>', 0)->sum('current_balance');

        return view('customers.index', compact('customers', 'totalUdhaar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'mobile' => 'required|string|max:25',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'customer_type' => 'required|in:retail,wholesale,regular',
            'opening_balance' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $openingBal = (float) ($validated['opening_balance'] ?? 0);
        $validated['opening_balance'] = $openingBal;
        $validated['current_balance'] = $openingBal;

        $customer = Customer::create($validated);

        if ($openingBal > 0) {
            CustomerLedger::create([
                'customer_id' => $customer->id,
                'date' => now()->toDateString(),
                'type' => 'opening_balance',
                'debit' => $openingBal,
                'credit' => 0.00,
                'balance' => $openingBal,
                'description' => 'Opening balance (previous credit/udhaar)',
            ]);
        }

        return back()->with('success', "Customer '{$customer->name}' added successfully.");
    }

    public function show($id)
    {
        $customer = Customer::with(['sales.items', 'payments', 'ledgers'])->findOrFail($id);
        return view('customers.show', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'mobile' => 'required|string|max:25',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'customer_type' => 'required|in:retail,wholesale,regular',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $customer->update($validated);

        return back()->with('success', 'Customer profile updated.');
    }

    public function addPayment(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|in:cash,upi,bank',
            'transaction_reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $customer = Customer::lockForUpdate()->findOrFail($id);
            $amount = (float) $request->amount;
            $newBal = max(0, (float) $customer->current_balance - $amount);

            $customer->current_balance = $newBal;
            $customer->save();

            // Record payment
            Payment::create([
                'payment_no' => 'PAY-CUST-' . rand(1000, 9999),
                'type' => 'customer_collection',
                'payment_date' => $request->payment_date,
                'customer_id' => $customer->id,
                'user_id' => Auth::id() ?? 1,
                'amount' => $amount,
                'payment_method' => $request->payment_method,
                'transaction_reference' => $request->transaction_reference,
                'notes' => $request->notes ?? 'Udhaar / Khata repayment',
            ]);

            // Customer ledger entry
            CustomerLedger::create([
                'customer_id' => $customer->id,
                'date' => $request->payment_date,
                'type' => 'payment_received',
                'debit' => 0.00,
                'credit' => $amount,
                'balance' => $newBal,
                'payment_method' => $request->payment_method,
                'description' => 'Received via ' . strtoupper($request->payment_method) . ($request->transaction_reference ? ' (Ref: ' . $request->transaction_reference . ')' : ''),
            ]);

            DB::commit();
            return back()->with('success', "Payment of " . \App\Models\Setting::currencySymbol() . number_format($amount, 2) . " from '{$customer->name}' received and Khata updated.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to record payment: ' . $e->getMessage());
        }
    }
}
