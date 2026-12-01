<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockAdjustment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if ($request->get('filter') === 'low_stock') {
            $query->whereColumn('current_stock', '<=', 'min_stock_alert');
        } elseif ($request->get('filter') === 'out_of_stock') {
            $query->where('current_stock', '<=', 0);
        } elseif ($request->get('filter') === 'expired') {
            $query->where('expiry_date', '<', today());
        } elseif ($request->get('filter') === 'nearing_expiry') {
            $query->whereBetween('expiry_date', [today(), today()->addDays(30)]);
        }

        $products = $query->orderBy('name')->paginate(20)->withQueryString();

        // Stock valuation
        $allProducts = Product::where('is_active', true)->get();
        $totalValuation = $allProducts->sum(function ($p) {
            return (float) $p->current_stock * (float) $p->purchase_price;
        });

        $lowStockCount = Product::whereColumn('current_stock', '<=', 'min_stock_alert')->where('is_active', true)->count();
        $outOfStockCount = Product::where('current_stock', '<=', 0)->where('is_active', true)->count();
        $expiredCount = Product::where('expiry_date', '<', today())->where('is_active', true)->count();
        $nearingExpiryCount = Product::whereBetween('expiry_date', [today(), today()->addDays(30)])->where('is_active', true)->count();
        $expiringCount = $nearingExpiryCount;

        // Recent stock movements
        $recentMovements = StockMovement::with('product', 'user')->latest('movement_date')->take(15)->get();

        return view('inventory.index', compact(
            'products',
            'totalValuation',
            'lowStockCount',
            'outOfStockCount',
            'expiredCount',
            'nearingExpiryCount',
            'expiringCount',
            'recentMovements'
        ));
    }

    public function adjust(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:correction_add,correction_sub,damaged,expired',
            'quantity' => 'required|numeric|min:0.001',
            'reason' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $product = Product::lockForUpdate()->findOrFail($request->product_id);
            $stockBefore = (float) $product->current_stock;
            $qty = (float) $request->quantity;

            if (in_array($request->type, ['correction_sub', 'damaged', 'expired'])) {
                $qtyChange = -$qty;
                $stockAfter = max(0, $stockBefore - $qty);
            } else {
                $qtyChange = $qty;
                $stockAfter = $stockBefore + $qty;
            }

            $product->current_stock = $stockAfter;
            $product->save();

            $adjNo = 'ADJ-' . strtoupper(uniqid());

            StockAdjustment::create([
                'adjustment_no' => $adjNo,
                'user_id' => Auth::id() ?? 1,
                'product_id' => $product->id,
                'type' => $request->type,
                'quantity' => $qty,
                'cost_per_unit' => $product->purchase_price,
                'total_cost' => $qty * (float) $product->purchase_price,
                'reason' => $request->reason,
                'adjustment_date' => now(),
            ]);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id() ?? 1,
                'type' => $request->type,
                'reference_type' => StockAdjustment::class,
                'reference_id' => null,
                'quantity_before' => $stockBefore,
                'quantity_change' => $qtyChange,
                'quantity_after' => $stockAfter,
                'unit_cost' => $product->purchase_price,
                'total_value' => abs($qtyChange) * (float) $product->purchase_price,
                'batch_number' => $product->batch_number,
                'movement_date' => now(),
                'notes' => $request->type . ': ' . $request->reason,
            ]);

            DB::commit();
            return back()->with('success', "Stock adjusted for '{$product->name}'. New stock: {$stockAfter} {$product->unit}");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to adjust stock: ' . $e->getMessage());
        }
    }

    public function movements(Request $request)
    {
        $query = StockMovement::with('product', 'user');

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $movements = $query->latest('movement_date')->paginate(30)->withQueryString();
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('inventory.movements', compact('movements', 'products'));
    }

    public function ledger(Request $request)
    {
        return $this->movements($request);
    }
}
