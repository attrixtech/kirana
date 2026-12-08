<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SaleReturn;
use App\Models\SaleReturnItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\SupplierLedger;
use App\Models\Customer;
use App\Models\CustomerLedger;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReturnController extends Controller
{
    public function index()
    {
        $saleReturns = SaleReturn::with('sale', 'customer', 'items')->latest('return_date')->paginate(10, ['*'], 'sale_returns_page');
        $purchaseReturns = PurchaseReturn::with('supplier', 'purchase', 'items')->latest('return_date')->paginate(10, ['*'], 'purchase_returns_page');

        return view('returns.index', compact('saleReturns', 'purchaseReturns'));
    }

    public function createSaleReturn(Request $request)
    {
        $sale = null;
        if ($request->filled('invoice_no')) {
            $sale = Sale::with('items.product', 'customer')->where('invoice_no', trim($request->invoice_no))->first();
            if (!$sale) {
                return back()->with('error', "No invoice found matching '{$request->invoice_no}'");
            }
        }

        return view('returns.create-sale-return', compact('sale'));
    }

    public function storeSaleReturn(Request $request)
    {
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'refund_method' => 'required|in:cash,upi,credit_note',
            'reason' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.sale_item_id' => 'required|exists:sale_items,id',
            'items.*.quantity' => 'required|numeric|min:0',
            'items.*.condition' => 'required|in:good,damaged,expired',
        ]);

        DB::beginTransaction();
        try {
            $sale = Sale::with('customer', 'items')->findOrFail($request->sale_id);
            $totalRefund = 0.00;
            $itemsToReturn = [];

            foreach ($request->items as $it) {
                $qty = (float) $it['quantity'];
                if ($qty <= 0) continue;

                $saleItem = $sale->items->firstWhere('id', $it['sale_item_id']);
                if (!$saleItem) continue;

                $unitPrice = (float) $saleItem->unit_price;
                $lineTotal = round($unitPrice * $qty, 2);
                $totalRefund += $lineTotal;

                $itemsToReturn[] = [
                    'sale_item_id' => $saleItem->id,
                    'product_id' => $saleItem->product_id,
                    'product_name' => $saleItem->product_name,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'tax_amount' => 0.00,
                    'total_amount' => $lineTotal,
                    'condition' => $it['condition'],
                ];
            }

            if (empty($itemsToReturn)) {
                return back()->with('error', 'Please specify at least one item and quantity greater than 0 to return.');
            }

            $returnNo = 'SRTN-' . date('Ymd') . '-' . rand(100, 999);

            $saleReturn = SaleReturn::create([
                'return_no' => $returnNo,
                'sale_id' => $sale->id,
                'customer_id' => $sale->customer_id,
                'user_id' => Auth::id() ?? 1,
                'return_date' => now(),
                'subtotal' => $totalRefund,
                'refund_amount' => $totalRefund,
                'refund_method' => $request->refund_method,
                'reason' => $request->reason,
                'restock_items' => true,
            ]);

            foreach ($itemsToReturn as $itemData) {
                $itemData['sale_return_id'] = $saleReturn->id;
                SaleReturnItem::create($itemData);

                // If good condition, restore stock. If damaged/expired, log damaged.
                if ($itemData['product_id']) {
                    $prod = Product::lockForUpdate()->find($itemData['product_id']);
                    if ($prod) {
                        $stockBefore = (float) $prod->current_stock;
                        $qty = (float) $itemData['quantity'];

                        if ($itemData['condition'] === 'good') {
                            $stockAfter = $stockBefore + $qty;
                            $prod->current_stock = $stockAfter;
                            $prod->save();

                            StockMovement::create([
                                'product_id' => $prod->id,
                                'user_id' => Auth::id() ?? 1,
                                'type' => 'sale_return',
                                'reference_type' => SaleReturn::class,
                                'reference_id' => $saleReturn->id,
                                'quantity_before' => $stockBefore,
                                'quantity_change' => $qty,
                                'quantity_after' => $stockAfter,
                                'unit_cost' => $prod->purchase_price,
                                'total_value' => $qty * (float) $prod->purchase_price,
                                'movement_date' => now(),
                                'notes' => 'Sale return ' . $returnNo . ' (restocked in good condition)',
                            ]);
                        } else {
                            // Damaged stock movement
                            StockMovement::create([
                                'product_id' => $prod->id,
                                'user_id' => Auth::id() ?? 1,
                                'type' => 'damaged',
                                'reference_type' => SaleReturn::class,
                                'reference_id' => $saleReturn->id,
                                'quantity_before' => $stockBefore,
                                'quantity_change' => 0, // was never restocked
                                'quantity_after' => $stockBefore,
                                'unit_cost' => $prod->purchase_price,
                                'total_value' => $qty * (float) $prod->purchase_price,
                                'movement_date' => now(),
                                'notes' => 'Sale return ' . $returnNo . ' (marked ' . $itemData['condition'] . ')',
                            ]);
                        }
                    }
                }
            }

            // Financial handling
            if ($request->refund_method === 'credit_note' && $sale->customer_id) {
                // Adjust customer khata balance
                $customer = Customer::lockForUpdate()->find($sale->customer_id);
                if ($customer) {
                    $newBal = max(0, (float) $customer->current_balance - $totalRefund);
                    $customer->current_balance = $newBal;
                    $customer->save();

                    CustomerLedger::create([
                        'customer_id' => $customer->id,
                        'date' => now()->toDateString(),
                        'type' => 'return_credit',
                        'reference_id' => $saleReturn->id,
                        'debit' => 0.00,
                        'credit' => $totalRefund,
                        'balance' => $newBal,
                        'payment_method' => 'credit_note',
                        'description' => 'Credit Note for Return #' . $returnNo,
                    ]);
                }
            } else {
                // Cash or UPI refund out
                Payment::create([
                    'payment_no' => 'PAY-RFND-' . rand(1000, 9999),
                    'type' => 'sale_refund',
                    'payment_date' => now(),
                    'customer_id' => $sale->customer_id,
                    'sale_id' => $sale->id,
                    'user_id' => Auth::id() ?? 1,
                    'amount' => $totalRefund,
                    'payment_method' => $request->refund_method,
                    'notes' => 'Refund for return ' . $returnNo,
                ]);
            }

            DB::commit();
            return redirect()->route('returns.index')->with('success', "Sale Return '{$returnNo}' processed successfully. Refund: " . \App\Models\Setting::currencySymbol() . number_format($totalRefund, 2));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process return: ' . $e->getMessage());
        }
    }

    public function createPurchaseReturn()
    {
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('returns.create-purchase-return', compact('suppliers', 'products'));
    }

    public function storePurchaseReturn(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'reason' => 'required|string|max:255',
            'refund_method' => 'required|in:deduct_balance,cash,bank',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0.00;
            $itemsData = [];

            foreach ($request->items as $it) {
                $qty = (float) $it['quantity'];
                $price = (float) $it['unit_price'];
                $lineTotal = round($qty * $price, 2);
                $totalAmount += $lineTotal;

                $prod = Product::find($it['product_id']);
                $itemsData[] = [
                    'product_id' => $prod->id,
                    'product_name' => $prod->name,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'total_amount' => $lineTotal,
                ];
            }

            $returnNo = 'PRTN-' . date('Ymd') . '-' . rand(100, 999);

            $purchaseReturn = PurchaseReturn::create([
                'return_no' => $returnNo,
                'supplier_id' => $request->supplier_id,
                'user_id' => Auth::id() ?? 1,
                'return_date' => now()->toDateString(),
                'total_amount' => $totalAmount,
                'refund_method' => $request->refund_method,
                'reason' => $request->reason,
            ]);

            foreach ($itemsData as $item) {
                $item['purchase_return_id'] = $purchaseReturn->id;
                PurchaseReturnItem::create($item);

                // Deduct returned stock
                $product = Product::lockForUpdate()->find($item['product_id']);
                if ($product) {
                    $stockBefore = (float) $product->current_stock;
                    $qty = (float) $item['quantity'];
                    $stockAfter = max(0, $stockBefore - $qty);

                    $product->current_stock = $stockAfter;
                    $product->save();

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id() ?? 1,
                        'type' => 'purchase_return',
                        'reference_type' => PurchaseReturn::class,
                        'reference_id' => $purchaseReturn->id,
                        'quantity_before' => $stockBefore,
                        'quantity_change' => -$qty,
                        'quantity_after' => $stockAfter,
                        'unit_cost' => $item['unit_price'],
                        'total_value' => $qty * $item['unit_price'],
                        'movement_date' => now(),
                        'notes' => 'Returned to supplier: ' . $returnNo,
                    ]);
                }
            }

            // Adjust supplier balance
            $supplier = Supplier::lockForUpdate()->find($request->supplier_id);
            if ($supplier) {
                $newBal = (float) $supplier->current_balance - $totalAmount;
                $supplier->current_balance = $newBal;
                $supplier->save();

                SupplierLedger::create([
                    'supplier_id' => $supplier->id,
                    'date' => now()->toDateString(),
                    'type' => 'return_debit',
                    'reference_id' => $purchaseReturn->id,
                    'debit' => $totalAmount,
                    'credit' => 0.00,
                    'balance' => $newBal,
                    'payment_method' => $request->refund_method,
                    'description' => 'Debit for Purchase Return #' . $returnNo,
                ]);
            }

            DB::commit();
            return redirect()->route('returns.index')->with('success', "Purchase Return '{$returnNo}' processed successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process purchase return: ' . $e->getMessage());
        }
    }
}
