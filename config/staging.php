<?php
return [
    'database' => [
        'host' => 'localhost',
        'username' => 'thegables_staging',
        'password' => 'staging_password_2025',
        'name' => 'thegables_staging'
    ],
    'admin' => [
        'username' => 'admin_staging',
        'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'session_lifetime' => 3600,
        'login_attempts' => 5,
        'lockout_time' => 300,
        'salt' => 'staging_salt_2025'
    ],
    'site' => [
        'url' => 'https://staging.thegables.co.sz',
        'name' => 'The Gables (Staging)',
        'version' => '1.0.0-staging',
        'debug' => true,
        'cache' => [
            'enabled' => true,
            'lifetime' => 3600,
            'directory' => __DIR__ . '/../cache/staging'
        ],
        'log' => [
            'enabled' => true,
            'directory' => __DIR__ . '/../logs/staging',
            'level' => 'debug'
        ]
    ],
    'security' => [
        'token_lifetime' => 86400,
        'password_requirements' => [
            'min_length' => 8,
            'require_uppercase' => true,
            'require_lowercase' => true,
            'require_numbers' => true,
            'require_special_chars' => true
        ]
    ],
    'storage' => [
        'uploads' => [
            'directory' => __DIR__ . '/../../uploads/staging',
            'max_size' => 5242880, // 5MB
            'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'docx']
        ],
        'cache' => [
            'directory' => __DIR__ . '/../../cache/staging',
            'cleanup_interval' => 3600
        ]
    ]
];
