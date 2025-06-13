<?php
// Simple autoloader for Klein router
spl_autoload_register(function ($class_name) {
    // Handle Klein namespace specifically
    if (strpos($class_name, 'Klein\\') === 0) {
        $relative_class = substr($class_name, 6); // Remove 'Klein\' prefix
        $file = __DIR__ . '/klein/klein/src/Klein/' . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
    
    // General autoloader
    $file = __DIR__ . '/' . str_replace('\\', '/', $class_name) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
