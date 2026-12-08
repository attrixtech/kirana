<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function set(string $key, $value, string $group = 'general'): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
    }

    public static function currencySymbol(): string
    {
        try {
            $symbol = static::get('currency_symbol');
            if (is_string($symbol) && $symbol !== '') {
                return $symbol;
            }
        } catch (\Throwable) {
            // Fallback before migrations run
        }

        return \App\Support\CountryProfile::currencySymbol();
    }
}
