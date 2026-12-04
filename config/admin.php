<?php
// Admin configuration
return [
    'username' => 'admin',
    'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // Default password: admin123
    'session_lifetime' => 3600, // 1 hour in seconds
    'login_attempts' => 5, // Maximum login attempts before lockout
    'lockout_time' => 300, // Lockout time in seconds (5 minutes)
    'salt' => 'your-secret-salt-here', // Change this to a random string
    'token_lifetime' => 86400, // 24 hours in seconds
];
