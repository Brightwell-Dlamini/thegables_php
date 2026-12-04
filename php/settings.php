<?php
/**
 * Public settings helper — load settings once, cache in global.
 * Usage: require_once './php/settings.php'; then use setting('contact_phone_main')
 */

if (!function_exists('load_all_settings')) {
    function load_all_settings($conn) {
        if (isset($GLOBALS['__settings_cache'])) {
            return $GLOBALS['__settings_cache'];
        }
        $cache = [];
        $result = $conn->query("SELECT setting_key, setting_value FROM settings");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        }
        $GLOBALS['__settings_cache'] = $cache;
        return $cache;
    }
}

if (!function_exists('setting')) {
    function setting($key, $default = '') {
        global $conn;
        if (!isset($GLOBALS['__settings_cache']) && isset($conn)) {
            load_all_settings($conn);
        }
        return $GLOBALS['__settings_cache'][$key] ?? $default;
    }
}