<?php
// Error handler function
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    $error = "[$errno] $errstr in $errfile on line $errline";
    error_log($error, 3, "logs/error_log.txt");
    
    // Show user-friendly error message
    if (DEBUG_MODE) {
        return false; // Pass error to PHP's default handler
    } else {
        http_response_code(500);
        echo "An error occurred. Please try again later.";
        return true; // Don't pass error to PHP's default handler
    }
}

// Set error handler
set_error_handler("customErrorHandler");

// Exception handler
function customExceptionHandler($exception) {
    $error = "Exception: " . $exception->getMessage() . 
             "\nFile: " . $exception->getFile() . 
             "\nLine: " . $exception->getLine();
    error_log($error, 3, "logs/error_log.txt");
    
    if (DEBUG_MODE) {
        throw $exception; // Re-throw in debug mode
    } else {
        http_response_code(500);
        echo "An error occurred. Please try again later.";
    }
}

// Set exception handler
set_exception_handler("customExceptionHandler");

// Create logs directory if it doesn't exist
if (!file_exists('logs')) {
    mkdir('logs', 0777, true);
}
