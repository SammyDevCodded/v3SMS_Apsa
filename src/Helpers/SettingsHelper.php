<?php

namespace App\Helpers;

use App\Models\Setting;

class SettingsHelper {
    private static $settings = null;

    public static function get($key, $default = null) {
        if (self::$settings === null) {
            self::loadSettings();
        }
        return self::$settings[$key] ?? $default;
    }

    public static function loadSettings() {
        $model = new Setting();
        self::$settings = $model->getAll();
    }

    public static function getCurrencySymbol() {
        $currency = self::get('system_currency', 'GHS');
        
        switch ($currency) {
            case 'USD': return '$';
            case 'EUR': return '€';
            case 'GBP': return '£';
            case 'GHS': return '₵';
            case 'NGN': return '₦';
            default: return $currency . ' ';
        }
    }
}
