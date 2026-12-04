<?php
declare(strict_types=1);

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Load environment
require_once __DIR__ . '/../config/testing.php';

// Load autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// Set test database connection
require_once __DIR__ . '/../php/db.php';

// Set test timezone
date_default_timezone_set('Africa/Mbabane');
