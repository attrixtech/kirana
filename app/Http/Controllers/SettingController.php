<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Support\CountryProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $currency = Setting::currencySymbol();
        $settings = [
            'shop_name' => Setting::get('shop_name', config('branding.name')),
            'shop_tagline' => Setting::get('shop_tagline', config('branding.tagline')),
            'shop_address' => Setting::get('shop_address', CountryProfile::fullAddress()),
            'shop_mobile' => Setting::get('shop_mobile', CountryProfile::phone()),
            'shop_email' => Setting::get('shop_email', CountryProfile::brandEmail('info')),
            'shop_gstin' => Setting::get('shop_gstin', CountryProfile::taxId()),
            'invoice_prefix' => Setting::get('invoice_prefix', 'INV-'),
            'invoice_footer' => Setting::get('invoice_footer', 'Thank you for shopping with us!'),
            'currency_symbol' => $currency,
            'receipt_format' => Setting::get('receipt_format', 'thermal'),
            'low_stock_threshold' => Setting::get('low_stock_threshold', '10'),
            'whatsapp_template' => Setting::get('whatsapp_template', "Dear {customer_name}, your outstanding balance at {shop_name} is {$currency}{balance}. Please pay at your convenience. Thank you!"),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $fields = [
            'shop_name', 'shop_tagline', 'shop_address', 'shop_mobile',
            'shop_email', 'shop_gstin', 'invoice_prefix', 'invoice_footer',
            'currency_symbol', 'receipt_format', 'low_stock_threshold', 'whatsapp_template'
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $request->input($field));
            }
        }

        return back()->with('success', 'Shop settings saved successfully.');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('settings.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($request->only('name', 'email', 'phone'));
        return back()->with('success', 'Profile information updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password updated successfully.');
    }
}
