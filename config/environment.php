<?php
return [
    'development' => [
        'database' => [
            'host' => '127.0.0.1:3306',
            'username' => 'root',
            'password' => '',
            'name' => 'thegables_dev'
        ],
        'admin' => [
            'username' => 'admin',
            'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'session_lifetime' => 3600,
            'login_attempts' => 5,
            'lockout_time' => 300,
            'salt' => 'your-secret-salt-here'
        ],
        'debug' => true,
        'cache' => false
    ],
    'staging' => [
        'database' => [
            'host' => '127.0.0.1:3306',
            'username' => 'thegables_staging',
            'password' => 'your-staging-password',
            'name' => 'thegables_staging'
        ],
        'admin' => [
            'username' => 'admin_staging',
            'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'session_lifetime' => 3600,
            'login_attempts' => 5,
            'lockout_time' => 300,
            'salt' => 'your-staging-salt'
        ],
        'debug' => false,
        'cache' => true
    ],
    'production' => [
        'database' => [
            'host' => 'your-production-host',
            'username' => 'thegables_prod',
            'password' => 'your-production-password',
            'name' => 'thegables_prod'
        ],
        'admin' => [
            'username' => 'admin_prod',
            'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'session_lifetime' => 3600,
            'login_attempts' => 5,
            'lockout_time' => 300,
            'salt' => 'your-production-salt'
        ],
        'debug' => false,
        'cache' => true
    ]
];
