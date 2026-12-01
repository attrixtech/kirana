<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sales
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no', 60)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->dateTime('sale_date');
            $table->decimal('subtotal', 12, 2)->default(0.00);
            $table->string('discount_type', 20)->default('fixed'); // fixed, percent
            $table->decimal('discount_rate', 5, 2)->default(0.00);
            $table->decimal('discount_amount', 12, 2)->default(0.00);
            $table->decimal('tax_amount', 12, 2)->default(0.00);
            $table->decimal('additional_charges', 12, 2)->default(0.00);
            $table->decimal('round_off', 6, 2)->default(0.00);
            $table->decimal('grand_total', 12, 2)->default(0.00);
            $table->decimal('paid_amount', 12, 2)->default(0.00);
            $table->decimal('due_amount', 12, 2)->default(0.00);
            $table->string('payment_status', 20)->default('paid'); // paid, partial, due
            $table->string('payment_method', 30)->default('cash'); // cash, upi, card, bank, credit, split
            $table->json('payment_details')->nullable(); // for split payments: e.g. [{"method":"cash","amount":200},{"method":"upi","amount":300}]
            $table->string('status', 20)->default('completed'); // completed, held, cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Sale Items
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->string('sku', 60)->nullable();
            $table->string('barcode', 80)->nullable();
            $table->string('unit', 20)->default('pc');
            $table->decimal('quantity', 12, 3)->default(1.000);
            $table->decimal('unit_price', 12, 2)->default(0.00);
            $table->decimal('mrp', 12, 2)->default(0.00);
            $table->decimal('purchase_cost', 12, 2)->default(0.00); // for gross profit calculation
            $table->decimal('discount_amount', 12, 2)->default(0.00);
            $table->decimal('tax_rate', 5, 2)->default(0.00);
            $table->decimal('tax_amount', 12, 2)->default(0.00);
            $table->decimal('total_price', 12, 2)->default(0.00);
            $table->timestamps();
        });

        // Unified Payments Table
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_no', 60)->unique();
            $table->string('type', 40); // sale_direct, customer_collection, supplier_payout, expense_payment, purchase_direct, sale_refund
            $table->dateTime('payment_date');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('sale_id')->nullable()->constrained('sales')->nullOnDelete();
            $table->unsignedBigInteger('purchase_id')->nullable();
            $table->unsignedBigInteger('expense_id')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('amount', 12, 2)->default(0.00);
            $table->string('payment_method', 30)->default('cash'); // cash, upi, card, bank, credit
            $table->string('transaction_reference', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
    }
};
