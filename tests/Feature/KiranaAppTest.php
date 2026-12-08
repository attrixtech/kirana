<?php

namespace Tests\Feature;

use App\Livewire\PosBilling;
use App\Models\Category;
use App\Models\Customer;
use App\Models\ExpenseCategory;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use App\Support\CountryProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KiranaAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_and_all_authenticated_pages_load_successfully(): void
    {
        $admin = User::where('email', CountryProfile::demoEmail('admin'))->firstOrFail();

        $this->get('/login')->assertStatus(200);

        $this->actingAs($admin);

        $routes = [
            '/dashboard',
            '/pos',
            '/sales',
            '/products',
            '/products/create',
            '/categories',
            '/inventory',
            '/inventory/movements',
            '/purchases',
            '/purchases/create',
            '/suppliers',
            '/customers',
            '/udhaar',
            '/returns',
            '/returns/sale/create',
            '/returns/purchase/create',
            '/expenses',
            '/payments',
            '/reports',
            '/users',
            '/settings',
            '/profile',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200, "Failed loading route: {$route}");
        }
    }

    public function test_pos_cash_sale_deducts_stock_once_and_records_payment(): void
    {
        $cashier = User::where('email', CountryProfile::demoEmail('cashier'))->firstOrFail();
        $product = Product::where('sku', 'RIC-002')->firstOrFail(); // Loose Sona Masoori Rice (kg)
        $initialStock = (float) $product->current_stock;

        $this->actingAs($cashier);

        Livewire::test(PosBilling::class)
            ->set('search', $product->barcode)
            ->call('barcodeScan')
            ->call('updateQuantity', 0, 2.5)
            ->set('paymentMethod', 'cash')
            ->call('completeSale')
            ->assertSet('showSuccessModal', true);

        $product->refresh();
        $this->assertEquals($initialStock - 2.5, (float) $product->current_stock);

        $sale = Sale::latest('id')->first();
        $this->assertEquals('cash', $sale->payment_method);
        $this->assertEquals('paid', $sale->payment_status);

        $movement = StockMovement::where('reference_id', $sale->id)
            ->where('reference_type', Sale::class)
            ->where('product_id', $product->id)
            ->first();

        $this->assertNotNull($movement);
        $this->assertEquals(-2.5, (float) $movement->quantity_change);
    }

    public function test_pos_udhaar_sale_updates_customer_balance_and_ledger_and_repayment(): void
    {
        $admin = User::where('email', CountryProfile::demoEmail('admin'))->firstOrFail();
        $customer = Customer::where('name', CountryProfile::samplePerson(1))->firstOrFail();
        $product = Product::where('sku', 'ATT-001')->firstOrFail();
        $initialBalance = (float) $customer->current_balance;

        $this->actingAs($admin);

        Livewire::test(PosBilling::class)
            ->set('customerId', $customer->id)
            ->call('addProductToCart', $product->id)
            ->set('paymentMethod', 'credit')
            ->call('completeSale')
            ->assertSet('showSuccessModal', true);

        $customer->refresh();
        $expectedBalance = $initialBalance + (float) $product->selling_price;
        $this->assertEquals($expectedBalance, (float) $customer->current_balance);

        // Now receive partial Udhaar payment
        $this->post(route('customers.payment', $customer->id), [
            'amount' => 100,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI-TEST-123',
        ])->assertRedirect();

        $customer->refresh();
        $this->assertEquals($expectedBalance - 100, (float) $customer->current_balance);
    }

    public function test_purchase_inward_increases_stock_and_updates_supplier_balance(): void
    {
        $admin = User::where('email', CountryProfile::demoEmail('admin'))->firstOrFail();
        $supplier = Supplier::firstOrFail();
        $product = Product::where('sku', 'SPI-003')->firstOrFail();

        $initialStock = (float) $product->current_stock;
        $initialSupplierBalance = (float) $supplier->current_balance;

        $this->actingAs($admin);

        $response = $this->post(route('purchases.store'), [
            'supplier_id' => $supplier->id,
            'supplier_invoice_no' => 'SUP-TEST-99',
            'purchase_date' => now()->toDateString(),
            'payment_method' => 'credit',
            'paid_amount' => 100,
            'additional_charges' => 0,
            'discount_amount' => 0,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 20,
                    'purchase_rate' => 22,
                    'tax_rate' => 0,
                ],
            ],
        ]);

        $response->assertRedirect();

        $product->refresh();
        $supplier->refresh();

        $this->assertEquals($initialStock + 20, (float) $product->current_stock);
        // Total = 20 * 22 = 440; paid = 100; due = 340 added to supplier balance
        $this->assertEquals($initialSupplierBalance + 340, (float) $supplier->current_balance);
    }

    public function test_reports_csv_export_returns_csv(): void
    {
        $admin = User::where('email', CountryProfile::demoEmail('admin'))->firstOrFail();
        $this->actingAs($admin);

        $response = $this->get(route('reports.export', ['type' => 'sales']));
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
    }
}
