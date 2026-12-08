@php
    $currency = \App\Models\Setting::get('currency_symbol', \App\Support\CountryProfile::currencySymbol());
@endphp
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' - ' . config('branding.name') : config('branding.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; font-size: 13px; }
        [x-cloak] { display: none !important; }
        /* Custom compact scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: white !important; font-size: 11px !important; }
        }
    </style>
    @livewireStyles
    @stack('styles')
</head>
<body class="h-full flex overflow-hidden bg-slate-100 text-slate-800 antialiased">
    <!-- Left Sidebar -->
    <aside class="w-56 bg-white border-r border-slate-200 flex flex-col shrink-0 select-none z-20">
        <!-- Logo & Store Name -->
        <div class="h-14 flex items-center gap-2.5 px-4 border-b border-slate-200 bg-white">
            @if(filled(config('branding.logo')))
                <img src="{{ asset(config('branding.logo')) }}" alt="{{ config('branding.name') }}" class="w-8 h-8 rounded object-contain shrink-0">
            @else
                <div class="w-8 h-8 rounded bg-emerald-600 flex items-center justify-center text-white font-bold text-base shadow-sm shrink-0">
                    {{ trim($currency) }}
                </div>
            @endif
            <div class="overflow-hidden">
                <h1 class="text-xs font-bold text-slate-900 truncate leading-tight">
                    {{ \App\Models\Setting::get('shop_name', config('branding.name')) }}
                </h1>
                <p class="text-[10px] text-emerald-600 font-medium tracking-wide">{{ config('branding.name') }}</p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 overflow-y-auto p-2 space-y-0.5 text-xs font-medium">
            <!-- 1. Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>

            <!-- 2. POS Billing -->
            <a href="{{ route('pos') }}"
               class="flex items-center justify-between px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('pos') ? 'bg-emerald-600 text-white font-semibold' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100 font-semibold border border-emerald-200' }}">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    POS Billing
                </div>
                <span class="text-[10px] {{ request()->routeIs('pos') ? 'bg-emerald-700 text-white' : 'bg-emerald-200 text-emerald-800' }} px-1.5 py-0.5 rounded font-mono">F2</span>
            </a>

            <!-- 3. Sales -->
            <a href="{{ route('sales.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('sales.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Sales Invoices
            </a>

            <!-- 4. Products -->
            <a href="{{ route('products.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('products.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Products
            </a>

            <!-- 5. Categories -->
            <a href="{{ route('categories.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('categories.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                Categories
            </a>

            <!-- 6. Inventory -->
            <a href="{{ route('inventory.index') }}"
               class="flex items-center justify-between px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('inventory.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                    Inventory
                </div>
                @php
                    $lowStockCount = \App\Models\Product::whereColumn('current_stock', '<=', 'min_stock_alert')->where('is_active', true)->count();
                @endphp
                @if($lowStockCount > 0)
                    <span class="bg-amber-100 text-amber-800 text-[10px] px-1.5 py-0.2 rounded-full font-bold">{{ $lowStockCount }}</span>
                @endif
            </a>

            <!-- 7. Purchases -->
            <a href="{{ route('purchases.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('purchases.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Purchases
            </a>

            <!-- 8. Suppliers -->
            <a href="{{ route('suppliers.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('suppliers.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Suppliers
            </a>

            <!-- 9. Customers -->
            <a href="{{ route('customers.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('customers.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Customers
            </a>

            <!-- 10. Udhaar / Khata -->
            <a href="{{ route('udhaar.index') }}"
               class="flex items-center justify-between px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('udhaar.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Udhaar / Khata
                </div>
                @php
                    $totalUdhaar = \App\Models\Customer::where('current_balance', '>', 0)->sum('current_balance');
                @endphp
                @if($totalUdhaar > 0)
                    <span class="bg-red-100 text-red-700 text-[10px] px-1.5 py-0.2 rounded font-semibold font-mono">{{ $currency }}{{ number_format($totalUdhaar, 0) }}</span>
                @endif
            </a>

            <!-- 11. Returns -->
            <a href="{{ route('returns.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('returns.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 15v-1a4 4 0 00-4-4H4m0 0l3-3m-3 3l3 3m5 4v1a4 4 0 004 4h8m0 0l-3-3m3 3l-3 3"></path></svg>
                Returns
            </a>

            <!-- 12. Expenses -->
            <a href="{{ route('expenses.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('expenses.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Expenses
            </a>

            <!-- 13. Payments -->
            <a href="{{ route('payments.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('payments.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                Payments
            </a>

            <!-- 14. Reports -->
            <a href="{{ route('reports.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('reports.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Reports
            </a>

            <!-- 15. Users (Admin/Manager only) -->
            @if(auth()->user()->isManager())
            <a href="{{ route('users.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('users.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Users & Roles
            </a>
            @endif

            <!-- 16. Settings -->
            @if(auth()->user()->isAdmin())
            <a href="{{ route('settings.index') }}"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded transition-colors {{ request()->routeIs('settings.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Shop Settings
            </a>
            @endif
        </nav>

        <!-- Current User Profile in Footer -->
        <div class="p-3 border-t border-slate-200 bg-slate-50 flex items-center justify-between">
            <div class="flex items-center gap-2 overflow-hidden">
                <div class="w-7 h-7 rounded-full bg-slate-300 text-slate-700 flex items-center justify-center font-bold text-xs uppercase shrink-0">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-xs font-semibold text-slate-900 truncate leading-tight">{{ auth()->user()->name }}</p>
                    <span class="inline-block text-[10px] font-medium text-slate-500 uppercase">{{ auth()->user()->role }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Logout" class="text-slate-400 hover:text-red-600 transition-colors p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Top App Bar -->
        <header class="h-14 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0 z-10 no-print">
            <div class="flex items-center gap-4">
                <h2 class="text-sm font-bold text-slate-900">{{ $header ?? 'Dashboard' }}</h2>
                <div class="text-xs text-slate-400 font-mono hidden md:block">
                    {{ now()->format('D, d M Y') }}
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Quick POS Button -->
                <a href="{{ route('pos') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-semibold shadow-sm transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                    New Bill (F2)
                </a>

                <!-- Low Stock Alert Warning -->
                @if($lowStockCount > 0)
                <a href="{{ route('inventory.index', ['filter' => 'low_stock']) }}"
                   title="{{ $lowStockCount }} items low on stock"
                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium hover:bg-amber-100 transition-colors">
                    <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    {{ $lowStockCount }} Low Stock
                </a>
                @endif

                <!-- Profile Link -->
                <a href="{{ route('settings.profile') }}"
                   class="p-1.5 rounded text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors" title="My Profile">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </a>
            </div>
        </header>

        <!-- Flash messages -->
        @if (session('success'))
            <div class="mx-6 mt-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded text-xs flex items-center justify-between no-print">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    {{ session('success') }}
                </span>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-6 mt-4 p-3 bg-red-50 border border-red-200 text-red-800 rounded text-xs flex items-center justify-between no-print">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-red-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                    {{ session('error') }}
                </span>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900">&times;</button>
            </div>
        @endif

        <!-- Main Workspace Body -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 bg-slate-100">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <!-- Compact App Footer -->
        <footer class="px-6 py-2 bg-white border-t border-slate-200 text-[11px] text-slate-400 flex flex-wrap items-center justify-between gap-2 shrink-0 no-print">
            <span>{{ config('branding.footer.copyright') ?: ('© ' . date('Y') . ' ' . config('branding.name')) }}</span>
            @if(config('branding.footer.show_credits') && (filled(config('branding.footer.credit_text')) || filled(config('branding.footer.secondary_credit_text'))))
                <span>
                    @if(filled(config('branding.footer.credit_text')))
                        @if(filled(config('branding.footer.credit_url')))
                            <a href="{{ config('branding.footer.credit_url') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-emerald-600 font-medium transition-colors">{{ config('branding.footer.credit_text') }}</a>
                        @else
                            <span class="text-slate-600 font-medium">{{ config('branding.footer.credit_text') }}</span>
                        @endif
                    @endif
                    @if(filled(config('branding.footer.credit_text')) && filled(config('branding.footer.secondary_credit_text')))
                        &bull;
                    @endif
                    @if(filled(config('branding.footer.secondary_credit_text')))
                        @if(filled(config('branding.footer.secondary_credit_url')))
                            <a href="{{ config('branding.footer.secondary_credit_url') }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:text-emerald-600 font-medium transition-colors">{{ config('branding.footer.secondary_credit_text') }}</a>
                        @else
                            <span class="text-slate-600 font-medium">{{ config('branding.footer.secondary_credit_text') }}</span>
                        @endif
                    @endif
                </span>
            @endif
        </footer>
    </div>

    <!-- Keyboard Shortcut Listener -->
    <script>
        document.addEventListener('keydown', function(e) {
            // F2 key to trigger POS anywhere
            if (e.key === 'F2') {
                e.preventDefault();
                window.location.href = "{{ route('pos') }}";
            }
        });
    </script>

    @livewireScripts
    @stack('scripts')
</body>
</html>
