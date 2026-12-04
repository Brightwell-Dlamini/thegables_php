<?php
/**
 * Application configuration
 */

return [
    // Site
    'site_name'        => 'The Gables Shopping Centre',
    'site_url'         => 'https://www.thegables.co.sz',
    'admin_url'        => '/admin',
    'timezone'         => 'Africa/Mbabane',
    'currency'         => 'SZL',

    // Session
    'session_lifetime' => 3600,     // 1 hour in seconds
    'session_name'     => 'gables_admin_session',

    // Uploads
    'upload_path'      => __DIR__ . '/../uploads',
    'upload_url'       => '/uploads',
    'max_upload_size'  => 5 * 1024 * 1024,  // 5MB
    'allowed_images'   => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'],
];