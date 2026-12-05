<?php

namespace App\Models;

/**
 * ডেটাবেস ছাড়া সেটিং স্টোর: কোনো টেবিল বা migration লাগে না।
 * মান রাখা হয় storage/app/settings.json ফাইলে।
 *
 * এটি Eloquent মডেল নয়; আগের সব কোডে ব্যবহৃত
 * Setting::tlEnabled(), Setting::get(), Setting::set() হুবহু একই কাজ করে।
 */
class Setting
{
    private static ?array $cache = null;

    private static function path(): string
    {
        return storage_path('app/settings.json');
    }

    private static function all(): array
    {
        if (self::$cache === null) {
            $file = self::path();
            $data = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];
            self::$cache = is_array($data) ? $data : [];
        }

        return self::$cache;
    }

    public static function get(string $key, $default = null)
    {
        return self::all()[$key] ?? $default;
    }

    public static function set(string $key, $value): void
    {
        $data       = self::all();
        $data[$key] = (string) $value;

        file_put_contents(
            self::path(),
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );

        self::$cache = $data;
    }

    /**
     * Team Lead মডিউলের মাস্টার সুইচ (ডিফল্ট: বন্ধ)।
     * চালু: TL নিয়োগ + TL পোর্টাল + TL recommendation।
     */
    public static function tlEnabled(): bool
    {
        return self::get('tl_module_enabled', '0') === '1';
    }

    /** আগের কোডের সাথে সামঞ্জস্য */
    public static function tlRecommendationRequired(): bool
    {
        return self::tlEnabled();
    }
}