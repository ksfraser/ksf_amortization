<?php
/**
 * PHPUnit Bootstrap Configuration
 * 
 * Initializes PHPUnit test environment, loads autoloader, and sets up global fixtures.
 */

// Define project root
define('PROJECT_ROOT', dirname(__DIR__));

// Load Composer autoloader
require_once PROJECT_ROOT . '/vendor/autoload.php';

// Fallback loader for namespaces that may not yet be in generated Composer autoload files.
spl_autoload_register(function (string $class): void {
    $prefix = 'Ksfraser\\Database\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = PROJECT_ROOT . '/src/Ksfraser/Database/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

// Define mock asset_url function for testing
if (!function_exists('asset_url')) {
    /**
     * Mock asset_url function for testing
     * In production, this would load actual asset URLs
     */
    function asset_url(string $path): string {
        return '/assets/' . $path;
    }
}

// Set test environment
putenv('APP_ENV=testing');
