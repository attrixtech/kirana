<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Purchases
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_no', 60)->unique();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('supplier_invoice_no', 80)->nullable();
            $table->date('purchase_date');
            $table->decimal('subtotal', 12, 2)->default(0.00);
            $table->decimal('discount_amount', 12, 2)->default(0.00);
            $table->decimal('tax_amount', 12, 2)->default(0.00);
            $table->decimal('additional_charges', 12, 2)->default(0.00);
            $table->decimal('grand_total', 12, 2)->default(0.00);
            $table->decimal('paid_amount', 12, 2)->default(0.00);
            $table->decimal('due_amount', 12, 2)->default(0.00);
            $table->string('payment_status', 20)->default('paid'); // paid, partial, due
            $table->string('payment_method', 30)->default('cash'); // cash, upi, bank, credit
            $table->string('status', 20)->default('received'); // received, ordered, cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Purchase Items
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->decimal('quantity', 12, 3)->default(1.000);
            $table->decimal('purchase_rate', 12, 2)->default(0.00);
            $table->decimal('discount_amount', 12, 2)->default(0.00);
            $table->decimal('tax_rate', 5, 2)->default(0.00);
            $table->decimal('tax_amount', 12, 2)->default(0.00);
            $table->decimal('total_amount', 12, 2)->default(0.00);
            $table->string('batch_number', 50)->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamps();
        });

        // Stock Movements (Complete Auditable Stock Ledger)
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 40); // opening, sale, purchase, sale_return, purchase_return, adjustment_add, adjustment_sub, damaged, expired
            $table->string('reference_type', 50)->nullable(); // App\Models\Sale, App\Models\Purchase, etc.
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->decimal('quantity_before', 12, 3)->default(0.000);
            $table->decimal('quantity_change', 12, 3)->default(0.000); // positive or negative
            $table->decimal('quantity_after', 12, 3)->default(0.000);
            $table->decimal('unit_cost', 12, 2)->default(0.00);
            $table->decimal('total_value', 12, 2)->default(0.00);
            $table->string('batch_number', 50)->nullable();
            $table->dateTime('movement_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Stock Adjustments (for damaged, expired, inventory count corrections)
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('adjustment_no', 60)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('type', 30); // damaged, expired, correction_add, correction_sub
            $table->decimal('quantity', 12, 3)->default(1.000);
            $table->decimal('cost_per_unit', 12, 2)->default(0.00);
            $table->decimal('total_cost', 12, 2)->default(0.00);
            $table->text('reason')->nullable();
            $table->dateTime('adjustment_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
    }
};
