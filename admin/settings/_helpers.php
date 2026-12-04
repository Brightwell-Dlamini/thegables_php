<?php
/**
 * Settings helpers — load, save, cache
 */

/**
 * Load all settings into a flat key => value array.
 */
function load_settings($conn) {
    $settings = [];
    $result = $conn->query("SELECT setting_key, setting_value FROM settings");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $settings;
}

/**
 * Load settings grouped by their setting_group.
 * Returns [group_name => [ [key, value, label, field_type, sort_order], ... ], ...]
 */
function load_settings_grouped($conn) {
    $groups = [];
    $result = $conn->query("
        SELECT setting_key, setting_value, setting_group, label, field_type, sort_order
        FROM settings
        ORDER BY setting_group ASC, sort_order ASC, id ASC
    ");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $groups[$row['setting_group']][] = $row;
        }
    }
    return $groups;
}

/**
 * Save a single setting by key.
 */
function save_setting($conn, $key, $value) {
    $stmt = $conn->prepare("
        UPDATE settings SET setting_value = ? WHERE setting_key = ?
    ");
    $stmt->bind_param('ss', $value, $key);
    $stmt->execute();
    $stmt->close();
}

/**
 * Human-readable labels for the setting groups.
 */
function setting_group_label($group) {
    $labels = [
        'contact' => 'Contact Information',
        'hours'   => 'Shopping Hours',
        'social'  => 'Social Media',
        'site'    => 'Site Information',
    ];
    return $labels[$group] ?? ucfirst($group);
}

/**
 * Human-readable labels for setting groups (short).
 */
function setting_group_icon($group) {
    $icons = [
        'contact' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
        'hours'   => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        'social'  => 'M13 10V3L4 14h7v7l9-11h-7z',
        'site'    => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    ];
    return $icons[$group] ?? $icons['site'];
}