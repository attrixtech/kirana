<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Payment;
use App\Models\StockMovement;
use App\Models\CustomerLedger;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PosBilling extends Component
{
    public string $search = '';
    public array $cart = [];
    public ?int $customerId = null;
    public string $newCustomerName = '';
    public string $newCustomerMobile = '';

    public string $discountType = 'fixed'; // fixed or percent
    public float $billDiscount = 0.00;
    public float $additionalCharges = 0.00;

    public string $paymentMethod = 'cash'; // cash, upi, card, bank, credit, split
    public float $paidAmount = 0.00;
    public float $splitCash = 0.00;
    public float $splitUpi = 0.00;
    public float $splitCard = 0.00;
    public float $splitCredit = 0.00;

    public ?int $lastSaleId = null;
    public ?string $lastInvoiceNo = null;
    public bool $showSuccessModal = false;
    public string $receiptType = 'thermal'; // thermal or a4

    // Park / Held bills in session
    public array $heldBills = [];

    public function mount()
    {
        $walkIn = Customer::where('name', 'Walk-in Customer')->first();
        if ($walkIn) {
            $this->customerId = $walkIn->id;
        }

        $this->heldBills = session()->get('pos_held_bills', []);
        $this->receiptType = Setting::get('receipt_format', 'thermal');
    }

    public function updatedSearch()
    {
        // If search looks like full barcode or SKU entered
        if (strlen(trim($this->search)) >= 8) {
            $exactProduct = Product::where('is_active', true)
                ->where(function ($q) {
                    $q->where('barcode', trim($this->search))
                      ->orWhere('sku', trim($this->search));
                })->first();

            if ($exactProduct) {
                $this->addProductToCart($exactProduct);
                $this->search = '';
            }
        }
    }

    public function barcodeScan()
    {
        $code = trim($this->search);
        if (empty($code)) {
            return;
        }

        $product = Product::where('is_active', true)
            ->where(function ($q) use ($code) {
                $q->where('barcode', $code)
                  ->orWhere('sku', $code)
                  ->orWhere('name', 'like', "%{$code}%");
            })->first();

        if ($product) {
            $this->addProductToCart($product);
            $this->search = '';
        } else {
            session()->flash('pos_error', "No product found matching '{$code}'");
        }
    }

    public function addProductToCart(Product $product)
    {
        foreach ($this->cart as $index => $item) {
            if ($item['product_id'] === $product->id) {
                $this->cart[$index]['quantity'] += 1;
                $this->recalculateItem($index);
                $this->syncPaidAmount();
                return;
            }
        }

        $taxRate = (float) $product->gst_rate;
        $unitPrice = (float) $product->selling_price;
        $quantity = 1.000;
        $discount = 0.00;

        $lineBase = ($unitPrice * $quantity) - $discount;
        $taxAmount = ($taxRate > 0) ? ($lineBase * ($taxRate / 100)) : 0.00;
        $totalPrice = $lineBase + $taxAmount;

        $this->cart[] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku ?? '',
            'barcode' => $product->barcode ?? '',
            'unit' => $product->unit ?? 'pc',
            'stock' => (float) $product->current_stock,
            'unit_price' => $unitPrice,
            'mrp' => (float) $product->mrp,
            'purchase_cost' => (float) $product->purchase_price,
            'quantity' => $quantity,
            'discount' => $discount,
            'tax_rate' => $taxRate,
            'tax_amount' => round($taxAmount, 2),
            'total_price' => round($totalPrice, 2),
        ];

        $this->syncPaidAmount();
    }

    public function updateQuantity(int $index, $qty)
    {
        $qty = (float) $qty;
        if ($qty <= 0) {
            $this->removeFromCart($index);
            return;
        }

        $this->cart[$index]['quantity'] = $qty;
        $this->recalculateItem($index);
        $this->syncPaidAmount();
    }

    public function updateItemPrice(int $index, $price)
    {
        $price = max(0, (float) $price);
        $this->cart[$index]['unit_price'] = $price;
        $this->recalculateItem($index);
        $this->syncPaidAmount();
    }

    public function updateItemDiscount(int $index, $disc)
    {
        $disc = max(0, (float) $disc);
        $this->cart[$index]['discount'] = $disc;
        $this->recalculateItem($index);
        $this->syncPaidAmount();
    }

    private function recalculateItem(int $index)
    {
        if (!isset($this->cart[$index])) return;

        $qty = (float) $this->cart[$index]['quantity'];
        $price = (float) $this->cart[$index]['unit_price'];
        $discount = (float) $this->cart[$index]['discount'];
        $taxRate = (float) $this->cart[$index]['tax_rate'];

        $lineBase = ($price * $qty) - $discount;
        $taxAmount = ($taxRate > 0) ? ($lineBase * ($taxRate / 100)) : 0.00;
        $totalPrice = $lineBase + $taxAmount;

        $this->cart[$index]['tax_amount'] = round($taxAmount, 2);
        $this->cart[$index]['total_price'] = round($totalPrice, 2);
    }

    public function removeFromCart(int $index)
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
        $this->syncPaidAmount();
    }

    public function clearCart()
    {
        $this->cart = [];
        $this->billDiscount = 0.00;
        $this->additionalCharges = 0.00;
        $this->syncPaidAmount();
    }

    public function getSubtotalProperty(): float
    {
        return array_sum(array_column($this->cart, 'total_price'));
    }

    public function getCalculatedDiscountProperty(): float
    {
        $subtotal = $this->subtotal;
        if ($this->discountType === 'percent') {
            return round($subtotal * (min(100, $this->billDiscount) / 100), 2);
        }
        return min($subtotal, (float) $this->billDiscount);
    }

    public function getTaxTotalProperty(): float
    {
        return array_sum(array_column($this->cart, 'tax_amount'));
    }

    public function getGrandTotalProperty(): float
    {
        $subtotal = $this->subtotal;
        $discount = $this->calculatedDiscount;
        $total = ($subtotal - $discount) + (float) $this->additionalCharges;
        return max(0, round($total, 2));
    }

    public function syncPaidAmount()
    {
        if ($this->paymentMethod === 'credit') {
            $this->paidAmount = 0.00;
        } elseif ($this->paymentMethod !== 'split') {
            $this->paidAmount = $this->grandTotal;
        }
    }

    public function updatedPaymentMethod($val)
    {
        if ($val === 'credit') {
            $this->paidAmount = 0.00;
        } elseif ($val === 'split') {
            $this->splitCash = $this->grandTotal;
            $this->splitUpi = 0.00;
            $this->splitCard = 0.00;
            $this->splitCredit = 0.00;
            $this->paidAmount = $this->grandTotal;
        } else {
            $this->paidAmount = $this->grandTotal;
        }
    }

    public function holdBill()
    {
        if (empty($this->cart)) {
            session()->flash('pos_error', 'Cannot hold an empty bill.');
            return;
        }

        $held = session()->get('pos_held_bills', []);
        $held[] = [
            'id' => uniqid('hold_'),
            'time' => now()->format('h:i A'),
            'cart' => $this->cart,
            'customerId' => $this->customerId,
            'billDiscount' => $this->billDiscount,
            'discountType' => $this->discountType,
            'total' => $this->grandTotal,
            'item_count' => count($this->cart),
        ];

        session()->put('pos_held_bills', $held);
        $this->heldBills = $held;
        $this->clearCart();
        session()->flash('pos_success', 'Bill held successfully.');
    }

    public function resumeBill(string $holdId)
    {
        $held = session()->get('pos_held_bills', []);
        foreach ($held as $key => $bill) {
            if ($bill['id'] === $holdId) {
                $this->cart = $bill['cart'];
                $this->customerId = $bill['customerId'];
                $this->billDiscount = $bill['billDiscount'] ?? 0;
                $this->discountType = $bill['discountType'] ?? 'fixed';
                unset($held[$key]);
                break;
            }
        }

        $held = array_values($held);
        session()->put('pos_held_bills', $held);
        $this->heldBills = $held;
        $this->syncPaidAmount();
        session()->flash('pos_success', 'Held bill resumed.');
    }

    public function cancelHeldBill(string $holdId)
    {
        $held = session()->get('pos_held_bills', []);
        foreach ($held as $key => $bill) {
            if ($bill['id'] === $holdId) {
                unset($held[$key]);
                break;
            }
        }
        $held = array_values($held);
        session()->put('pos_held_bills', $held);
        $this->heldBills = $held;
        session()->flash('pos_success', 'Held bill removed.');
    }

    public function quickCreateCustomer()
    {
        $this->validate([
            'newCustomerName' => 'required|string|max:100',
            'newCustomerMobile' => 'required|string|max:20',
        ]);

        $customer = Customer::create([
            'name' => trim($this->newCustomerName),
            'mobile' => trim($this->newCustomerMobile),
            'customer_type' => 'retail',
            'opening_balance' => 0.00,
            'current_balance' => 0.00,
        ]);

        $this->customerId = $customer->id;
        $this->newCustomerName = '';
        $this->newCustomerMobile = '';
        session()->flash('pos_success', "Customer '{$customer->name}' added and selected.");
    }

    public function completeSale()
    {
        if (empty($this->cart)) {
            session()->flash('pos_error', 'Cart is empty. Please add products before checking out.');
            return;
        }

        $grandTotal = $this->grandTotal;
        $subtotal = $this->subtotal;
        $discountAmount = $this->calculatedDiscount;
        $taxAmount = $this->taxTotal;

        // Payment calculations
        $paid = 0.00;
        $due = 0.00;
        $paymentStatus = 'paid';
        $paymentDetails = null;

        if ($this->paymentMethod === 'credit') {
            $paid = 0.00;
            $due = $grandTotal;
            $paymentStatus = 'due';

            // Verify customer is not walk-in for credit
            $customer = Customer::find($this->customerId);
            if (!$customer || $customer->name === 'Walk-in Customer') {
                session()->flash('pos_error', 'Please select or create a registered customer for Credit / Udhaar bills.');
                return;
            }
        } elseif ($this->paymentMethod === 'split') {
            $splitTotalPaid = (float) $this->splitCash + (float) $this->splitUpi + (float) $this->splitCard;
            $paid = min($grandTotal, $splitTotalPaid);
            $due = max(0, $grandTotal - $paid);
            $paymentStatus = ($due <= 0) ? 'paid' : (($paid > 0) ? 'partial' : 'due');

            $paymentDetails = [
                'cash' => (float) $this->splitCash,
                'upi' => (float) $this->splitUpi,
                'card' => (float) $this->splitCard,
                'credit' => (float) $this->splitCredit,
            ];
        } else {
            $paid = (float) $this->paidAmount;
            if ($paid >= $grandTotal) {
                $paid = $grandTotal;
                $due = 0.00;
                $paymentStatus = 'paid';
            } elseif ($paid > 0) {
                $due = $grandTotal - $paid;
                $paymentStatus = 'partial';
            } else {
                $due = $grandTotal;
                $paymentStatus = 'due';
            }
        }

        DB::beginTransaction();
        try {
            // Generate Invoice No
            $prefix = Setting::get('invoice_prefix', 'KIR-');
            $year = date('Y');
            $count = Sale::whereYear('sale_date', $year)->count() + 1;
            $invoiceNo = $prefix . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);

            // 1. Create Sale Record
            $sale = Sale::create([
                'invoice_no' => $invoiceNo,
                'user_id' => Auth::id() ?? 1,
                'customer_id' => $this->customerId,
                'sale_date' => now(),
                'subtotal' => $subtotal,
                'discount_type' => $this->discountType,
                'discount_rate' => ($this->discountType === 'percent') ? $this->billDiscount : 0.00,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'additional_charges' => (float) $this->additionalCharges,
                'round_off' => 0.00,
                'grand_total' => $grandTotal,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'payment_status' => $paymentStatus,
                'payment_method' => $this->paymentMethod,
                'payment_details' => $paymentDetails,
                'status' => 'completed',
            ]);

            // 2. Create Sale Items and update Stock + Stock Movements
            foreach ($this->cart as $item) {
                $saleItem = SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'sku' => $item['sku'],
                    'barcode' => $item['barcode'],
                    'unit' => $item['unit'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'mrp' => $item['mrp'],
                    'purchase_cost' => $item['purchase_cost'],
                    'discount_amount' => $item['discount'],
                    'tax_rate' => $item['tax_rate'],
                    'tax_amount' => $item['tax_amount'],
                    'total_price' => $item['total_price'],
                ]);

                // Stock deduction
                $product = Product::lockForUpdate()->find($item['product_id']);
                if ($product) {
                    $stockBefore = (float) $product->current_stock;
                    $stockChange = (float) $item['quantity'];
                    $stockAfter = $stockBefore - $stockChange;

                    $product->current_stock = $stockAfter;
                    $product->save();

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id() ?? 1,
                        'type' => 'sale',
                        'reference_type' => Sale::class,
                        'reference_id' => $sale->id,
                        'quantity_before' => $stockBefore,
                        'quantity_change' => -$stockChange,
                        'quantity_after' => $stockAfter,
                        'unit_cost' => $product->purchase_price,
                        'total_value' => $stockChange * (float) $product->purchase_price,
                        'batch_number' => $product->batch_number,
                        'movement_date' => now(),
                        'notes' => 'Sale POS Bill #' . $invoiceNo,
                    ]);
                }
            }

            // 3. Customer Ledger for Credit / Due amount
            if ($due > 0 && $this->customerId) {
                $customer = Customer::lockForUpdate()->find($this->customerId);
                if ($customer) {
                    $newBalance = (float) $customer->current_balance + $due;
                    $customer->current_balance = $newBalance;
                    $customer->save();

                    CustomerLedger::create([
                        'customer_id' => $customer->id,
                        'date' => now()->toDateString(),
                        'type' => 'sale_credit',
                        'reference_id' => $sale->id,
                        'debit' => $due,
                        'credit' => 0.00,
                        'balance' => $newBalance,
                        'payment_method' => $this->paymentMethod,
                        'description' => 'Invoice # ' . $invoiceNo . ' (Credit sale due amount)',
                    ]);
                }
            }

            // 4. Record Payment(s)
            if ($paid > 0) {
                if ($this->paymentMethod === 'split' && is_array($paymentDetails)) {
                    foreach ($paymentDetails as $m => $amt) {
                        if ($amt > 0 && $m !== 'credit') {
                            Payment::create([
                                'payment_no' => 'PAY-' . strtoupper(uniqid()),
                                'type' => 'sale_direct',
                                'payment_date' => now(),
                                'customer_id' => $this->customerId,
                                'sale_id' => $sale->id,
                                'user_id' => Auth::id() ?? 1,
                                'amount' => $amt,
                                'payment_method' => $m,
                                'notes' => 'Split payment via ' . strtoupper($m) . ' for ' . $invoiceNo,
                            ]);
                        }
                    }
                } else {
                    Payment::create([
                        'payment_no' => 'PAY-' . strtoupper(uniqid()),
                        'type' => 'sale_direct',
                        'payment_date' => now(),
                        'customer_id' => $this->customerId,
                        'sale_id' => $sale->id,
                        'user_id' => Auth::id() ?? 1,
                        'amount' => $paid,
                        'payment_method' => $this->paymentMethod,
                        'notes' => 'Direct payment for ' . $invoiceNo,
                    ]);
                }
            }

            DB::commit();

            $this->lastSaleId = $sale->id;
            $this->lastInvoiceNo = $invoiceNo;
            $this->showSuccessModal = true;
            $this->clearCart();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('pos_error', 'Failed to complete sale: ' . $e->getMessage());
        }
    }

    public function closeSuccessModal()
    {
        $this->showSuccessModal = false;
        $this->lastSaleId = null;
        $this->lastInvoiceNo = null;
    }

    public function render()
    {
        $products = [];
        if (strlen(trim($this->search)) > 0) {
            $term = trim($this->search);
            $products = Product::with('category')
                ->where('is_active', true)
                ->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                      ->orWhere('sku', 'like', "%{$term}%")
                      ->orWhere('barcode', 'like', "%{$term}%");
                })
                ->take(12)
                ->get();
        }

        $customers = Customer::where('is_active', true)->orderBy('name')->get();

        return view('livewire.pos-billing', [
            'products' => $products,
            'customers' => $customers,
        ])->layout('layouts.app', ['header' => 'POS Billing Counter', 'title' => 'POS Billing']);
    }
}
