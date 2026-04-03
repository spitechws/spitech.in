<?php

namespace App\Helpers;

use App\Models\Setting;

class SiteSettings
{
    protected static $cache = [];

    /**
     * Get a setting value
     */
    public static function get($key, $default = null)
    {
        if (!isset(self::$cache[$key])) {
            self::$cache[$key] = Setting::get($key, $default);
        }
        
        return self::$cache[$key];
    }

    /**
     * Set a setting value
     */
    public static function set($key, $value)
    {
        Setting::set($key, $value);
        self::$cache[$key] = $value;
    }

    /**
     * Get all settings
     */
    public static function all()
    {
        return Setting::pluck('value', 'key')->toArray();
    }

    /**
     * Clear cache
     */
    public static function clearCache()
    {
        self::$cache = [];
    }

    /**
     * Magic method for dynamic access
     */
    public static function __callStatic($method, $arguments)
    {
        return self::get($method, $arguments[0] ?? null);
    }
}
