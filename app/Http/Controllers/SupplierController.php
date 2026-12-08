<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\SupplierLedger;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('gstin', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->orderBy('name')->paginate(15)->withQueryString();
        $totalPayable = Supplier::where('current_balance', '>', 0)->sum('current_balance');

        return view('suppliers.index', compact('suppliers', 'totalPayable'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'contact_person' => 'nullable|string|max:100',
            'mobile' => 'nullable|string|max:25',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'gstin' => 'nullable|string|max:30',
            'opening_balance' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $openingBal = (float) ($validated['opening_balance'] ?? 0);
        $validated['opening_balance'] = $openingBal;
        $validated['current_balance'] = $openingBal;

        $supplier = Supplier::create($validated);

        if ($openingBal > 0) {
            SupplierLedger::create([
                'supplier_id' => $supplier->id,
                'date' => now()->toDateString(),
                'type' => 'opening_balance',
                'debit' => 0.00,
                'credit' => $openingBal,
                'balance' => $openingBal,
                'description' => 'Opening balance brought forward',
            ]);
        }

        return back()->with('success', "Supplier '{$supplier->name}' added successfully.");
    }

    public function show($id)
    {
        $supplier = Supplier::with(['purchases.items', 'payments', 'ledgers'])->findOrFail($id);
        return view('suppliers.show', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'contact_person' => 'nullable|string|max:100',
            'mobile' => 'nullable|string|max:25',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'gstin' => 'nullable|string|max:30',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $supplier->update($validated);

        return back()->with('success', 'Supplier details updated.');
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
            $supplier = Supplier::lockForUpdate()->findOrFail($id);
            $amount = (float) $request->amount;
            $newBal = (float) $supplier->current_balance - $amount;

            $supplier->current_balance = $newBal;
            $supplier->save();

            // Record payment
            Payment::create([
                'payment_no' => 'PAY-SUP-' . rand(1000, 9999),
                'type' => 'supplier_payout',
                'payment_date' => $request->payment_date,
                'supplier_id' => $supplier->id,
                'user_id' => Auth::id() ?? 1,
                'amount' => $amount,
                'payment_method' => $request->payment_method,
                'transaction_reference' => $request->transaction_reference,
                'notes' => $request->notes,
            ]);

            // Supplier ledger entry
            SupplierLedger::create([
                'supplier_id' => $supplier->id,
                'date' => $request->payment_date,
                'type' => 'payment_made',
                'debit' => $amount,
                'credit' => 0.00,
                'balance' => $newBal,
                'payment_method' => $request->payment_method,
                'description' => 'Payment made via ' . strtoupper($request->payment_method) . ($request->transaction_reference ? ' (Ref: ' . $request->transaction_reference . ')' : ''),
            ]);

            DB::commit();
            return back()->with('success', "Payment of " . \App\Models\Setting::currencySymbol() . number_format($amount, 2) . " to '{$supplier->name}' recorded.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to record payment: ' . $e->getMessage());
        }
    }
}
