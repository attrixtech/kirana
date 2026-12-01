<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UdhaarController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingController;
use App\Livewire\PosBilling;

// Root redirect
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. POS Billing (Livewire snappy interface)
    Route::get('/pos', PosBilling::class)->name('pos');

    // 3. Sales Invoices
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/{id}', [SaleController::class, 'show'])->name('sales.show');
    Route::get('/sales/{id}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
    Route::post('/sales/{id}/cancel', [SaleController::class, 'cancel'])->name('sales.cancel');

    // 4. Products Catalog
    Route::resource('products', ProductController::class);

    // 5. Categories
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

    // 6. Inventory
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/movements', [InventoryController::class, 'movements'])->name('inventory.movements');
    Route::post('/inventory/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');

    // 7. Purchases
    Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
    Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
    Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
    Route::get('/purchases/{id}', [PurchaseController::class, 'show'])->name('purchases.show');

    // 8. Suppliers
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::get('/suppliers/{id}', [SupplierController::class, 'show'])->name('suppliers.show');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
    Route::post('/suppliers/{id}/payment', [SupplierController::class, 'addPayment'])->name('suppliers.payment');

    // 9. Customers
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{id}', [CustomerController::class, 'show'])->name('customers.show');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::post('/customers/{id}/payment', [CustomerController::class, 'addPayment'])->name('customers.payment');

    // 10. Udhaar / Khata Management
    Route::get('/udhaar', [UdhaarController::class, 'index'])->name('udhaar.index');
    Route::get('/udhaar/{id}/statement', [UdhaarController::class, 'statement'])->name('udhaar.statement');
    Route::get('/udhaar/{id}/whatsapp', [UdhaarController::class, 'whatsappLink'])->name('udhaar.whatsapp');

    // 11. Returns
    Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
    Route::get('/returns/sale/create', [ReturnController::class, 'createSaleReturn'])->name('returns.create.sale');
    Route::post('/returns/sale', [ReturnController::class, 'storeSaleReturn'])->name('returns.store.sale');
    Route::get('/returns/purchase/create', [ReturnController::class, 'createPurchaseReturn'])->name('returns.create.purchase');
    Route::post('/returns/purchase', [ReturnController::class, 'storePurchaseReturn'])->name('returns.store.purchase');

    // 12. Expenses
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // 13. Payments Transaction Register
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

    // 14. Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');

    // 15. User Management (Manager / Admin)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

    // 16. Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::get('/profile', [SettingController::class, 'profile'])->name('settings.profile');
    Route::post('/profile', [SettingController::class, 'updateProfile'])->name('settings.profile.update');
    Route::post('/profile/password', [SettingController::class, 'updatePassword'])->name('settings.password.update');
});
