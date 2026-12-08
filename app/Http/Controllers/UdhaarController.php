<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\CustomerLedger;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class UdhaarController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::where('current_balance', '>', 0);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        $customers = $query->orderByDesc('current_balance')->paginate(20)->withQueryString();
        $totalUdhaar = Customer::where('current_balance', '>', 0)->sum('current_balance');
        $customerCount = Customer::where('current_balance', '>', 0)->count();

        return view('udhaar.index', compact('customers', 'totalUdhaar', 'customerCount'));
    }

    public function statement($id)
    {
        $customer = Customer::with(['ledgers' => function ($q) {
            $q->orderBy('date', 'asc')->orderBy('id', 'asc');
        }])->findOrFail($id);

        return view('udhaar.statement', compact('customer'));
    }

    public function whatsappLink($id)
    {
        $customer = Customer::findOrFail($id);
        $cleanPhone = preg_replace('/[^0-9]/', '', $customer->mobile);
        if (strlen($cleanPhone) === 10) {
            $cleanPhone = ltrim(\App\Support\CountryProfile::phoneCode(), '+') . $cleanPhone;
        }

        $currency = Setting::currencySymbol();
        $template = Setting::get('whatsapp_template', "Dear {customer_name}, your outstanding balance at {shop_name} is {$currency}{balance}. Please pay at your convenience. Thank you!");
        $shopName = Setting::get('shop_name', config('branding.name'));

        $message = str_replace(
            ['{customer_name}', '{shop_name}', '{balance}'],
            [$customer->name, $shopName, number_format($customer->current_balance, 2)],
            $template
        );

        $url = 'https://wa.me/' . $cleanPhone . '?text=' . rawurlencode($message);
        return redirect()->away($url);
    }
}
