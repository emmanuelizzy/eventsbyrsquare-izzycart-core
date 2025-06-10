<?php

spl_autoload_register(function ($class) {
    // Base directory for the namespace prefix (current directory)
    $baseDir = __DIR__;

    // Namespace prefix for Symfony VarDumper
    $prefix = 'Symfony\\Component\\VarDumper\\';
    $len = strlen($prefix);

    // Check if the class is part of the Symfony VarDumper namespace
    if (strncmp($prefix, $class, $len) !== 0) {
        return; // Skip if the class is not part of this namespace
    }

    // Get the relative class name
    $relativeClass = substr($class, $len);

    // Build the file path: Replace namespace separators (\) with directory separators (/)
    $file = $baseDir . '/' . str_replace('\\', '/', $relativeClass) . '.php';

    // Load the file if it exists
    if (file_exists($file)) {
        require $file;
    }
});